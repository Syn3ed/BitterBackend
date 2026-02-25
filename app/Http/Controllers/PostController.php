<?php
namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {

        $viewer = User::find(1);

        $posts = Post::query()
            ->with('user')
            ->latest()
            ->get()
            ->each->setViewer($viewer)->toArray();

        return $posts;
    }

    public function subPost()
    {
        $viewer       = User::find(1);
        $followingIds = $viewer->following()->pluck('following_id');
        $posts        = Post::query()
            ->whereIn('user_id', $followingIds)
            ->with('user')
            ->latest()
            ->get()
            ->each(fn($post) => $post->setViewer($viewer))
            ->toArray();
        return $posts;
    }

    public function create(Request $request)
    {

        $post = Post::create([
            'user_id' => $request->user_id,
            'content' => $request->content,
        ]);

        if ($mentions = $request->input('mention', [])) {
            $post->mentions()->createMany(
                array_map(fn($m) => ['mention' => $m], $mentions)
            );
        }

        if ($hashtags = $request->input('hashtag', [])) {
            $post->hashtags()->createMany(
                array_map(fn($h) => ['hashtag' => $h], $hashtags)
            );
        }

        $post->load('user');

        return response()->json([
            'success' => true,
            'post'    => $post,
            'message' => 'Пост успешно создан',
        ]);
    }

    public function byHashtag(Request $request)
    {
        $viewer  = User::find(1);
        $hashtag = '#' . $request->input('mention');

        $posts = Post::whereHas('hashtags', function ($q) use ($hashtag) {
            $q->where('hashtag', $hashtag);
        })
            ->with('user')
            ->latest()
            ->get()->each->setViewer($viewer)->toArray();

        return response()->json(['posts' => $posts]);
    }

    public function byMention(Request $request)
    {
        $viewer   = User::find(1);
        $mention  = '@' . $request->input('mention');
        $username = $request->input('mention');

        $posts = Post::whereHas('mentions', function ($q) use ($mention) {
            $q->where('mention', $mention);
        })
            ->with('user')
            ->latest()
            ->get()->each->setViewer($viewer)->toArray();

        $post_user = Post::query()
            ->whereRelation('user', 'username', $username)
            ->with('user')
            ->latest()
            ->get()->each->setViewer($viewer)->toArray();

        $allPosts = array_merge(
            $posts,
            $post_user
        );
        return response()->json(['posts' => $allPosts]);
    }

}
