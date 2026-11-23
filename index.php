<?php
/**
 * JejakMesin - Aplikasi Pencatatan Riwayat Servis Kendaraan
 * Tugas Akhir Praktikum Pemrograman Dasar 2026
 *
 * Modul: 1 Variabel/Array, 2 Pengkondisian, 3 Perulangan,
 *        4 Function & Method, 5-6 OOP, 8 GUI (PHP + HTML + CSS)
 */

// Class dimuat SEBELUM session_start agar object bisa disimpan di session
require_once __DIR__ . '/includes/classes.php';
require_once __DIR__ . '/includes/functions.php';
session_start();

if (!isset($_SESSION['kendaraan'])) {
    $_SESSION['kendaraan']    = [];
    $_SESSION['servis']       = [];
    $_SESSION['id_kendaraan'] = 1;
    $_SESSION['id_servis']    = 1;
}

// ---------- PROSES AKSI ----------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $aksi = $_POST['aksi'] ?? '';

    if ($aksi === 'tambah_kendaraan') {
        $jenis = $_POST['jenis'] ?? '';
        $plat  = strtoupper(trim($_POST['plat'] ?? ''));
        $merek = trim($_POST['merek'] ?? '');
        $tahun = (int) ($_POST['tahun'] ?? 0);

        $platSudahAda = false;
        foreach ($_SESSION['kendaraan'] as $k) {
            if ($k->getPlat() === $plat) {
                $platSudahAda = true;
            }
        }

        if (!in_array($jenis, ['motor', 'mobil'], true)) {
            setPesan('error', 'Jenis kendaraan tidak valid!');
        } elseif (!preg_match('/^[A-Z]{1,2} ?\d{1,4} ?[A-Z]{0,3}$/', $plat)) {
            setPesan('error', 'Format plat nomor tidak valid (contoh: H 1234 AB).');
        } elseif ($platSudahAda) {
            setPesan('error', 'Plat nomor sudah terdaftar!');
        } elseif ($merek === '' || mb_strlen($merek) > 30) {
            setPesan('error', 'Merek/model wajib diisi (maksimal 30 karakter)!');
        } elseif ($tahun < 1980 || $tahun > (int) date('Y')) {
            setPesan('error', 'Tahun kendaraan tidak valid!');
        } else {
            $id = $_SESSION['id_kendaraan']++;
            $_SESSION['kendaraan'][$id] = buatKendaraan($jenis, $id, $plat, $merek, $tahun);
            setPesan('sukses', "Kendaraan {$plat} ({$merek}) berhasil didaftarkan.");
        }
    } elseif ($aksi === 'simpan') {
        $idK      = (int) ($_POST['kendaraan'] ?? 0);
        $layanan  = bersihkanLayanan($_POST['layanan'] ?? []);
        $layananLain = trim($_POST['layanan_lain'] ?? '');
        $tanggal  = $_POST['tanggal'] ?? '';
        $odometer = (int) ($_POST['odometer'] ?? -1);
        $catatan  = trim($_POST['catatan'] ?? '');

        if (!isset($_SESSION['kendaraan'][$idK])) {
            setPesan('error', 'Pilih kendaraan terlebih dahulu!');
        } elseif (empty($layanan) && $layananLain === '') {
            setPesan('error', 'Pilih minimal satu layanan atau isi layanan lainnya!');
        } elseif (mb_strlen($layananLain) > MAKS_LAYANAN_LAIN) {
            setPesan('error', 'Deskripsi layanan lainnya maksimal ' . MAKS_LAYANAN_LAIN . ' karakter!');
        } elseif (!validasiTanggal($tanggal) || hitungSisaHari($tanggal) > 0) {
            setPesan('error', 'Tanggal servis tidak valid atau melebihi hari ini!');
        } elseif ($odometer < 0 || $odometer < $_SESSION['kendaraan'][$idK]->getOdometer()) {
            setPesan('error', 'Odometer tidak valid (tidak boleh kurang dari ' . formatAngka($_SESSION['kendaraan'][$idK]->getOdometer()) . ' km)!');
        } elseif (mb_strlen($catatan) > 100) {
            setPesan('error', 'Catatan maksimal 100 karakter!');
        } else {
            $kendaraan = $_SESSION['kendaraan'][$idK];
            $id = $_SESSION['id_servis']++;
            $_SESSION['servis'][$id] = new Servis($id, $idK, $tanggal, $odometer, $catatan, $layanan, $layananLain);
            $kendaraan->setOdometer($odometer);
            setPesan('sukses', 'Servis ' . $kendaraan->getPlat() . ' berhasil dicatat.');
        }
    } elseif ($aksi === 'hapus_servis') {
        $id = (int) ($_POST['id'] ?? 0);
        if (isset($_SESSION['servis'][$id])) {
            unset($_SESSION['servis'][$id]);
            setPesan('sukses', 'Catatan servis dihapus.');
        }
    } elseif ($aksi === 'hapus_kendaraan') {
        $id = (int) ($_POST['id'] ?? 0);
        if (isset($_SESSION['kendaraan'][$id])) {
            unset($_SESSION['kendaraan'][$id]);
            foreach ($_SESSION['servis'] as $idServis => $servis) {
                if ($servis->getIdKendaraan() === $id) {
                    unset($_SESSION['servis'][$idServis]);
                }
            }
            setPesan('sukses', 'Kendaraan beserta riwayat servisnya dihapus.');
        }
    } elseif ($aksi === 'reset') {
        $_SESSION['kendaraan']    = [];
        $_SESSION['servis']       = [];
        $_SESSION['id_kendaraan'] = 1;
        $_SESSION['id_servis']    = 1;
        setPesan('sukses', 'Semua data direset.');
    }

    header('Location: index.php');
    exit;
}

$pesan    = $_SESSION['pesan'] ?? null;
unset($_SESSION['pesan']);

// ---------- DATA TAMPILAN ----------
$daftarKendaraan = array_values($_SESSION['kendaraan']);
$semuaServis     = $_SESSION['servis'];

$perluServis = 0;
foreach ($daftarKendaraan as $k) {
    $jadwal = hitungJadwal($k, servisKendaraan($semuaServis, $k->getId())[0] ?? null);
    if ($jadwal !== null && $jadwal['status'] !== 'normal') {
        $perluServis++;
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>JejakMesin - Pencatatan Riwayat Servis Kendaraan</title>
    <link rel="stylesheet" href="assets/style.css">
</head>
<body>
<header>
    <h1>🔧 JejakMesin</h1>
    <p>Pencatatan Riwayat Servis Kendaraan</p>
</header>

<main>
    <?php if ($pesan !== null): ?>
        <div class="alert <?= e($pesan['tipe']) ?>"><?= e($pesan['teks']) ?></div>
    <?php endif; ?>

    <section class="stats">
        <div class="stat"><span><?= count($daftarKendaraan) ?></span>Kendaraan</div>
        <div class="stat"><span><?= count($semuaServis) ?></span>Catatan servis</div>
        <div class="stat"><span><?= $perluServis ?></span>Perlu servis</div>
    </section>

    <div class="grid">
        <div>
            <section class="card">
                <h2>Daftarkan Kendaraan</h2>
                <form method="post" action="index.php">
                    <input type="hidden" name="aksi" value="tambah_kendaraan">

                    <label for="jenis">Jenis</label>
                    <select id="jenis" name="jenis">
                        <option value="motor">Motor</option>
                        <option value="mobil">Mobil</option>
                    </select>

                    <label for="plat">Plat Nomor</label>
                    <input type="text" id="plat" name="plat" maxlength="12" placeholder="H 1234 AB" required>

                    <label for="merek">Merek / Model</label>
                    <input type="text" id="merek" name="merek" maxlength="30" placeholder="Honda Beat" required>

                    <label for="tahun">Tahun</label>
                    <input type="number" id="tahun" name="tahun" min="1980" max="<?= date('Y') ?>" value="<?= date('Y') - 3 ?>" required>

                    <button type="submit" class="btn primary">Simpan Kendaraan</button>
                </form>
            </section>

            <section class="card">
                <h2>Catat Servis</h2>
                <?php if (empty($daftarKendaraan)): ?>
                    <p class="kosong">Daftarkan kendaraan terlebih dahulu.</p>
                <?php else: ?>
                    <form method="post" action="index.php">
                        <label for="kendaraan">Kendaraan</label>
                        <select id="kendaraan" name="kendaraan">
                            <?php foreach ($daftarKendaraan as $k): ?>
                                <option value="<?= $k->getId() ?>"><?= e($k->getPlat()) ?> - <?= e($k->getMerek()) ?></option>
                            <?php endforeach; ?>
                        </select>

                        <label>Layanan</label>
                        <?php foreach (LAYANAN as $kode => $info): ?>
                            <label class="check">
                                <input type="checkbox" name="layanan[]" value="<?= e($kode) ?>"> <?= e($info['nama']) ?>
                            </label>
                        <?php endforeach; ?>

                        <label for="layanan_lain">Layanan Lainnya (isi sendiri)</label>
                        <input type="text" id="layanan_lain" name="layanan_lain" maxlength="<?= MAKS_LAYANAN_LAIN ?>" placeholder="Contoh: Ganti lampu depan">

                        <label for="tanggal">Tanggal Servis</label>
                        <input type="date" id="tanggal" name="tanggal" max="<?= date('Y-m-d') ?>" value="<?= date('Y-m-d') ?>">

                        <label for="odometer">Odometer (km)</label>
                        <input type="number" id="odometer" name="odometer" min="0" value="0">

                        <label for="catatan">Catatan</label>
                        <input type="text" id="catatan" name="catatan" maxlength="100" placeholder="Opsional">

                        <input type="hidden" name="aksi" value="simpan">
                        <button type="submit" class="btn primary">Simpan Servis</button>
                    </form>
                <?php endif; ?>
            </section>
        </div>

        <div>
            <section class="card">
                <h2>Kendaraan &amp; Riwayat Servis</h2>

                <?php if (empty($daftarKendaraan)): ?>
                    <p class="kosong">Belum ada kendaraan terdaftar.</p>
                <?php endif; ?>

                <?php foreach ($daftarKendaraan as $k): ?>
                    <?php
                    $riwayat = servisKendaraan($semuaServis, $k->getId());
                    $jadwal  = hitungJadwal($k, $riwayat[0] ?? null);
                    ?>
                    <article class="kendaraan">
                        <div class="kepala">
                            <div>
                                <h3><?= $k->getIkon() ?> <?= e($k->getPlat()) ?> <small><?= e($k->getJenis()) ?></small></h3>
                                <p><?= e($k->getMerek()) ?> &middot; <?= $k->getTahun() ?> (<?= $k->getUmur() ?> tahun) &middot; <?= e(formatAngka($k->getOdometer())) ?> km</p>
                            </div>
                            <form method="post" action="index.php" onsubmit="return confirm('Hapus kendaraan beserta riwayatnya?');">
                                <input type="hidden" name="aksi" value="hapus_kendaraan">
                                <input type="hidden" name="id" value="<?= $k->getId() ?>">
                                <button type="submit" class="btn small danger">Hapus</button>
                            </form>
                        </div>

                        <?php if ($jadwal === null): ?>
                            <p class="jadwal normal">Belum ada riwayat servis.</p>
                        <?php else: ?>
                            <p class="jadwal <?= e($jadwal['status']) ?>">
                                Servis berikutnya: <strong><?= e(formatTanggal($jadwal['tanggal'])) ?></strong>
                                atau <strong><?= e(formatAngka($jadwal['km'])) ?> km</strong>
                                <?php if ($jadwal['status'] === 'lewat'): ?>
                                    &mdash; lewat <?= abs($jadwal['sisa']) ?> hari!
                                <?php elseif ($jadwal['status'] === 'segera'): ?>
                                    &mdash; <?= $jadwal['sisa'] ?> hari lagi, segera servis.
                                <?php endif; ?>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($riwayat)): ?>
                            <details>
                                <summary>Riwayat servis (<?= count($riwayat) ?>)</summary>
                                <?php foreach ($riwayat as $s): ?>
                                    <div class="servis">
                                        <div class="baris">
                                            <strong><?= e(formatTanggal($s->getTanggal())) ?></strong>
                                            <span><?= e(formatAngka($s->getOdometer())) ?> km</span>
                                        </div>
                                        <ul>
                                            <?php foreach ($s->getLayanan() as $kode): ?>
                                                <li><?= e(LAYANAN[$kode]['nama']) ?></li>
                                            <?php endforeach; ?>
                                            <?php if ($s->getLayananLain() !== ''): ?>
                                                <li><?= e($s->getLayananLain()) ?></li>
                                            <?php endif; ?>
                                        </ul>
                                        <?php if ($s->getCatatan() !== ''): ?>
                                            <p class="catatan">Catatan: <?= e($s->getCatatan()) ?></p>
                                        <?php endif; ?>
                                        <form method="post" action="index.php" onsubmit="return confirm('Hapus catatan servis ini?');">
                                            <input type="hidden" name="aksi" value="hapus_servis">
                                            <input type="hidden" name="id" value="<?= $s->getId() ?>">
                                            <button type="submit" class="btn small danger">Hapus catatan</button>
                                        </form>
                                    </div>
                                <?php endforeach; ?>
                            </details>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>

                <?php if (!empty($daftarKendaraan)): ?>
                    <form method="post" action="index.php" onsubmit="return confirm('Reset semua data?');">
                        <input type="hidden" name="aksi" value="reset">
                        <button type="submit" class="btn danger">Reset Semua Data</button>
                    </form>
                <?php endif; ?>
            </section>
        </div>
    </div>
</main>

<footer>Tugas Akhir Progdas 2026 &middot; JejakMesin</footer>
</body>
</html>
