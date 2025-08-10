<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\account;
use App\Models\wallet;
use App\Models\User;
use App\Models\WalletTransaction;
use Carbon\Carbon;

class DisburseMonthlyPayments extends Command
{
    protected $signature = 'app:disburse-monthly-payments';
    protected $description = 'Disburse monthly payments to investors and log wallet transactions';

    public function handle()
    {
        $this->info("🔁 Starting Disbursement Command...");

        $today = Carbon::now()->startOfMonth();

        $investments = account::whereDate('start_date', '<=', $today)
            ->where('months_paid', '<', 24)
            ->get();

        $this->info('Found ' . $investments->count() . ' investments.');

        foreach ($investments as $investment) {
            $user = $investment->user;

            if (!$user) {
                $this->warn("⚠️ Skipping investment ID {$investment->id}: no associated user (user_id = {$investment->user_id})");
                continue;
            }

            // Ensure user has wallet
            $wallet = $user->wallet ?: $user->wallet()->create(['balance' => 0]);

            // Add investment payment
            $wallet->balance += $investment->monthly_payment;
            $wallet->save();

            // Log wallet transaction
            WalletTransaction::create([
                'wallet_id' => $wallet->id,
                'type' => 'credit',
                'amount' => $investment->monthly_payment,
                'description' => 'Monthly investment payment',
            ]);

            // Update months paid
            $investment->months_paid += 1;
            $investment->save();

            $this->info("✅ Paid ₹{$investment->monthly_payment} to User ID: {$user->id}");

            // ➕ Add referral bonus to the referrer
            if ($user->responser_id) {
                $referrer = User::where('user_id', $user->responser_id)->first();

                if ($referrer) {
                    $refWallet = $referrer->wallet ?: $referrer->wallet()->create(['balance' => 0]);

                    $bonusAmount = $investment->monthly_payment * 0.10;
                    $refWallet->balance += $bonusAmount;
                    $refWallet->save();

                    WalletTransaction::create([
                        'wallet_id' => $refWallet->id,
                        'type' => 'credit',
                        'amount' => $bonusAmount,
                        'description' => "Referral bonus from referred user ID: {$user->id}",
                    ]);

                    $this->info("🎁 ₹{$bonusAmount} referral bonus credited to Referrer (User ID: {$referrer->id})");
                } else {
                    $this->warn("⚠️ Referrer not found for User ID: {$user->id} (responser_id: {$user->responser_id})");
                }
            }
        }

        return Command::SUCCESS;
    }
}
