<?php

namespace App\Http\Controllers;

use App\Enums\Universe;
use App\Models\Category;
use App\Models\Page;
use App\Models\Product;
use Illuminate\Http\Response;

class SitemapController extends Controller
{
    public function index(): Response
    {
        $urls = [
            ['loc' => url('/'), 'priority' => '1.0'],
            ['loc' => url('/plan-invierno'), 'priority' => '0.8'],
            ['loc' => url('/asesoramiento-estufas'), 'priority' => '0.8'],
            ['loc' => url('/contacto'), 'priority' => '0.7'],
            ['loc' => url('/faq'), 'priority' => '0.7'],
        ];

        foreach (Category::query()->forUniverse(Universe::Lena)->active()->get(['slug', 'universe', 'updated_at']) as $cat) {
            $urls[] = [
                'loc' => url('/c/'.$cat->slug),
                'lastmod' => $cat->updated_at?->toAtomString(),
                'priority' => '0.8',
            ];
        }

        foreach (Product::query()->forUniverse(Universe::Lena)->active()->get(['slug', 'universe', 'updated_at']) as $product) {
            $urls[] = [
                'loc' => $product->publicUrl(),
                'lastmod' => $product->updated_at?->toAtomString(),
                'priority' => '0.7',
            ];
        }

        foreach (Page::query()->published()->get(['slug', 'updated_at']) as $page) {
            $urls[] = [
                'loc' => url('/paginas/'.$page->slug),
                'lastmod' => $page->updated_at?->toAtomString(),
                'priority' => '0.5',
            ];
        }

        return response()
            ->view('sitemap', ['urls' => $urls])
            ->header('Content-Type', 'application/xml; charset=UTF-8');
    }
}
