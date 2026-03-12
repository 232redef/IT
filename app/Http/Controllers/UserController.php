<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
	public function show()
	{
		$users = DB::table('users')
		->leftJoin('cities','cities.id','=','users.id')
		->select('cities.name', '')
		->get();
		
		dump($users);
		
		//return view('user.show', ['users' => $users]);
	}
}
