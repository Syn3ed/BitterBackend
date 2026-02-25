<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// @property index post_id
// @property string hashtag


class Hashtag extends Model
{
    public $timestamps = false;
    protected $fillable = ['post_id', 'hashtag'];
}
