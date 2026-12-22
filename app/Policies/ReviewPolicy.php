<?php

namespace App\Policies;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

class ReviewPolicy
{
    // Syarat bisa membuat ulasan: Pernah beli produk ini DAN status pesanannya Lunas
    public function create(User $user, Product $product): bool
    {
        return Order::where('user_id', $user->id)
            ->where('status', 'Lunas')
            ->whereHas('items', fn($q) => $q->where('product_id', $product->id))
            ->exists();
    }

    // Syarat hapus ulasan: Hanya pemilik ulasan yang boleh hapus
    public function delete(User $user, Review $review): bool
    {
        return $review->user_id === $user->id;
    }
}