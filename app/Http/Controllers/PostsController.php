<?php

namespace App\Http\Controllers;

use App\Http\Requests\PostRequest;
use App\Models\Post;
use Illuminate\Http\Request;

class PostsController extends Controller
{
    public function index(){
        
        $posts = Post::all();
        return view('posts.index')->with('posts', $posts);
    }

    public function post($id){
        
        $post = Post::findOrFail( $id );
        return view('posts.post')->with('post', $post);
    }

    public function delete($id){
        $post = Post::findOrFail( $id );
        $post->delete();
        return redirect('posts');
    }

    public function viewCreate(){
        return view('posts.create');
    }
    
    public function create(PostRequest $request){
        $post = Post::create( $request->validated() );
        return redirect('posts');
    }

    public function edit($id)
    {
        $post = Post::findOrFail( $id );
        return view('posts.edit')->with('post', $post);
    }

    public function editPost(PostRequest $request, $id)
    {
        $post = Post::findOrFail( $request->id );
        $post->update( $request->validated() );
        return redirect()->route('post', $post->id);
    }
}
