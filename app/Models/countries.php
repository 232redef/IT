<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class countries extends Model
{
    protected $table = 'countries';
    public function cities()
    {
        return $this->hasOne(cities::class, 'countries_id', 'id');
    }

}
