<?php

namespace App\Exports;

use App\Models\Transaction;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TransactionExport implements FromCollection, WithHeadings, WithMapping, WithStyles, ShouldAutoSize
{
    private $rowNumber = 0;

    public function collection()
    {
        return Transaction::with(['customer', 'user'])->latest()->get();
    }

    public function map($transaction): array
    {
        $this->rowNumber++;
        return [
            $this->rowNumber,
            'INV-' . str_pad($transaction->id, 4, '0', STR_PAD_LEFT),
            $transaction->created_at ? $transaction->created_at->setTimezone('Asia/Jakarta')->format('d M Y, H:i') : '-',
            $transaction->customer->name ?? 'NON-MEMBER',
            $transaction->user->name ?? 'Sistem',
            $transaction->grand_total,
            $transaction->cash_provided,
            $transaction->change_amount,
            $transaction->points_used ?? 0,
            $transaction->points_earned ?? 0,
        ];
    }

    public function headings(): array
    {
        return [
            'No',
            'No. Invoice',
            'Tanggal Transaksi',
            'Nama Pelanggan',
            'Kasir / Petugas',
            'Total Belanja',
            'Uang Tunai',
            'Kembalian',
            'Poin Dipakai',
            'Poin Didapat',
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style untuk Baris 1 (Header): Bold & Background Ungu Muda (#d8b4fe)
            1 => [
                'font' => ['bold' => true],
                'fill' => [
                    'fillType' => \PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID,
                    'startColor' => ['argb' => 'FFD8B4FE']
                ]
            ],
        ];
    }
}