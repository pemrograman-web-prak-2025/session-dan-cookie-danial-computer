<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'username',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    // 🔹 Helper untuk cek role
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
    // 🔹 Relasi wishlist
    public function wishlists()
    {
        return $this->hasMany(Wishlist::class);
    }

    // 🔹 Relasi feedback
    public function feedbacks()
    {
        return $this->hasMany(Feedback::class);
    }

    // 🔹 Relasi transaction
    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

}
