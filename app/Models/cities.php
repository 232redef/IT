<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class cities extends Model
{
    protected $table = 'cities';
    public function users()
    {
        return $this->belongsTo('App\users');
    }
}
