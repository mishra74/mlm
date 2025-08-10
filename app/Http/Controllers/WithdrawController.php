<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
 use App\Models\Withdrawal;

class WithdrawController extends Controller
{
   

public function index()
{
    $withdraws = Withdrawal::with('user')->orderBy('created_at', 'desc')->paginate(10);
    return view('admin.withdraws.index', compact('withdraws'));
}

public function approve($id)
{
    $withdraw = Withdrawal::findOrFail($id);
    $withdraw->status = 'approved';
    $withdraw->save();

    return redirect()->back()->with('success', 'Withdraw approved successfully.');
}

public function reject($id)
{
    $withdraw = Withdrawal::findOrFail($id);
    $withdraw->status = 'rejected';
    $withdraw->save();

    return redirect()->back()->with('error', 'Withdraw rejected.');
}

}
