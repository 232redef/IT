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

    
	public function GuestBookForm1(Request $request)
	{
		$Book = new GuestBookModel();
		$Book->name = $request->name;
		$Book->message  = $request->message;
		$Book->save();
	
		return redirect('/guestbook')
            ->with('success', 'Сообщение сохранено!');			
	}
    
    public function GuestBookForm()
	{
		return view('GuestBook.GuestBookForm');
	}


    public function GuestBookModerate(){
        $Book = GuestBookModel::orderBy('created_at', 'desc')->get();
        return view('GuestBook.GuestBookModerate', ['Book' => $Book]);
    }

    public function GuestBookModerateDel($id){
        $Book = GuestBookModel::find($id);
		$Book->delete();
        return redirect('/guestbook/moderate')
            ->with('success', 'Сообщение удалено!');
    }

    public function GuestBookModerateEdit($id){
        $Book = GuestBookModel::find($id);
        return view('GuestBook.GuestBookEdit', ['Book'=>$Book]);
    }

    public function GuestBookModerateEdit1(Request $request, $id){
        $Book = GuestBookModel::find($id);
		$Book->name = $request->name;
		$Book->message  = $request->message;
		$Book->save();
        return redirect('/guestbook/moderate')
            ->with('success', 'Сообщение отредактировано!');
    }
    
}