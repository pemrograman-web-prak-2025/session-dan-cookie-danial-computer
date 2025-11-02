<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feedback extends Model
{
    use HasFactory;

    protected $table = 'feedbacks'; // wajib pakai ini karena tabelnya feedbacks

    protected $fillable = [
        'user_id',
        'message',
        'reply', // jika ada kolom reply
        'created_at',
        'updated_at'
    ];

    // Relasi ke user
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
