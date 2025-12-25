<?php

namespace App\Console\Commands;

use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish-scheduled';

    protected $description = 'Публикация запланированных постов';

    public function handle(): int
    {
        $posts = Post::scheduled()
            ->where('publish_at', '<=', now())
            ->get();

        if ($posts->isEmpty()) {
            $this->info('Нет постов для публикации');
            return Command::SUCCESS;
        }

        foreach ($posts as $post) {
            $post->publish();
            $this->info("Опубликован: {$post->title}");
        }

        $this->info("Всего опубликовано: {$posts->count()}");

        return Command::SUCCESS;
    }
}
