<?php

namespace App\Http\Controllers;

use App\Models\AnalyticsFormEvent;
use App\Models\AnalyticsPageView;
use App\Support\Analytics\VisitorContext;
use App\Support\CurrentUniverse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/** Receives the small beacons sent by resources/js/analytics.js. */
class AnalyticsController extends Controller
{
    /** Forms whose steps are tracked, with their highest step number. */
    public const FORMS = ['checkout' => 4];

    public function hit(Request $request): Response
    {
        if (! $this->shouldTrack($request)) {
            return response()->noContent();
        }

        $data = $request->validate([
            'path' => ['required', 'string', 'max:255'],
            'title' => ['nullable', 'string', 'max:255'],
            'referrer' => ['nullable', 'string', 'max:1000'],
            'tz' => ['nullable', 'string', 'max:60'],
            'lang' => ['nullable', 'string', 'max:10'],
            'utm_source' => ['nullable', 'string', 'max:100'],
            'utm_medium' => ['nullable', 'string', 'max:100'],
            'utm_campaign' => ['nullable', 'string', 'max:150'],
        ]);

        $path = '/'.ltrim((string) parse_url($data['path'], PHP_URL_PATH), '/');
        $session = VisitorContext::sessionHash($request);
        $isEntry = ! AnalyticsPageView::query()->where('session_hash', $session)->exists();

        // The source belongs to the visit: only its first page decides it, internal pages inherit it.
        $source = VisitorContext::source($data['referrer'] ?? null, $data['utm_source'] ?? null, $data['utm_medium'] ?? null, $request->getHost());
        if (! $isEntry && $source['source_type'] === 'direct') {
            $first = AnalyticsPageView::query()->where('session_hash', $session)->where('is_entry', true)->first(['referrer_host', 'source', 'source_type', 'utm_source', 'utm_medium', 'utm_campaign']);
            if ($first) {
                $source = ['referrer_host' => $first->referrer_host, 'source' => $first->source, 'source_type' => $first->source_type];
                $data += ['utm_source' => $first->utm_source, 'utm_medium' => $first->utm_medium, 'utm_campaign' => $first->utm_campaign];
            }
        }

        AnalyticsPageView::query()->create([
            'visitor_hash' => VisitorContext::visitorHash($request),
            'session_hash' => $session,
            'path' => $path,
            'title' => $data['title'] ?? null,
            'page_type' => VisitorContext::pageType($path),
            'universe' => str_starts_with($path, '/ps5') ? 'ps5' : ($request->session()->get(CurrentUniverse::SESSION_KEY) ?? 'lena'),
            'is_entry' => $isEntry,
            ...$source,
            'utm_source' => $data['utm_source'] ?? null,
            'utm_medium' => $data['utm_medium'] ?? null,
            'utm_campaign' => $data['utm_campaign'] ?? null,
            ...VisitorContext::location($request, $data['tz'] ?? null, $data['lang'] ?? null),
            'timezone' => $data['tz'] ?? null,
            'language' => $data['lang'] ?? null,
            ...VisitorContext::device($request->userAgent()),
            'created_at' => now(),
        ]);

        return response()->noContent();
    }

    public function formEvent(Request $request): Response
    {
        if (! $this->shouldTrack($request)) {
            return response()->noContent();
        }

        $data = $request->validate([
            'form' => ['required', 'string', 'in:'.implode(',', array_keys(self::FORMS))],
            'step' => ['required', 'integer', 'min:1', 'max:9'],
            'action' => ['nullable', 'string', 'in:view,submit,error'],
        ]);

        AnalyticsFormEvent::query()->create([
            'visitor_hash' => VisitorContext::visitorHash($request),
            'session_hash' => VisitorContext::sessionHash($request),
            'form' => $data['form'],
            'step' => min((int) $data['step'], self::FORMS[$data['form']]),
            'action' => $data['action'] ?? 'view',
            'created_at' => now(),
        ]);

        return response()->noContent();
    }

    /** Robots and the shop's own staff are left out of the statistics. */
    private function shouldTrack(Request $request): bool
    {
        if (VisitorContext::isBot($request->userAgent())) {
            return false;
        }

        return ! ($request->user()?->role?->isStaff() ?? false);
    }
}
