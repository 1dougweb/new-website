<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\SearchLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SearchController extends Controller
{
    /**
     * Search content across the site
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->input('query', '');
            $query = trim($query);

            if (empty($query)) {
                return response()->json([
                    'results' => [],
                    'suggestions' => $this->getSuggestions(),
                ]);
            }

            $results = $this->performSearch($query);
            $resultsCount = count($results);

            // Log the search
            try {
                SearchLog::create([
                    'query' => $query,
                    'user_id' => Auth::id(),
                    'ip_address' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'results_count' => $resultsCount,
                ]);
            } catch (\Exception $e) {
                // Silently fail logging to not break search functionality
                \Log::error('Failed to log search: ' . $e->getMessage());
            }

            return response()->json([
                'results' => $results,
                'suggestions' => $this->getSuggestions($query),
                'count' => $resultsCount,
            ]);
        } catch (\Exception $e) {
            \Log::error('Search error: ' . $e->getMessage());
            return response()->json([
                'results' => [],
                'suggestions' => ['popular' => [], 'recent' => []],
                'error' => 'Erro ao realizar busca. Tente novamente.',
            ], 500);
        }
    }

    /**
     * Log search click
     */
    public function logClick(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'query' => 'required|string',
            'result_url' => 'required|string',
            'result_title' => 'nullable|string',
        ]);

        $searchLog = SearchLog::where('query', $validated['query'])
            ->where('user_id', Auth::id())
            ->latest()
            ->first();

        if ($searchLog) {
            $searchLog->update([
                'clicked_result' => $validated['result_url'],
            ]);
        }

        return response()->json(['success' => true]);
    }

    /**
     * Get search suggestions
     */
    public function getSuggestions(?string $query = null): array
    {
        try {
            // Popular searches
            $popularSearches = SearchLog::select('query')
                ->selectRaw('COUNT(*) as count')
                ->when($query, function ($q) use ($query) {
                    return $q->where('query', 'like', "%{$query}%");
                })
                ->groupBy('query')
                ->orderByDesc('count')
                ->limit(5)
                ->pluck('query')
                ->toArray();

            // Recent searches for authenticated users
            $recentSearches = [];
            if (Auth::check()) {
                $recentSearches = SearchLog::where('user_id', Auth::id())
                    ->when($query, function ($q) use ($query) {
                        return $q->where('query', 'like', "%{$query}%");
                    })
                    ->orderByDesc('created_at')
                    ->limit(5)
                    ->pluck('query')
                    ->unique()
                    ->toArray();
            }

            return [
                'popular' => $popularSearches,
                'recent' => $recentSearches,
            ];
        } catch (\Exception $e) {
            \Log::error('Failed to get suggestions: ' . $e->getMessage());
            return [
                'popular' => [],
                'recent' => [],
            ];
        }
    }

    /**
     * Perform search across site content
     */
    private function performSearch(string $query): array
    {
        $results = [];
        $queryLower = strtolower($query);

        // Define searchable pages
        $pages = [
            [
                'title' => 'Home',
                'url' => '/',
                'description' => 'Página inicial da agência de desenvolvimento web',
                'keywords' => ['home', 'início', 'página inicial'],
            ],
            [
                'title' => 'Sobre',
                'url' => '/sobre',
                'description' => 'Conheça mais sobre nossa agência e equipe',
                'keywords' => ['sobre', 'quem somos', 'empresa', 'agência'],
            ],
            [
                'title' => 'Showcase',
                'url' => '/showcase',
                'description' => 'Veja nossos projetos e trabalhos realizados',
                'keywords' => ['showcase', 'portfólio', 'projetos', 'trabalhos'],
            ],
            [
                'title' => 'Contato',
                'url' => '/contato',
                'description' => 'Entre em contato conosco',
                'keywords' => ['contato', 'fale conosco', 'contatar'],
            ],
            [
                'title' => 'Criação de Sites WordPress',
                'url' => '/servicos/wordpress',
                'description' => 'Desenvolvimento de sites modernos e responsivos com WordPress',
                'keywords' => ['wordpress', 'sites', 'criação de sites', 'desenvolvimento wordpress'],
            ],
            [
                'title' => 'Sistemas Laravel',
                'url' => '/servicos/laravel',
                'description' => 'Desenvolvimento de sistemas personalizados com Laravel',
                'keywords' => ['laravel', 'sistemas', 'desenvolvimento laravel', 'php'],
            ],
            [
                'title' => 'Desenvolvimento Vue.js',
                'url' => '/servicos/vuejs',
                'description' => 'Aplicações modernas com Vue.js',
                'keywords' => ['vuejs', 'vue.js', 'javascript', 'frontend'],
            ],
            [
                'title' => 'Desenvolvimento Nuxt.js',
                'url' => '/servicos/nuxtjs',
                'description' => 'Aplicações SSR e SSG com Nuxt.js',
                'keywords' => ['nuxtjs', 'nuxt.js', 'ssr', 'ssg'],
            ],
            [
                'title' => 'Otimização SEO',
                'url' => '/servicos/blogs',
                'description' => 'Otimização de sites para mecanismos de busca',
                'keywords' => ['seo', 'otimização', 'blogs', 'posicionamento'],
            ],
            [
                'title' => 'E-Commerce',
                'url' => '/servicos/lojas-virtuais',
                'description' => 'Lojas virtuais completas e otimizadas',
                'keywords' => ['ecommerce', 'loja virtual', 'vendas online', 'shop'],
            ],
            [
                'title' => 'Blog',
                'url' => '/blog',
                'description' => 'Artigos e conteúdos sobre desenvolvimento web',
                'keywords' => ['blog', 'artigos', 'conteúdo', 'posts'],
            ],
        ];

        // Search in pages
        foreach ($pages as $page) {
            $score = 0;
            $titleLower = strtolower($page['title']);
            $descriptionLower = strtolower($page['description']);

            // Exact title match
            if ($titleLower === $queryLower) {
                $score = 100;
            } elseif (str_contains($titleLower, $queryLower)) {
                $score = 80;
            }

            // Description match
            if (str_contains($descriptionLower, $queryLower)) {
                $score = max($score, 60);
            }

            // Keywords match
            foreach ($page['keywords'] as $keyword) {
                if (str_contains(strtolower($keyword), $queryLower)) {
                    $score = max($score, 70);
                }
            }

            if ($score > 0) {
                $results[] = [
                    'title' => $page['title'],
                    'url' => $page['url'],
                    'description' => $page['description'],
                    'score' => $score,
                ];
            }
        }

        // Sort by score
        usort($results, fn($a, $b) => $b['score'] <=> $a['score']);

        return array_slice($results, 0, 10);
    }
}

