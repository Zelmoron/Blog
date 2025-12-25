<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;

class CommentController extends Controller
{
    public function index()
    {
        $comments = Comment::with('post')
            ->latest()
            ->paginate(20);

        return view('admin.comments.index', compact('comments'));
    }

    public function pending()
    {
        $comments = Comment::with('post')
            ->pending()
            ->latest()
            ->paginate(20);

        return view('admin.comments.pending', compact('comments'));
    }

    public function approve(Comment $comment)
    {
        $comment->approve();

        return redirect()
            ->back()
            ->with('success', 'Комментарий одобрен');
    }

    public function reject(Comment $comment)
    {
        $comment->reject();

        return redirect()
            ->back()
            ->with('success', 'Комментарий отклонен');
    }

    public function destroy(Comment $comment)
    {
        $comment->delete();

        return redirect()
            ->back()
            ->with('success', 'Комментарий удален');
    }
}
