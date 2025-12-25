Структура приложения
Модели:
Post.php — посты с полями title, content, status (draft/scheduled/published/unpublished), publish_at, published_at
Comment.php — комментарии с модерацией (pending/approved/rejected)
События и слушатели:
PostPublished.php — событие публикации поста
CommentCreated.php — событие создания комментария
LogPostPublished.php — логирование публикации
NotifyAboutNewComment.php — логирование нового комментария
Контроллеры:
PostController.php — публичный просмотр постов
CommentController.php — добавление комментариев
Admin/PostController.php — CRUD постов, публикация/снятие
Admin/CommentController.php — модерация комментариев
Консольная команда:
PublishScheduledPosts.php — автопубликация по расписанию
Запускается каждую минуту через php artisan schedule:work
