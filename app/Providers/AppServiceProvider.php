<?php

namespace App\Providers;

use App\Enums\Izin;
use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;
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
        // Modul 7: di production (mis. Vercel) semua URL dipaksa https agar CSS/JS tidak diblokir (mixed content).
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }

        // {dapur} pada route admin hanya boleh menunjuk akun ber-role dapur
        // (mencegah admin tanpa sengaja/sengaja mengubah akun role lain lewat URL: BFLA/IDOR).
        Route::bind('dapur', fn (string $id) => User::role('dapur')->findOrFail($id));

        // Gate (Modul 6): permission + pemeriksaan data target.
        Gate::define('ubah-akun-dapur', fn (User $admin, User $target) => $admin->can(Izin::KelolaAkunDapur->value) && $target->hasRole('dapur'));

        Paginator::defaultView('partials.pagination');
        Paginator::defaultSimpleView('partials.pagination');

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

        // Kustomisasi email reset password ke Bahasa Indonesia untuk FitMeal Daily
        ResetPassword::toMailUsing(function (object $notifiable, string $token) {
            $url = url(route('password.reset', [
                'token' => $token,
                'email' => $notifiable->getEmailForPasswordReset(),
            ], false));

            $expireMinutes = config('auth.passwords.' . config('auth.defaults.passwords') . '.expire');

            return (new MailMessage)
                ->subject('Atur Ulang Password - FitMeal Daily')
                ->greeting('Halo, ' . ($notifiable->name ?? 'Pelanggan FitMeal Daily') . '!')
                ->line('Kami menerima permintaan untuk mengatur ulang password akun FitMeal Daily Anda.')
                ->action('Atur Ulang Password', $url)
                ->line("Tautan reset password ini akan kedaluwarsa dalam {$expireMinutes} menit.")
                ->line('Jika Anda tidak merasa mengajukan permintaan ini, abaikan saja email ini dan akun Anda tetap aman.')
                ->salutation("Salam sehat,\nTim FitMeal Daily");
        });
    }
}