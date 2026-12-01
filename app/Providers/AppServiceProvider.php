<?php

namespace App\Providers;

use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\ServiceProvider;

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
        \Illuminate\Pagination\Paginator::defaultView('partials.pagination');
        \Illuminate\Pagination\Paginator::defaultSimpleView('partials.pagination');

        // Paginasi untuk Collection (daftar yang dibangun dari ->get()): $koleksi->paginateFm(10)
        if (! Collection::hasMacro('paginateFm')) {
            Collection::macro('paginateFm', function (int $perPage = 10, string $pageName = 'page') {
                /** @var Collection $this */
                $page = max(1, (int) request()->query($pageName, 1));

                return new LengthAwarePaginator(
                    $this->forPage($page, $perPage)->values(),
                    $this->count(),
                    $perPage,
                    $page,
                    ['path' => request()->url(), 'query' => request()->query(), 'pageName' => $pageName]
                );
            });
        }
    }
}
