<?php

namespace App\Providers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use App\Models\Category;
use App\Models\Cart;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
{
    view()->composer('*', function ($view) {
        if (Auth::check()) {
            $cartQuantity = Cart::where('user_id', Auth::id())->sum('quantity');
        } else {
            $cartQuantity = 0;
        }

        $view->with('cartQuantity', $cartQuantity);
    });
}
}
