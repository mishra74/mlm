<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class MyGenealogyController extends Controller
{
    public function mydirect(Request $request){
        $user_id=Auth::user()->user_id;
$users=User::where('responser_id',$user_id)->get();
return view('user.mydirect',compact('users'));
    }
    
    public function tree(Request $request)
{
    $myid = Auth::user();

    // Recursive function to get children
    $getChildren = function ($userId) use (&$getChildren) {
        $children = \App\Models\User::where('responser_id', $userId)->get();

        foreach ($children as $child) {
            $child->children = $getChildren($child->user_id);
        }

        return $children;
    };

    $tree = $getChildren($myid->user_id);

    return view('user.tree', compact('myid', 'tree'));
}

    public function levelwiseDetail(Request $request){
        $user_id=Auth::user()->user_id;
        $myid=Auth::user();
$users=User::where('responser_id',$user_id)->get();
        return view('user.levelwiseDetail', compact(['users','myid']));
    }
    public function alltransection(Request $request){
        
        return view('AllTransection');
    } 
    public function allmemberlist(Request $request){
        return view('user.allmemberlist');
    }
    public function freshbusinesslist(Request $request){
        return view('user.freshbusinesslist');
    }
    public function RankAchieverslist(Request $request){
        return view('user.rankAchiever');
    }
}

