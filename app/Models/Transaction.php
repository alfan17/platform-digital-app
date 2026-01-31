<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $table = 'transaction';
    protected $fillable = [
        'user_id',
        'product_id',
        'method_payment_id',
        'payment_status',
        'quantity',
        'total_price',
        'proof_of_payment',
    ];
}
