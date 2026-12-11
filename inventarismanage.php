<?php

require_once 'Barang.php';

class InventarisManager
{
    private array $daftarBarang = [];

    public function __construct()
    {
        if (!isset($_SESSION['inventaris'])) {
            $_SESSION['inventaris'] = [];
        }
        $this->daftarBarang = $_SESSION['inventaris'];
    }

    // Logika IF: Validasi input & cek duplikasi kode barang
    public function tambahBarang(string $kode, string $nama, string $kategori, int $jumlah, float $harga, string $kondisi): array
    {
        $kode = strtoupper(trim($kode));
        $nama = trim($nama);

        if ($kode === '' || $nama === '') {
            return ['status' => false, 'pesan' => 'Kode barang dan nama barang wajib diisi!'];
        }

        if ($jumlah < 0 || $harga <= 0) {
            return ['status' => false, 'pesan' => 'Jumlah stok tidak boleh minus dan harga harus lebih dari 0!'];
        }

        foreach ($this->daftarBarang as $item) {
            if ($item->getKode() === $kode) {
                return ['status' => false, 'pesan' => "Kode barang ($kode) sudah terdaftar!"];
            }
        }

        // Membuat Object baru dari class Barang
        $barangBaru = new Barang($kode, $nama, $kategori, $jumlah, $harga, $kondisi);
        $this->daftarBarang[] = $barangBaru;
        $_SESSION['inventaris'] = $this->daftarBarang;

        return ['status' => true, 'pesan' => "Barang '{$barangBaru->getNama()}' berhasil ditambahkan."];
    }

    // Logika SWITCH-CASE 1: Menentukan lokasi rak berdasarkan kategori
    public function getInfoKategori(string $kodeKategori): string
    {
        switch ($kodeKategori) {
            case 'ELK':
                return 'Elektronik (Rak A - Ruang Server)';
            case 'ATK':
                return 'Alat Tulis Kantor (Rak B - Lemari Arsip)';
            case 'FUR':
                return 'Furniture (Area Gudang Utama)';
            default:
                return 'Lainnya (Rak C - Umum)';
        }
    }

    // Logika SWITCH-CASE 2: Menentukan tindak lanjut kondisi barang
    public function getTindakanKondisi(string $kondisi): array
    {
        switch ($kondisi) {
            case 'Baik':
                return ['catatan' => 'Siap digunakan operasional', 'warna' => 'text-success'];
            case 'Perlu Servis':
                return ['catatan' => 'Jadwalkan pemeliharaan teknisi', 'warna' => 'text-warning'];
            case 'Rusak':
                return ['catatan' => 'Pisahkan ke gudang karantina', 'warna' => 'text-danger'];
            default:
                return ['catatan' => 'Perlu pengecekan ulang', 'warna' => 'text-secondary'];
        }
    }

    public function getSemuaBarang(): array
    {
        return $this->daftarBarang;
    }

    // Perulangan FOREACH: Menghitung total unit dan total nilai aset
    public function getRekapInventaris(): array
    {
        $totalUnit = 0;
        $totalNilai = 0;

        foreach ($this->daftarBarang as $barang) {
            $totalUnit += $barang->getJumlah();
            $totalNilai += $barang->hitungSubtotal();
        }

        return [
            'total_jenis' => count($this->daftarBarang),
            'total_unit'  => $totalUnit,
            'total_nilai' => $totalNilai
        ];
    }

    public function hapusBarang(int $index): void
    {
        if (isset($this->daftarBarang[$index])) {
            unset($this->daftarBarang[$index]);
            $this->daftarBarang = array_values($this->daftarBarang);
            $_SESSION['inventaris'] = $this->daftarBarang;
        }
    }
}