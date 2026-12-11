<?php
require_once 'Barang.php';
require_once 'InventarisManager.php';
session_start();

$manager = new InventarisManager();
$notifikasi = null;

// Proses Input Form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['aksi'])) {
    if ($_POST['aksi'] === 'tambah') {
        $kode     = $_POST['kode'] ?? '';
        $nama     = $_POST['nama'] ?? '';
        $kategori = $_POST['kategori'] ?? 'LAIN';
        $jumlah   = (int) ($_POST['jumlah'] ?? 0);
        $harga    = (float) ($_POST['harga'] ?? 0);
        $kondisi  = $_POST['kondisi'] ?? 'Baik';

        $notifikasi = $manager->tambahBarang($kode, $nama, $kategori, $jumlah, $harga, $kondisi);
    } elseif ($_POST['aksi'] === 'hapus' && isset($_POST['index'])) {
        $manager->hapusBarang((int) $_POST['index']);
        $notifikasi = ['status' => true, 'pesan' => 'Data barang berhasil dihapus.'];
    }
}

$daftarBarang = $manager->getSemuaBarang();
$rekap = $manager->getRekapInventaris();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengelolaan Inventaris Barang</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-4">
    <div class="mb-4">
        <h2 class="fw-bold">Sistem Pengelolaan Inventaris Barang</h2>
        <p class="text-muted mb-0">Aplikasi Manajemen Aset &amp; Stok Berbasis PHP OOP</p>
    </div>

    <!-- Kartu Ringkasan Output -->
    <div class="row g-3 mb-4">
        <?php
        $kartuRingkasan = [
            ['judul' => 'Total Jenis Barang', 'nilai' => $rekap['total_jenis'] . ' Item', 'warna' => 'primary'],
            ['judul' => 'Total Keseluruhan Unit', 'nilai' => $rekap['total_unit'] . ' Unit', 'warna' => 'success'],
            ['judul' => 'Total Nilai Aset', 'nilai' => 'Rp ' . number_format($rekap['total_nilai'], 0, ',', '.'), 'warna' => 'dark'],
        ];
        // Perulangan FOR untuk kartu ringkasan
        for ($i = 0; $i < count($kartuRingkasan); $i++):
        ?>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <small class="text-muted"><?= $kartuRingkasan[$i]['judul'] ?></small>
                        <h4 class="fw-bold text-<?= $kartuRingkasan[$i]['warna'] ?> mt-1 mb-0">
                            <?= $kartuRingkasan[$i]['nilai'] ?>
                        </h4>
                    </div>
                </div>
            </div>
        <?php endfor; ?>
    </div>

    <!-- Alert Hasil Validasi -->
    <?php if ($notifikasi !== null): ?>
        <div class="alert alert-<?= $notifikasi['status'] ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
            <?= htmlspecialchars($notifikasi['pesan']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row g-4">
        <!-- Form Input Barang -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Input Barang Baru</div>
                <div class="card-body">
                    <form method="POST" action="">
                        <input type="hidden" name="aksi" value="tambah">
                        <div class="mb-3">
                            <label class="form-label">Kode Barang</label>
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: BRG-01">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nama Barang</label>
                            <input type="text" name="nama" class="form-control" placeholder="Contoh: Laptop Lenovo">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kategori</label>
                            <select name="kategori" class="form-select">
                                <option value="ELK">Elektronik</option>
                                <option value="ATK">Alat Tulis Kantor</option>
                                <option value="FUR">Furniture</option>
                                <option value="LAIN">Lainnya</option>
                            </select>
                        </div>
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label">Jumlah Stok</label>
                                <input type="number" name="jumlah" class="form-control" value="1">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label">Harga Satuan (Rp)</label>
                                <input type="number" name="harga" class="form-control" value="100000">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Kondisi Barang</label>
                            <select name="kondisi" class="form-select">
                                <option value="Baik">Baik</option>
                                <option value="Perlu Servis">Perlu Servis</option>
                                <option value="Rusak">Rusak</option>
                            </select>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan ke Inventaris</button>
                    </form>
                </div>
            </div>
        </div>

        <!-- Tabel Output Daftar Inventaris -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white fw-bold">Daftar Inventaris Barang</div>
                <div class="card-body table-responsive">
                    <table class="table table-bordered table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>No</th>
                                <th>Kode &amp; Nama</th>
                                <th>Kategori &amp; Lokasi</th>
                                <th>Stok</th>
                                <th>Subtotal Nilai</th>
                                <th>Kondisi &amp; Tindak Lanjut</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($daftarBarang)): ?>
                                <tr>
                                    <td colspan="7" class="text-center text-muted py-4">
                                        Belum ada data inventaris. Silakan tambahkan barang melalui form di samping.
                                    </td>
                                </tr>
                            <?php else: ?>
                                <!-- Perulangan FOREACH untuk menampilkan Object Barang -->
                                <?php foreach ($daftarBarang as $index => $barang): ?>
                                    <?php
                                        $statusStok = $barang->getStatusStok();
                                        $infoKategori = $manager->getInfoKategori($barang->getKategori());
                                        $tindakan = $manager->getTindakanKondisi($barang->getKondisi());
                                    ?>
                                    <tr>
                                        <td><?= $index + 1 ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($barang->getKode()) ?></strong><br>
                                            <?= htmlspecialchars($barang->getNama()) ?>
                                        </td>
                                        <td><small><?= htmlspecialchars($infoKategori) ?></small></td>
                                        <td>
                                            <?= $barang->getJumlah() ?> unit<br>
                                            <span class="badge bg-<?= $statusStok['badge'] ?>">
                                                <?= $statusStok['label'] ?>
                                            </span>
                                        </td>
                                        <td>Rp <?= number_format($barang->hitungSubtotal(), 0, ',', '.') ?></td>
                                        <td>
                                            <strong><?= htmlspecialchars($barang->getKondisi()) ?></strong><br>
                                            <small class="<?= $tindakan['warna'] ?>"><?= $tindakan['catatan'] ?></small>
                                        </td>
                                        <td>
                                            <form method="POST" action="">
                                                <input type="hidden" name="aksi" value="hapus">
                                                <input type="hidden" name="index" value="<?= $index ?>">
                                                <button type="submit" class="btn btn-sm btn-outline-danger">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>