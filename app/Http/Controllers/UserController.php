<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
	public function show()
	{
		$users = DB::table('users')->select('name', 'email as user_email')->where('age', '>', '30')->get();
		$users = DB::table('users')->select('*', 'email as user_email');
		return view('user.show', ['users' => $users]);
	}
}
