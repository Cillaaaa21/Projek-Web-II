<?php
require 'koneksi.php';
$barangList = $koneksi->query("SELECT * FROM barang ORDER BY nama_barang")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimarket POS</title>
    <!-- Bootstrap CSS untuk tampilan modern -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm border-0 rounded-4 p-4">
                
                <!-- Header -->
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
                    <div class="d-flex align-items-center">
                        <div class="bg-danger text-white rounded-3 p-2 me-3 fs-4">
                            <i class="fa-solid fa-cart-shopping"></i>
                        </div>
                        <div>
                            <h4 class="mb-0 fw-bold">MINIMARKET POS</h4>
                            <small class="text-muted">Sistem Kasir & Penjualan</small>
                        </div>
                    </div>
                    <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold">Simulasi</span>
                </div>

                <!-- Navigasi Tombol -->
                <div class="mb-4">
                    <a href="tambah_barang.php" class="btn btn-outline-primary btn-sm rounded-pill px-3 me-2">
                        <i class="fa-solid fa-plus me-1"></i> Tambah Barang
                    </a>
                    <a href="transaksi.php" class="btn btn-dark btn-sm rounded-pill px-3">
                        <i class="fa-solid fa-cash-register me-1"></i> Menu Kasir / Transaksi
                    </a>
                </div>

                <!-- Tabel Data Barang -->
                <h5 class="fw-bold mb-3">Daftar Barang Tersedia</h5>
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th class="text-center">Stok</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($barangList as $b): ?>
                            <tr>
                                <td class="fw-semibold text-secondary"><?= htmlspecialchars($b['kode_barang']) ?></td>
                                <td><?= htmlspecialchars($b['nama_barang']) ?></td>
                                <td>Rp <?= number_format($b['harga'], 0, ',', '.') ?></td>
                                <td class="text-center"><span class="badge bg-secondary"><?= $b['stok'] ?></span></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>

</body>
</html>