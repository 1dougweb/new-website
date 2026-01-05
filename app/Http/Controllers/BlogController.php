<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class BlogController extends Controller
{
    /**
     * Display a listing of published blog posts.
     */
    public function index(Request $request): Response
    {
        $query = Post::published()->with(['user', 'categories', 'tags']);

        // Category filter
        if ($request->has('category') && $request->input('category')) {
            $query->byCategory($request->input('category'));
        }

        // Tag filter
        if ($request->has('tag') && $request->input('tag')) {
            $query->byTag($request->input('tag'));
        }

        // Search filter
        if ($request->has('search') && $request->input('search')) {
            $search = $request->input('search');
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('excerpt', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        $posts = $query->orderBy('published_at', 'desc')->paginate(12);

        // Get categories for filter
        $categories = Category::withCount('posts')
            ->has('posts')
            ->ordered()
            ->get();

        // Get tags for filter
        $tags = Tag::withCount('posts')
            ->has('posts')
            ->orderBy('name')
            ->get();

        return Inertia::render('Blog/Index', [
            'posts' => $posts,
            'categories' => $categories,
            'tags' => $tags,
            'filters' => $request->only(['category', 'tag', 'search']),
        ]);
    }

    /**
     * Display the specified blog post.
     */
    public function show(string $slug): Response
    {
        $post = Post::published()
            ->with(['user', 'categories', 'tags'])
            ->withCount(['comments' => function ($query) {
                $query->where('status', 'approved');
            }, 'shares', 'linkCopies'])
            ->where('slug', $slug)
            ->firstOrFail();

        // Load approved comments with their replies
        $comments = $post->approvedComments()
            ->with(['user', 'approvedReplies.user'])
            ->withCount('replies')
            ->get();

        // Get related posts (same categories)
        $relatedPosts = Post::published()
            ->where('id', '!=', $post->id)
            ->whereHas('categories', function ($query) use ($post) {
                $query->whereIn('categories.id', $post->categories->pluck('id'));
            })
            ->orderBy('published_at', 'desc')
            ->limit(3)
            ->get();

        // Get next and previous posts
        $nextPost = $post->nextPost();
        $previousPost = $post->previousPost();

        // Build schema.org data
        $schema = $this->buildSchema($post);

        return Inertia::render('Blog/Show', [
            'post' => $post,
            'comments' => $comments,
            'relatedPosts' => $relatedPosts,
            'nextPost' => $nextPost,
            'previousPost' => $previousPost,
            'schema' => $schema,
        ]);
    }

    /**
     * Build Schema.org JSON-LD for the post.
     */
    protected function buildSchema(Post $post): array
    {
        $schema = [
            '@context' => 'https://schema.org',
            '@type' => $post->schema_json['@type'] ?? 'BlogPosting',
            'headline' => $post->title,
            'description' => $post->excerpt ?? $post->meta_description ?? substr(strip_tags($post->content), 0, 160),
            'datePublished' => $post->published_at?->format('c'),
            'dateModified' => $post->updated_at->format('c'),
            'author' => [
                '@type' => 'Person',
                'name' => $post->user->name,
            ],
            'publisher' => [
                '@type' => 'Organization',
                'name' => config('app.name'),
            ],
        ];

        // Add featured image
        if ($post->featured_image) {
            $schema['image'] = asset('storage/' . $post->featured_image);
        }

        // Add categories
        if ($post->categories->isNotEmpty()) {
            $schema['articleSection'] = $post->categories->pluck('name')->toArray();
        }

        // Add keywords from tags
        if ($post->tags->isNotEmpty()) {
            $schema['keywords'] = $post->tags->pluck('name')->join(', ');
        }

        // Merge custom schema_json if exists
        if ($post->schema_json) {
            $schema = array_merge($schema, $post->schema_json);
        }

        return $schema;
    }
}

