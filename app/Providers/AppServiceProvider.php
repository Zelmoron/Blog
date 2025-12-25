<?php

namespace App\Providers;

use App\Events\CommentCreated;
use App\Events\PostPublished;
use App\Listeners\LogPostPublished;
use App\Listeners\NotifyAboutNewComment;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
    }

    public function boot(): void
    {
        Event::listen(PostPublished::class, LogPostPublished::class);
        Event::listen(CommentCreated::class, NotifyAboutNewComment::class);
    }
}
