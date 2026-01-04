<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\ClickEvent;
use App\Models\PageView;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnalyticsController extends Controller
{
    /**
     * Log page view
     */
    public function logPageView(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'page_path' => 'required|string',
                'page_title' => 'nullable|string',
                'referrer' => 'nullable|string',
            ]);

            $userAgent = $request->userAgent();
            $deviceType = $this->detectDeviceType($userAgent);
            $browser = $this->detectBrowser($userAgent);

            PageView::create([
                'page_path' => $validated['page_path'],
                'page_title' => $validated['page_title'] ?? null,
                'referrer' => $validated['referrer'] ?? $request->header('referer'),
                'ip_address' => $request->ip(),
                'user_agent' => $userAgent,
                'user_id' => Auth::id(),
                'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                'device_type' => $deviceType,
                'browser' => $browser,
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Failed to log page view: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Failed to log page view',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Log click event
     */
    public function logClick(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'page_path' => 'required|string',
                'element_type' => 'nullable|string',
                'element_id' => 'nullable|string',
                'element_text' => 'nullable|string',
                'click_position_x' => 'nullable|integer',
                'click_position_y' => 'nullable|integer',
            ]);

            ClickEvent::create([
                'page_path' => $validated['page_path'],
                'element_type' => $validated['element_type'] ?? null,
                'element_id' => $validated['element_id'] ?? null,
                'element_text' => $validated['element_text'] ?? null,
                'click_position_x' => $validated['click_position_x'] ?? null,
                'click_position_y' => $validated['click_position_y'] ?? null,
                'user_id' => Auth::id(),
                'session_id' => $request->hasSession() ? $request->session()->getId() : null,
                'ip_address' => $request->ip(),
            ]);

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Failed to log click: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'request_data' => $request->all(),
            ]);
            return response()->json([
                'success' => false,
                'error' => 'Failed to log click',
                'message' => config('app.debug') ? $e->getMessage() : 'Internal server error'
            ], 500);
        }
    }

    /**
     * Get analytics stats (admin only)
     */
    public function getStats(Request $request): JsonResponse
    {
        // This will be implemented in InsightsController
        return response()->json(['message' => 'Use /admin/insights/stats endpoint']);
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

