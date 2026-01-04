<?php

namespace App\Http\Middleware;

use App\Models\PageView;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackPageView
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only track GET requests
        if ($request->method() !== 'GET') {
            return $response;
        }

        // Skip tracking for API routes, admin routes, and assets
        $path = $request->path();
        if (
            str_starts_with($path, 'api/') ||
            str_starts_with($path, 'admin/') ||
            str_starts_with($path, 'dashboard') ||
            str_starts_with($path, 'settings') ||
            str_contains($path, '.') // Skip assets
        ) {
            return $response;
        }

        // Track page view asynchronously to avoid blocking
        try {
            $userAgent = $request->userAgent();
            $deviceType = $this->detectDeviceType($userAgent);
            $browser = $this->detectBrowser($userAgent);

            PageView::create([
                'page_path' => '/' . $path,
                'page_title' => $this->getPageTitle($request),
                'referrer' => $request->header('referer'),
                'ip_address' => $request->ip(),
                'user_agent' => $userAgent,
                'user_id' => auth()->id(),
                'session_id' => $request->session()->getId(),
                'device_type' => $deviceType,
                'browser' => $browser,
            ]);
        } catch (\Exception $e) {
            // Silently fail to not break the request
            \Log::error('Failed to track page view: ' . $e->getMessage());
        }

        return $response;
    }

    /**
     * Get page title from request
     */
    private function getPageTitle(Request $request): ?string
    {
        $path = $request->path();

        $titles = [
            '' => 'Home',
            'sobre' => 'Sobre',
            'showcase' => 'Showcase',
            'contato' => 'Contato',
            'servicos/wordpress' => 'Criação de Sites WordPress',
            'servicos/laravel' => 'Sistemas Laravel',
            'servicos/vuejs' => 'Desenvolvimento Vue.js',
            'servicos/nuxtjs' => 'Desenvolvimento Nuxt.js',
            'servicos/blogs' => 'Otimização SEO',
            'servicos/lojas-virtuais' => 'E-Commerce',
            'blog' => 'Blog',
        ];

        return $titles[$path] ?? null;
    }

    /**
     * Detect device type from user agent
     */
    private function detectDeviceType(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }

        $userAgentLower = strtolower($userAgent);

        if (str_contains($userAgentLower, 'mobile') || str_contains($userAgentLower, 'android') || str_contains($userAgentLower, 'iphone')) {
            return 'mobile';
        }

        if (str_contains($userAgentLower, 'tablet') || str_contains($userAgentLower, 'ipad')) {
            return 'tablet';
        }

        return 'desktop';
    }

    /**
     * Detect browser from user agent
     */
    private function detectBrowser(?string $userAgent): string
    {
        if (!$userAgent) {
            return 'unknown';
        }

        $userAgentLower = strtolower($userAgent);

        if (str_contains($userAgentLower, 'chrome') && !str_contains($userAgentLower, 'edg')) {
            return 'chrome';
        }

        if (str_contains($userAgentLower, 'firefox')) {
            return 'firefox';
        }

        if (str_contains($userAgentLower, 'safari') && !str_contains($userAgentLower, 'chrome')) {
            return 'safari';
        }

        if (str_contains($userAgentLower, 'edg')) {
            return 'edge';
        }

        if (str_contains($userAgentLower, 'opera')) {
            return 'opera';
        }

        return 'unknown';
    }
}

