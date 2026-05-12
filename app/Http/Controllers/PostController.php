<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\Posts;
use App\Models\users;
use App\Models\profiles;
use App\Models\countries;
use App\Models\cities;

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
		return view('post.newPost');
	}

	public function newPost1(Request $request)
	{
		
		if ($request->has('submit')) {
			$post= new \App\Models\Posts();
				$post->title = $request->title;
				$post->desc  = $request->desc;
				$post->date  = $request->date;
				$post->text  = $request->text;
				
				$post->save();
			}
		return $this->getAllHtmlTable();	
		
				
	}


	public function findID(Request $request, $id)
	{
		$post = Posts::find($id);
		return view('post.findPost', ['post' => $post]);
	}

	public function findID1(Request $request, $id)
	{
		$post = Posts::find($id);
		
		if ($request->has('submit')) {
			
				$post->title = $request->title;
				$post->desc  = $request->desc;
				$post->date  = $request->date;
				$post->text  = $request->text;
				
				$post->save();
			}	
		
		return $this->getAllHtmlTable();
	}
	
	public function Delete(Request $request, $id)
	{
		$post = Posts::find($id);
		$post->delete();
		return $this->getAllHtmlTable();
	}

	public function Delete1(Request $request, $id)
	{
		return $this->getAllHtmlTable();
	}

	public function EndDelete(Request $request, $id)
	{
		$post = Posts::onlyTrashed()->find($id);
		$post->forceDelete();
		return $this->SoftDelete();
	}

	public function EndDelete1(Request $request, $id)
	{	
		return $this->SoftDelete();
	}

	public function SoftDelete()
	{
		$post = Posts::onlyTrashed()->get();
		return view('post.softdelete',['post' => $post]);
	} 
	public function SoftDelete1()
	{
		return $this->getAllHtmlTable();
	} 

	public function restore(Request $request, $id)
	{
		$post = Posts::onlyTrashed()->find($id);
		$post->restore();
		return $this->SoftDelete();
	} 
	public function restore1(Request $request, $id)
	{
		return $this->SoftDelete();
	} 

	public function profile($id)
	{
		$profile = users::find($id);
		$users = users::find($id)->profiles;
		return view('post.profile', ['users' => $users, 'profile' => $profile]);

	}
	public function allprofile()
	{
		$users = users::with('profiles')->get();

		return view('post.allprofile', ['users' => $users]);

	}
	public function CountriesCity(){
		$country = countries::with('cities.users')->get();
		
		return view('post.CountryCity', ['country' => $country]);
	}


	public function userWithCity($id)
	{
		$user = users::with('City')->find($id);
		return view('post.userWithCity', ['user' => $user]);
	}

	public function allUsersWithCities()
	{
		$users = users::with('City')->get();
		return view('post.allUsersWithCities', ['users' => $users]);
	}

	public function citiesWithCountries()
	{
		$cities = cities::with('countries')->get();
		return view('post.citiesWithCountries', ['cities' => $cities]);
	}

	public function usersWithCitiesAndCountries()
	{
		$users = users::with('City.countries')->get();
		return view('post.usersWithCitiesAndCountries', ['users' => $users]);
	}

	public function countriesWithCities()
	{
		$countries = countries::with('cities')->get();
		return view('post.countriesWithCities', ['countries' => $countries]);
	}

	public function usersWithCountriesHasManyThrough()
	{
		$users = users::with('country')->get();
		return view('post.usersWithCountries', ['users' => $users]);
	}

	public function productsWithCategories()
	{
		$products = Product::with('categories')->get();
		return view('post.productsWithCategories', ['products' => $products]);
	}

	public function categoriesWithProducts()
	{
		$categories = Category::with('products')->get();
		return view('post.categoriesWithProducts', ['categories' => $categories]);
	}

	public function eagerLoadingExamples()
	{
		$usersWithCities = users::with('City')->get();

		$usersWithCityAndCountry = users::with('City.countries')->get();

		$usersWithProfileAndCity = users::with(['profiles', 'City'])->get();

		$usersWithConditionalCity = users::with(['City' => function($query) {
			$query->whereNotNull('name');
		}])->get();
		
		return view('post.eagerLoading', [
			'usersWithCities' => $usersWithCities,
			'usersWithCityAndCountry' => $usersWithCityAndCountry,
			'usersWithProfileAndCity' => $usersWithProfileAndCity,
			'usersWithConditionalCity' => $usersWithConditionalCity
		]);
	}
}
