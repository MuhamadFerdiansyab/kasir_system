<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Purchase;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\PurchasesExport;

class PurchaseController extends Controller
{
    public function index()
    {
        $purchases = Purchase::with('member', 'user', 'details.product')
            ->orderBy('purchase_date', 'desc')
            ->paginate(10);

        return view('admin.purchases.index', compact('purchases'));
    }

    public function show(Purchase $purchase)
    {
        $purchase->load('member', 'details.product');
        return view('admin.purchases.show', compact('purchase'));
    }

    public function export()
    {
        return Excel::download(new PurchasesExport(), 'rekap-pembelian.xlsx');
    }
}