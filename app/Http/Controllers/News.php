<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;
use App\Models\News as NewsModel;



use Illuminate\Http\Request;

class News extends Controller
{
    public function NewsAll(){
        $News = NewsModel::orderBy('created_at', 'desc')->get();
        return view('News.NewsAll', ['News' => $News]);
    }
}