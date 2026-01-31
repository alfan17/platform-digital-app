<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TopUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'amount',
        'total_amount',
        'method_payment_id',
        'payment_status',
        'expired_at',
        'proof_of_payment',
        'processed_by',
        'ip_address',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'total_amount' => 'decimal:2',
        'expired_at' => 'datetime',
    ];

    /**
     * Relasi ke User yang melakukan top up
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Method Payment
     */
    public function methodPayment(): BelongsTo
    {
        return $this->belongsTo(MethodPayment::class);
    }

    /**
     * Relasi ke User yang memproses (admin)
     */
    public function processedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'processed_by');
    }

    /**
     * Scope untuk filter berdasarkan status
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope untuk filter berdasarkan range tanggal
     */
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('created_at', [$startDate, $endDate]);
    }

    /**
     * Scope untuk filter berdasarkan bulan
     */
    public function scopeByMonth($query, $year, $month)
    {
        return $query->whereYear('created_at', $year)
            ->whereMonth('created_at', $month);
    }

    /**
     * Scope untuk filter berdasarkan tahun
     */
    public function scopeByYear($query, $year)
    {
        return $query->whereYear('created_at', $year);
    }

    /**
     * Accessor untuk format amount
     */
    public function getFormattedAmountAttribute()
    {
        return 'Rp ' . number_format($this->amount, 0, ',', '.');
    }

    /**
     * Accessor untuk status badge
     */
    public function getStatusBadgeAttribute()
    {
        return match ($this->payment_status) {
            'pending' => 'bg-yellow-100 text-yellow-800',
            'success' => 'bg-green-100 text-green-800',
            'expired' => 'bg-red-100 text-red-800',
            default => 'bg-gray-100 text-gray-800',
        };
    }

    /**
     * Accessor untuk status text
     */
    public function getStatusTextAttribute()
    {
        return match ($this->payment_status) {
            'pending' => 'Menunggu',
            'success' => 'Berhasil',
            'expired' => 'Expired',
            default => 'Unknown',
        };
    }

    /**
     * Accessor untuk format tanggal expired
     */
    public function getFormattedExpiredAtAttribute()
    {
        return $this->expired_at ? $this->expired_at->format('d/m/Y H:i') : '-';
    }
}
