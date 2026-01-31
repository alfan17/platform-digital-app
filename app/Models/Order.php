<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'same_duration',
        'total_item',
        'status',
    ];

    protected $casts = [
        'same_duration' => 'boolean',
        'date_order' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function details(): HasMany
    {
        return $this->hasMany(OrderDetail::class);
    }

    public function screening(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(Screening::class);
    }
}
