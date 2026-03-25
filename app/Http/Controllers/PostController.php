<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Posts;
use Illuminate\Http\Request;


class PostController extends Controller
{
	public function show()
	{
		$posts = Posts::select('*')->get();
		return view('post.show', ['posts' => $posts]);
	}

	public function getAll($id)
	{
		$posts =Posts::findOrFail($id);
		dd($posts);
		
		//return view('post.show', ['postsTable' => $posts]);
		//return view('post.show', ['posts' => $posts]);
	}

	public function getAllHtmlTable()
	{
		$posts =Posts::all();

		return view('post.show', ['postsTable' => $posts]);
	}
	
	public function GetOne($id)
	{
		$posts = Posts::find($id);

		return view('post.showOne', ['post' => $posts]);
	}

	public function FindMass()
	{
		$posts = Posts::find([1,2,3]);

		dd($posts);
	}
	
	public function WhereFirst()
	{
		$posts = Posts::where('id', 1)->first();
		
		dd($posts);
	}

	public function orderBy($order='date', $dir = 'desc')
	{
		$posts=Posts::orderBy($order, $dir)->get();
		
		
		dd($posts);
		
		//return view('post.show', ['posts' => $posts]);
	}

	public function newPost(Request $request)
	{
		
		if ($request->has('submit')) {
			$post= new \App\Models\Posts();
				$post->title = $request->title;
				$post->desc  = $request->desc;
				$post->date  = $request->date;
				$post->text  = $request->text;
				
				$post->save();
			}	
			
		return view('post.newPost');
	}

	public function findID(Request $request, $id)
	{
		$post = Posts::find($id);
		
		
		if ($request->has('submit')) {
			
				$post->title = $request->title;
				$post->desc  = $request->desc;
				$post->date  = $request->date;
				$post->text  = $request->text;
				
				$post->save();
			}	
			
		return view('post.findPost', ['post' => $post]);
	}
	
}
