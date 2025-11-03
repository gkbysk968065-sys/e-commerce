<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Wallet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class WalletController extends Controller
{
    public function index(Request $request)
    {
        $query = Wallet::with('user');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }
        
        $wallets = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.wallet.index', compact('wallets'));
    }

    public function show(Wallet $wallet)
    {
        $wallet->load('user');
        return view('admin.wallet.show', compact('wallet'));
    }

    public function edit(Wallet $wallet)
    {
        return view('admin.wallet.edit', compact('wallet'));
    }

    public function update(Request $request, Wallet $wallet)
    {
        $validator = Validator::make($request->all(), [
            'total_earnings' => 'required|numeric|min:0',
            'available_balance' => 'required|numeric|min:0',
            'pending_balance' => 'required|numeric|min:0',
            'withdrawn_amount' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $wallet->update($request->all());

        return redirect()->route('admin.wallets.index')
            ->with('success', 'Wallet updated successfully!');
    }
}
