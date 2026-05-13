<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class countries extends Model
{
    protected $table = 'countries';
    
    public function cities()
    {
        return $this->hasMany(cities::class, 'countries_id', 'id');
    }
}