<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Posts;

class PostController extends Controller
{
	public function show()
	{
		$posts = Posts::select('*')->get();
		return view('post.show', ['posts' => $posts]);
	}

	public function getAll()
	{
		$posts =Posts::all();
		
		return view('post.show', ['postsTable' => $posts]);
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
}
