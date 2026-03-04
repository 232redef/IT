<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class PostController extends Controller
	{
		public function show()
		{
            $posts = DB::table('posts')->select('*', 'slug as post_text')->where('id', '!=', 3)->get();
			return view('post.show', ['posts' => $posts]);
		}
	}
