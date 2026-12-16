<?php

namespace App\Http\Controllers;

use App\Enums\Universe;
use App\Models\Product;
use App\Support\MediaPath;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class ProductFeedController extends Controller
{
    public function index(Request $request): Response
    {
        $universeParam = $request->query('universo');
        $universe = Universe::tryFrom((string) $universeParam);

        $query = Product::query()
            ->active()
            ->with(['category', 'options', 'images'])
            ->orderBy('universe')
            ->orderBy('position')
            ->orderBy('id');

        if ($universe) {
            $query->forUniverse($universe);
        }

        $items = $query->get()->map(function (Product $product): ?array {
            $primary = $product->images->firstWhere('is_primary', true) ?? $product->images->first();
            $primaryPath = MediaPath::resolve($primary?->path);
            if (! $primaryPath) {
                return null;
            }

            $additionalImages = $product->images
                ->reject(fn ($img) => $primary && $img->id === $primary->id)
                ->map(fn ($img) => MediaPath::resolve($img->path))
                ->filter()
                ->unique()
                ->take(9)
                ->map(fn (string $path) => url($path))
                ->values()
                ->all();

            $defaultOption = $product->options->first();
            $price = (float) ($defaultOption?->price ?? $product->base_price);
            $weightKg = (float) ($defaultOption?->weight_kg ?? $product->weight_kg ?? 0);

            $description = $this->cleanText($product->description ?: $product->short_description ?: $product->name);
            $title = $this->cleanText($product->name);
            $id = $this->cleanText($product->sku ?: 'VP-'.$product->id);

            return [
                'id' => $id,
                'title' => mb_substr($title, 0, 150),
                'description' => mb_substr($description, 0, 5000),
                'link' => $product->publicUrl(),
                'image_link' => url($primaryPath),
                'additional_images' => $additionalImages,
                'availability' => $product->stockStatus() === 'out_of_stock' ? 'out of stock' : 'in stock',
                'price' => number_format($price, 2, '.', '').' EUR',
                'condition' => str_contains(mb_strtolower($product->name), 'reacondicionad') ? 'refurbished' : 'new',
                'brand' => $this->resolveBrand($product),
                'mpn' => $id,
                'product_type' => $this->cleanText(
                    ($product->universe === Universe::Ps5 ? 'PlayStation 5' : 'Leña y Calor')
                    .($product->category?->name ? ' > '.$product->category->name : '')
                ),
                'google_product_category' => $this->resolveGoogleCategory($product),
                'shipping_weight' => $weightKg > 0 ? number_format($weightKg, 2, '.', '').' kg' : null,
                'universe' => $product->universe->value,
            ];
        })->filter()->values()->all();

        return response()
            ->view('product-feed', [
                'items' => $items,
                'universe' => $universe,
            ])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }

    private function resolveBrand(Product $product): string
    {
        $nameLower = mb_strtolower($product->name);
        foreach ([
            'PlayStation' => 'playstation',
            'Sony' => 'sony',
            'Edilkamin' => 'edilkamin',
            'Lacunza' => 'lacunza',
            'Logitech' => 'logitech',
            'PowerA' => 'powera',
            'Victrix' => 'victrix',
        ] as $brand => $needle) {
            if (str_contains($nameLower, $needle)) {
                return $brand;
            }
        }

        return $product->universe === Universe::Ps5 ? 'PlayStation' : 'VenaPagar';
    }

    private function resolveGoogleCategory(Product $product): string
    {
        if ($product->universe === Universe::Ps5) {
            return match ($product->category?->slug) {
                'consolas' => 'Electrónica > Videojuegos > Consolas de videojuegos',
                'juegos' => 'Electrónica > Videojuegos > Software de videojuegos',
                default => 'Electrónica > Videojuegos > Accesorios para videojuegos',
            };
        }

        return match ($product->category?->slug) {
            'estufas' => 'Casa y jardín > Chimeneas y estufas > Estufas',
            'accesorios' => 'Casa y jardín > Chimeneas y estufas > Accesorios para chimeneas',
            default => 'Casa y jardín > Chimeneas y estufas > Combustible para chimeneas',
        };
    }

    private function cleanText(string $value): string
    {
        $text = html_entity_decode(strip_tags($value), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $text) ?? $text;

        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    }
}
