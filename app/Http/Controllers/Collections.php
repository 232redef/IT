<?php
namespace App\Http\Controllers;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Lang;

class Collections extends Controller
{
    public function collection(){
        $collection = collect([1, 2, 3, 4]);
        $collection->count();
        dd($collection);
        
    }
}