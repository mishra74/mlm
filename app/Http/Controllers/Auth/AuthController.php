<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\wallet;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;


class AuthController extends Controller
{
    
    public function showSignupForm(Request $request)
{
    $res = $request->query('res'); // or $request->get('res')
    return view('Auth.signup', compact('res'));
}
public function showSigninForm(Request $request)
{
    $res = $request->query('res'); // or $request->get('res')
    return view('Auth.login', compact('res'));
}
    public function store(Request $request) {
        try {
            
       
        $request->validate([
            'responser_id' => 'required|string|min:6',
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|confirmed|min:6',
        ]);
        $user_id = 'PMS' . random_int(100000000000, 999999999999);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'user_id' => $user_id,
            'number' => $request->number,
            'village' => $request->village,
            'post_office' => $request->post_office,
            'block' => $request->block,
            'ps' => $request->ps,
            'district' => $request->district,
            'state' => $request->state,
            'responser_id' => $request->responser_id,
          
            'password' => Hash::make($request->password),
        ]);
        wallet::create([
            'user_id' => $user_id,
            'balance' => 0,
        ]);
       return response()->json(['success' => 'User created successfully'], 201);
        } catch (\Illuminate\Database\QueryException $e) {
            return response()->json(['error' => 'Database error: ' . $e->getMessage()], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => 'An unexpected error occurred: ' . $e], 500);
        }
    }
    public function loginstore(Request $request) {
        $request->validate([
            
            'loginId' => 'required',
            'password' => 'required',
        ]);
       // Manually log in using Auth::attempt
    if (Auth::attempt(['email' => $request->loginId, 'password' => $request->password])) {
        // Authentication passed...
        $request->session()->regenerate(); // prevent session fixation
        return response()->json(['success' => 'Login successful'], 200);
    }

    // If login fails
    return response()->json(['error' => 'Invalid credentials'], 401); 
    } 
    
    public function logout(Request $request)
    {
        Auth::logout(); // Logs out the user
    
        $request->session()->invalidate(); // Invalidate session
        $request->session()->regenerateToken(); // Prevent CSRF issues
    
        return redirect('/login'); // Redirect to login or homepage
    }

}
