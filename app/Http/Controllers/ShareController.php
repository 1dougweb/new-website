<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostShare;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;

class ShareController extends Controller
{
    /**
     * Track a post share.
     */
    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
            'platform' => ['required', Rule::in(['facebook', 'twitter', 'linkedin', 'whatsapp', 'email', 'copy_link'])],
        ]);

        PostShare::create([
            'post_id' => $validated['post_id'],
            'platform' => $validated['platform'],
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Compartilhamento registrado com sucesso.',
        ]);
    }
}

