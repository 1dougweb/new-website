<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    public function index(Request $request): Response
    {
        $query = Post::with(['user', 'categories', 'tags']);

        // Search filter
        if ($request->has('search') && $request->input('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        // Status filter
        if ($request->has('status') && $request->input('status')) {
            $query->where('status', $request->input('status'));
        }

        $posts = $query->orderBy('created_at', 'desc')->paginate(20);

        $filters = [
            'search' => $request->input('search'),
            'status' => $request->input('status'),
        ];

        return Inertia::render('Admin/Blog/Index', [
            'posts' => $posts,
            'filters' => $filters,
        ]);
    }

    public function create(): Response
    {
        $categories = Category::ordered()->get();
        $tags = Tag::orderBy('name')->get();

        return Inertia::render('Admin/Blog/Create', [
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function store(Request $request)
    {
        // Log incoming request
        Log::info('=== POST STORE REQUEST ===');
        Log::info('Request All:', $request->all());
        Log::info('Request Files:', array_keys($request->allFiles()));
        Log::info('Request JSON:', $request->json()->all() ?? []);

        $validated = $request->all();

        // Only validate required fields
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        Log::info('Validated Data:', $validated);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            // Ensure uniqueness
            $baseSlug = $validated['slug'];
            $counter = 1;
            while (Post::where('slug', $validated['slug'])->exists()) {
                $validated['slug'] = $baseSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            $validated['featured_image'] = $request->file('featured_image')->store('blog/featured', 'public');
        }

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            $validated['og_image'] = $request->file('og_image')->store('blog/og', 'public');
        }

        // Set published_at if status is published
        if (($validated['status'] ?? 'draft') === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Handle schema_json if it's a string (JSON)
        if (isset($validated['schema_json']) && is_string($validated['schema_json'])) {
            $validated['schema_json'] = json_decode($validated['schema_json'], true);
        }

        // Set user_id
        $validated['user_id'] = $request->user()->id;

        // Extract categories and tags
        $categories = $validated['categories'] ?? [];
        $tags = $validated['tags'] ?? [];
        unset($validated['categories'], $validated['tags']);

        // Create post
        $post = Post::create($validated);

        // Attach categories and tags
        if (!empty($categories)) {
            $post->categories()->attach($categories);
        }
        if (!empty($tags)) {
            $post->tags()->attach($tags);
        }

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post criado com sucesso.');
    }

    public function edit(int $id): Response
    {
        $post = Post::with(['categories', 'tags'])->findOrFail($id);
        $categories = Category::ordered()->get();
        $tags = Tag::orderBy('name')->get();

        return Inertia::render('Admin/Blog/Edit', [
            'post' => $post,
            'categories' => $categories,
            'tags' => $tags,
        ]);
    }

    public function update(Request $request, int $id)
    {
        // Log incoming request
        Log::info('=== POST UPDATE REQUEST ===');
        Log::info('Post ID:', ['id' => $id]);
        Log::info('Request Method:', ['method' => $request->method()]);
        Log::info('Request All:', $request->all());
        Log::info('Request Input:', $request->input());
        Log::info('Request Files:', array_keys($request->allFiles()));
        Log::info('Request Has Title:', ['has_title' => $request->has('title')]);
        Log::info('Request Has Content:', ['has_content' => $request->has('content')]);
        Log::info('Title Value:', ['title' => $request->input('title')]);
        Log::info('Content Value:', ['content' => substr($request->input('content', ''), 0, 100)]);

        $post = Post::findOrFail($id);

        $validated = $request->all();

        // Only validate required fields - get from input() to handle FormData
        $request->validate([
            'title' => 'required|string',
            'content' => 'required|string',
        ]);

        Log::info('Validated Data:', $validated);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = Str::slug($validated['title']);
            // Ensure uniqueness
            $baseSlug = $validated['slug'];
            $counter = 1;
            while (Post::where('slug', $validated['slug'])->where('id', '!=', $id)->exists()) {
                $validated['slug'] = $baseSlug . '-' . $counter;
                $counter++;
            }
        }

        // Handle featured image upload
        if ($request->hasFile('featured_image')) {
            // Delete old image
            if ($post->featured_image) {
                Storage::disk('public')->delete($post->featured_image);
            }
            $validated['featured_image'] = $request->file('featured_image')->store('blog/featured', 'public');
        }

        // Handle OG image upload
        if ($request->hasFile('og_image')) {
            // Delete old image
            if ($post->og_image) {
                Storage::disk('public')->delete($post->og_image);
            }
            $validated['og_image'] = $request->file('og_image')->store('blog/og', 'public');
        }

        // Set published_at if status is published
        if (($validated['status'] ?? 'draft') === 'published' && empty($validated['published_at'])) {
            $validated['published_at'] = now();
        }

        // Handle schema_json if it's a string (JSON)
        if (isset($validated['schema_json']) && is_string($validated['schema_json'])) {
            $validated['schema_json'] = json_decode($validated['schema_json'], true);
        }

        // Extract categories and tags
        $categories = $validated['categories'] ?? [];
        $tags = $validated['tags'] ?? [];
        unset($validated['categories'], $validated['tags']);

        // Update post
        $post->update($validated);

        // Sync categories and tags
        $post->categories()->sync($categories);
        $post->tags()->sync($tags);

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post atualizado com sucesso.');
    }

    public function destroy(int $id)
    {
        $post = Post::findOrFail($id);

        // Delete images
        if ($post->featured_image) {
            Storage::disk('public')->delete($post->featured_image);
        }
        if ($post->og_image) {
            Storage::disk('public')->delete($post->og_image);
        }

        $post->delete();

        return redirect()->route('admin.blog.index')
            ->with('success', 'Post excluído com sucesso.');
    }

    public function uploadImage(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image' => 'required|image|max:2048',
        ]);

        try {
            $path = $request->file('image')->store('blog/content', 'public');
            $url = asset('storage/' . $path);

            return response()->json([
                'success' => true,
                'url' => $url,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Erro ao fazer upload da imagem: ' . $e->getMessage(),
            ], 500);
        }
    }
}
