<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class users extends Model
{
    protected $table = 'users';
    public function profiles()
    {
        return $this->hasOne(profiles::class, 'users_id', 'id');
    }
    public function City()
    {
        return $this->belongsTo(cities::class, 'cities_id');
    }
}
