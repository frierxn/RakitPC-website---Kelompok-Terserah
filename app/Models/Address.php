<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    protected $fillable = ['user_id', 'label', 'teks', 'utama'];
    protected $casts = ['utama' => 'boolean'];

    public function user() { return $this->belongsTo(User::class); }
}