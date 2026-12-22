<?php

namespace App\Providers;

use App\Models\Review;
use App\Policies\ReviewPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        // 1. Daftarkan Gate Admin
        Gate::define('admin', fn($u) => $u->role === 'admin');
        
        // 2. Daftarkan Policy Ulasan
        Gate::policy(Review::class, ReviewPolicy::class);
    }
}