<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = ['kode', 'user_id', 'tgl', 'metode', 'alamat', 'total', 'status'];
    protected $casts = ['tgl' => 'date'];

    public function user()  { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }

    public static function nextKode(): string
    {
        $last = static::max('id') ?? 0;
        return 'INV-' . (1000 + $last + 1);
    }
}