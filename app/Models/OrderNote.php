<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderNote extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id',
        'user_id',
        'note',
    ];

    // İLİŞKİLER

    /**
     * Bu notun ait olduğu sipariş.
     */
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Bu notu yazan kullanıcı.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}