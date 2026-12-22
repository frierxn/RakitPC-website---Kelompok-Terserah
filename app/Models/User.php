<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = ['name', 'nama', 'email', 'password', 'hp', 'role'];  
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];   

    public function addresses() { return $this->hasMany(Address::class); }
    public function cartItems() { return $this->hasMany(CartItem::class); }
    public function orders()    { return $this->hasMany(Order::class); }
    public function reviews()   { return $this->hasMany(Review::class); }

    public function isAdmin(): bool { return $this->role === 'admin'; }
}