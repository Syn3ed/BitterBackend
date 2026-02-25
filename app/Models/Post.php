<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// @property index id
// @property index user_id
// @property string content



class Post extends Model
{
    protected $fillable = [
        'user_id',
        'content',

    ];
    protected $appends = ['is_followed_by_viewer'];
    protected $viewer;

    public function setViewer(User $user)
    {
        $this->viewer = $user;
        return $this;
    }

    public function getIsFollowedByViewerAttribute()
    {
        if (! $this->viewer) {
            return false;
        }

        if ($this->user_id === $this->viewer->id) {
            return null;
        }

        return $this->user
            ->followers()
            ->where('follower_id', $this->viewer->id)
            ->exists();
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function mentions()
    {
        return $this->hasMany(mention::class, 'post_id', 'id');
    }

    public function hashtags()
    {
        return $this->hasMany(hashtag::class, 'post_id', 'id');
    }
}
