<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
	{
		public function show()
		{
            $users = DB::table('users')->select('name','email as user_email')->where('id','=','3')->get();
			return view('user.show', ['users' => $users,'user3' => $user3]);
		}
	}
