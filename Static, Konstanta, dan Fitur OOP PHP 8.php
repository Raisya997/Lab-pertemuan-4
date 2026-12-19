<?php

declare(strict_types=1);

// 1. ENUM SEMESTER & ENUM PREDIKAT
enum Semester: string
{
    case Ganjil = 'ganjil';
    case Genap = 'genap';
}

enum Predikat: string
{
    case Cumlaude = 'cumlaude';
    case SangatMemuaskan = 'sangat_memuaskan';
    case Memuaskan = 'memuaskan';

    public function label(): string
    {
        return match ($this) {
            self::Cumlaude => 'Cumlaude',
            self::SangatMemuaskan => 'Sangat Memuaskan',
            self::Memuaskan => 'Memuaskan',
        };
    }

    public static function dariIpk(float $ipk): self
    {
        if ($ipk >= 3.51) {
            return self::Cumlaude;
        }

        if ($ipk >= 3.01) {
            return self::SangatMemuaskan;
        }

        return self::Memuaskan;
    }
}

// 2. CLASS MAHASISWA (REFACTOR + STATIC + CONST + READONLY)
class Mahasiswa
{
    public const int BATAS_SKS = 24;

    private static int $jumlah = 0;

    public function __construct(
        public readonly string $nim,
        public string $nama,
        public string $prodi = 'Pendidikan Teknologi Informasi',
        public float $ipk = 0.0,
    ) {
        self::$jumlah++;
    }

    public static function getJumlah(): int
    {
        return self::$jumlah;
    }

    public function predikatEnum(): Predikat
    {
        return Predikat::dariIpk($this->ipk);
    }

    public function info(): string
    {
        return "NIM: {$this->nim} | Nama: {$this->nama} | Prodi: {$this->prodi} | "
             . "IPK: " . number_format($this->ipk, 2) . " | Predikat: {$this->predikatEnum()->label()}";
    }
}

// 4. EKSEKUSI & PENGUJIAN SYARAT WAJIB
echo "Konstanta BATAS_SKS = " . Mahasiswa::BATAS_SKS . PHP_EOL;

$mhs1 = new Mahasiswa("24.24.032561", "Andri Purwadi", "Pendidikan Teknologi Informasi", 3.80);
echo "Setelah buat mhs1 -> getJumlah(): " . Mahasiswa::getJumlah() . PHP_EOL;

$mhs2 = new Mahasiswa("24.24.032562", "Budi Santoso", "Pendidikan Teknologi Informasi", 3.20);
echo "Setelah buat mhs2 -> getJumlah(): " . Mahasiswa::getJumlah() . PHP_EOL;

$mhs3 = new Mahasiswa("24.24.032563", "Siti Aminah", "Pendidikan Teknologi Informasi", 2.90);
echo "Setelah buat mhs3 -> getJumlah(): " . Mahasiswa::getJumlah() . PHP_EOL;

foreach ([$mhs1, $mhs2, $mhs3] as $mhs) {
    echo $mhs->info() . PHP_EOL;
}

// Uji enum Semester::from('ganjil')
$semesterAktif = Semester::from('ganjil');
echo "Semester aktif: {$semesterAktif->name} ({$semesterAktif->value})" . PHP_EOL;
?>