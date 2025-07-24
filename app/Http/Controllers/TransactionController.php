<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Account;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
     public function transactions()
    {

        $account = Account::where('user_id', Auth::id())->first();
       $transactions = $account->transactions()->latest()->get();
        return view('transactions.index', compact('account', 'transactions'));
    }

    public function showDepositForm()
    {
        return view('transactions.deposit');
    }

    public function deposit(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $account = Auth::user()->account;
        $account->balance += $request->amount;
        $account->save();

        Transaction::create([
            'account_id' => $account->id,
            'type' => 'deposit',
            'amount' => $request->amount,
            'description' => 'Deposit',
        ]);

        return redirect()->route('dashboard')->with('success', 'Deposit successful!');
    }

    public function showWithdrawForm()
    {
        return view('transactions.withdraw');
    }

    public function transfer(Request $request)
    {
        $request->validate([
            'bank_name' => 'required|string|max:255',
            'recipient_account' => 'required|exists:accounts,account_number',
            'amount' => 'required|numeric|min:1',
            'password' => 'required|string',
        ]);

        $user = Auth::user();

        if (!Hash::check($request->password, $user->password)) {
            return back()->with('error', 'Invalid password.');
        }

        $sender = $user->account;

        if (!$sender) {
            return back()->with('error', 'Your account was not found.');
        }

        if ($sender->account_number === $request->recipient_account) {
            return back()->with('error', 'You cannot transfer to your own account.');
        }

        if ($sender->balance < $request->amount) {
            return back()->with('error', 'Insufficient balance.');
        }

        $recipient = Account::where('account_number', $request->recipient_account)->first();

        DB::transaction(function () use ($sender, $recipient, $request) {
            $sender->balance -= $request->amount;
            $sender->save();

            $recipient->balance += $request->amount;
            $recipient->save();

            Transaction::create([
                'account_id' => $sender->id,
                'type' => 'transfer_out',
                'amount' => $request->amount,
                'description' => 'Transfer to ' . $request->bank_name . ' - ' . $recipient->account_number,
            ]);

            Transaction::create([
                'account_id' => $recipient->id,
                'type' => 'transfer_in',
                'amount' => $request->amount,
                'description' => 'Transfer from ' . $sender->account_number . ' (' . $request->bank_name . ')',
            ]);
        });

        return redirect()->route('dashboard')->with('success', 'Transfer successful.');
    }

public function resolveAccount(Request $request)
{
    $request->validate([
        'account' => 'required|string',
        'bank' => 'required|string', // You can also validate bank_name from a list if needed
    ]);

    $account = Account::with('user')->where('account_number', $request->account)->first();

    if (!$account || !$account->user) {
        return response()->json([
            'name' => null,
            'error' => 'Account not found.',
        ], 404);
    }

    return response()->json([
        'name' => $account->user->name,
    ]);
}

}
