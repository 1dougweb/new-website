<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Inertia\Inertia;
use Inertia\Response;

class CommentController extends Controller
{
    /**
     * Display a listing of comments.
     */
    public function index(Request $request): Response
    {
        $query = Comment::with(['post', 'user', 'parent']);

        // Status filter
        if ($request->has('status') && $request->input('status')) {
            $query->where('status', $request->input('status'));
        }

        // Post filter
        if ($request->has('post_id') && $request->input('post_id')) {
            $query->where('post_id', $request->input('post_id'));
        }

        // Search filter
        if ($request->has('search') && $request->input('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('content', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $comments = $query->orderBy('created_at', 'desc')->paginate(20);

        $filters = [
            'status' => $request->input('status'),
            'post_id' => $request->input('post_id'),
            'search' => $request->input('search'),
        ];

        $posts = Post::orderBy('title')->get(['id', 'title']);

        return Inertia::render('Admin/Comments/Index', [
            'comments' => $comments,
            'posts' => $posts,
            'filters' => $filters,
        ]);
    }

    /**
     * Approve a comment.
     */
    public function approve(Comment $comment): RedirectResponse
    {
        $comment->update([
            'status' => 'approved',
            'moderator_id' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Comentário aprovado com sucesso.');
    }

    /**
     * Reject a comment.
     */
    public function reject(Comment $comment): RedirectResponse
    {
        $comment->update([
            'status' => 'rejected',
            'moderator_id' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Comentário rejeitado.');
    }

    /**
     * Mark comment as spam.
     */
    public function spam(Comment $comment): RedirectResponse
    {
        $comment->update([
            'status' => 'spam',
            'moderator_id' => auth()->id(),
            'moderated_at' => now(),
        ]);

        return back()->with('success', 'Comentário marcado como spam.');
    }

    /**
     * Update the specified comment.
     */
    public function update(Request $request, Comment $comment): RedirectResponse
    {
        $validated = $request->validate([
            'content' => 'required|string|min:3|max:5000',
            'status' => 'required|in:pending,approved,rejected,spam',
        ]);

        $validated['moderator_id'] = auth()->id();
        $validated['moderated_at'] = now();

        $comment->update($validated);

        return back()->with('success', 'Comentário atualizado com sucesso.');
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment): RedirectResponse
    {
        $comment->delete();

        return back()->with('success', 'Comentário excluído com sucesso.');
    }

    /**
     * Perform bulk actions on comments.
     */
    public function bulkAction(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,spam,delete',
            'comment_ids' => 'required|array',
            'comment_ids.*' => 'exists:comments,id',
        ]);

        $comments = Comment::whereIn('id', $validated['comment_ids']);

        switch ($validated['action']) {
            case 'approve':
                $comments->update([
                    'status' => 'approved',
                    'moderator_id' => auth()->id(),
                    'moderated_at' => now(),
                ]);
                $message = 'Comentários aprovados com sucesso.';
                break;

            case 'reject':
                $comments->update([
                    'status' => 'rejected',
                    'moderator_id' => auth()->id(),
                    'moderated_at' => now(),
                ]);
                $message = 'Comentários rejeitados com sucesso.';
                break;

            case 'spam':
                $comments->update([
                    'status' => 'spam',
                    'moderator_id' => auth()->id(),
                    'moderated_at' => now(),
                ]);
                $message = 'Comentários marcados como spam.';
                break;

            case 'delete':
                $comments->delete();
                $message = 'Comentários excluídos com sucesso.';
                break;
        }

        return back()->with('success', $message);
    }
}

