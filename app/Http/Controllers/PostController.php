<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
{
    public function index() {

        return view('post.index');
    }    
       

 //$posts = DB::table ('posts')
  //->insert(['title' => 'This keeps getting easier', 'body' => 'The more you study the more you understand.']);
 // dd($posts);

 //public function index()
  //  {
    //    $posts = Post::latest()->get();
   //     return view('post.index',);
   // }

    // Show the form for creating a new post
   public function create() {
     return view('post.create');
   }
  

    // Store a new post
   public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'body' => 'required|min:5',
       ]);

       Post::create([
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()->route('posts.index')
                         ->with('success', 'Post created successfully!');
    }

    // Display a single post
    public function show(Post $post)
    {
       return view('post.show');
    }

    // Show the form to edit a post
    public function edit(Post $post)
    {
        return view('post.edit');
   }

    // Update the post
    public function update(Request $request, Post $post)
 {
        $request->validate([
           'title' => 'required|max:255',
           'body' => 'required|min:5',
           ]);

          $post->update([
            'title' => $request->title,
            'body' => $request->body,
        ]);

        return redirect()->route('post.index')
                         ->with('success', 'Post updated successfully!');
    }

    // Delete the post
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('post.index')
                      ->with('success', 'Post deleted successfully!');
    }
}