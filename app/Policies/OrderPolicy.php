<?php

public function viewAny(User $user)
{
    return $user->hasRole('admin') || $user->is_admin;
}

public function view(User $user, Order $order)
{
    return $user->hasRole('admin') || $user->is_admin || $order->user_id === $user->id;
}

public function update(User $user, Order $order)
{
    return $user->hasRole('admin') || $user->is_admin;
}
