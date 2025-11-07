<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transactions';
    protected $fillable = [
        'user_id', 
        'type', 
        'title', 
        'description', 
        'amount', 
        'transaction_date', 
        'category', 
        'receipt'
    ];
    public $timestamps = true;

    // Relasi ke User
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}