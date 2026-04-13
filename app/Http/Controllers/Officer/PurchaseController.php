<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use App\Models\Member;
use App\Models\Product;
use App\Models\PurchaseDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PurchasesExport;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    private $pointValue = 10; // 🔥 1 point = Rp 10

    public function index(Request $request)
    {
        $perPage = (int) $request->query('per_page', 10);
        $allowedPerPage = [10, 25, 50, 100];

        if (!in_array($perPage, $allowedPerPage, true)) {
            $perPage = 10;
        }

        $purchases = Purchase::where('user_id', auth()->id())
            ->with('member', 'details.product', 'user')
            ->orderBy('purchase_date', 'desc')
            ->paginate($perPage)
            ->withQueryString();

        return view('officer.purchases.index', compact('purchases', 'perPage'));
    }

    public function create()
    {
        $products = Product::where('stock', '>', 0)->get();
        return view('officer.purchases.create', compact('products'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:0',
            'is_member' => 'required|boolean',
            'member_phone' => 'nullable|string',
            'total_price' => 'required|numeric|min:0',
            'payment' => 'required|numeric|min:0',
        ]);

        $isMember = filter_var($validated['is_member'], FILTER_VALIDATE_BOOLEAN);

        if ($isMember) {
            if (empty($validated['member_phone'])) {
                return back()->withErrors(['member_phone' => 'Nomor HP member harus diisi'])->withInput();
            }

            if (!Member::where('phone', $validated['member_phone'])->exists()) {
                return back()->withErrors(['member_phone' => 'Nomor HP tidak ditemukan'])->withInput();
            }
        }

        $itemsWithQty = array_filter($validated['items'], fn($i) => $i['quantity'] > 0);

        if (empty($itemsWithQty)) {
            return back()->withErrors(['items' => 'Minimal 1 produk'])->withInput();
        }

        $totalPrice = 0;

        foreach ($itemsWithQty as $item) {
            $product = Product::find($item['product_id']);

            if (!$product || $item['quantity'] > $product->stock) {
                return back()->withErrors(['items' => 'Produk tidak valid / stok kurang'])->withInput();
            }

            $totalPrice += $product->price * $item['quantity'];
        }

        if ($validated['payment'] < $totalPrice) {
            return back()->withErrors(['payment' => 'Pembayaran kurang'])->withInput();
        }

        $member = $isMember
            ? Member::where('phone', $validated['member_phone'])->first()
            : null;

        $purchase = Purchase::create([
            'invoice_number' => 'INV-' . Carbon::now()->format('YmdHis'),
            'member_id' => $member?->id,
            'is_member' => $isMember,
            'total_price' => $totalPrice,
            'points_used' => 0,
            'final_price' => $totalPrice,
            'payment' => $validated['payment'],
            'change' => $validated['payment'] - $totalPrice,
            'user_id' => auth()->id(),
            'purchase_date' => now(),
        ]);

        session([
            'purchase_draft' => [
                'purchase_id' => $purchase->id,
                'member_id' => $member?->id,
                'items' => $itemsWithQty,
            ]
        ]);

        return redirect()->route('officer.purchases.member-info');
    }

    public function memberInfo()
    {
        $draft = $this->resolvePurchaseDraft();
        return view('officer.purchases.member-info', compact('draft'));
    }

    public function processPoints()
    {
        $draft = $this->resolvePurchaseDraft();
        $purchase = $draft['purchase'];
        $member = $draft['member'];

        $pointsEarned = $purchase->total_price * 0.01; // ✅ 1%

        $availablePoints = (float) ($member?->points ?? 0);
        $hasMember = $purchase->is_member;
        $isFirstPurchase = $hasMember && (($member?->purchase_count ?? 0) === 0);

        return view('officer.purchases.points', compact(
            'pointsEarned',
            'availablePoints',
            'hasMember',
            'isFirstPurchase',
            'purchase',
            'draft'
        ));
    }

    public function confirm(Request $request)
    {
        $draft = $this->resolvePurchaseDraft();
        $purchase = $draft['purchase'];
        $member = $draft['member'];
        $items = $draft['items'];

        $availablePoints = (float) ($member?->points ?? 0);

        $validated = $request->validate([
            'points_used' => 'nullable|numeric|min:0',
            'payment' => 'required|numeric|min:0',
        ]);

        $pointsEarned = $purchase->total_price * 0.01; // ✅ 1%

        // 🔥 KONVERSI POINT
        $pointsUsed = min((float) ($validated['points_used'] ?? 0), $availablePoints);
        $discountFromPoints = $pointsUsed * $this->pointValue;

        // 🔥 BIAR TIDAK LEBIH DARI TOTAL
        $discountFromPoints = min($discountFromPoints, $purchase->total_price);

        $finalPrice = $purchase->total_price - $discountFromPoints;

        if ($validated['payment'] < $finalPrice) {
            return back()->withErrors(['payment' => 'Pembayaran kurang'])->withInput();
        }

        DB::transaction(function () use ($purchase, $member, $items, $pointsUsed, $pointsEarned, $validated, $finalPrice) {

            $purchase->update([
                'points_used' => $pointsUsed,
                'final_price' => $finalPrice,
                'payment' => $validated['payment'],
                'change' => $validated['payment'] - $finalPrice,
            ]);

            foreach ($items as $item) {
                $product = Product::find($item['product_id']);

                PurchaseDetail::create([
                    'purchase_id' => $purchase->id,
                    'product_id' => $item['product_id'],
                    'quantity' => $item['quantity'],
                    'price' => $product->price,
                    'subtotal' => $product->price * $item['quantity'],
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            if ($member) {
                $member->increment('purchase_count');
                $member->increment('points', $pointsEarned);

                if ($pointsUsed > 0) {
                    $member->decrement('points', $pointsUsed);
                }
            }
        });

        session()->forget('purchase_draft');

        return redirect()->route('officer.purchases.show', $purchase)
            ->with('success', 'Pembelian berhasil (Point 1%)');
    }

    private function resolvePurchaseDraft(): ?array
    {
        $draft = session('purchase_draft');

        if (!$draft) return null;

        return [
            'purchase' => Purchase::find($draft['purchase_id']),
            'member' => Member::find($draft['member_id']),
            'items' => $draft['items'],
        ];
    }

    public function show(Purchase $purchase)
    {
        abort_unless($purchase->user_id === auth()->id(), 403);
        $purchase->load('member', 'details.product');
        return view('officer.purchases.show', compact('purchase'));
    }

    public function export()
    {
        return Excel::download(new PurchasesExport(auth()->id()), 'rekap.xlsx');
    }
}