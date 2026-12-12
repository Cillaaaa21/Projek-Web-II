<?php
require 'koneksi.php';

// Ambil data barang untuk pilihan dropdown
$barangList = $koneksi->query("SELECT * FROM barang ORDER BY nama_barang")->fetchAll();

// Simulasi keranjang belanja sederhana menggunakan Session
session_start();
if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

// Tambah barang ke keranjang
if (isset($_POST['tambah_item'])) {
    $id_barang = $_POST['id_barang'];
    $stmt = $koneksi->prepare("SELECT * FROM barang WHERE id_barang = ?");
    $stmt->execute([$id_barang]);
    $item = $stmt->fetch();

    if ($item) {
        $found = false;
        foreach ($_SESSION['cart'] as &$cartItem) {
            if ($cartItem['id_barang'] == $id_barang) {
                $cartItem['jumlah'] += 1;
                $cartItem['subtotal'] = $cartItem['jumlah'] * $cartItem['harga'];
                $found = true;
                break;
            }
        }
        if (!$found) {
            $_SESSION['cart'][] = [
                'id_barang' => $item['id_barang'],
                'nama_barang' => $item['nama_barang'],
                'harga' => $item['harga'],
                'jumlah' => 1,
                'subtotal' => $item['harga']
            ];
        }
    }
    header("Location: transaksi.php");
    exit;
}

// Aksi Ubah Jumlah (+ / -)
if (isset($_GET['aksi']) && isset($_GET['index'])) {
    $index = $_GET['index'];
    if ($_GET['aksi'] == 'plus') {
        $_SESSION['cart'][$index]['jumlah'] += 1;
    } elseif ($_GET['aksi'] == 'minus') {
        $_SESSION['cart'][$index]['jumlah'] -= 1;
        if ($_SESSION['cart'][$index]['jumlah'] <= 0) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']);
        }
    }
    if (isset($_SESSION['cart'][$index])) {
        $_SESSION['cart'][$index]['subtotal'] = $_SESSION['cart'][$index]['jumlah'] * $_SESSION['cart'][$index]['harga'];
    }
    header("Location: transaksi.php");
    exit;
}

// Hitung Total Belanja
$total_belanja = 0;
foreach ($_SESSION['cart'] as $c) {
    $total_belanja += $c['subtotal'];
}

$bayar = isset($_POST['bayar']) ? (int)$_POST['bayar'] : 50000;
$kembalian = $bayar - $total_belanja;
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Minimarket POS - Transaksi</title>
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
                    <div>
                        <a href="index.php" class="btn btn-outline-secondary btn-sm rounded-pill px-3 me-1">Kembali</a>
                        <span class="badge bg-success-subtle text-success px-3 py-2 rounded-pill fw-semibold">Simulasi</span>
                    </div>
                </div>

                <h5 class="fw-bold mb-3">Transaksi Penjualan</h5>

                <!-- Form Pilih Barang -->
                <form method="POST" class="row g-2 mb-4">
                    <label class="form-label text-muted small mb-1">Pilih Barang</label>
                    <div class="col-9">
                        <select name="id_barang" class="form-select rounded-3 shadow-none" required>
                            <?php foreach ($barangList as $b): ?>
                                <option value="<?= $b['id_barang'] ?>"><?= $b['nama_barang'] ?> - Rp <?= number_format($b['harga'], 0, ',', '.') ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-3">
                        <button type="submit" name="tambah_item" class="btn btn-dark w-100 rounded-3 fw-semibold">
                            <i class="fa-solid fa-plus me-1"></i> Tambah
                        </button>
                    </div>
                </form>

                <!-- Daftar Item Belanja -->
                <div class="table-responsive mb-4">
                    <table class="table align-middle">
                        <thead class="text-muted small border-bottom">
                            <tr>
                                <th>Barang</th>
                                <th class="text-center" style="width: 150px;">Jumlah</th>
                                <th class="text-end">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($_SESSION['cart'])): ?>
                                <tr>
                                    <td colspan="3" class="text-center text-muted py-3">Belum ada barang dipilih.</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($_SESSION['cart'] as $index => $item): ?>
                                <tr class="border-bottom">
                                    <td>
                                        <div class="fw-semibold"><?= htmlspecialchars($item['nama_barang']) ?></div>
                                        <small class="text-muted">Rp <?= number_format($item['harga'], 0, ',', '.') ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="input-group input-group-sm justify-content-center">
                                            <a href="transaksi.php?aksi=minus&index=<?= $index ?>" class="btn btn-outline-secondary px-2"><i class="fa-solid fa-minus"></i></a>
                                            <span class="px-3 py-1 bg-light border d-inline-block text-center" style="min-width: 40px;"><?= $item['jumlah'] ?></span>
                                            <a href="transaksi.php?aksi=plus&index=<?= $index ?>" class="btn btn-outline-secondary px-2"><i class="fa-solid fa-plus"></i></a>
                                        </div>
                                    </td>
                                    <td class="text-end fw-semibold">Rp <?= number_format($item['subtotal'], 0, ',', '.') ?></td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

                <!-- Total & Pembayaran -->
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0">Total Belanja</h5>
                    <h4 class="fw-bold text-dark mb-0">Rp <?= number_format($total_belanja, 0, ',', '.') ?></h4>
                </div>

                <form method="POST" class="mb-4">
                    <label class="form-label text-muted small">Uang Pembayaran (Rp)</label>
                    <input type="number" name="bayar" class="form-control rounded-3 shadow-none" value="<?= $bayar ?>" onchange="this.form.submit()">
                </form>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h5 class="fw-bold mb-0">Kembalian</h5>
                    <h4 class="fw-bold text-success mb-0">Rp <?= number_format($kembalian >= 0 ? $kembalian : 0, 0, ',', '.') ?></h4>
                </div>

                <!-- Tombol Aksi Bawah -->
                <button class="btn btn-dark w-100 py-2 rounded-3 fw-semibold shadow-sm">
                    <i class="fa-solid fa-receipt me-2"></i> Contoh Kode Cetak Struk
                </button>

            </div>
        </div>
    </div>
</div>

</body>
</html>