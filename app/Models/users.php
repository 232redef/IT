<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    public function profiles()
    {
        return $this->hasOne('App\Models\profiles');
    }
}
