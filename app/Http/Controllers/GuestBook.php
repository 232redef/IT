<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\GuestBook as GuestBookModel;



use Illuminate\Http\Request;

class GuestBook extends Controller
{
    public function GuestBookAll(){
        $Book = GuestBookModel::orderBy('created_at', 'desc')->get();
        return view('GuestBook.GuestBookAll', ['Book' => $Book]);
    }

    public function GuestBookForm(Request $request){
        GuestBookModel::create([
            'name' => $request->name,
            'message' => $request->message,
        ]);
        return redirect('/public/guestbook');
    }

    public function GuestBookAllModerate(){

    }
}