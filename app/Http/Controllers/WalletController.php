<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Withdrawal;
use App\Models\Wallet;
use Illuminate\Support\Facades\DB;

class WalletController extends Controller
{
    

public function showWithdrawForm()
{
    $wallet = auth()->user()->wallet;

    if (!$wallet) {
        return redirect()->back()->with('message', 'Wallet not found. Please contact support.');
    }

    return view('wallet.withdraw', compact('wallet'));
}


public function withdrawFunds(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $user = auth()->user();
    $wallet = $user->wallet;

    if (!$wallet || $wallet->balance < $request->amount) {
        return back()->with('error', 'Insufficient balance.');
    }

    DB::transaction(function () use ($user, $wallet, $request) {
        $wallet->balance -= $request->amount;
        $wallet->save();

        Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'status' => 'pending',
        ]);

        \App\Models\WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'debit',
            'amount' => $request->amount,
            'description' => 'Withdrawal request',
        ]);
    });

    return redirect()->route('withdraw.form')->with('success', 'Withdrawal request submitted.');
}

}
