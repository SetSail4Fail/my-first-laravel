<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\Post;

class PostController extends Controller
{
    public function postIndex(){
        $posts = Post::all();
        return view('posts.index', compact('posts'));
    }

    public function postCreate(){
        return view('posts.create');
    }

    public function postStore(Request $request){
        $validated = $request->validate([
            'title'=>'required|max:100',
            'content'=>'required'
        ]);

        Post::create($validated);

        return redirect('/posts')->with('success', 'post created');
    }
}
