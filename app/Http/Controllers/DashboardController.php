<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Product;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(): View
    {
        // Admin Dashboard
        if (auth()->user()->isAdmin()) {
            $totalProducts = Product::count();
            $totalUsers = User::count();
            $totalPurchases = Purchase::count();
            $totalRevenue = Purchase::sum('final_price') ?? 0;

            $purchasesThisMonth = Purchase::whereMonth('purchase_date', Carbon::now()->month)
                ->whereYear('purchase_date', Carbon::now()->year)
                ->sum('final_price') ?? 0;

            return view('dashboard', compact(
                'totalProducts',
                'totalUsers',
                'totalPurchases',
                'totalRevenue',
                'purchasesThisMonth'
            ));
        }

        // Officer Dashboard
        if (auth()->user()->isOfficer()) {
            $totalPurchases = Purchase::where('user_id', auth()->id())->count();
            $totalRevenue = Purchase::where('user_id', auth()->id())->sum('final_price') ?? 0;

            return view('dashboard', compact(
                'totalPurchases',
                'totalRevenue'
            ));
        }

        return view('dashboard');
    }
}