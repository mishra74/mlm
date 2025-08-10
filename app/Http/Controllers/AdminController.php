<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\account;
use App\Models\kyc_status;
use App\Models\packages;
use App\Models\purchase;
use App\Models\user_profile;
use App\Models\Withdrawal;

class AdminController extends Controller
{
 public function index(){
    $data=Auth::user();
    $users=User::where('role','user')->get();
    $totalinvest=account::all()->sum('balance');
    $totalPackage=packages::all();
    $withdrawals = Withdrawal::where('status','approved')->sum('amount');
    return view('admin.index',compact('data','users','totalinvest','totalPackage','withdrawals'));
 }
 public function alluser(){

    $users=User::latest()->paginate(5);

    return view('admin.user.index',compact('users'));
 }

public function userDetail($id){
  
  $mainuer=User::find($id);
  $kyc=kyc_status::where('user_id',$mainuer->user_id)->first();
  $user=user_profile::where('user_id',$mainuer->user_id)->first();
    return view('admin.user.Userdetail',compact('user','mainuer','kyc'));
}
public function userdelete($id){
    $user=User::find($id);
    $user_profile=user_profile::where('user_id',$user->user_id)->first();
    if($user_profile){
        $user_profile->delete();
    }
    $user->delete();

    return redirect()->back()->with(['message'=>'User Deleted Successfully']);
}


   public function loginpage(){

return view('admin.Auth.login');
    }
public function loginstore(Request $request){
    $request->validate([
            
        'email' => 'required',
        'password' => 'required',
    ]);
   // Manually log in using Auth::attempt
if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
    // Authentication passed...
    $request->session()->regenerate(); // prevent session fixation
    return redirect()->intended('Admin/login');
}

// If login fails
return back()->withErrors([
    'message' => 'The provided credentials do not match our records.',
]);
}
public function monthlytransection()
{
   
    $withdrawals = Withdrawal::with('user')->orderBy('created_at', 'desc')
                            ->paginate(10); // Paginate results
    return view('admin.monthlyamountwithdaw', compact('withdrawals'));
}
}
