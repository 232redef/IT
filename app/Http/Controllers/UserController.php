<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
	public function show()
	{
		$users = DB::table('users')
		->select('*', 'email as user_email')
		->whereNotIn('id',[1,2,3,5])
		->get();
		
		return view('user.show', ['users' => $users]);
	}
}
