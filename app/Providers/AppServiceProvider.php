<?php

namespace App\Providers;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Menu;
use App\Models\Setting;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $menus = Menu::with('children')
        ->whereNull('parent_id')
        ->orderBy('order')
        ->get();
        $settings = Setting::first();
        // View::share('menus', $menus);
         View::share([
            'menus' => $menus,
            'settings' => $settings,
        ]);
    }
}
