<?php
namespace App\Http\Controllers;

use App\Models\Follow;
use Illuminate\Http\Request;

class FollowController extends Controller
{
    
    public function index()
    {
        $follows = Follow::with('user')->get()->toArray();

        dd($follows);
    }

    public function like(Request $request)
    {
        $data = [
            'follower_id'  => $request->follower_id,
            'following_id' => $request->following_id,
        ];

        $status  = $request->boolean('status');

        if ($status) {
            Follow::create($data);
            $message = 'Подписка оформлена';
        } else {
            Follow::where($data)->delete();
            $message = 'Подписка отменена';
        }

        return response()->json([
            'success' => true,
            'message' => $message,
        ]);

    }

    
}
