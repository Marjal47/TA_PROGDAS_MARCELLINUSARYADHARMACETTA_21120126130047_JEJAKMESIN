<?php
/**
 * classes.php
 * Modul 5 & 6 (OOP I & II): class, object, constructor, inheritance,
 * abstraction, encapsulation, polymorphism, getter & setter
 */

// ---------- ABSTRACTION + ENCAPSULATION ----------
abstract class Kendaraan
{
    private int $id;
    private string $plat;
    private string $merek;
    private int $tahun;
    private int $odometer = 0;   // km terakhir yang tercatat

    public function __construct(int $id, string $plat, string $merek, int $tahun)
    {
        $this->id    = $id;
        $this->plat  = $plat;
        $this->merek = $merek;
        $this->tahun = $tahun;
    }

    // Getter
    public function getId(): int
    {
        return $this->id;
    }

    public function getPlat(): string
    {
        return $this->plat;
    }

    public function getMerek(): string
    {
        return $this->merek;
    }

    public function getTahun(): int
    {
        return $this->tahun;
    }

    public function getOdometer(): int
    {
        return $this->odometer;
    }

    // Setter (odometer tidak boleh mundur)
    public function setOdometer(int $odometer): void
    {
        if ($odometer > $this->odometer) {
            $this->odometer = $odometer;
        }
    }

    public function getUmur(): int
    {
        return (int) date('Y') - $this->tahun;
    }

    // Abstract method: wajib di-override class anak (polymorphism)
    abstract public function getJenis(): string;
    abstract public function getIkon(): string;
    abstract public function getIntervalKm(): int;      // jarak servis berkala
    abstract public function getIntervalBulan(): int;   // waktu servis berkala
}

class Motor extends Kendaraan
{
    public function getJenis(): string
    {
        return 'Motor';
    }

    public function getIkon(): string
    {
        return '🏍️';
    }

    public function getIntervalKm(): int
    {
        return 2000;
    }

    public function getIntervalBulan(): int
    {
        return 3;
    }
}

class Mobil extends Kendaraan
{
    public function getJenis(): string
    {
        return 'Mobil';
    }

    public function getIkon(): string
    {
        return '🚗';
    }

    public function getIntervalKm(): int
    {
        return 5000;
    }

    public function getIntervalBulan(): int
    {
        return 6;
    }
}

// ---------- CATATAN SERVIS ----------
class Servis
{
    private int $id;
    private int $idKendaraan;
    private string $tanggal;    // Y-m-d
    private int $odometer;
    private string $catatan;
    private array $layanan;     // daftar kode layanan
    private string $layananLain; // layanan tambahan yang dideskripsikan sendiri oleh pengguna

    public function __construct(int $id, int $idKendaraan, string $tanggal, int $odometer, string $catatan, array $layanan, string $layananLain)
    {
        $this->id          = $id;
        $this->idKendaraan = $idKendaraan;
        $this->tanggal     = $tanggal;
        $this->odometer    = $odometer;
        $this->catatan     = $catatan;
        $this->layanan     = $layanan;
        $this->layananLain  = $layananLain;
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getIdKendaraan(): int
    {
        return $this->idKendaraan;
    }

    public function getTanggal(): string
    {
        return $this->tanggal;
    }

    public function getOdometer(): int
    {
        return $this->odometer;
    }

    public function getCatatan(): string
    {
        return $this->catatan;
    }

    public function getLayanan(): array
    {
        return $this->layanan;
    }

    public function getLayananLain(): string
    {
        return $this->layananLain;
    }
}
