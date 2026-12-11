<?php

class Barang
{
    // Property dengan Encapsulation (private)
    private string $kode;
    private string $nama;
    private string $kategori;
    private int $jumlah;
    private float $harga;
    private string $kondisi;

    // Constructor untuk inisialisasi Object
    public function __construct(string $kode, string $nama, string $kategori, int $jumlah, float $harga, string $kondisi)
    {
        $this->kode = strtoupper(trim($kode));
        $this->nama = trim($nama);
        $this->kategori = $kategori;
        $this->jumlah = $jumlah;
        $this->harga = $harga;
        $this->kondisi = $kondisi;
    }

    // Getter Methods (Encapsulation)
    public function getKode(): string { return $this->kode; }
    public function getNama(): string { return $this->nama; }
    public function getKategori(): string { return $this->kategori; }
    public function getJumlah(): int { return $this->jumlah; }
    public function getHarga(): float { return $this->harga; }
    public function getKondisi(): string { return $this->kondisi; }

    // Method 1: Menghitung nilai subtotal per barang
    public function hitungSubtotal(): float
    {
        return $this->jumlah * $this->harga;
    }

    // Method 2 + Logika Percabangan IF: Status stok barang
    public function getStatusStok(): array
    {
        if ($this->jumlah <= 0) {
            return ['label' => 'Stok Habis', 'badge' => 'danger'];
        } elseif ($this->jumlah <= 5) {
            return ['label' => 'Stok Menipis', 'badge' => 'warning'];
        } else {
            return ['label' => 'Stok Aman', 'badge' => 'success'];
        }
    }
}