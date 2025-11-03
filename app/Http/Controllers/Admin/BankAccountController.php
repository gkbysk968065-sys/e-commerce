<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BankAccountController extends Controller
{
    public function index(Request $request)
    {
        $query = BankAccount::with('user');
        
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('account_number', 'like', "%{$search}%")
                  ->orWhere('bank_name', 'like', "%{$search}%")
                  ->orWhere('ifsc_code', 'like', "%{$search}%");
            });
        }
        
        $bankAccounts = $query->orderBy('created_at', 'desc')->paginate(10);
        return view('admin.bank-account.index', compact('bankAccounts'));
    }

    public function create()
    {
        $users = User::whereHas('role', function($q) {
            $q->whereIn('name', ['show-owner', 'delivery']);
        })->get();
        return view('admin.bank-account.create', compact('users'));
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'is_default' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        BankAccount::create($request->all());

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Bank account created successfully!');
    }

    public function show(BankAccount $bankAccount)
    {
        $bankAccount->load('user', 'withdrawals');
        return view('admin.bank-account.show', compact('bankAccount'));
    }

    public function edit(BankAccount $bankAccount)
    {
        $users = User::whereHas('role', function($q) {
            $q->whereIn('name', ['show-owner', 'delivery']);
        })->get();
        return view('admin.bank-account.edit', compact('bankAccount', 'users'));
    }

    public function update(Request $request, BankAccount $bankAccount)
    {
        $validator = Validator::make($request->all(), [
            'user_id' => 'required|exists:users,id',
            'account_holder_name' => 'required|string|max:255',
            'bank_name' => 'required|string|max:255',
            'account_number' => 'required|string|max:255',
            'ifsc_code' => 'required|string|max:20',
            'branch_name' => 'nullable|string|max:255',
            'is_default' => 'nullable|boolean',
            'status' => 'required|in:active,inactive',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $bankAccount->update($request->all());

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Bank account updated successfully!');
    }

    public function destroy(BankAccount $bankAccount)
    {
        if ($bankAccount->withdrawals()->count() > 0) {
            return redirect()->route('admin.bank-accounts.index')
                ->with('error', 'Cannot delete bank account. It has associated withdrawals.');
        }

        $bankAccount->delete();

        return redirect()->route('admin.bank-accounts.index')
            ->with('success', 'Bank account deleted successfully!');
    }
}
