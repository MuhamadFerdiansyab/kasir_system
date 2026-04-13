<?php

namespace App\Http\Controllers\Officer;

use App\Http\Controllers\Controller;
use App\Models\Member;
use Illuminate\Http\Request;

class MemberController extends Controller
{
    public function create(Request $request)
    {
        $fromPurchase = $request->boolean('from_purchase');

        return view('officer.members.create', compact('fromPurchase'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20|unique:members,phone',
            'from_purchase' => 'nullable|boolean',
        ]);

        $member = Member::create([
            'name' => $validated['name'],
            'phone' => $validated['phone'],
            'points' => 0,
            'purchase_count' => 0,
        ]);

        if (!empty($validated['from_purchase'])) {
            return redirect()->route('officer.purchases.create', [
                'is_member' => 1,
                'member_phone' => $member->phone,
            ])->with('success', 'Member berhasil dibuat dan siap digunakan untuk transaksi.');
        }

        return redirect()->route('officer.members.create')
            ->with('success', 'Member berhasil dibuat.');
    }
}
