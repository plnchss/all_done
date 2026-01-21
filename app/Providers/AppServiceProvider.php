<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Auth;
use Illuminate\Pagination\Paginator; // Важно для работы пагинации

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
        /**
         * Пункт 20: Директива для выделения вещей владельца.
         * Используется как: @mything($thing) ... @endmything
         */
        Blade::if('mything', function ($thing) {
            return Auth::check() && Auth::id() === $thing->master;
        });

        /**
         * Пункт 21: Директива для выделения текущей вкладки в шапке.
         * Используется в class: <a class="nav-link @active('home')">
         */
        Blade::directive('active', function ($expression) {
            return "<?php echo request()->routeIs($expression) ? 'active fw-bold' : ''; ?>";
        });

        /**
         * Пункт 22: Директива для стилевого выделения вещей в спец. местах.
         * Используется в style: <div style="@statusstyle($thing->isInSpecialPlace())">
         */
        Blade::directive('statusstyle', function ($expression) {
            return "<?php 
                if ($expression == 'repair') {
                    echo 'border-left: 5px solid #dc3545; background-color: #fff5f5;';
                } elseif ($expression == 'work') {
                    echo 'border-left: 5px solid #fd7e14; background-color: #fffaf0;';
                }
            ?>";
        });

        /**
         * Исправление гигантских стрелок пагинации.
         * Принудительно используем стили Bootstrap 5 вместо Tailwind.
         */
        Paginator::useBootstrapFive();
    }
}