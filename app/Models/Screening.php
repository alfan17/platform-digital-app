<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Screening extends Model
{
    protected $fillable = [
        'order_id',
        'link_fans_page',
        'link_website',
        'link_gdrive',
        'description',
        'foto',
        'status',
        'admin_notes',
    ];

    protected $casts = [
        'description' => 'array',
        'foto' => 'array',
    ];

    /**
     * Relasi ke Order
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * Cek kelengkapan data setiap kolom
     */
    public function checkCompleteness(): array
    {
        $checks = [
            'link_fans_page' => [
                'filled' => !empty($this->link_fans_page),
                'value' => $this->link_fans_page,
                'message' => !empty($this->link_fans_page) ? 'Sudah diisi' : 'Belum diisi'
            ],
            'link_website' => [
                'filled' => !empty($this->link_website),
                'value' => $this->link_website,
                'message' => !empty($this->link_website) ? 'Sudah diisi' : 'Belum diisi'
            ],
            'link_gdrive' => [
                'filled' => !empty($this->link_gdrive),
                'value' => $this->link_gdrive,
                'message' => !empty($this->link_gdrive) ? 'Sudah diisi' : 'Belum diisi'
            ],
            'description' => [
                'filled' => !empty($this->description) && is_array($this->description) && count($this->description) > 0,
                'value' => $this->description,
                'count' => is_array($this->description) ? count($this->description) : 0,
                'message' => !empty($this->description) && is_array($this->description) && count($this->description) > 0 
                    ? 'Sudah diisi (' . count($this->description) . ' item)' 
                    : 'Belum diisi'
            ],
            'foto' => [
                'filled' => !empty($this->foto) && is_array($this->foto) && count($this->foto) > 0,
                'value' => $this->foto,
                'count' => is_array($this->foto) ? count($this->foto) : 0,
                'message' => !empty($this->foto) && is_array($this->foto) && count($this->foto) > 0 
                    ? 'Sudah diisi (' . count($this->foto) . ' item)' 
                    : 'Belum diisi'
            ],
        ];

        $totalFields = count($checks);
        $filledFields = collect($checks)->where('filled', true)->count();
        $completeness = $totalFields > 0 ? round(($filledFields / $totalFields) * 100, 2) : 0;

        return [
            'checks' => $checks,
            'completeness' => $completeness,
            'filled_fields' => $filledFields,
            'total_fields' => $totalFields,
            'is_complete' => $filledFields === $totalFields
        ];
    }
}
