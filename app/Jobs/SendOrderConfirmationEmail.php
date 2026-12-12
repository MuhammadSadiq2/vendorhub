<?php

namespace App\Jobs;

use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;
use App\Models\Order;
use App\Mail\OrderConfirmationMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class SendOrderConfirmationEmail implements ShouldQueue, ShouldBeUnique
{
    use Queueable;
    public $tries = 3;
    public $backoff = [10, 30];
    public $timeout = 60;

    /**
     * Create a new job instance.
     */
    public function __construct(public Order $order, public bool $force = false)
    {
    }

    public function uniqueId(): string
    {
        return "order-confirmation-email-{$this->order->id}";
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {

        if($this->order->confirmation_email_sent_at && !$this->force) {
            return;
        }
        Mail::to($this->order->user->email)->send(new OrderConfirmationMail($this->order));
        $this->order->update([
            'confirmation_email_sent_at' => now(),
            ]);
    }

    public function middleware(): array
    {
        return [
            (new WithoutOverlapping($this->order->id))
                ->expireAfter(180),
        ];
    }

    public function failed(\Throwable $exception): void
    {
        Log::error('Order confirmation job failed permanently', [
            'order_id' => $this->order->id,
            'error' => $exception->getMessage(),
        ]);
    }

}
