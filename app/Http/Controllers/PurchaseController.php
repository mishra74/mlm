<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\packages;
use App\Models\purchase;
use Illuminate\Support\Facades\Auth;

class PurchaseController extends Controller
{
    public function packagerequest(Request $request){
$user=Auth::user();

        $purchasedPackageIds = Purchase::where('user_id', $user->user_id)->latest()
    ->take(5)
    ->pluck('package_id')
    ->toArray();



        $package = packages::with('purchase')->get();
return view('user.PurchaseRequest',compact('package','user','purchasedPackageIds'));
    }
   
    public function packageselect(Request $request) {
        $user = Auth::user(); // use meaningful variable name
        $package = packages::find($request->id);
    
        if (!$package) {
            return response()->json(['status' => 'error', 'message' => 'Package not found'], 404);
        }
        $purchase = new purchase();
        $purchase->user_id = $user->user_id;
        $purchase->package_id = $request->id;
        $purchase->date = date('Y-m-d');
        $purchase->validity = $package->validity;
        $purchase->cost = $package->cost;
        $purchase->save();
    
        return response()->json([
            'status' => 'success',
            'message' => 'Package selected successfully',
            'data' => $package
        ]);
    }

    function purchagehistory(Request $request){
        $user=Auth::user();
        $package = purchase::with('packages')->where('user_id', $user->user_id)->paginate(10); // 10 items per page
        return view('user.PurchageHistory',compact('package'));
    }



}
