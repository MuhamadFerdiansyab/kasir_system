@extends('layouts.app')

@section('title', 'Struk Pembayaran')

@section('content')
@php
    $member = $purchase->member;
    $details = $purchase->details ?? collect();
@endphp

<style>
    .receipt-page {
        max-width: 1000px;
        margin: 0 auto;
    }

    .receipt-actions {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 12px;
        margin-bottom: 24px;
    }

    .receipt-actions h1 {
        font-size: 28px;
        font-weight: 800;
        color: #1f2937;
        margin: 0;
    }

    .receipt-actions p {
        font-size: 14px;
        color: #6b7280;
        margin-top: 4px;
    }

    .action-buttons {
        display: flex;
        gap: 8px;
    }

    .btn-link,
    .btn-print {
        padding: 10px 16px;
        border-radius: 8px;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        font-weight: 600;
        font-size: 14px;
    }

    .btn-link {
        background: #e5e7eb;
        color: #374151;
    }

    .btn-print {
        background: #2563eb;
        color: #fff;
    }

    .receipt-card {
        background: #fff;
        border-radius: 16px;
        box-shadow: 0 14px 32px rgba(15, 23, 42, 0.1);
        border: 1px solid #dbeafe;
        padding: 24px;
    }

    .receipt-head {
        text-align: center;
        border-bottom: 1px dashed #bfdbfe;
        padding-bottom: 16px;
        margin-bottom: 18px;
    }

    .receipt-brand {
        margin: 0;
        font-size: 30px;
        font-weight: 900;
        color: #2563eb;
        letter-spacing: 0.03em;
    }

    .receipt-subtitle {
        margin: 6px 0 0;
        font-size: 13px;
        color: #64748b;
    }

    .receipt-meta {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 12px;
        margin-bottom: 20px;
    }

    .meta-item {
        background: #f8fbff;
        border: 1px solid #dbeafe;
        border-radius: 12px;
        padding: 12px;
    }

    .meta-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .meta-value {
        font-size: 14px;
        font-weight: 700;
        color: #1f2937;
    }

    .table-wrap {
        overflow: hidden;
        border-radius: 12px;
        border: 1px solid #dbeafe;
        margin-bottom: 18px;
    }

    .receipt-table {
        width: 100%;
        border-collapse: collapse;
    }

    .receipt-table thead {
        background: #eff6ff;
    }

    .receipt-table th,
    .receipt-table td {
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
    }

    .receipt-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: #334155;
    }

    .receipt-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .summary-box {
        border: 1px solid #dbeafe;
        border-radius: 12px;
        background: #f8fbff;
        padding: 12px;
    }

    .summary-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        font-size: 14px;
        margin-bottom: 8px;
    }

    .summary-row:last-child {
        margin-bottom: 0;
    }

    .summary-label {
        color: #64748b;
    }

    .summary-value {
        font-weight: 700;
        color: #1f2937;
    }

    .summary-discount {
        color: #dc2626;
    }

    .summary-highlight {
        color: #2563eb;
    }

    .action-buttons a,
    .action-buttons button {
        transition: all 0.2s ease;
    }

    .action-buttons a:hover,
    .action-buttons button:hover {
        transform: translateY(-1px);
    }

    @media (max-width: 900px) {
        .receipt-meta,
        .summary-grid {
            grid-template-columns: 1fr;
        }

        .receipt-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }

    @media print {
        body {
            background: #fff !important;
        }

        .navbar,
        .sidebar,
        .alert,
        .receipt-actions {
            display: none !important;
        }

        .container,
        .main-content,
        .receipt-page,
        .receipt-card {
            width: 100% !important;
            max-width: 100% !important;
            margin: 0 !important;
            padding: 0 !important;
            box-shadow: none !important;
            border: 0 !important;
        }

        table {
            page-break-inside: auto;
        }

        tr {
            page-break-inside: avoid;
            page-break-after: auto;
        }
    }
</style>

<div class="receipt-page">
    <div class="receipt-actions">
        <div>
            <h1>Struk Pembayaran</h1>
            <p>Detail transaksi pembelian terakhir.</p>
        </div>
        <div class="action-buttons">
            <a href="{{ route('officer.purchases.index') }}" class="btn-link">
                Kembali
            </a>
            <button onclick="window.print()" class="btn-print">
                Cetak Struk
            </button>
        </div>
    </div>

    <div class="receipt-card">
        <div class="receipt-head">
            <h2 class="receipt-brand">Kasir System</h2>
            <p class="receipt-subtitle">Struk Pembayaran</p>
        </div>

        <div class="receipt-meta">
            <div class="meta-item">
                <p class="meta-label">Nama Pelanggan</p>
                <p class="meta-value">{{ $purchase->customerName() }}</p>
            </div>
            <div class="meta-item">
                <p class="meta-label">Tanggal</p>
                <p class="meta-value">{{ $purchase->formatDate() }}</p>
            </div>
            <div class="meta-item">
                <p class="meta-label">No. Invoice</p>
                <p class="meta-value">{{ $purchase->invoice_number }}</p>
            </div>
            <div class="meta-item">
                <p class="meta-label">Status Member</p>
                <p class="meta-value">{{ $purchase->memberStatus() }}</p>
            </div>
            @if($member)
                <div class="meta-item">
                    <p class="meta-label">Nama Member</p>
                    <p class="meta-value">{{ $member->name }}</p>
                </div>
            @endif
        </div>

        <div class="table-wrap">
            <table class="receipt-table">
                <thead>
                    <tr>
                        <th>Produk</th>
                        <th>Qty</th>
                        <th>Harga</th>
                        <th>Subtotal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($details as $detail)
                        <tr>
                            <td>{{ $detail->product->name ?? '-' }}</td>
                            <td>{{ $detail->quantity }}</td>
                            <td>Rp {{ number_format((float) $detail->price, 0, ',', '.') }}</td>
                            <td><strong>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="summary-grid">
            <div class="summary-box">
                <div class="summary-row">
                    <span class="summary-label">Harga Sebelum Poin</span>
                    <span class="summary-value">{{ $purchase->formatPrice($purchase->total_price) }}</span>
                </div>
                @if((float) $purchase->points_used > 0)
                    <div class="summary-row">
                        <span class="summary-label">Potongan Poin</span>
                        <span class="summary-value summary-discount">- {{ $purchase->formatPrice($purchase->points_used) }}</span>
                    </div>
                    <div class="summary-row">
                        <span class="summary-label">Harga Setelah Poin</span>
                        <span class="summary-value summary-highlight">{{ $purchase->formatPrice($purchase->final_price) }}</span>
                    </div>
                @else
                    <div class="summary-row">
                        <span class="summary-label">Harga Setelah Poin</span>
                        <span class="summary-value summary-highlight">{{ $purchase->formatPrice($purchase->final_price) }}</span>
                    </div>
                @endif
            </div>

            <div class="summary-box">
                <div class="summary-row">
                    <span class="summary-label">Pembayaran</span>
                    <span class="summary-value">{{ $purchase->formatPrice($purchase->payment) }}</span>
                </div>
                <div class="summary-row">
                    <span class="summary-label">Kembalian</span>
                    <span class="summary-value">{{ $purchase->formatPrice($purchase->change) }}</span>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection