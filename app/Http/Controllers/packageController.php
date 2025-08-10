<?php

namespace App\Http\Controllers;

use App\Models\packages;
use App\Models\purchase;
use Illuminate\Http\Request;
use App\Models\account;
use App\Models\monthly_payment;
use App\Models\refferal_bonuse;
use App\Models\User;

class packageController extends Controller
{
    public function allPackage()
{
    $package = packages::latest()->paginate(5);
    return view('admin.package.index', compact('package'));
}


    public function allpurchage(){
        $purchages=purchase::with('packages')->latest()->paginate(5);
        return view('admin.purchaseRequest',compact('purchages'));
    }
    public function addPackage(){
        return view('admin.package.add');
    }
    public function editPackage($id){
$package=packages::find($id);
        return view('admin.package.edit',compact('package'));
    }
    public function editPackagestore(Request $request, $id){
         $package=packages::find($id);
        $package->Package_name=$request->Package_name;
        $package->validity=$request->validity;
        $package->cost=$request->cost;
        $package->rate=$request->rate;
        $package->save();
return redirect()->back()->with(['message'=>"Successfully Updated"]);
    }
    
    public function addPackagestore(Request $request){

        $package=new packages();
        $package->Package_name=$request->Package_name;
        $package->block=$request->block;
        $package->validity=$request->validity;
        $package->cost=$request->cost;
        $package->rate=$request->rate;
        $package->save();

        return redirect()->back()->with(['message'=>"Successfully Add"]);
    }
    
public function deletePackage(Request $request, $id){

    $package=packages::find($id);
    $package->delete();
return redirect()->back()->with([$message="Successfully Delete"]);
    }

public function approvepurchage(Request $request){
        
$purchages=purchase::with('packages')->where('id',$request->id)->first();
$responser_id=User::where('user_id',$purchages->user_id)->first()->responser_id;
 
if($purchages->packages->cost>100){
    $cost=$purchages->packages->cost;
    $total_amount=$cost+($cost*($purchages->packages->rate)*($purchages->packages->validity/12))/100;
$user = User::where('user_id', $responser_id)->first();

if ($user) {
    $refferal_bonus = new refferal_bonuse(); // Correct class name casing (Laravel convention: PascalCase)
    $refcost = $purchages->packages->cost;
    // Assuming you want to calculate 1% of the cost:
    $refferal_bonus->user_id = $user->user_id;
    $refferal_bonus->join_id = $purchages->user_id;
    $refferal_bonus->Amount = ($refcost * 5) / 100;

    $refferal_bonus->save();

    

}
 $account=new account();
 $account->user_id=$purchages->user_id;
 $account->balance=$total_amount;
 $account->monthly_payment=$total_amount/$purchages->validity;
 $account->start_date = now()->addMonth()->startOfMonth();
 $account->save();
}
        $data=purchase::find($request->id);
        $data->status=true;
        $data->save();
        return response()->json([
            'status' => 'success',
            'message' => 'approved successfully',
            'data' => $cost,
        ]);
    }
}
