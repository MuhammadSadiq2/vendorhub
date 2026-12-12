<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class OrderPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Order $order): bool
    {
        if($user->hasRole('admin')){
            return true;
        }
        return $order->user_id === $user->id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return true;
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Order $order): bool
    {
        if(!$user->hasRole('admin')){
            return false;
        }
        return $order->status !== 'delivered';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Order $order): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Order $order): bool
    {
        return false;
    }

    public function cancel(User $user, Order $order): bool
    {
        if($order->status === 'pending'){
            return $order->user_id === $user->id;
        }
        return false;
    }

    public function updateStatus(User $user, Order $order,string $newStatus): bool
    {
        if (! $user->hasRole('admin')) {
            return false;
        }

        if($order->status === 'pending' && $newStatus === 'confirmed'){
            return true; 
        }elseif($order->status === 'confirmed' && $newStatus === 'delivered'){
            return true;
        }
        return false;
    }

    public function resendConfirmationMail(User $user, Order $order): bool
    {
        return $user->hasRole('admin') || $order->user_id === $user->id;
    }
}
