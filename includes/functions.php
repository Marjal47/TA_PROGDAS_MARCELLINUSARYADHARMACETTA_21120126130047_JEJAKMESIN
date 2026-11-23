<?php
/**
 * functions.php
 * Modul 1 (Variabel, Tipe Data, Array) : konstanta & array asosiatif (katalog)
 * Modul 2 (Pengkondisian)              : validasi, status jadwal
 * Modul 3 (Perulangan)                 : foreach/for pada riwayat & filter
 * Modul 4 (Function & Method)          : fungsi return & non-return
 */

date_default_timezone_set('Asia/Jakarta');

const NAMA_BULAN = [1 => 'Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];

// Katalog layanan
const LAYANAN = [
    'oli'    => ['nama' => 'Ganti Oli Mesin'],
    'rem'    => ['nama' => 'Servis Rem'],
    'tuneup' => ['nama' => 'Tune Up'],
    'ban'    => ['nama' => 'Ganti / Tambal Ban'],
    'aki'    => ['nama' => 'Cek & Ganti Aki'],
    'umum'   => ['nama' => 'Servis Berkala Umum'],
];

const MAKS_LAYANAN_LAIN = 60;

// ---------- FUNGSI UMUM (return) ----------
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

function formatAngka(int $angka): string
{
    return number_format($angka, 0, ',', '.');
}

function formatTanggal(string $tanggal): string
{
    $d = new DateTimeImmutable($tanggal);
    return $d->format('j') . ' ' . NAMA_BULAN[(int) $d->format('n')] . ' ' . $d->format('Y');
}

function validasiTanggal(string $tanggal): bool
{
    $d = DateTime::createFromFormat('Y-m-d', $tanggal);
    return $d !== false && $d->format('Y-m-d') === $tanggal;
}

function hitungSisaHari(string $tanggal): int
{
    $hariIni = new DateTimeImmutable('today');
    $target  = new DateTimeImmutable($tanggal);
    return (int) $hariIni->diff($target)->format('%r%a');
}

// Pengkondisian (switch): membuat object sesuai jenis kendaraan
function buatKendaraan(string $jenis, int $id, string $plat, string $merek, int $tahun): ?Kendaraan
{
    switch ($jenis) {
        case 'motor':
            return new Motor($id, $plat, $merek, $tahun);
        case 'mobil':
            return new Mobil($id, $plat, $merek, $tahun);
        default:
            return null;
    }
}

// Membersihkan input layanan dari form (hanya kode yang ada di katalog)
function bersihkanLayanan($input): array
{
    $hasil = [];
    if (!is_array($input)) {
        return $hasil;
    }
    foreach ($input as $kode) {
        if (is_string($kode) && isset(LAYANAN[$kode]) && !in_array($kode, $hasil, true)) {
            $hasil[] = $kode;
        }
    }
    return $hasil;
}

// Perulangan: semua servis milik satu kendaraan, terbaru di atas
function servisKendaraan(array $semuaServis, int $idKendaraan): array
{
    $hasil = [];
    foreach ($semuaServis as $servis) {
        if ($servis->getIdKendaraan() === $idKendaraan) {
            $hasil[] = $servis;
        }
    }

    usort($hasil, function (Servis $a, Servis $b): int {
        $banding = strcmp($b->getTanggal(), $a->getTanggal());
        return $banding !== 0 ? $banding : $b->getId() <=> $a->getId();
    });

    return $hasil;
}

// Jadwal servis berikutnya berdasarkan servis terakhir (null jika belum pernah servis)
function hitungJadwal(Kendaraan $kendaraan, ?Servis $terakhir): ?array
{
    if ($terakhir === null) {
        return null;
    }

    $bulan   = $kendaraan->getIntervalBulan();
    $tanggal = (new DateTimeImmutable($terakhir->getTanggal()))->modify("+{$bulan} months")->format('Y-m-d');
    $sisa    = hitungSisaHari($tanggal);

    if ($sisa < 0) {
        $status = 'lewat';
    } elseif ($sisa <= 14) {
        $status = 'segera';
    } else {
        $status = 'normal';
    }

    return [
        'km'      => $terakhir->getOdometer() + $kendaraan->getIntervalKm(),
        'tanggal' => $tanggal,
        'sisa'    => $sisa,
        'status'  => $status,
    ];
}

// ---------- FUNGSI NON-RETURN (void) ----------
function setPesan(string $tipe, string $teks): void
{
    $_SESSION['pesan'] = ['tipe' => $tipe, 'teks' => $teks];
}
