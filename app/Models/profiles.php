<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class profiles extends Model
{
    public function users()
    {
        return $this->belongsTo('App\users');
    }
}
