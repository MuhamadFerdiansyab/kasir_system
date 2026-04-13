@extends('layouts.app')

@section('title', 'Poin Member')

@section('content')
@php
    $purchase = $draft['purchase'] ?? null;
    $member = $draft['member'] ?? null;
    $items = $draft['items'] ?? [];
    $pointsEarnedValue = (float) ($pointsEarned ?? 0);
    $availablePointsValue = (float) ($availablePoints ?? 0);
    $hasMember = (bool) ($hasMember ?? $member);
    $paymentValue = (float) ($purchase?->payment ?? 0);
@endphp
<style>
    .points-page {
        display: grid;
        gap: 20px;
    }

    .points-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 14px;
        flex-wrap: wrap;
        background: linear-gradient(135deg, #22c55e, #16a34a);
        color: #ffffff;
        border-radius: 18px;
        padding: 22px;
        box-shadow: 0 12px 30px rgba(22, 163, 74, 0.28);
    }

    .points-header h1 {
        margin: 0;
        font-size: 30px;
        font-weight: 800;
    }

    .points-header p {
        margin: 6px 0 0;
        font-size: 14px;
        color: rgba(255, 255, 255, 0.92);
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

    .points-grid {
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
        border: 1px solid #bbf7d0;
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
        background: #f0fdf4;
        border: 1px solid #bbf7d0;
        border-radius: 12px;
        padding: 12px;
    }

    .info-label {
        font-size: 12px;
        color: #166534;
        margin-bottom: 5px;
    }

    .info-value {
        font-size: 15px;
        font-weight: 700;
        color: #1f2937;
    }

    .items-table {
        width: 100%;
        border-collapse: collapse;
    }

    .items-table thead {
        background: #ecfdf5;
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
        color: #166534;
    }

    .empty-row {
        text-align: center;
        color: #64748b;
    }

    .field-group {
        display: grid;
        gap: 8px;
        margin-bottom: 12px;
    }

    .field-label {
        font-size: 13px;
        font-weight: 700;
        color: #374151;
    }

    .field-input {
        width: 100%;
        border: 2px solid #bbf7d0;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 14px;
        background: #fff;
        transition: all 0.2s ease;
        outline: none;
    }

    .field-input:focus {
        border-color: #22c55e;
        box-shadow: 0 0 0 4px rgba(34, 197, 94, 0.16);
    }

    .field-input[readonly] {
        background: #f8fafc;
        color: #334155;
    }

    .field-hint {
        font-size: 12px;
        color: #64748b;
    }

    .notice {
        background: #ecfdf5;
        border: 1px solid #86efac;
        color: #166534;
        border-radius: 12px;
        padding: 12px;
        font-size: 13px;
        line-height: 1.45;
    }

    .summary-list {
        display: grid;
        gap: 12px;
    }

    .summary-item {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        font-size: 14px;
    }

    .summary-label {
        color: #64748b;
    }

    .summary-value {
        font-weight: 700;
        color: #111827;
    }

    .summary-value-highlight {
        color: #15803d;
        font-size: 16px;
    }

    .cta-card {
        background: linear-gradient(135deg, #dcfce7, #bbf7d0);
        border: 1px solid #86efac;
        border-radius: 16px;
        padding: 20px;
    }

    .cta-card p {
        margin: 0 0 12px;
        font-size: 14px;
        color: #14532d;
    }

    .btn-next {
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
        box-shadow: 0 8px 18px rgba(22, 163, 74, 0.3);
    }

    .btn-next:hover {
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(22, 163, 74, 0.38);
    }

    @media (max-width: 992px) {
        .points-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .points-header h1 {
            font-size: 24px;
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

<div class="points-page">
    <div class="points-header">
        <div>
            <h1>Poin Member</h1>
            <p>Atur poin yang bisa dipakai pada transaksi ini.</p>
        </div>
        <a href="{{ route('officer.purchases.member-info') }}" class="btn-back">Kembali</a>
    </div>

    <div class="points-grid">
        <div class="stack">
            @if($hasMember)
                <div class="card">
                    <div class="card-header">Informasi Member</div>
                    <div class="card-body">
                        <div class="info-grid">
                            <div class="info-item">
                                <div class="info-label">Nama Member</div>
                                <div class="info-value">{{ $member->name ?? '-' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">No HP</div>
                                <div class="info-value">{{ $member->phone ?? '-' }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Poin didapat</div>
                                <div class="info-value">{{ number_format($pointsEarnedValue, 0, ',', '.') }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Poin saat ini</div>
                                <div class="info-value">{{ number_format($availablePointsValue, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <div class="card">
                <div class="card-header">Produk Dibeli</div>
                <div class="card-body" style="padding: 0;">
                    <table class="items-table">
                        <thead>
                            <tr>
                                <th>Produk</th>
                                <th>Qty</th>
                                <th>Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($items as $item)
                                @php
                                    $product = \App\Models\Product::find($item['product_id']);
                                    $qty = (int) $item['quantity'];
                                    $subtotal = $qty * (float) ($product->price ?? 0);
                                @endphp
                                <tr>
                                    <td>{{ $product->name ?? '-' }}</td>
                                    <td>{{ $qty }}</td>
                                    <td>Rp {{ number_format($subtotal, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="empty-row">Tidak ada produk.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="stack">
            @if($hasMember)
                <div class="card">
                    <div class="card-header">Poin yang Bisa Dipakai</div>
                    <div class="card-body">
                        @if($isFirstPurchase)
                            <div class="notice">
                                Pembelian ini adalah pembelian pertama, jadi poin belum dapat ditukar.
                            </div>
                            <input type="hidden" form="confirmPurchaseForm" name="points_used" value="0">
                        @else
                            <div class="field-group">
                                <label class="field-label">Poin tersedia</label>
                                <input type="text" class="field-input" value="{{ number_format($availablePointsValue, 0, ',', '.') }}" readonly>
                            </div>
                            <div class="field-group">
                                <label class="field-label">Poin dipakai</label>
                                <input
                                    type="number"
                                    name="points_used"
                                    id="pointsUsed"
                                    min="0"
                                    max="{{ $availablePointsValue }}"
                                    step="1"
                                    value="0"
                                    form="confirmPurchaseForm"
                                    class="field-input"
                                >
                                <p class="field-hint">Maksimal poin yang bisa dipakai: {{ number_format($availablePointsValue, 0, ',', '.') }}</p>
                            </div>
                        @endif
                    </div>
                </div>
            @endif

            @unless($hasMember)
                <input type="hidden" form="confirmPurchaseForm" name="points_used" value="0">
            @endunless

            <div class="card">
                <div class="card-header">Pembayaran Akhir</div>
                <div class="card-body">
                    <div class="summary-list">
                        <div class="summary-item">
                            <span class="summary-label">Total Harga</span>
                            <span class="summary-value">{{ $purchase?->formatPrice() ?? 'Rp 0' }}</span>
                        </div>
                        @if($hasMember)
                            <div class="summary-item">
                                <span class="summary-label">Poin dipakai</span>
                                <span class="summary-value" id="pointsUsedPreview">Rp 0</span>
                            </div>
                        @endif
                        <div class="summary-item">
                            <span class="summary-label">Harga Akhir</span>
                            <span class="summary-value summary-value-highlight" id="finalPricePreview">{{ $purchase?->formatPrice() ?? 'Rp 0' }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Pembayaran</span>
                            <span class="summary-value" id="paymentPreview">Rp {{ number_format($paymentValue, 0, ',', '.') }}</span>
                        </div>
                        <div class="summary-item">
                            <span class="summary-label">Kembalian</span>
                            <span class="summary-value" id="changePreview">Rp {{ number_format(max($paymentValue - (float) ($purchase?->total_price ?? 0), 0), 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cta-card">
                <p>Klik tombol di bawah untuk menyelesaikan transaksi.</p>
                <form id="confirmPurchaseForm" method="POST" action="{{ route('officer.purchases.confirm', $purchase) }}">
                    @csrf
                    <input type="hidden" name="payment" value="{{ $purchase?->payment ?? 0 }}">
                    <button type="submit" class="btn-next">Selanjutnya</button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
(function () {
    const pointsUsedInput = document.getElementById('pointsUsed');
    const pointsUsedPreview = document.getElementById('pointsUsedPreview');
    const finalPricePreview = document.getElementById('finalPricePreview');
    const paymentPreview = document.getElementById('paymentPreview');
    const changePreview = document.getElementById('changePreview');
    const totalPrice = Number({{ (float) ($purchase?->total_price ?? 0) }});
    const paymentAmount = Number({{ (float) ($purchase?->payment ?? 0) }});
    const isFirstPurchase = {{ $isFirstPurchase ? 'true' : 'false' }};

    function formatCurrency(value) {
        return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
    }

    function updatePreview() {
        const pointsUsed = isFirstPurchase ? 0 : Number(pointsUsedInput.value || 0);
        const finalPrice = totalPrice - pointsUsed;

        if (pointsUsedPreview) {
            pointsUsedPreview.textContent = formatCurrency(pointsUsed);
        }

        if (finalPricePreview) {
            finalPricePreview.textContent = formatCurrency(finalPrice);
        }

        if (paymentPreview) {
            paymentPreview.textContent = formatCurrency(paymentAmount);
        }

        if (changePreview) {
            const changeAmount = Math.max(paymentAmount - finalPrice, 0);
            changePreview.textContent = formatCurrency(changeAmount);
        }
    }

    if (pointsUsedInput) {
        pointsUsedInput.addEventListener('input', updatePreview);
        pointsUsedInput.addEventListener('change', updatePreview);
    }

    updatePreview();
})();
</script>
@endsection