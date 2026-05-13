<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GuestBook extends Model
{
  protected $table = 'GuestBook';
  protected $fillable = ['name', 'message'];
}
