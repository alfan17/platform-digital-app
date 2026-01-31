<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MethodPayment extends Model
{
    protected $table = 'method_payments';

    protected $fillable = [
        'bank',
        'owner_name',
        'no_rekening',
        'tax',
        'fee',
        'kode_unik',
        'description',
        'is_active',
        'logo',
        // 'config'
    ];

    protected $casts = [
        'tax' => 'decimal:2',
        'fee' => 'decimal:2',
        'kode_unik' => 'decimal:2',
        'is_active' => 'boolean',
        // 'config' => 'array'
    ];
}
