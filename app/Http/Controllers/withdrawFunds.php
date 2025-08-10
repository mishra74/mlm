<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;

class withdrawFunds extends Controller
{
    

public function withdrawFunds(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric|min:1',
    ]);

    $user = auth()->user();
    $wallet = $user->wallet;

    if (!$wallet || $wallet->balance < $request->amount) {
        return response()->json(['message' => 'Insufficient balance.'], 400);
    }

    DB::transaction(function () use ($user, $wallet, $request) {
        // Deduct from wallet
        $wallet->balance -= $request->amount;
        $wallet->save();

        // Record the withdrawal
        Withdrawal::create([
            'user_id' => $user->id,
            'amount' => $request->amount,
            'status' => 'pending', // Change to 'approved' if you're auto-processing
        ]);

        // Optional: log in wallet_transaction
        \App\Models\WalletTransaction::create([
            'wallet_id' => $wallet->id,
            'type' => 'debit',
            'amount' => $request->amount,
            'description' => 'Withdrawal request',
        ]);
    });

    return response()->json(['message' => 'Withdrawal request submitted.']);
}

}
