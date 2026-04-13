<?php

namespace App\Exports;

use App\Models\Purchase;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class PurchasesExport implements FromCollection, WithHeadings, WithMapping
{
    protected ?int $userId;

    public function __construct(?int $userId = null)
    {
        $this->userId = $userId;
    }

    public function collection()
    {
        $query = Purchase::with('member', 'user', 'details');

        if ($this->userId) {
            $query->where('user_id', $this->userId);
        }

        return $query->orderBy('purchase_date', 'desc')->get();
    }

    public function headings(): array
    {
        return [
            'Nama Pelanggan',
            'Tanggal',
            'Total Harga',
            'Total Ganti',
            'Dibuat Oleh',
            'No. Invoice',
            'Jumlah Item',
        ];
    }

    public function map($purchase): array
    {
        return [
            $purchase->customerName(),
            $purchase->purchase_date?->format('d/m/Y H:i'),
            'Rp ' . number_format($purchase->total_price, 0, ',', '.'),
            'Rp ' . number_format($purchase->change, 0, ',', '.'),
            $purchase->user->name ?? '-',
            $purchase->invoice_number,
            $purchase->details->sum('quantity'),
        ];
    }
}