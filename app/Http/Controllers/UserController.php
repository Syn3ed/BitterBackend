<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    
    
    public function index()
    {
        $users = User::with(['following', 'followers'])->get();

        dd($users->toArray());
    }

    public function following()
    {
        $user = User::find(1);

        $following = $user->following()->get();

        $followers = $user->followers()->get();

        return response()->json([
            'success' => true,
            'following'    => $following,
            'followers'    => $followers,
            'message' => 'rtr',
        ]);
        
    }

   
}
