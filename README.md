# JejakMesin - Aplikasi Pencatatan Riwayat Servis Kendaraan

Tugas Akhir Praktikum Pemrograman Dasar 2026 (PHP)

## Keterangan Singkat
JejakMesin adalah aplikasi web untuk mencatat riwayat servis kendaraan, mulai dari tanggal,
layanan, hingga odometer, dan menampilkannya per kendaraan.

## Fitur
- Daftar kendaraan (motor/mobil) dengan validasi plat nomor
- Pencatatan servis: layanan (termasuk layanan lainnya yang dideskripsikan sendiri), odometer, tanggal, catatan
- Riwayat servis per kendaraan
- Pengingat servis berikutnya (Normal / Segera / Lewat jadwal)

## Penerapan Modul
| Modul | Penerapan | Lokasi |
|---|---|---|
| 1 - Variabel, Tipe Data, Array | Konstanta, array asosiatif katalog layanan | `includes/functions.php` |
| 2 - Pengkondisian | Validasi input, status jadwal (if/elseif, switch) | `index.php`, `includes/functions.php` |
| 3 - Perulangan | foreach/for untuk riwayat, filter, statistik | `index.php`, `includes/functions.php` |
| 4 - Function & Method | `hitungJadwal()`, `servisKendaraan()`, `validasiTanggal()`, dll | `includes/functions.php` |
| 5 & 6 - OOP I & II | Abstract class `Kendaraan`, turunan `Motor` & `Mobil` (polymorphism), encapsulation, getter/setter, class `Servis` | `includes/classes.php` |
| 8 - GUI | HTML + CSS (form, checkbox, select, date, kartu) | `index.php`, `assets/style.css` |

## Cara Menjalankan
1. Taruh folder project di `xampp/htdocs/`
2. Start Apache
3. Buka `http://localhost/TA_PROGDAS_MARCELLINUSARYADHARMACETTA_21120126130047_JEJAKMESIN/index.php`
