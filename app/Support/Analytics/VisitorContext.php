<?php

namespace App\Support\Analytics;

use Illuminate\Http\Request;

/**
 * Reads everything the statistics need from one request, without storing the IP address:
 * anonymous visitor and visit ids, traffic source, country/region, device, browser and OS.
 */
class VisitorContext
{
    /** Known referrers: host fragment => [label, type]. */
    private const SOURCES = [
        'google.' => ['Google', 'search'],
        'bing.' => ['Bing', 'search'],
        'yahoo.' => ['Yahoo', 'search'],
        'duckduckgo.' => ['DuckDuckGo', 'search'],
        'ecosia.' => ['Ecosia', 'search'],
        'qwant.' => ['Qwant', 'search'],
        'yandex.' => ['Yandex', 'search'],
        'baidu.' => ['Baidu', 'search'],
        'facebook.' => ['Facebook', 'social'],
        'fb.' => ['Facebook', 'social'],
        'instagram.' => ['Instagram', 'social'],
        'tiktok.' => ['TikTok', 'social'],
        't.co' => ['X (Twitter)', 'social'],
        'twitter.' => ['X (Twitter)', 'social'],
        'x.com' => ['X (Twitter)', 'social'],
        'linkedin.' => ['LinkedIn', 'social'],
        'lnkd.in' => ['LinkedIn', 'social'],
        'pinterest.' => ['Pinterest', 'social'],
        'youtube.' => ['YouTube', 'social'],
        'reddit.' => ['Reddit', 'social'],
        'whatsapp.' => ['WhatsApp', 'social'],
        'wa.me' => ['WhatsApp', 'social'],
        'telegram.' => ['Telegram', 'social'],
        't.me' => ['Telegram', 'social'],
        'mail.' => ['E-mail', 'email'],
        'outlook.' => ['E-mail', 'email'],
        'chatgpt.' => ['ChatGPT', 'ai'],
        'openai.' => ['ChatGPT', 'ai'],
        'perplexity.' => ['Perplexity', 'ai'],
        'claude.ai' => ['Claude', 'ai'],
        'gemini.google' => ['Gemini', 'ai'],
        'copilot.' => ['Copilot', 'ai'],
    ];

    /** Time zone => [ISO country, region label]. Covers Spain in detail, then the usual neighbours. */
    private const TIMEZONES = [
        'Europe/Madrid' => ['ES', 'Península y Baleares'],
        'Atlantic/Canary' => ['ES', 'Canarias'],
        'Africa/Ceuta' => ['ES', 'Ceuta y Melilla'],
        'Europe/Lisbon' => ['PT', null], 'Atlantic/Madeira' => ['PT', 'Madeira'], 'Atlantic/Azores' => ['PT', 'Açores'],
        'Europe/Paris' => ['FR', null], 'Europe/Andorra' => ['AD', null], 'Europe/Monaco' => ['MC', null],
        'Europe/London' => ['GB', null], 'Europe/Dublin' => ['IE', null], 'Europe/Gibraltar' => ['GI', null],
        'Europe/Berlin' => ['DE', null], 'Europe/Brussels' => ['BE', null], 'Europe/Amsterdam' => ['NL', null],
        'Europe/Luxembourg' => ['LU', null], 'Europe/Zurich' => ['CH', null], 'Europe/Vienna' => ['AT', null],
        'Europe/Rome' => ['IT', null], 'Europe/Warsaw' => ['PL', null], 'Europe/Prague' => ['CZ', null],
        'Europe/Stockholm' => ['SE', null], 'Europe/Oslo' => ['NO', null], 'Europe/Copenhagen' => ['DK', null],
        'Europe/Helsinki' => ['FI', null], 'Europe/Athens' => ['GR', null], 'Europe/Bucharest' => ['RO', null],
        'Europe/Sofia' => ['BG', null], 'Europe/Budapest' => ['HU', null], 'Europe/Kiev' => ['UA', null], 'Europe/Kyiv' => ['UA', null],
        'Europe/Moscow' => ['RU', null], 'Europe/Istanbul' => ['TR', null],
        'Africa/Casablanca' => ['MA', null], 'Africa/Algiers' => ['DZ', null], 'Africa/Tunis' => ['TN', null],
        'Africa/Dakar' => ['SN', null], 'Africa/Abidjan' => ['CI', null], 'Africa/Lagos' => ['NG', null],
        'Africa/Douala' => ['CM', null], 'Africa/Porto-Novo' => ['BJ', null], 'Africa/Lome' => ['TG', null],
        'Africa/Kinshasa' => ['CD', null], 'Africa/Johannesburg' => ['ZA', null], 'Africa/Cairo' => ['EG', null],
        'America/New_York' => ['US', null], 'America/Chicago' => ['US', null], 'America/Denver' => ['US', null],
        'America/Los_Angeles' => ['US', null], 'America/Toronto' => ['CA', null], 'America/Montreal' => ['CA', null],
        'America/Mexico_City' => ['MX', null], 'America/Bogota' => ['CO', null], 'America/Lima' => ['PE', null],
        'America/Caracas' => ['VE', null], 'America/Santiago' => ['CL', null], 'America/Argentina/Buenos_Aires' => ['AR', null],
        'America/Buenos_Aires' => ['AR', null], 'America/Sao_Paulo' => ['BR', null], 'America/Montevideo' => ['UY', null],
        'America/Guayaquil' => ['EC', null], 'America/La_Paz' => ['BO', null], 'America/Asuncion' => ['PY', null],
        'America/Havana' => ['CU', null], 'America/Santo_Domingo' => ['DO', null], 'America/Panama' => ['PA', null],
        'America/Costa_Rica' => ['CR', null], 'America/Guatemala' => ['GT', null], 'America/El_Salvador' => ['SV', null],
        'America/Tegucigalpa' => ['HN', null], 'America/Managua' => ['NI', null], 'America/Puerto_Rico' => ['PR', null],
        'Asia/Dubai' => ['AE', null], 'Asia/Shanghai' => ['CN', null], 'Asia/Tokyo' => ['JP', null],
        'Asia/Kolkata' => ['IN', null], 'Asia/Calcutta' => ['IN', null], 'Asia/Singapore' => ['SG', null],
        'Australia/Sydney' => ['AU', null],
    ];

    public static function anonymousId(string ...$parts): string
    {
        return substr(hash_hmac('sha256', implode('|', $parts), (string) config('app.key')), 0, 16);
    }

    /** Same visitor for one day: IP + browser + date, hashed. The IP itself is never stored. */
    public static function visitorHash(Request $request): string
    {
        return self::anonymousId('v', (string) $request->ip(), (string) $request->userAgent(), now()->toDateString());
    }

    /** One visit = one Laravel session (the cookie the shop already sets for the cart). */
    public static function sessionHash(Request $request): string
    {
        return self::anonymousId('s', $request->hasSession() ? $request->session()->getId() : (string) $request->ip());
    }

    public static function isBot(?string $userAgent): bool
    {
        return $userAgent === null || $userAgent === ''
            || (bool) preg_match('/bot|crawl|spider|slurp|preview|facebookexternalhit|headless|lighthouse|pingdom|uptime|curl|wget|python|httpclient|monitor/i', $userAgent);
    }

    /**
     * @return array{referrer_host: ?string, source: string, source_type: string}
     */
    public static function source(?string $referrer, ?string $utmSource, ?string $utmMedium, string $ownHost): array
    {
        $host = $referrer ? strtolower((string) parse_url($referrer, PHP_URL_HOST)) : null;
        $host = $host ? preg_replace('/^(www\.|m\.|l\.|lm\.)/', '', $host) : null;

        if ($host !== null && $host === preg_replace('/^www\./', '', strtolower($ownHost))) {
            $host = null; // navigation inside the site
        }

        if ($utmSource) {
            $label = self::labelFor(strtolower($utmSource)) ?? ucfirst($utmSource);
            $medium = strtolower((string) $utmMedium);
            $type = match (true) {
                str_contains($medium, 'cpc') || str_contains($medium, 'paid') || str_contains($medium, 'ads') => 'ads',
                str_contains($medium, 'mail') => 'email',
                str_contains($medium, 'social') => 'social',
                default => 'campaign',
            };

            return ['referrer_host' => $host, 'source' => $label, 'source_type' => $type];
        }

        if ($host === null || $host === '') {
            return ['referrer_host' => null, 'source' => 'Direct', 'source_type' => 'direct'];
        }

        foreach (self::SOURCES as $fragment => [$label, $type]) {
            if (str_contains($host, $fragment)) {
                return ['referrer_host' => $host, 'source' => $label, 'source_type' => $type];
            }
        }

        return ['referrer_host' => $host, 'source' => $host, 'source_type' => 'referral'];
    }

    private static function labelFor(string $value): ?string
    {
        foreach (self::SOURCES as $fragment => [$label]) {
            if (str_contains($value.'.', rtrim($fragment, '.').'.') || $value === rtrim($fragment, '.')) {
                return $label;
            }
        }

        return null;
    }

    /**
     * Country from the CDN header when there is one, otherwise from the browser time zone and language.
     *
     * @return array{country: ?string, region: ?string}
     */
    public static function location(Request $request, ?string $timezone, ?string $language): array
    {
        $header = strtoupper((string) ($request->header('CF-IPCountry') ?? $request->header('X-Country-Code') ?? ''));
        [$country, $region] = self::TIMEZONES[$timezone ?? ''] ?? [null, null];

        if (preg_match('/^[A-Z]{2}$/', $header) && $header !== 'XX') {
            $region = $header === $country ? $region : null;
            $country = $header;
        }

        if ($country === null && $language && preg_match('/^[a-z]{2}-([A-Z]{2})$/i', $language, $m)) {
            $country = strtoupper($m[1]);
        }

        return ['country' => $country, 'region' => $region];
    }

    /**
     * @return array{device: string, browser: string, os: string}
     */
    public static function device(?string $ua): array
    {
        $ua = (string) $ua;

        $device = match (true) {
            (bool) preg_match('/iPad|Tablet|PlayBook|Silk|(Android(?!.*Mobile))/i', $ua) => 'tablet',
            (bool) preg_match('/Mobi|iPhone|iPod|Android.*Mobile|Windows Phone/i', $ua) => 'mobile',
            default => 'desktop',
        };

        $browser = match (true) {
            str_contains($ua, 'Edg/') => 'Edge',
            str_contains($ua, 'OPR/') || str_contains($ua, 'Opera') => 'Opera',
            str_contains($ua, 'SamsungBrowser') => 'Samsung Internet',
            str_contains($ua, 'Firefox/') || str_contains($ua, 'FxiOS') => 'Firefox',
            str_contains($ua, 'Chrome/') || str_contains($ua, 'CriOS') => 'Chrome',
            str_contains($ua, 'Safari/') => 'Safari',
            default => 'Autre',
        };

        $os = match (true) {
            (bool) preg_match('/iPhone|iPad|iPod/', $ua) => 'iOS',
            str_contains($ua, 'Android') => 'Android',
            str_contains($ua, 'Windows') => 'Windows',
            str_contains($ua, 'Mac OS X') || str_contains($ua, 'Macintosh') => 'macOS',
            str_contains($ua, 'CrOS') => 'ChromeOS',
            str_contains($ua, 'Linux') => 'Linux',
            default => 'Autre',
        };

        return compact('device', 'browser', 'os');
    }

    /** Page type from the path, so pages can be grouped (product pages, categories, checkout…). */
    public static function pageType(string $path): string
    {
        $p = '/'.ltrim(preg_replace('#^/ps5(?=/|$)#', '', $path), '/');

        return match (true) {
            $p === '/' => 'home',
            str_starts_with($p, '/p/') => 'product',
            str_starts_with($p, '/c/') => 'category',
            str_starts_with($p, '/buscar') => 'search',
            str_starts_with($p, '/carrito') => 'cart',
            str_starts_with($p, '/checkout') => 'checkout',
            str_starts_with($p, '/pedido/') => 'order_confirmation',
            str_starts_with($p, '/seguimiento/') => 'order_tracking',
            str_starts_with($p, '/asesoramiento-estufas') => 'stove_advice',
            str_starts_with($p, '/plan-invierno') => 'winter_plan',
            str_starts_with($p, '/contacto') => 'contact',
            str_starts_with($p, '/faq') => 'faq',
            str_starts_with($p, '/paginas/') => 'page',
            str_starts_with($p, '/cuenta') || str_starts_with($p, '/entrar') || str_starts_with($p, '/registro') => 'account',
            default => 'other',
        };
    }
}
