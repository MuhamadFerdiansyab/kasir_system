@extends('layouts.app')

@section('title', 'Data Pembelian')

@section('content')
<style>
    .purchase-page {
        background: #f5f7fb;
        min-height: 100%;
    }

    .purchase-toolbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 20px;
        flex-wrap: wrap;
    }

    .purchase-title {
        font-size: 28px;
        font-weight: 700;
        color: #1f2937;
        margin: 0;
    }

    .purchase-actions {
        display: flex;
        gap: 12px;
        flex-wrap: wrap;
    }

    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 12px 18px;
        border-radius: 8px;
        font-weight: 600;
        text-decoration: none;
        border: 0;
        cursor: pointer;
        transition: transform 0.15s ease, box-shadow 0.15s ease, background 0.15s ease;
    }

    .btn:hover {
        transform: translateY(-1px);
    }

    .btn-primary {
        background: linear-gradient(135deg, #3b82f6, #2563eb);
        color: #fff;
        box-shadow: 0 8px 18px rgba(59, 130, 246, 0.3);
    }

    .btn-success {
        background: linear-gradient(135deg, #10b981, #059669);
        color: #fff;
        box-shadow: 0 8px 18px rgba(16, 185, 129, 0.3);
    }

    .table-card {
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .table-wrap {
        overflow-x: auto;
    }

    .purchase-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 900px;
    }

    .purchase-table thead th {
        text-align: left;
        font-size: 13px;
        color: #6b7280;
        font-weight: 700;
        padding: 16px 18px;
        border-bottom: 1px solid #e5e7eb;
        background: #f8fafc;
    }

    .purchase-table tbody td {
        padding: 16px 18px;
        border-bottom: 1px solid #e5e7eb;
        color: #64748b;
        font-size: 14px;
    }

    .purchase-table tbody tr:last-child td {
        border-bottom: 0;
    }

    .purchase-table tbody tr:hover {
        background: #fbfdff;
    }

    .name-cell {
        font-weight: 700;
        color: #1f2937;
    }

    .action-link {
        background: #facc15;
        color: #fff;
        border: 0;
        padding: 10px 16px;
        border-radius: 6px;
        cursor: pointer;
        font-weight: 600;
    }

    .modal-backdrop {
        position: fixed;
        inset: 0;
        background: rgba(15, 23, 42, 0.58);
        z-index: 50;
        padding: 32px 16px;
        overflow-y: auto;
    }

    .modal-card {
        max-width: 960px;
        margin: 0 auto;
        background: #fff;
        border-radius: 18px;
        box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
        padding: 28px;
        position: relative;
    }

    .modal-close {
        position: absolute;
        top: 14px;
        right: 14px;
        width: 40px;
        height: 40px;
        border: 0;
        border-radius: 50%;
        background: #f1f5f9;
        color: #334155;
        cursor: pointer;
        font-size: 22px;
        line-height: 1;
    }

    .modal-header h2 {
        margin: 0;
        font-size: 24px;
        color: #111827;
    }

    .modal-header p {
        margin: 6px 0 0;
        color: #6b7280;
        font-size: 14px;
    }

    .purchase-summary-grid {
        display: grid;
        grid-template-columns: repeat(2, minmax(0, 1fr));
        gap: 14px;
        margin-bottom: 20px;
    }

    .summary-box {
        background: #f8fafc;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px;
    }

    .summary-label {
        display: block;
        color: #94a3b8;
        font-size: 12px;
        margin-bottom: 6px;
    }

    .summary-value {
        font-weight: 700;
        color: #1f2937;
    }

    .detail-table {
        width: 100%;
        border-collapse: collapse;
        min-width: 640px;
    }

    .detail-table th,
    .detail-table td {
        padding: 12px 14px;
        border-bottom: 1px solid #e5e7eb;
        text-align: left;
        font-size: 14px;
    }

    .detail-table th {
        background: #f8fafc;
        color: #64748b;
    }

    .pagination-wrap {
        margin-top: 18px;
    }
</style>

<div class="purchase-page">
    <div class="purchase-toolbar">
        <h1 class="purchase-title">Data Pembelian</h1>
        <div class="purchase-actions">
            <a href="{{ route('admin.purchases.export') }}" class="btn btn-primary">Export Pembelian (.xlsx)</a>
        </div>
    </div>

    <div class="table-card">
        <div class="table-wrap">
            <table class="purchase-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Pelanggan</th>
                        <th>Tanggal Pembelian</th>
                        <th>Total Harga</th>
                        <th>Dibuat Oleh</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($purchases as $index => $purchase)
                    <tr>
                        <td>{{ $purchases->firstItem() + $index }}</td>
                        <td class="name-cell">{{ $purchase->customerName() }}</td>
                        <td>{{ $purchase->purchase_date?->format('d, F Y') }}</td>
                        <td>{{ $purchase->formatPrice($purchase->total_price) }}</td>
                        <td>{{ $purchase->user->name ?? '-' }}</td>
                        <td>
                            <button type="button" class="action-link" onclick="openPurchaseModal('admin-purchase-{{ $purchase->id }}')">Lihat</button>
                        </td>
                    </tr>
                    <template id="admin-purchase-{{ $purchase->id }}">
                        <div class="space-y-4">
                            <div class="purchase-summary-grid">
                                <div class="summary-box">
                                    <span class="summary-label">Nama Pelanggan</span>
                                    <div class="summary-value">{{ $purchase->customerName() }}</div>
                                </div>
                                <div class="summary-box">
                                    <span class="summary-label">Status Member</span>
                                    <div class="summary-value">{{ $purchase->member ? 'Member' : 'Bukan Member' }}</div>
                                </div>
                                @if($purchase->member)
                                    <div class="summary-box">
                                        <span class="summary-label">No. HP Member</span>
                                        <div class="summary-value">{{ $purchase->member->phone }}</div>
                                    </div>
                                @endif
                                <div class="summary-box">
                                    <span class="summary-label">Tanggal</span>
                                    <div class="summary-value">{{ $purchase->formatDate() }}</div>
                                </div>
                                <div class="summary-box">
                                    <span class="summary-label">Total Harga</span>
                                    <div class="summary-value">{{ $purchase->formatPrice($purchase->total_price) }}</div>
                                </div>
                                <div class="summary-box">
                                    <span class="summary-label">Dibuat Oleh</span>
                                    <div class="summary-value">{{ $purchase->user->name ?? '-' }}</div>
                                </div>
                            </div>

                            <div class="table-wrap" style="border:1px solid #e5e7eb;border-radius:12px;overflow:auto;">
                                <table class="detail-table">
                                    <thead>
                                        <tr>
                                            <th>Produk</th>
                                            <th>Qty</th>
                                            <th>Harga</th>
                                            <th>Subtotal</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($purchase->details as $detail)
                                            <tr>
                                                <td>{{ $detail->product->name ?? '-' }}</td>
                                                <td>{{ $detail->quantity }}</td>
                                                <td>{{ $purchase->formatPrice($detail->price) }}</td>
                                                <td>{{ $purchase->formatPrice($detail->subtotal) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </template>
                    @empty
                    <tr>
                        <td colspan="6" style="text-align:center;padding:24px;color:#94a3b8;">Belum ada data pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="pagination-wrap">
        {{ $purchases->links() }}
    </div>

    <div id="purchaseModal" class="modal-backdrop hidden">
        <div class="modal-card">
            <button type="button" class="modal-close" onclick="closePurchaseModal()">&times;</button>
            <div class="modal-header mb-4">
                <h2>Detail Pembelian</h2>
                <p>Ringkasan pembelian pada transaksi yang dipilih.</p>
            </div>
            <div id="purchaseModalContent"></div>
        </div>
    </div>
</div>

<script>
function openPurchaseModal(templateId) {
    const template = document.getElementById(templateId);
    const modal = document.getElementById('purchaseModal');
    const content = document.getElementById('purchaseModalContent');

    if (!template || !modal || !content) {
        return;
    }

    content.innerHTML = template.innerHTML;
    modal.classList.remove('hidden');
}

function closePurchaseModal() {
    const modal = document.getElementById('purchaseModal');
    const content = document.getElementById('purchaseModalContent');

    if (modal) {
        modal.classList.add('hidden');
    }

    if (content) {
        content.innerHTML = '';
    }
}

document.getElementById('purchaseModal')?.addEventListener('click', function (event) {
    if (event.target === this) {
        closePurchaseModal();
    }
});
</script>
@endsection