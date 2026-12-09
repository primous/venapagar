<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Filament\Analytics\BrowsersOs;
use App\Filament\Analytics\CheckoutFunnel;
use App\Filament\Analytics\Countries;
use App\Filament\Analytics\Devices;
use App\Filament\Analytics\FormsConversion;
use App\Filament\Analytics\PageTypes;
use App\Filament\Analytics\Sources;
use App\Filament\Analytics\TopPages;
use App\Filament\Analytics\TrafficOverview;
use App\Filament\Analytics\VisitsChart;
use App\Models\AnalyticsFormEvent;
use App\Models\AnalyticsPageView;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AnalyticsTest extends TestCase
{
    use RefreshDatabase;

    private const CHROME = 'Mozilla/5.0 (iPhone; CPU iPhone OS 17_0 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) CriOS/120.0 Mobile/15E148 Safari/604.1';

    public function test_a_page_view_is_stored_with_source_country_and_device(): void
    {
        $this->withHeader('User-Agent', self::CHROME)->postJson('/estadisticas/visita', [
            'path' => '/ps5/p/consola-ps5',
            'title' => 'Consola PS5 — VenaPagar',
            'referrer' => 'https://www.google.es/search?q=ps5',
            'tz' => 'Atlantic/Canary',
            'lang' => 'es-ES',
        ])->assertNoContent();

        $view = AnalyticsPageView::query()->sole();
        $this->assertSame('/ps5/p/consola-ps5', $view->path);
        $this->assertSame('product', $view->page_type);
        $this->assertSame('ps5', $view->universe);
        $this->assertSame('Google', $view->source);
        $this->assertSame('search', $view->source_type);
        $this->assertSame('ES', $view->country);
        $this->assertSame('Canarias', $view->region);
        $this->assertSame('mobile', $view->device);
        $this->assertSame('iOS', $view->os);
        $this->assertTrue((bool) $view->is_entry);
        $this->assertSame(16, strlen($view->visitor_hash));
    }

    public function test_utm_campaigns_are_recognised(): void
    {
        $this->withHeader('User-Agent', self::CHROME)->postJson('/estadisticas/visita', [
            'path' => '/', 'utm_source' => 'facebook', 'utm_medium' => 'cpc', 'utm_campaign' => 'invierno',
        ])->assertNoContent();

        $view = AnalyticsPageView::query()->sole();
        $this->assertSame('Facebook', $view->source);
        $this->assertSame('ads', $view->source_type);
        $this->assertSame('invierno', $view->utm_campaign);
    }

    public function test_robots_and_staff_are_not_counted(): void
    {
        $this->withHeader('User-Agent', 'Googlebot/2.1 (+http://www.google.com/bot.html)')
            ->postJson('/estadisticas/visita', ['path' => '/'])->assertNoContent();

        $admin = User::factory()->create(['role' => UserRole::Admin]);
        $this->actingAs($admin)->withHeader('User-Agent', self::CHROME)
            ->postJson('/estadisticas/visita', ['path' => '/'])->assertNoContent();

        $this->assertSame(0, AnalyticsPageView::query()->count());
    }

    public function test_checkout_steps_are_recorded(): void
    {
        foreach ([[1, 'view'], [2, 'view'], [3, 'view'], [4, 'submit']] as [$step, $action]) {
            $this->withHeader('User-Agent', self::CHROME)
                ->postJson('/estadisticas/formulario', ['form' => 'checkout', 'step' => $step, 'action' => $action])
                ->assertNoContent();
        }

        $this->withHeader('User-Agent', self::CHROME)
            ->postJson('/estadisticas/formulario', ['form' => 'unknown', 'step' => 1])
            ->assertUnprocessable();

        $this->assertSame(4, AnalyticsFormEvent::query()->count());
        $this->assertSame(1, AnalyticsFormEvent::query()->where('action', 'submit')->count());
    }

    public function test_the_statistics_page_shows_the_figures(): void
    {
        foreach (['/', '/c/lena', '/carrito', '/checkout'] as $path) {
            $this->withHeader('User-Agent', self::CHROME)->postJson('/estadisticas/visita', ['path' => $path, 'title' => $path, 'tz' => 'Europe/Madrid']);
        }
        $this->withHeader('User-Agent', self::CHROME)->postJson('/estadisticas/formulario', ['form' => 'checkout', 'step' => 2]);

        $admin = User::factory()->create(['role' => UserRole::Admin]);

        $this->actingAs($admin)->get('/admin/statistiques')->assertOk()->assertSee('Statistiques du site');

        $filters = ['pageFilters' => ['period' => '7d', 'universe' => 'all']];
        Livewire::test(TrafficOverview::class, $filters)->assertSee('Visiteurs uniques')->assertSee('Pages vues');
        Livewire::test(CheckoutFunnel::class, $filters)->assertSee('Formulaire de commande')->assertSee('Étape 2 · Resumen');
        Livewire::test(TopPages::class, $filters)->assertSee('Pages les plus vues')->assertSee('/c/lena');
        Livewire::test(Sources::class, $filters)->assertSee('Origine des visiteurs')->assertSee('Direct');
        Livewire::test(Countries::class, $filters)->assertSee('Espagne')->assertSee('Península y Baleares');
        Livewire::test(VisitsChart::class, $filters)->assertOk();
        Livewire::test(Devices::class, $filters)->assertOk();
        Livewire::test(BrowsersOs::class, $filters)->assertSee('Chrome');
        Livewire::test(PageTypes::class, $filters)->assertSee('Panier');
        Livewire::test(FormsConversion::class, $filters)->assertSee('Conseil poêle');
    }

    public function test_only_admins_and_managers_open_the_statistics(): void
    {
        $prep = User::factory()->create(['role' => UserRole::Preparateur]);
        $this->actingAs($prep)->get('/admin/statistiques')->assertForbidden();

        $manager = User::factory()->create(['role' => UserRole::Gestionnaire]);
        $this->actingAs($manager)->get('/admin/statistiques')->assertOk();
    }
}
