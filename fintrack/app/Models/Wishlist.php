<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    protected $table = 'wishlists'; // tabel sesuai db
    protected $fillable = ['user_id','item_name','estimated_cost','achieved'];
    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}