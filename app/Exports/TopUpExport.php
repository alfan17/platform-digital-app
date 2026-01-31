<?php

namespace App\Exports;

use App\Models\TopUp;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\WithColumnWidths;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;

class TopUpExport implements FromCollection, WithHeadings, WithMapping, WithStyles, WithColumnWidths
{
    protected $topUps;

    public function __construct($topUps)
    {
        $this->topUps = $topUps;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->topUps;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Transaction ID',
            'User',
            'Email',
            'Amount',
            'Method Payment',
            'Status',
            'Tanggal Dibuat',
            'Expired At',
            'Admin Notes'
        ];
    }

    /**
     * @param TopUp $topUp
     * @return array
     */
    public function map($topUp): array
    {
        return [
            $topUp->transaction_id,
            $topUp->user->name ?? '-',
            $topUp->user->email ?? '-',
            number_format($topUp->amount, 0, ',', '.'),
            $topUp->methodPayment ? ($topUp->methodPayment->bank . ' - ' . $topUp->methodPayment->owner_name) : 'Cash/Offline',
            $topUp->status_text,
            $topUp->created_at->format('d/m/Y H:i'),
            $topUp->expired_at ? $topUp->expired_at->format('d/m/Y H:i') : '-',
            $topUp->admin_notes ?? '-'
        ];
    }

    /**
     * @param Worksheet $sheet
     * @return array
     */
    public function styles(Worksheet $sheet)
    {
        return [
            1 => [
                'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'startColor' => ['rgb' => '4A5568']
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical' => Alignment::VERTICAL_CENTER
                ]
            ],
        ];
    }

    /**
     * @return array
     */
    public function columnWidths(): array
    {
        return [
            'A' => 20,  // Transaction ID
            'B' => 25,  // User
            'C' => 30,  // Email
            'D' => 15,  // Amount
            'E' => 25,  // Method Payment
            'F' => 15,  // Status
            'G' => 18,  // Tanggal Dibuat
            'H' => 18,  // Expired At
            'I' => 30,  // Admin Notes
        ];
    }
}
