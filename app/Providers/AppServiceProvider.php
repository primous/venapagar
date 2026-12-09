<?php

namespace App\Providers;

use App\Actions\CartService;
use App\Enums\Universe;
use App\Models\Badge;
use App\Models\Banner;
use App\Models\Category;
use App\Models\ContactMessage;
use App\Models\DeliverySlot;
use App\Models\Faq;
use App\Models\Invoice;
use App\Models\NewsletterSubscriber;
use App\Models\Order;
use App\Models\PackRule;
use App\Models\Page;
use App\Models\Product;
use App\Models\PromoCode;
use App\Models\Setting;
use App\Models\ShippingZone;
use App\Models\StockAlert;
use App\Models\StoveAdviceRequest;
use App\Models\User;
use App\Models\WinterPlan;
use App\Observers\CategoryObserver;
use App\Observers\OrderObserver;
use App\Observers\SettingObserver;
use App\Policies\AdminOnlyPolicy;
use App\Policies\CatalogPolicy;
use App\Policies\ContentPolicy;
use App\Policies\InvoicePolicy;
use App\Policies\OrderPolicy;
use App\Support\CurrentUniverse;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Model::shouldBeStrict(! app()->isProduction());

        Category::observe(CategoryObserver::class);
        Order::observe(OrderObserver::class);
        Setting::observe(SettingObserver::class);

        Gate::policy(Category::class, CatalogPolicy::class);
        Gate::policy(Product::class, CatalogPolicy::class);
        Gate::policy(Badge::class, CatalogPolicy::class);
        Gate::policy(Order::class, OrderPolicy::class);
        Gate::policy(Invoice::class, InvoicePolicy::class);
        Gate::policy(DeliverySlot::class, CatalogPolicy::class);
        Gate::policy(ShippingZone::class, ContentPolicy::class);
        Gate::policy(PromoCode::class, ContentPolicy::class);
        Gate::policy(PackRule::class, ContentPolicy::class);
        Gate::policy(WinterPlan::class, ContentPolicy::class);
        Gate::policy(Banner::class, ContentPolicy::class);
        Gate::policy(Page::class, ContentPolicy::class);
        Gate::policy(Faq::class, ContentPolicy::class);
        Gate::policy(ContactMessage::class, ContentPolicy::class);
        Gate::policy(StoveAdviceRequest::class, ContentPolicy::class);
        Gate::policy(NewsletterSubscriber::class, ContentPolicy::class);
        Gate::policy(StockAlert::class, ContentPolicy::class);
        Gate::policy(User::class, AdminOnlyPolicy::class);
        Gate::policy(Setting::class, AdminOnlyPolicy::class);

        RateLimiter::for('forms', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        RateLimiter::for('checkout', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        RateLimiter::for('analytics', function (Request $request) {
            return Limit::perMinute(120)->by($request->ip());
        });

        RateLimiter::for('auth', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        View::composer('components.layout.app', function ($view): void {
            $universe = CurrentUniverse::get();

            $navCategories = [];
            if (Schema::hasTable('categories')) {
                $navCategories = Cache::remember("nav.categories.{$universe->value}", 3600, function () use ($universe) {
                    return Category::query()
                        ->forUniverse($universe)
                        ->active()
                        ->get()
                        ->map(fn (Category $cat) => [
                            'name' => $cat->name,
                            'slug' => $cat->slug,
                            'href' => $universe === Universe::Ps5
                                ? url('/ps5/c/'.$cat->slug)
                                : url('/c/'.$cat->slug),
                        ])
                        ->all();
                });
            }

            $view->with([
                'navCategories' => $navCategories,
                'cartCount' => app(CartService::class)->count(),
            ]);
        });
    }
}
