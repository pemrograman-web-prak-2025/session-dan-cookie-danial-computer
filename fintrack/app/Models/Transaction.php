<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions'; // tabel sesuai db
    protected $fillable = ['user_id','type','amount','description','created_at','updated_at', 'category'];
    public function user(){ return $this->belongsTo(User::class); }
}
