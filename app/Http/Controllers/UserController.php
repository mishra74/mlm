<?php

namespace App\Http\Controllers;

use App\Models\account;
use App\Models\kyc_status;
use App\Models\monthly_bonuse;
use App\Models\purchase;
use App\Models\refferal_bonuse;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\user_profile;
use App\Models\wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function dashboard(){
        $data=Auth::user();
        $package=purchase::where('user_id',$data->user_id)->get();
        $totalinvest=purchase::where('user_id',$data->user_id)->sum('cost');
        $totalBalance = Account::where('user_id', $data->user_id)->sum('balance');
        $monthlyamount = Account::where('user_id', $data->user_id)->sum('monthly_payment');
        $refferal_bonus = refferal_bonuse::where('user_id', $data->user_id)->sum('Amount');
        $refferal_user=User::where('responser_id',$data->user_id)->get();
$monthlybonus=monthly_bonuse::where('user_id',$data->user_id)->sum('Amount');
$userwallet=wallet::where('user_id',$data->id)->first();
$kyc=kyc_status::where('user_id',$data->user_id)->first();
        return view('user.index',compact(['data','package','totalBalance','monthlyamount','totalinvest','refferal_bonus','refferal_user','monthlybonus','userwallet','kyc']));
    }
   public function profile(Request $request){
    $data=Auth::user();
    $user=user_profile::where('user_id',$data->user_id)->first();
    return view('user.Profile',compact(['user','data']));
   }

   public function profilestore(Request $request){
    $data=Auth::user();
    $user=user_profile::where('user_id',$data->user_id)->first();
    if($user){
        $user->name=$request->name;
        $user->phone_no=$request->phone_no;
        $user->whats_app_no=$request->whats_app_no;
        $user->user_id=$request->user_id;
        $user->country=$request->country;
        $user->gender=$request->gender;
        $user->state=$request->state;
        $user->address=$request->address;
        if ($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('uploads/profile', $filename, 'public'); // saved in storage/app/public/uploads/profile
        
            $user->profile_image = $path; // store relative path
            
        }
        
        
        $user->save();
    }
    else{
        $user=new user_profile();
        $user->user_id=$request->user_id;
        $user->name=$request->name;
        $user->phone_no=$request->phone_no;
        $user->whats_app_no=$request->whats_app_no;
        $user->user_id=$request->user_id;
        $user->country=$request->country;
        $user->gender=$request->gender;
        $user->state=$request->state;
        $user->address=$request->address;
        if($request->hasFile('profile')) {
            $file = $request->file('profile');
            $filename = time().'_'.$file->getClientOriginalName();
            $path = $file->storeAs('uploads/profile', $filename, 'public');
    
            $user->profile_image=$path;
        }
        $user->save();
    }
    return redirect()->back()->with(['message'=>"Profile Successfully Updated"]);
   }

   public function kycupdate(Request $request){
    $mainuser=Auth::user();
    $user=kyc_status::where('user_id',$mainuser->user_id)->first();
    return view('user.kyc',compact('mainuser','user'));
   }
public function kycstore(Request $request)
{
    $user=Auth::user();
    $kyc=kyc_status::where('user_id',$user->user_id)->first();
    if($kyc){
        
        $kyc->account_number=$request->account_number;
        $kyc->account_ifsc=$request->account_ifsc;
        $kyc->account_Name=$request->account_Name;
        $kyc->bank_name=$request->account_Name;
        $kyc->save();
    }
    else{
        $kyc=new kyc_status();
        $kyc->user_id=$user->user_id;
        $kyc->account_number=$request->account_number;
        $kyc->account_ifsc=$request->account_ifsc;
        $kyc->account_Name=$request->account_Name;
        $kyc->bank_name=$request->account_Name;
        $kyc->save();
    }
    return redirect()->back()->with(['message'=>"Kyc Update Successfully"]);
}
}
