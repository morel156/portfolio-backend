<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;

class VisitorController extends Controller
{
    /**
     * Track a page view from the frontend.
     */
    public function store(Request $request)
    {
        $data = $request->validate([
            'path' => 'nullable|string|max:255',
            'referrer' => 'nullable|string|max:512',
            'session_id' => 'nullable|string|max:100',
        ]);

        $agent = (string) $request->userAgent();

        Visitor::create([
            'session_id' => $data['session_id'] ?? null,
            'path' => $data['path'] ?? '/',
            'referrer' => $data['referrer'] ?? $request->headers->get('referer'),
            'ip' => $request->ip(),
            'user_agent' => $agent,
            'device' => $this->detectDevice($agent),
            'browser' => $this->detectBrowser($agent),
        ]);

        return response()->json(['ok' => true], 201);
    }

    private function detectDevice(string $ua): string
    {
        $ua = strtolower($ua);
        if (preg_match('/ipad|tablet|kindle|silk/', $ua)) {
            return 'tablet';
        }
        if (preg_match('/mobile|iphone|android.*mobile|windows phone/', $ua)) {
            return 'mobile';
        }
        return 'desktop';
    }

    private function detectBrowser(string $ua): string
    {
        return match (true) {
            str_contains($ua, 'Edg') => 'Edge',
            str_contains($ua, 'OPR') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'Firefox') => 'Firefox',
            str_contains($ua, 'Chrome') => 'Chrome',
            str_contains($ua, 'Safari') => 'Safari',
            default => 'Autre',
        };
    }
}
