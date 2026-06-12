<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use PHPUnit\Event\Test\MockObjectForIntersectionOfInterfacesCreatedSubscriber;

class PostController extends Controller
{
    //
    public function index(Request $request) {
        $query = Post::with('tags')->withCount('comments');

        if ($request->has('tags')) {
            $tagName = $request->tag;
            $query->whereHas('tags', function ($q) use ($tagName) {
                $q->where('name', $tagName);
            });
        }
        $posts = $query->latest()->get();
        return view('posts.index', ['posts' => $posts]);
    }

    public function show($id) {
        $post = Post::with(['comments', 'tags'])->findOrFail($id);
        return view('posts.show', ['post' => $post]);
    }
}
