@extends('layouts.app')

@section('title', 'Data Pembeli')

@section('content')
@php
    $purchase = $draft['purchase'] ?? null;
    $member = $draft['member'] ?? null;
    $items = $draft['items'] ?? [];
    $paymentAmount = (float) ($purchase?->payment ?? 0);
    $totalAmount = (float) ($purchase?->total_price ?? 0);
    $changeAmount = max($paymentAmount - $totalAmount, 0);
@endphp

<style>
    .buyer-page {
        display: grid;
        gap: 20px;
    }

    .buyer-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #ffffff;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 12px 30px rgba(22, 163, 74, 0.25);
    }

    .buyer-header h1 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
    }

    .buyer-header p {
        margin: 6px 0 0;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.9);
    }

    .btn-back {
        background: rgba(255, 255, 255, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.35);
        color: #ffffff;
        text-decoration: none;
        font-weight: 700;
        border-radius: 10px;
        padding: 10px 14px;
        transition: all 0.2s ease;
    }

    .btn-back:hover {
        background: rgba(255, 255, 255, 0.3);
    }

    .buyer-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 20px;
    }

    .stack {
        display: grid;
        gap: 20px;
    }

    .card {
        background: #ffffff;
        border: 1px solid #dcfce7;
        border-radius: 16px;
        box-shadow: 0 10px 24px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }

    .card-header {
        padding: 16px 20px;
        border-bottom: 1px solid #e5e7eb;
        font-size: 20px;
        font-weight: 800;
        color: #1f2937;
    }

    .card-body {
        padding: 20px;
    }

    .info-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
    }

    .info-item {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 12px;
    }

    .info-label {
        font-size: 12px;
        color: #64748b;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 14px;
        font-weight: 700;
        color: #1e293b;
    }

    .status-badge {
        display: inline-flex;
        padding: 5px 10px;
        border-radius: 999px;
        font-size: 12px;
        font-weight: 700;
    }

    .status-member {
        background: #dcfce7;
        color: #166534;
    }

    .status-non-member {
        background: #fee2e2;
        color: #991b1b;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table thead {
        background: #f1f5f9;
    }

    .items-table th,
    .items-table td {
        padding: 12px 14px;
        text-align: left;
        border-bottom: 1px solid #e5e7eb;
        font-size: 14px;
    }

    .items-table th {
        font-size: 12px;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: #64748b;
    }

    .empty-row {
        text-align: center;
        color: #64748b;
    }

    .summary-list {
        display: grid;
        gap: 12px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 14px;
    }

    .summary-label {
        color: #64748b;
    }

    .summary-value {
        font-weight: 700;
        color: #1f2937;
    }

    .summary-value-highlight {
        color: #15803d;
    }

    .cta-card {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        border: 1px solid #86efac;
        border-radius: 16px;
        padding: 20px;
    }

    .cta-card p {
        font-size: 14px;
        color: #14532d;
        margin: 0 0 12px;
    }

    .btn-buy {
        width: 100%;
        border: 0;
        border-radius: 10px;
        padding: 11px 14px;
        background: linear-gradient(135deg, #16a34a, #15803d);
        color: #ffffff;
        font-size: 14px;
        font-weight: 800;
        cursor: pointer;
        transition: all 0.2s ease;
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.28);
    }

    .btn-buy:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(22, 163, 74, 0.35);
    }

    @media (max-width: 992px) {
        .buyer-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .buyer-header h1 {
            font-size: 24px;
        }

        .card-header {
            font-size: 18px;
        }

        .info-grid {
            grid-template-columns: 1fr;
        }

        .items-table {
            display: block;
            overflow-x: auto;
            white-space: nowrap;
        }
    }
</style>

<div class="buyer-page">
    <div class="buyer-header">
        <div>
            <h1>Data Pembeli</h1>
            <p>Ringkasan pembelian sebelum lanjut ke proses berikutnya.</p>
        </div>
        <a href="{{ route('officer.purchases.create') }}" class="btn-back">Kembali</a>
    </div>

    <div class="buyer-grid">
        <div class="stack">
            <div class="card">
                <div class="card-header">Detail Pembeli</div>
                <div class="card-body">
                    <div class="info-grid">
                        <div class="info-item">
                            <div class="info-label">Status</div>
                            <div class="info-value">
                                <span class="status-badge {{ $member ? 'status-member' : 'status-non-member' }}">
                                    {{ $member ? 'Member' : 'Bukan Member' }}
                                </span>
                            </div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">No. Invoice</div>
                            <div class="info-value">{{ $purchase->invoice_number ?? '-' }}</div>
                        </div>
                        @if($member)
                            <div class="info-item">
                                <div class="info-label">Nama Pembeli</div>
                                <div class="info-value">{{ $member->name }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">No HP</div>
                                <div class="info-value">{{ $member->phone }}</div>
                            </div>
                        @endif
                        <div class="info-item">
                            <div class="info-label">Tanggal</div>
                            <div class="info-value">{{ $purchase?->formatDate() ?? '-' }}</div>
                        </div>
                        <div class="info-item">
                            <div class="info-label">Total Belanja</div>
                            <div class="info-value">{{ $purchase?->formatPrice() ?? 'Rp 0' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card">
                <div class="card-header">Produk Dibeli</div>
                <div class="card-body" style="padding: 0;">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                @php
                                    $product = \App\Models\Product::find($item['product_id']);
                                    $qty = (int) $item['quantity'];
                                    $price = (float) ($product->price ?? 0);
                                    $subtotal = $qty * $price;
                                @endphp
                                <tr>
                                    <td>{{ $product->name ?? '-' }}</td>
                                    <td>{{ $qty }}</td>
                                    <td>Rp {{ number_format($price, 0, ',', '.') }}</td>
                                    <td><strong>Rp {{ number_format($subtotal, 0, ',', '.') }}</strong></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="empty-row">Belum ada produk yang dipilih.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="stack">
            <div class="card">
                <div class="card-header">Ringkasan</div>
                <div class="card-body">
                    <div class="summary-list">
                        <div class="summary-item">
                            <span class="summary-label">Total Produk</span>
                            <span class="summary-value">{{ count($items) }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Tanggal</span>
                            <span class="summary-value">{{ $purchase?->formatDate() ?? '-' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Total Harga</span>
                            <span class="summary-value summary-value-highlight">{{ $purchase?->formatPrice() ?? 'Rp 0' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Pembayaran</span>
                            <span class="summary-value">Rp {{ number_format($paymentAmount, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Kembalian</span>
                            <span class="summary-value">Rp {{ number_format($changeAmount, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-card">
                <p>Klik Beli untuk melanjutkan ke halaman poin.</p>
                <form method="POST" action="{{ route('officer.purchases.member-info.process') }}">
                    @csrf
                    <button type="submit" class="btn-buy">Beli</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection