<?php

namespace App\Http\Controllers;

use App\Models\LinkCopy;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class LinkCopyController extends Controller
{
    /**
     * Track a link copy.
     */
    public function track(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'post_id' => 'required|exists:posts,id',
        ]);

        LinkCopy::create([
            'post_id' => $validated['post_id'],
            'user_id' => $request->user()?->id,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Cópia de link registrada com sucesso.',
        ]);
    }
}

