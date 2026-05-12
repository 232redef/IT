<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class cities extends Model
{
    protected $table = 'cities';
    public function countries(){
        return $this->belongsTo(countries::class, 'countries_id');
    }
    public function users(){
        return $this->hasOne(users::class, 'cities_id');
    }
    
}
