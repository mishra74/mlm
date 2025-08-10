<?php

namespace App\Http\Controllers;

use App\Models\account;
use App\Models\monthly_bonuse;
use App\Models\monthly_payment;
use App\Models\refferal_bonuse;
use App\Models\Withdrawal;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
 use Carbon\Carbon;

class TransectionController extends Controller
{
  

public function monthlytransection()
{
    $user = Auth::user();

   $userId = auth()->id(); // Or whichever user ID you're using
    $withdrawals = Withdrawal::where('user_id', $userId)
                            ->orderBy('created_at', 'desc')
                            ->paginate(10); // Paginate results




    return view('user.monthlyamountwithdaw', compact('withdrawals'));
}
    public function mbonustransection(){
            $user=Auth::user();

        $monthlyamount=monthly_bonuse::where('user_id',$user->user_id)->get();
return view('user.monthlybonuswithdrow',compact('monthlyamount'));

    } 
    public function refbonustransection(){
        $user=Auth::user();
        $monthlyamount=refferal_bonuse::where('user_id',$user->user_id)->get();
return view('user.monthlyamountwithdaw',compact('monthlyamount'));

    }

}
