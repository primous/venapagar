<?php

namespace App\Http\Controllers;

use App\Enums\Universe;
use App\Models\Category;
use App\Models\Faq;
use App\Models\Product;
use App\Models\ProductReview;
use App\Support\MediaPath;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function category(Request $request, string $slug): View
    {
        $universe = $request->is('ps5', 'ps5/*') ? Universe::Ps5 : Universe::Lena;

        $category = Category::query()
            ->forUniverse($universe)
            ->active()
            ->where('slug', $slug)
            ->firstOrFail();

        return $this->renderListing($request, $universe, $category->name, $category->description, $category->id);
    }

    public function search(Request $request): View
    {
        $universe = $request->is('ps5', 'ps5/*') ? Universe::Ps5 : Universe::Lena;
        $term = trim((string) $request->query('q', ''));
        $catSlug = trim((string) $request->query('categoria', ''));

        $categoryId = null;
        if ($catSlug !== '') {
            $categoryId = Category::query()->forUniverse($universe)->where('slug', $catSlug)->value('id');
        }

        $title = $term !== '' ? "Resultados para «{$term}»" : 'Catálogo '.$universe->label();

        return $this->renderListing($request, $universe, $title, null, $categoryId, $term);
    }

    public function product(Request $request, string $slug): View
    {
        $universe = $request->is('ps5', 'ps5/*') ? Universe::Ps5 : Universe::Lena;

        $product = Product::query()
            ->forUniverse($universe)
            ->active()
            ->with(['category', 'options', 'images', 'badge', 'reviews'])
            ->where('slug', $slug)
            ->firstOrFail();

        $primaryImage = MediaPath::resolve(($product->images->firstWhere('is_primary', true) ?? $product->images->first())?->path);

        $reviews = $product->reviews;
        $reviewsCount = $reviews->count();
        // No invented score or breakdown when a product has no approved reviews yet.
        $averageRating = $reviewsCount > 0 ? round((float) $reviews->avg('rating'), 1) : 0.0;
        $breakdown = [];
        foreach ([5, 4, 3, 2, 1] as $star) {
            $starCount = $reviews->where('rating', $star)->count();
            $breakdown[$star] = [
                'count' => $starCount,
                'percent' => $reviewsCount > 0 ? (int) round(($starCount / $reviewsCount) * 100) : 0,
            ];
        }

        $categoryUrl = $universe === Universe::Ps5
            ? url('/ps5/c/'.$product->category->slug)
            : url('/c/'.$product->category->slug);

        $jsonLd = [
            '@context' => 'https://schema.org',
            '@type' => 'Product',
            'name' => $product->name,
            'description' => $product->short_description ?: $product->name,
            'offers' => [
                '@type' => 'Offer',
                'priceCurrency' => 'EUR',
                'price' => number_format($product->effectiveFromPrice(), 2, '.', ''),
                'availability' => $product->stockStatus() === 'out_of_stock'
                    ? 'https://schema.org/OutOfStock'
                    : 'https://schema.org/InStock',
            ],
        ];
        if ($reviewsCount > 0) {
            $jsonLd['aggregateRating'] = [
                '@type' => 'AggregateRating',
                'ratingValue' => number_format($averageRating, 1, '.', ''),
                'reviewCount' => $reviewsCount,
            ];
        }

        $related = Product::query()
            ->forUniverse($universe)
            ->active()
            ->with(['options', 'images', 'badge', 'category'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderByDesc('is_featured')
            ->orderBy('position')
            ->take(6)
            ->get()
            ->map(function (Product $p) use ($universe) {
                $img = $p->images->firstWhere('is_primary', true) ?? $p->images->first();

                return [
                    'title' => $p->name,
                    'href' => $p->publicUrl(),
                    'price' => $p->effectiveFromPrice(),
                    'is_from_price' => $p->options->count() > 1,
                    'image' => MediaPath::resolve($img?->path),
                    'badge' => $p->badge?->name,
                    'spec' => $p->cost_per_kwh ? number_format((float) $p->cost_per_kwh, 3, ',', '.').' €/kWh' : null,
                    'icon' => $universe === Universe::Ps5 ? 'gamepad' : 'flame',
                    'stock_status' => $p->stockStatus(),
                    'category' => $p->category?->name,
                ];
            })
            ->all();

        // Long-form product page for every product; editorial blocks come from App\Support\ProductPageContent.
        $faqs = Faq::query()
            ->active()
            ->where(fn ($q) => $q->whereNull('universe')->orWhere('universe', $universe->value))
            ->get()
            ->map(fn (Faq $f) => ['question' => $f->question, 'answer' => $f->answer])
            ->all();

        // Side-by-side comparison: this product and up to two neighbours of the same category.
        $compare = Product::query()
            ->forUniverse($universe)
            ->active()
            ->with(['options', 'images'])
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderBy('position')
            ->take(2)
            ->get()
            ->prepend($product)
            ->map(fn (Product $p) => [
                'current' => $p->is($product),
                'name' => $p->name,
                'href' => $p->publicUrl(),
                'image' => MediaPath::resolve(($p->images->firstWhere('is_primary', true) ?? $p->images->first())?->path),
                'price' => $p->effectiveFromPrice(),
                'from' => $p->options->count() > 1,
                'price_per_kg' => $p->price_per_kg ? (float) $p->price_per_kg : null,
                'cost_per_kwh' => $p->cost_per_kwh ? (float) $p->cost_per_kwh : null,
                'weight' => $universe === Universe::Lena ? ($p->options->min('weight_kg') ?: $p->weight_kg) : null,
                'formats' => $p->options->count(),
            ])
            ->all();

        return view('pages.product-detail', [
            'universe' => $universe->value,
            'product' => $product,
            'primaryImage' => $primaryImage,
            'categoryUrl' => $categoryUrl,
            'jsonLd' => $jsonLd,
            'related' => $related,
            'faqs' => $faqs,
            'compare' => $compare,
            'reviews' => $reviews,
            'reviewSummary' => [
                'average' => $averageRating,
                'count' => $reviewsCount,
                'breakdown' => $breakdown,
            ],
        ]);
    }

    public function storeReview(Request $request, Product $product): RedirectResponse
    {
        if (filled($request->input('_hp_website'))) {
            return redirect($product->publicUrl().'#opiniones');
        }

        $validated = $request->validate([
            'author_name' => ['required', 'string', 'max:80'],
            'author_city' => ['nullable', 'string', 'max:80'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'title' => ['required', 'string', 'max:120'],
            'body' => ['required', 'string', 'min:10', 'max:1200'],
        ]);

        ProductReview::query()->create([
            'product_id' => $product->id,
            'author_name' => $validated['author_name'],
            'author_city' => $validated['author_city'] ?? null,
            'rating' => (int) $validated['rating'],
            'title' => $validated['title'],
            'body' => $validated['body'],
            'is_verified' => false,
            'is_approved' => true,
            'reviewed_at' => now()->toDateString(),
        ]);

        return redirect($product->publicUrl().'#opiniones')
            ->with('review_status', '¡Gracias! Tu opinión se ha publicado correctamente.');
    }

    private function renderListing(
        Request $request,
        Universe $universe,
        string $title,
        ?string $description,
        ?int $categoryId = null,
        string $term = '',
    ): View {
        $query = Product::query()
            ->forUniverse($universe)
            ->active()
            ->with(['options', 'images', 'badge', 'category'])
            ->when($categoryId, fn ($q) => $q->where('category_id', $categoryId))
            ->when($term !== '', fn ($q) => $q->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('short_description', 'like', "%{$term}%");
            }));

        match ($request->query('orden', 'featured')) {
            'price_asc' => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            default => $query->orderByDesc('is_featured')->orderBy('position'),
        };

        $paginated = $query->paginate(24)->through(function (Product $p) use ($universe) {
            $primaryImg = $p->images->firstWhere('is_primary', true) ?? $p->images->first();

            return [
                'title' => $p->name,
                'href' => $p->publicUrl(),
                'price' => $p->effectiveFromPrice(),
                'compare_at_price' => $p->compare_at_price ? (float) $p->compare_at_price : null,
                'is_from_price' => $p->options->count() > 1,
                'image' => MediaPath::resolve($primaryImg?->path),
                'badge' => $p->badge?->name,
                'spec' => $p->cost_per_kwh ? number_format((float) $p->cost_per_kwh, 3, ',', '.').' €/kWh' : null,
                'icon' => $universe === Universe::Ps5 ? 'gamepad' : 'flame',
                'stock_status' => $p->stockStatus(),
                'rank' => $p->rank_order,
                'category' => $p->category?->name,
            ];
        });

        $filterCategories = Category::query()
            ->forUniverse($universe)
            ->active()
            ->withCount(['products' => fn ($q) => $q->active()])
            ->get()
            ->map(fn (Category $cat) => [
                'name' => $cat->name,
                'slug' => $cat->slug,
                'count' => $cat->products_count,
                'image' => MediaPath::resolve($cat->image),
                'href' => $universe === Universe::Ps5 ? url('/ps5/c/'.$cat->slug) : url('/c/'.$cat->slug),
                'active' => $cat->id === $categoryId,
            ])->all();

        return view('pages.category', [
            'universe' => $universe->value,
            'pageTitle' => $title.' — VenaPagar',
            'pageDescription' => $description ?: $title,
            'categoryName' => $title,
            'categoryDescription' => $description,
            'filterCategories' => $filterCategories,
            'products' => $paginated,
            'isSearch' => $term !== '' || $categoryId === null,
            'searchTerm' => $term,
        ]);
    }
}
