<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


// @property index post_id
// @property string mention


class Mention extends Model
{
    public $timestamps = false;

    protected $fillable = ['post_id', 'mention'];
}
