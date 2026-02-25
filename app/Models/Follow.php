<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;


// @property index follower_id
// @property string following_id


class Follow extends Model
{
    protected $fillable = [
        'follower_id',
        'following_id',
    ];
    public $timestamps = false;
}
