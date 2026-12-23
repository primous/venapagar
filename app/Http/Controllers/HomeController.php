<?php

namespace App\Http\Controllers;

use App\Enums\Universe;
use App\Models\Category;
use App\Models\Faq;
use App\Models\PackRule;
use App\Models\Product;
use App\Models\PromoCode;
use App\Support\MediaPath;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function lena(): View
    {
        $priorityOrder = ['pellets' => 1, 'estufas' => 2, 'lena' => 3, 'briquetas' => 4, 'troncos' => 5, 'accesorios' => 6];

        $categories = Category::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get()
            ->sortBy(fn (Category $cat) => $priorityOrder[$cat->slug] ?? 99)
            ->values()
            ->map(fn (Category $cat) => [
                'name' => $cat->name,
                'href' => url('/c/'.$cat->slug),
                'image' => MediaPath::resolve($cat->image),
                'icon' => $cat->icon ?? 'flame',
                'count' => $cat->products_count,
            ])->all();

        $bestSellers = Product::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->whereIn('slug', ['pellets', 'estufas', 'lena', 'briquetas']))
            ->orderByDesc('is_featured')
            ->orderBy('position')
            ->take(5)
            ->get()
            ->map(fn (Product $p) => $this->mapProductCard($p, 'flame'))
            ->all();

        $featuredStoves = Product::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'estufas'))
            ->orderByDesc('is_featured')
            ->orderBy('position')
            ->take(4)
            ->get()
            ->map(fn (Product $p) => $this->mapProductCard($p, 'flame'))
            ->all();

        $calculatorProduct = Product::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->with('options')
            ->whereHas('category', fn ($q) => $q->where('slug', 'lena'))
            ->orderBy('position')
            ->first();

        $faqs = Faq::query()
            ->active()
            ->where(fn ($q) => $q->whereNull('universe')->orWhere('universe', Universe::Lena->value))
            ->take(4)
            ->get()
            ->map(fn (Faq $f) => ['question' => $f->question, 'answer' => $f->answer])
            ->all();

        // Prefer one product per category for "Lo más pedido", showcasing Pellets & Estufas first.
        $arrivalsPriority = ['pellets' => 1, 'estufas' => 2, 'briquetas' => 3, 'lena' => 4, 'troncos' => 5, 'accesorios' => 6];

        $allLenaArrivals = Product::query()
            ->forUniverse(Universe::Lena)
            ->active()
            ->with(['options', 'images', 'badge', 'category'])
            ->orderByDesc('is_featured')
            ->orderBy('position')
            ->get()
            ->sortBy(fn (Product $p) => $arrivalsPriority[$p->category?->slug] ?? 99)
            ->values();

        $newArrivals = $allLenaArrivals
            ->unique('category_id')
            ->merge($allLenaArrivals)
            ->unique('id')
            ->take(6)
            ->map(fn (Product $p) => $this->mapProductCard($p, 'flame') + ['category' => $p->category?->name])
            ->values()
            ->all();

        // Real promo code INVIERNO10 (-10 % from its minimum order) applied to products that qualify on their own.
        $promo = PromoCode::query()
            ->where('is_active', true)
            ->where(fn ($q) => $q->whereNull('universe')->orWhere('universe', Universe::Lena->value))
            ->where('discount_type', 'percent')
            ->first();

        $offerProducts = [];
        if ($promo) {
            $offerProducts = Product::query()
                ->forUniverse(Universe::Lena)
                ->active()
                ->with(['options', 'images', 'badge', 'category'])
                ->where('base_price', '>=', (float) $promo->min_order_amount)
                ->whereHas('category', fn ($q) => $q->whereIn('slug', ['pellets', 'estufas', 'briquetas', 'lena']))
                ->orderByDesc('is_featured')
                ->orderBy('position')
                ->get()
                ->filter(fn (Product $p) => $p->effectiveFromPrice() >= (float) $promo->min_order_amount)
                ->sortBy(fn (Product $p) => $arrivalsPriority[$p->category?->slug] ?? 99)
                ->unique('category_id')
                ->take(4)
                ->map(function (Product $p) use ($promo) {
                    $card = $this->mapProductCard($p, 'flame');
                    $card['promo_price'] = round($card['price'] * (1 - (float) $promo->discount_value / 100), 2);

                    return $card;
                })
                ->values()
                ->all();
        }

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Store',
            'name' => 'VenaPagar — Pellets, Estufas y Leña',
            'url' => url('/'),
            'priceRange' => '€€',
        ];

        return view('pages.home-lena', [
            'categories' => $categories,
            'bestSellers' => $bestSellers,
            'featuredStoves' => $featuredStoves,
            'calculatorProductId' => $calculatorProduct?->id,
            'calculatorOptionId' => $calculatorProduct?->options->first()?->id,
            'faqs' => $faqs,
            'newArrivals' => $newArrivals,
            'offerProducts' => $offerProducts,
            'promo' => $promo ? [
                'code' => $promo->code,
                'percent' => (int) $promo->discount_value,
                'min' => (float) $promo->min_order_amount,
            ] : null,
            'jsonLd' => $jsonLd,
        ]);
    }

    public function ps5(): View
    {
        $categories = Category::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get()
            ->map(fn (Category $cat) => [
                'name' => $cat->name,
                'href' => url('/ps5/c/'.$cat->slug),
                'image' => MediaPath::resolve($cat->image),
                'icon' => $cat->icon ?? 'gamepad',
                'count' => $cat->products_count,
            ])->all();

        $consoles = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'consolas'))
            ->orderBy('position')
            ->take(4)
            ->get();

        // The PS5 Pro console itself (not a pack, nor a pack whose accessory name contains "Pro").
        $ps5Pro = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->whereHas('category', fn ($q) => $q->where('slug', 'consolas'))
            ->where('name', 'like', 'Consola PlayStation 5 Pro%')
            ->orderBy('base_price')
            ->first();

        $topGames = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))
            ->whereNotNull('rank_order')
            ->orderBy('rank_order')
            ->take(10)
            ->get();

        $classics = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))
            ->whereNull('rank_order')
            ->orderBy('position')
            ->take(4)
            ->get();

        // Pack configurator: every real console (PlayStation Portal needs a PS5, so it is left out).
        $packConsoleProducts = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with('category')
            ->whereHas('category', fn ($q) => $q->where('slug', 'consolas'))
            ->orderBy('base_price')
            ->get()
            ->filter(fn (Product $p) => $p->isPackConsole())
            ->values();

        // Without ranked games, the pack configurator offers the games of the catalogue.
        $packFallbackGames = $topGames->isNotEmpty() ? collect() : Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->whereHas('category', fn ($q) => $q->where('slug', 'juegos'))
            ->orderBy('position')
            ->get();

        $accessories = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'accesorios-ps5'))
            ->orderBy('position')
            ->take(8)
            ->get();

        $controllers = Product::query()
            ->forUniverse(Universe::Ps5)
            ->active()
            ->with(['options', 'images', 'badge'])
            ->whereHas('category', fn ($q) => $q->where('slug', 'mandos'))
            ->orderBy('position')
            ->take(4)
            ->get();

        $packRule = PackRule::query()->active()->where('universe', Universe::Ps5->value)->first();

        $packPercent = (float) ($packRule?->discount_percent ?? 10);

        $mostWanted = $consoles
            ->concat($controllers->filter(fn (Product $p) => str_contains($p->name, 'Edge')))
            ->concat($accessories->filter(fn (Product $p) => str_contains($p->name, 'VR2')))
            ->take(6)
            ->map(fn (Product $p) => $this->mapProductCard($p, 'gamepad'))
            ->values()
            ->all();

        $packOffers = $consoles
            ->map(function (Product $p) use ($packPercent) {
                $card = $this->mapProductCard($p, 'gamepad');
                $card['promo_price'] = round($card['price'] * (1 - $packPercent / 100), 2);

                return $card;
            })
            ->values()
            ->all();

        return view('pages.home-ps5', [
            'mostWanted' => $mostWanted,
            'packOffers' => $packOffers,
            'categories' => $categories,
            'ps5ProId' => $ps5Pro?->id,
            'ps5ProPrice' => $ps5Pro ? (float) $ps5Pro->base_price : null,
            'consoles' => $consoles->map(fn (Product $p) => $this->mapProductCard($p, 'gamepad'))->all(),
            'topGames' => $topGames->map(fn (Product $p) => $this->mapProductCard($p, 'gamepad'))->all(),
            'classics' => $classics->map(fn (Product $p) => $this->mapProductCard($p, 'gamepad'))->all(),
            'accessories' => $accessories->take(4)->map(fn (Product $p) => $this->mapProductCard($p, 'gamepad'))->all(),
            'packConsoles' => $packConsoleProducts->map(fn (Product $p) => ['id' => $p->id, 'title' => $p->name, 'price' => (float) $p->base_price])->values()->all(),
            'packGames' => ($topGames->isNotEmpty() ? $topGames : $packFallbackGames)->map(fn (Product $p) => ['id' => $p->id, 'title' => $p->name, 'price' => (float) $p->base_price])->values()->all(),
            'packControllers' => $controllers->map(fn (Product $p) => ['id' => $p->id, 'title' => $p->name, 'price' => (float) $p->base_price])->values()->all(),
            'packDiscountPercent' => $packRule?->discount_percent ?? 10,
            'packMinItems' => $packRule?->min_items ?? 3,
            'jsonLd' => [
                '@context' => 'https://schema.org',
                '@type' => 'Store',
                'name' => 'VenaPagar — PlayStation 5',
                'url' => url('/ps5'),
            ],
        ]);
    }

    private function mapProductCard(Product $p, string $defaultIcon): array
    {
        $primaryImg = $p->images->firstWhere('is_primary', true) ?? $p->images->first();

        return [
            'title' => $p->name,
            'href' => $p->publicUrl(),
            'price' => $p->effectiveFromPrice(),
            'compare_at_price' => $p->compare_at_price ? (float) $p->compare_at_price : null,
            'is_from_price' => $p->options->count() > 1 || str_contains(strtolower($p->short_description ?? ''), 'desde'),
            'image' => MediaPath::resolve($primaryImg?->path),
            'badge' => $p->badge?->name,
            'badge_variant' => $p->badge?->variant ?? 'default',
            'spec' => $p->cost_per_kwh ? number_format((float) $p->cost_per_kwh, 3, ',', '.').' €/kWh' : null,
            'icon' => $defaultIcon,
            'stock_status' => $p->stockStatus(),
            'rank' => $p->rank_order,
            'category' => $p->relationLoaded('category') ? $p->category?->name : null,
        ];
    }
}
