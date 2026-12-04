<?php

namespace App\Support;

use App\Enums\Universe;
use Illuminate\Http\Request;

/**
 * Which colour universe a page uses.
 * Universe pages decide it from their URL; shared pages (cart, checkout, account, FAQ, contact,
 * legal pages) keep the universe the visitor was last browsing, so colours never switch abruptly.
 */
class CurrentUniverse
{
    public const SESSION_KEY = 'browsing_universe';

    /** Pages that always belong to Leña & Calor. */
    private const LENA_PATHS = ['/', 'c/*', 'p/*', 'buscar', 'plan-invierno', 'asesoramiento-estufas'];

    /** Universe owned by the URL itself, or null for a shared page. */
    public static function fromPath(Request $request): ?Universe
    {
        if ($request->is('ps5', 'ps5/*')) {
            return Universe::Ps5;
        }

        return $request->is(...self::LENA_PATHS) ? Universe::Lena : null;
    }

    public static function get(?Request $request = null): Universe
    {
        $request ??= request();

        if ($universe = self::fromPath($request)) {
            return $universe;
        }

        $remembered = $request->hasSession() ? $request->session()->get(self::SESSION_KEY) : null;

        return Universe::tryFrom((string) $remembered) ?? Universe::Lena;
    }

    public static function isPs5(?Request $request = null): bool
    {
        return self::get($request) === Universe::Ps5;
    }
}
