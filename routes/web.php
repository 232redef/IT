<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Task5;
use App\Http\Controllers\Collections;
use App\Http\Controllers\PostController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\GuestBook;



Route::get('/task5', [Task5::class, 'show1']);

Route::get('/task6', [Collections::class, 'collection']);

Route::get('/UserController', [UserController::class, 'show']);

Route::get('/PostController', [PostController::class, 'show']);

Route::get('/PostController/{id}',[PostController::class,'getAll']);

Route::get('/PostController/all/html',[PostController::class,'getAllHtmlTable']);
Route::post('/PostController/all/html',[PostController::class,'getAllHtmlTable']);

Route::get('/PostController/find/mass',[PostController::class,'FindMass']);

Route::get('/PostController/find/{id}',[PostController::class,'GetOne']);

Route::get('/PostController/where/first',[PostController::class,'WhereFirst']);

Route::get('/PostController/all/OrderBy/{order?}/{dir?}',[PostController::class,'orderBy']);

Route::get('/PostController/post/new',[PostController::class,'newPost']);
Route::post('/PostController/post/new',[PostController::class,'newPost1']);

Route::get('/PostController/post/find/{id}',[PostController::class,'findID']);
Route::post('/PostController/post/find/{id}',[PostController::class,'findID1']);

Route::get('/PostController/post/delete/{id}',[PostController::class,'Delete']);
Route::post('/PostController/post/delete/{id}',[PostController::class,'Delete1']);

Route::get('/PostController/post/end/delete/{id}',[PostController::class,'EndDelete']);
Route::post('/PostController/post/end/delete/{id}',[PostController::class,'EndDelete1']);

Route::get('/PostController/post/softdelete/',[PostController::class,'SoftDelete']);
Route::post('/PostController/post/softdelete/',[PostController::class,'SoftDelete1']);


Route::get('/PostController/post/restore/{id}',[PostController::class,'restore']);
Route::post('/PostController/post/restore/{id}',[PostController::class,'restore1']);

Route::get('/PostController/user/profile/all',[PostController::class,'allprofile']);
Route::get('/PostController/user/profile/{id}',[PostController::class,'profile']);

Route::get('/PostController/city/country', [PostController::class, 'CountriesCity']);

Route::get('/PostController/user/city/{id}', [PostController::class, 'userWithCity']);

Route::get('/PostController/user/city/all', [PostController::class, 'allUsersWithCities']);

Route::get('/PostController/city/country/all', [PostController::class, 'citiesWithCountries']);

Route::get('/PostController/user/city/country/all', [PostController::class, 'usersWithCitiesAndCountries']);

Route::get('/PostController/country/city/all', [PostController::class, 'countriesWithCities']);

Route::get('/PostController/user/country/through', [PostController::class, 'usersWithCountriesHasManyThrough']);

Route::get('/PostController/product/category/all', [PostController::class, 'productsWithCategories']);

Route::get('/PostController/category/product/all', [PostController::class, 'categoriesWithProducts']);

Route::get('/PostController/eager/loading', [PostController::class, 'eagerLoadingExamples']);



Route::get('/guestbook', [GuestBook::class, 'GuestBookAll']);

Route::get('/guestbook/form',[GuestBook::class,'GuestBookForm']);
Route::post('/guestbook/form',[GuestBook::class,'GuestBookForm1']);


Route::get('/guestbook/moderate',[GuestBook::class,'GuestBookModerate']);
Route::get('/guestbook/moderate/edit/{id}',[GuestBook::class,'GuestBookModerateEdit']);
Route::post('/guestbook/moderate/edit/{id}',[GuestBook::class,'GuestBookModerateEdit1']);
Route::get('/guestbook/moderate/delete/{id}',[GuestBook::class,'GuestBookModerateDel']);
