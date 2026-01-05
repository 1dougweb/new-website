<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommentRequest;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CommentController extends Controller
{
    /**
     * Store a newly created comment.
     */
    public function store(StoreCommentRequest $request, Post $post)
    {
        // Rate limiting: max 5 comments per minute per IP
        $key = 'comment:' . $request->ip();
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages([
                'content' => 'Muitos comentários. Por favor, aguarde um momento.',
            ]);
        }
        RateLimiter::hit($key, 60);

        $validated = $request->validated();

        // Se usuário está autenticado, usar dados do usuário
        if ($request->user()) {
            $validated['user_id'] = $request->user()->id;
            unset($validated['name'], $validated['email']);
        }

        // Determinar status inicial: aprovado para autenticados, pending para visitantes
        $status = $request->user() ? 'approved' : 'pending';

        // Sanitize HTML content - allow only basic formatting tags
        $content = strip_tags($validated['content'], '<p><br><strong><em><u><a><ul><ol><li><code><pre>');
        $content = trim($content);

        $comment = $post->comments()->create([
            ...$validated,
            'content' => $content,
            'status' => $status,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return back()->with('success', $status === 'approved' 
            ? 'Comentário publicado com sucesso!' 
            : 'Comentário enviado para moderação.');
    }

    /**
     * Update the specified comment.
     */
    public function update(Request $request, Comment $comment)
    {
        $this->authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|string|min:3|max:5000',
        ], [
            'content.required' => 'O conteúdo do comentário é obrigatório.',
            'content.min' => 'O comentário deve ter pelo menos 3 caracteres.',
            'content.max' => 'O comentário não pode exceder 5000 caracteres.',
        ]);

        // Sanitize HTML content
        $content = strip_tags($validated['content'], '<p><br><strong><em><u><a><ul><ol><li><code><pre>');
        $content = trim($content);

        $comment->update(['content' => $content]);

        return back()->with('success', 'Comentário atualizado com sucesso!');
    }

    /**
     * Remove the specified comment.
     */
    public function destroy(Comment $comment)
    {
        $this->authorize('delete', $comment);

        $comment->delete();

        return back()->with('success', 'Comentário excluído com sucesso!');
    }
}

