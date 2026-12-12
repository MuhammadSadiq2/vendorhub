<?php

namespace App\Models;
use App\Models\User;
use App\Models\OrderItem;
use Illuminate\Database\Eloquent\Factories\HasFactory;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;
    protected $fillable = [
        "user_id",
        "total",
        "status",
        "confirmation_email_sent_at",
    ];

    protected $casts = [
        "total" => "decimal:2",
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
    public function getOrderTotal()
    {
        $total = 0;
        foreach ($this->items as $item) {
            $total += $item->getOrderItemTotal();
        }
        return $total;
    }

}
