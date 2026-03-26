<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Posts extends Model
{
  use SoftDeletes;
  protected $table = 'posts';

  protected $fillable = ['title', 'desc', 'text', 'date'];
  protected $dates = ['deleted_at'];

  public $timestamps = false;
}
