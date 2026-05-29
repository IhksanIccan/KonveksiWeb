<?php

namespace App\Models;

// Hapus baris use Laravel\Sanctum\HasApiTokens; jika ada
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    // Hapus HasApiTokens dari use statement di bawah ini
    use HasFactory, Notifiable;

        protected $fillable = [
        'name',
        'email',
        'avatar', // Tambahkan ini
        'password',
        'role',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi: 1 User (Customer) bisa punya banyak Pesanan (Order)
    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}