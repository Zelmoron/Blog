<?php

namespace App\Models;

use App\Events\PostPublished;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Post extends Model
{
    protected $fillable = [
        'title',
        'content',
        'status',
        'publish_at',
        'published_at',
    ];

    protected $casts = [
        'publish_at' => 'datetime',
        'published_at' => 'datetime',
    ];

    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    public function approvedComments(): HasMany
    {
        return $this->hasMany(Comment::class)->where('status', 'approved');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    public function scopeScheduled($query)
    {
        return $query->where('status', 'scheduled');
    }

    public function publish(): void
    {
        $this->update([
            'status' => 'published',
            'published_at' => now(),
        ]);

        event(new PostPublished($this));
    }

    public function unpublish(): void
    {
        $this->update([
            'status' => 'unpublished',
        ]);
    }
}
