<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'branch_id', // Şube ID'sini de ekliyoruz
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // İLİŞKİLER

    /**
     * Bu kullanıcının ait olduğu şube (eğer varsa).
     */
    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    /**
     * Bu kullanıcının verdiği tüm siparişler.
     */
    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    /**
     * Bu kullanıcının yazdığı tüm sipariş notları.
     */
    public function orderNotes()
    {
        return $this->hasMany(OrderNote::class);
    }
}