<?php

namespace App\Providers;

use App\Models\Category;
use App\Services\Cart;
use App\Support\Money;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->scoped(Cart::class, fn ($app) => new Cart($app['session.store']));
    }

    public function boot(): void
    {
        Blade::directive('inr', fn ($expr) => "<?php echo e(\\App\\Support\\Money::inr($expr)); ?>");

        View::composer('store.layout', function ($view) {
            $view->with('navCategories', Category::active()->ordered()->take(8)->get(['id', 'name', 'slug']));
            $view->with('cartCount', app(Cart::class)->count());
        });

        Paginator::defaultView('store.pagination');
        Paginator::defaultSimpleView('store.pagination');
    }
}
