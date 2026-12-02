<?php

namespace App\Enums;

use Spatie\Permission\Middleware\PermissionMiddleware;

/**
 * Daftar permission aplikasi (Modul 5: RBAC dengan Spatie Laravel Permission).
 * Satu-satunya tempat nama permission ditulis; dipakai oleh seeder, route, dan view (@can).
 */
enum Izin: string
{
    // --- Admin ---
    case DashboardAdmin    = 'akses-dashboard-admin';
    case KelolaMasterData  = 'kelola-master-data';   // kategori, paket, menu, opsi, kategori pengeluaran
    case KelolaDiskon      = 'kelola-diskon';
    case KelolaPengeluaran = 'kelola-pengeluaran';
    case KelolaAkunDapur   = 'kelola-akun-dapur';
    case LihatPelanggan    = 'lihat-pelanggan';
    case KelolaPesanan     = 'kelola-pesanan';       // konfirmasi, batalkan, kabari, tandai terima
    case LihatPembayaran   = 'lihat-pembayaran';
    case LihatProduksi     = 'lihat-produksi';
    case LihatLaporan      = 'lihat-laporan';

    // --- Dapur ---
    case DashboardDapur    = 'akses-dashboard-dapur';
    case LihatResep        = 'lihat-resep';
    case ProsesMasakan     = 'proses-masakan';       // mulai masak, siap diantar, cetak label

    // --- Pelanggan ---
    case BuatPesanan          = 'buat-pesanan';
    case LihatPesananSendiri  = 'lihat-pesanan-sendiri';
    case BayarPesanan         = 'bayar-pesanan';     // token Snap, sinkron, batalkan pesanan belum bayar
    case TerimaPesanan        = 'terima-pesanan';

    // --- Bersama ---
    case LihatStruk        = 'lihat-struk';
    case UbahProfilSendiri = 'ubah-profil-sendiri';

    /** Middleware route: ->middleware(Izin::KelolaDiskon->middleware()) */
    public function middleware(): string
    {
        return PermissionMiddleware::using($this->value);
    }

    /** Permission setiap role. */
    public static function untuk(string $role): array
    {
        $bersama = [self::UbahProfilSendiri];

        $peta = [
            'admin' => [
                self::DashboardAdmin, self::KelolaMasterData, self::KelolaDiskon, self::KelolaPengeluaran,
                self::KelolaAkunDapur, self::LihatPelanggan, self::KelolaPesanan, self::LihatPembayaran,
                self::LihatProduksi, self::LihatLaporan, self::LihatStruk,
            ],
            'dapur' => [self::DashboardDapur, self::LihatResep, self::ProsesMasakan],
            'pelanggan' => [
                self::BuatPesanan, self::LihatPesananSendiri, self::BayarPesanan, self::TerimaPesanan, self::LihatStruk,
            ],
        ];

        return array_map(fn (self $i) => $i->value, array_merge($bersama, $peta[$role] ?? []));
    }
}
