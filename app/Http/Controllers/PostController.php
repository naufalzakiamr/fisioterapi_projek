<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\TrxPost;

class PostController extends Controller
{
    public function index()
    {
        $posts = TrxPost::with('post_category')->paginate(10);
        return view('posts.index', compact('posts'));
    }

    public function show($id)
    {
        $post = TrxPost::with('post_category')->findOrFail($id);
        return view('posts.show', compact('post'));
    }
}
