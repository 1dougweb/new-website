<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClickEvent;
use App\Models\LinkCopy;
use App\Models\PageView;
use App\Models\PostShare;
use App\Models\SearchLog;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Response;

class InsightsController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Admin/Insights');
    }

    public function getStats(Request $request): JsonResponse
    {
        $days = (int) $request->input('days', 30);
        $startDate = Carbon::now()->subDays($days);
        $endDate = Carbon::now();

        return response()->json([
            'searchStats' => $this->getSearchStats($startDate, $endDate),
            'pageViewStats' => $this->getPageViewStats($startDate, $endDate),
            'referrerStats' => $this->getReferrerStats($startDate, $endDate),
            'clickStats' => $this->getClickStats($startDate, $endDate),
            'shareStats' => $this->getShareStats($startDate, $endDate),
            'linkCopyStats' => $this->getLinkCopyStats($startDate, $endDate),
            'overview' => $this->getOverview($startDate, $endDate),
        ]);
    }

    private function getSearchStats(Carbon $startDate, Carbon $endDate): array
    {
        $searches = SearchLog::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $popularSearches = SearchLog::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('query, COUNT(*) as count')
            ->groupBy('query')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return [
            'daily' => $searches->map(fn($item) => [
                'date' => $item->date ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
            'popular' => $popularSearches->map(fn($item) => [
                'query' => $item->query ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
        ];
    }

    private function getPageViewStats(Carbon $startDate, Carbon $endDate): array
    {
        $pageViews = PageView::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $popularPages = PageView::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('page_path, COUNT(*) as count')
            ->groupBy('page_path')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return [
            'daily' => $pageViews->map(fn($item) => [
                'date' => $item->date ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
            'popular' => $popularPages->map(fn($item) => [
                'path' => $item->page_path ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
        ];
    }

    private function getReferrerStats(Carbon $startDate, Carbon $endDate): array
    {
        $referrers = PageView::whereBetween('created_at', [$startDate, $endDate])
            ->whereNotNull('referrer')
            ->where('referrer', '!=', '')
            ->selectRaw('
                CASE
                    WHEN referrer LIKE "%google%" OR referrer LIKE "%bing%" OR referrer LIKE "%yahoo%" THEN "Search Engine"
                    WHEN referrer LIKE "%facebook%" OR referrer LIKE "%twitter%" OR referrer LIKE "%instagram%" OR referrer LIKE "%linkedin%" THEN "Social Media"
                    WHEN referrer LIKE "%' . request()->getHost() . '%" THEN "Internal"
                    ELSE "Direct / Other"
                END as source,
                COUNT(*) as count
            ')
            ->groupBy('source')
            ->orderByDesc('count')
            ->get();

        $directCount = PageView::whereBetween('created_at', [$startDate, $endDate])
            ->where(function ($query) {
                $query->whereNull('referrer')
                    ->orWhere('referrer', '');
            })
            ->count();

        $result = $referrers->map(fn($item) => [
            'source' => $item->source,
            'count' => $item->count,
        ])->toArray();

        if ($directCount > 0) {
            $result[] = [
                'source' => 'Direct',
                'count' => $directCount,
            ];
        }

        return $result;
    }

    private function getClickStats(Carbon $startDate, Carbon $endDate): array
    {
        $clicks = ClickEvent::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('page_path, COUNT(*) as count')
            ->groupBy('page_path')
            ->orderByDesc('count')
            ->limit(10)
            ->get();

        return $clicks->map(fn($item) => [
            'path' => $item->page_path ?? '',
            'count' => (int) ($item->count ?? 0),
        ])->toArray();
    }

    private function getOverview(Carbon $startDate, Carbon $endDate): array
    {
        $previousStartDate = $startDate->copy()->subDays($endDate->diffInDays($startDate));
        $previousEndDate = $startDate;

        $totalSearches = SearchLog::whereBetween('created_at', [$startDate, $endDate])->count();
        $previousSearches = SearchLog::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();

        $totalPageViews = PageView::whereBetween('created_at', [$startDate, $endDate])->count();
        $previousPageViews = PageView::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();

        $totalClicks = ClickEvent::whereBetween('created_at', [$startDate, $endDate])->count();
        $previousClicks = ClickEvent::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();

        $uniqueVisitors = PageView::whereBetween('created_at', [$startDate, $endDate])
            ->distinct('ip_address')
            ->count('ip_address');
        $previousUniqueVisitors = PageView::whereBetween('created_at', [$previousStartDate, $previousEndDate])
            ->distinct('ip_address')
            ->count('ip_address');

        $totalShares = PostShare::whereBetween('created_at', [$startDate, $endDate])->count();
        $previousShares = PostShare::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();

        $totalLinkCopies = LinkCopy::whereBetween('created_at', [$startDate, $endDate])->count();
        $previousLinkCopies = LinkCopy::whereBetween('created_at', [$previousStartDate, $previousEndDate])->count();

        $calculateChange = function($current, $previous) {
            if ($previous == 0) return $current > 0 ? 100 : 0;
            return round((($current - $previous) / $previous) * 100, 1);
        };

        return [
            'totalSearches' => $totalSearches,
            'totalPageViews' => $totalPageViews,
            'totalClicks' => $totalClicks,
            'uniqueVisitors' => $uniqueVisitors,
            'totalShares' => $totalShares,
            'totalLinkCopies' => $totalLinkCopies,
            'searchChange' => $calculateChange($totalSearches, $previousSearches),
            'pageViewChange' => $calculateChange($totalPageViews, $previousPageViews),
            'clickChange' => $calculateChange($totalClicks, $previousClicks),
            'visitorChange' => $calculateChange($uniqueVisitors, $previousUniqueVisitors),
            'shareChange' => $calculateChange($totalShares, $previousShares),
            'linkCopyChange' => $calculateChange($totalLinkCopies, $previousLinkCopies),
            'avgPageViewsPerVisitor' => $uniqueVisitors > 0 ? round($totalPageViews / $uniqueVisitors, 2) : 0,
            'avgClicksPerVisitor' => $uniqueVisitors > 0 ? round($totalClicks / $uniqueVisitors, 2) : 0,
        ];
    }

    private function getShareStats(Carbon $startDate, Carbon $endDate): array
    {
        $dailyShares = PostShare::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $byPlatform = PostShare::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('platform, COUNT(*) as count')
            ->groupBy('platform')
            ->orderByDesc('count')
            ->get();

        $popularPosts = PostShare::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('post_id, COUNT(*) as count')
            ->groupBy('post_id')
            ->orderByDesc('count')
            ->limit(10)
            ->with('post:id,title,slug')
            ->get();

        return [
            'daily' => $dailyShares->map(fn($item) => [
                'date' => $item->date ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
            'byPlatform' => $byPlatform->map(fn($item) => [
                'platform' => $item->platform ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
            'popularPosts' => $popularPosts->map(fn($item) => [
                'post_id' => $item->post_id ?? 0,
                'title' => $item->post->title ?? 'Post deletado',
                'slug' => $item->post->slug ?? null,
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
        ];
    }

    private function getLinkCopyStats(Carbon $startDate, Carbon $endDate): array
    {
        $dailyCopies = LinkCopy::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        $popularPosts = LinkCopy::whereBetween('created_at', [$startDate, $endDate])
            ->selectRaw('post_id, COUNT(*) as count')
            ->groupBy('post_id')
            ->orderByDesc('count')
            ->limit(10)
            ->with('post:id,title,slug')
            ->get();

        return [
            'daily' => $dailyCopies->map(fn($item) => [
                'date' => $item->date ?? '',
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
            'popularPosts' => $popularPosts->map(fn($item) => [
                'post_id' => $item->post_id ?? 0,
                'title' => $item->post->title ?? 'Post deletado',
                'slug' => $item->post->slug ?? null,
                'count' => (int) ($item->count ?? 0),
            ])->toArray(),
        ];
    }
}

