<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasRoles, Notifiable;

    protected $fillable = ['name', 'email', 'password', 'no_wa', 'alamat', 'aktif', 'google_id', 'avatar', 'lat_alamat', 'lng_alamat', 'alamat_diverifikasi_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
            'aktif'             => 'boolean',
            'lat_alamat'        => 'float',
            'lng_alamat'        => 'float',
            'alamat_diverifikasi_at' => 'datetime',
        ];
    }

    // Pengguna Google tidak punya password; hindari null saat proses login password.
    public function getAuthPassword()
    {
        return $this->password ?? '';
    }

    /**
     * Nama role utama (admin | dapur | pelanggan). Role disimpan lewat Spatie Permission;
     * ini hanya pembaca agar kode lama ($user->role) tetap bekerja.
     * Memakai accessor gaya lama karena method bernama role() akan menimpa scope User::role() milik Spatie.
     */
    public function getRoleAttribute(): ?string
    {
        return $this->roles->first()?->name;
    }

    public function isAdmin(): bool     { return $this->hasRole('admin'); }
    public function isDapur(): bool     { return $this->hasRole('dapur'); }
    public function isPelanggan(): bool { return $this->hasRole('pelanggan'); }

    /** Alamat utama sudah dipastikan lewat peta (pin terverifikasi server). */
    public function punyaTitikAlamat(): bool
    {
        return $this->lat_alamat !== null && $this->lng_alamat !== null && $this->alamat_diverifikasi_at !== null;
    }

    public function keranjangItems()
    {
        return $this->hasMany(KeranjangItem::class);
    }

    public function pesanans()
    {
        return $this->hasMany(Pesanan::class);
    }
}
