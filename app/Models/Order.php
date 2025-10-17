<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'branch_id',
        'total_amount',
        'status',
    ];

    // İLİŞKİLER

    /**
     * Bu siparişin ait olduğu şube.
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Bu siparişin içindeki tüm ürünler.
     */
    public function products()
    {
        return $this->belongsToMany(Product::class, 'order_product')->withPivot('quantity', 'price')->withTimestamps();
    }

    /**
     * Bu siparişe ait tüm notlar.
     */
    public function notes()
    {
        return $this->hasMany(OrderNote::class);
    }
}