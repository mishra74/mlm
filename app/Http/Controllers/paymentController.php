<?php

namespace App\Http\Controllers;

use App\Models\account;
use App\Models\monthly_payment;
use App\Models\User;
use App\Models\monthly_bonuse;


use Illuminate\Http\Request;

class paymentController extends Controller
{
    public function addmonthlypayment()
{
    try {
        $users = User::whereNotNull('responser_id')->get(); // Only referred users

        foreach ($users as $user) {
            // Calculate the total balance/earning of this user
            $totalEarning = Account::where('user_id', $user->user_id)->sum('monthly_payment');

            if ($totalEarning > 0) {
                $referrerId = $user->responser_id; // The one who referred this user
                $amountToPay = $totalEarning * 0.10; // 10% of balance

                $payment = new monthly_bonuse();
                $payment->user_id = $referrerId; // Referrer receives the amount
                $payment->join_id = $user->id;   // Who generated this payment (the referred user)
                $payment->Amount = $amountToPay;
                $payment->payment_type = 'Refferal Monthly bonus';
                $payment->save();
            }
        }
            $Account = Account::all(); // Only referred users

        foreach ($Account as $amount) {
            // Calculate the total balance/earning of this user

            if ($totalEarning > 0) {
                $referrerId = $amount->responser_id; // The one who referred this user

                $payment = new monthly_payment();
                $payment->user_id = $amount->user_id; // Referrer receives the amount
                $payment->Amount = $amount->monthly_payment;
                $payment->payment_type = ' Monthly payment';
                $payment->save();
            }
        }

        return response()->json(['success' => true, 'message' => 'Monthly referral payments processed.']);
    } catch (\Throwable $err) {
        return response()->json(['success' => false, 'message' => $err->getMessage()]);
    }
}

}
