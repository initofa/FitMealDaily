<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\GoogleProvider;

class GoogleController extends Controller
{
    /** Provider dibangun dari config/google.php (tidak perlu mengubah config/services.php). */
    private function provider()
    {
        return Socialite::buildProvider(GoogleProvider::class, [
            'client_id'     => config('google.client_id'),
            'client_secret' => config('google.client_secret'),
            'redirect'      => config('google.redirect') ?: route('google.callback'),
        ]);
    }

    public function redirect()
    {
        if (! config('google.client_id') || ! config('google.client_secret')) {
            return redirect()->route('login')->withErrors(['email' => 'Login Google belum dikonfigurasi (GOOGLE_CLIENT_ID / GOOGLE_CLIENT_SECRET).']);
        }

        return $this->provider()->redirect();   // state OAuth (anti-CSRF) ditangani Socialite
    }

    public function callback()
    {
        try {
            $g = $this->provider()->user();     // memvalidasi state
        } catch (\Throwable $e) {
            report($e);
            return redirect()->route('login')->withErrors(['email' => 'Login Google gagal. Silakan coba lagi.']);
        }

        $email = strtolower((string) $g->getEmail());
        $terverifikasi = (bool) ($g->user['email_verified'] ?? $g->user['verified_email'] ?? false);

        if (! $email || ! $terverifikasi) {
            return redirect()->route('login')->withErrors(['email' => 'Email Google Anda belum terverifikasi.']);
        }

        $user = User::where('google_id', $g->getId())->first() ?? User::where('email', $email)->first();

        if ($user) {
            // Akun staf (admin/dapur) hanya boleh login dengan email & password.
            if (! $user->isPelanggan()) {
                return redirect()->route('login')->withErrors(['email' => 'Akun staf masuk memakai email & password.']);
            }
            if (! $user->aktif) {
                return redirect()->route('login')->withErrors(['email' => 'Akun Anda dinonaktifkan.']);
            }
            $user->update(['google_id' => $g->getId(), 'avatar' => $g->getAvatar()]);
        } else {
            // Pengguna baru lewat Google selalu role pelanggan.
            $user = User::create([
                'name'      => $g->getName() ?: $email,
                'email'     => $email,
                'google_id' => $g->getId(),
                'avatar'    => $g->getAvatar(),
                'role'      => 'pelanggan',
                'aktif'     => true,
            ]);
            $user->forceFill(['email_verified_at' => now()])->save();
        }

        Auth::login($user, true);
        request()->session()->regenerate();

        if (! $user->no_wa) {
            return redirect()->route('akun.edit')->with('error', 'Lengkapi nomor WhatsApp aktif Anda sebelum memesan.');
        }

        return redirect()->route('dashboard');
    }
}
