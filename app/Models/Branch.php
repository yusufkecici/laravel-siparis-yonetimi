<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Branch extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'contact_person',
        'address',
        'phone',
        'email',
        'user_id',
    ];

    // İLİŞKİLER

    /**
     * Bu şubenin yönetici kullanıcısı.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Bu şubenin verdiği tüm siparişler.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}