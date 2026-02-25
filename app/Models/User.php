<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


// @property index id
// @property string name
// @property string username
// @property string avatar
// @property timestamps

class User extends Model
{
    public function posts() {
    return $this->hasMany(Post::class);
}

public function following() {
    return $this->belongsToMany(User::class, 'follows', 'follower_id', 'following_id');
}

public function followers() {
    return $this->belongsToMany(User::class, 'follows', 'following_id', 'follower_id');
}
}
