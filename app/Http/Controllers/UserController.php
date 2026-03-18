<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
	public function show()
	{
		/*$users = DB::table('users')
		->insert([
			[
				'name' => 'Алексей',
				'age' => '41',
			],
			[
				'name' => 'Петя',
				'age' => '32',
			],
			[
				'name' => 'Александр',
				'age' => '21',
			]
		]);
		$cities = DB::table('cities')
		->insert([
			[
				'City_name' => 'Омск',
			],
			[
				'City_name' => 'Москва',
			],
			[
				'City_name' => 'Владивосток',
			]
		]);
		*/

		$users = DB::table('users')
		->leftJoin('cities','cities.id','=','users.id')
		->get();

		dump($users);
		
		//return view('user.show', ['users' => $users]);
		
	}
}
