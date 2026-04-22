<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\BelongsTo;

class countries extends Model
{
    public function cities(): BelongsTo
    {
        return $this->belongsTo(cities::class);
    }
}
