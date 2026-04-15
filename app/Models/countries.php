<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class countries extends Model
{
    public function cities()
    {
        return $this->belongsTo('App\cities');
    }
}
