
<?php
require "koneksi.php";

// Menggunakan zona waktu Indonesia (WIB)
date_default_timezone_set("Asia/Jakarta");

// Mengambil data karyawan
$data = $conn->query(
    "SELECT * FROM karyawan ORDER BY id DESC"
);

// Mengambil riwayat penggajian
$riwayat = $conn->query(
    "SELECT p.*, k.nama, k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     ORDER BY p.id DESC"
);

// Statistik dashboard
$totalKaryawan = $conn->query(
    "SELECT COUNT(*) AS total FROM karyawan"
)->fetch_assoc()['total'];

$totalGaji = $conn->query(
    "SELECT COALESCE(SUM(gaji_pokok + tunjangan), 0) AS total
     FROM karyawan"
)->fetch_assoc()['total'];

$totalRiwayat = $conn->query(
    "SELECT COUNT(*) AS total FROM penggajian"
)->fetch_assoc()['total'];

$totalPengeluaran = $conn->query(
    "SELECT COALESCE(SUM(gaji_bersih), 0) AS total
     FROM penggajian"
)->fetch_assoc()['total'];

// Daftar untuk dropdown penggajian
$list = $conn->query(
    "SELECT id, nama FROM karyawan ORDER BY nama"
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payroll Management | Dashboard</title>

    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="app-layout">

    <!-- SIDEBAR -->
    <aside class="sidebar">

        <div class="brand">
            <div class="brand-icon">💼</div>
            <div>
                <h2>PayManager</h2>
                <span>Payroll Management</span>
            </div>
        </div>

        <div class="menu-title">MENU UTAMA</div>

        <nav class="menu">

            <a href="#dashboard" class="active">
                <span class="menu-icon">▦</span>
                <span>Dashboard</span>
            </a>

            <a href="#karyawan">
                <span class="menu-icon">♙</span>
                <span>Data Karyawan</span>
            </a>

            <a href="#tambah">
                <span class="menu-icon">＋</span>
                <span>Tambah Karyawan</span>
            </a>

            <a href="#penggajian">
                <span class="menu-icon">💰</span>
                <span>Proses Penggajian</span>
            </a>

            <a href="#riwayat">
                <span class="menu-icon">▤</span>
                <span>Riwayat Gaji</span>
            </a>

            <!-- MENU BACKUP DATABASE -->
            <a href="backup.php">
                <span class="menu-icon">💾</span>
                <span>Backup Database</span>
            </a>

        </nav>

        <div class="sidebar-footer">
            <p>© 2026 PayManager</p>
            <p style="margin-top:5px;">Employee Payroll System</p>
        </div>

    </aside>


    <!-- MAIN CONTENT -->
    <main class="main-content">

        <!-- TOPBAR -->
        <header class="topbar">

            <div>
                <h1>Dashboard</h1>
                <p>Selamat datang di Sistem Informasi Penggajian Karyawan.</p>
            </div>

            <div class="admin-profile">
                <div class="avatar">A</div>
                <div>
                    <strong>Administrator</strong>
                    <small>Admin Payroll</small>
                </div>
            </div>

        </header>


        <!-- DASHBOARD -->
        <section id="dashboard">

            <div class="stats-grid">

                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-icon blue">♙</span>
                    </div>

                    <p>Total Karyawan</p>

                    <h2><?= (int)$totalKaryawan ?></h2>
                </div>


                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-icon green">💰</span>
                    </div>

                    <p>Total Gaji Karyawan</p>

                    <h2><?= rupiah($totalGaji) ?></h2>
                </div>


                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-icon orange">▤</span>
                    </div>

                    <p>Total Transaksi Gaji</p>

                    <h2><?= (int)$totalRiwayat ?></h2>
                </div>


                <div class="stat-card">
                    <div class="stat-top">
                        <span class="stat-icon purple">📊</span>
                    </div>

                    <p>Total Gaji Dibayarkan</p>

                    <h2><?= rupiah($totalPengeluaran) ?></h2>
                </div>

            </div>

        </section>


        <!-- TAMBAH KARYAWAN -->
        <section class="content-card" id="tambah">

            <div class="card-heading">
                <div>
                    <h2>Tambah Karyawan</h2>
                    <p>Masukkan informasi karyawan baru.</p>
                </div>
            </div>

            <form action="tambah_karyawan.php" method="POST">

                <div class="form-grid">

                    <div class="form-group">
                        <label>Nama Karyawan</label>
                        <input
                            type="text"
                            name="nama"
                            placeholder="Masukkan nama lengkap"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Jabatan</label>
                        <input
                            type="text"
                            name="jabatan"
                            placeholder="Contoh: Manager"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Gaji Pokok (Rp)</label>
                        <input
                            type="number"
                            name="gaji_pokok"
                            placeholder="Contoh: 5000000"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Tunjangan (Rp)</label>
                        <input
                            type="number"
                            name="tunjangan"
                            placeholder="Contoh: 500000"
                            min="0"
                            step="0.01"
                            required
                        >
                    </div>

                    <div class="form-full">
                        <button type="submit" class="btn btn-primary">
                            ＋ Simpan Karyawan
                        </button>
                    </div>

                </div>

            </form>

        </section>


        <!-- DATA KARYAWAN -->
        <section class="content-card" id="karyawan">

            <div class="card-heading">

                <div>
                    <h2>Data Karyawan</h2>
                    <p>Daftar seluruh karyawan perusahaan.</p>
                </div>

                <input
                    type="text"
                    class="search-box"
                    id="searchKaryawan"
                    placeholder="⌕ Cari nama atau jabatan..."
                >

            </div>

            <div class="table-wrap">

                <table id="tabelKaryawan">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Total Gaji</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($data->num_rows > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($row = $data->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td class="employee-name">
                                <?= e($row['nama']) ?>
                            </td>

                            <td class="employee-role">
                                <?= e($row['jabatan']) ?>
                            </td>

                            <td class="money">
                                <?= rupiah($row['gaji_pokok']) ?>
                            </td>

                            <td class="money">
                                <?= rupiah($row['tunjangan']) ?>
                            </td>

                            <td class="money-green">
                                <?= rupiah(
                                    $row['gaji_pokok'] + $row['tunjangan']
                                ) ?>
                            </td>

                            <td>

                                <form
                                    action="hapus_karyawan.php"
                                    method="POST"
                                    onsubmit="return confirm('Yakin ingin menghapus karyawan ini?')"
                                >

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$row['id'] ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-danger"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="7" class="empty-state">
                                Belum ada data karyawan.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- PROSES PENGGAJIAN -->
        <section class="content-card" id="penggajian">

            <div class="card-heading">
                <div>
                    <h2>Proses Penggajian</h2>
                    <p>Hitung dan simpan pembayaran gaji karyawan.</p>
                </div>
            </div>

            <?php if ($totalKaryawan > 0): ?>

            <form action="proses_gaji.php" method="POST">

                <div class="form-grid">

                    <div class="form-group form-full">
                        <label>Pilih Karyawan</label>

                        <select name="karyawan_id" required>

                            <option value="">
                                -- Pilih Karyawan --
                            </option>

                            <?php while ($k = $list->fetch_assoc()): ?>

                                <option value="<?= (int)$k['id'] ?>">
                                    <?= e($k['nama']) ?>
                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                    <div class="form-group">
                        <label>Tanggal Penggajian</label>

                        <input
                            type="date"
                            name="tanggal"
                            value="<?= date('Y-m-d') ?>"
                            max="<?= date('Y-m-d') ?>"
                            required
                        >

                    </div>

                    <div class="form-group">
                        <label>Potongan (Rp)</label>

                        <input
                            type="number"
                            name="potongan"
                            value="0"
                            min="0"
                            step="0.01"
                            required
                        >

                    </div>

                    <div class="form-full">

                        <button
                            type="submit"
                            class="btn btn-success"
                        >
                            ✓ Hitung dan Simpan Gaji
                        </button>

                    </div>

                </div>

            </form>

            <?php else: ?>

                <p class="empty-state">
                    Tambahkan karyawan terlebih dahulu sebelum memproses gaji.
                </p>

            <?php endif; ?>

        </section>


        <!-- RIWAYAT PENGGAJIAN -->
        <section class="content-card" id="riwayat">

            <div class="card-heading">

                <div>
                    <h2>Riwayat Penggajian</h2>
                    <p>Catatan seluruh transaksi pembayaran gaji.</p>
                </div>

                <input
                    type="text"
                    class="search-box"
                    id="searchRiwayat"
                    placeholder="⌕ Cari nama karyawan..."
                >

            </div>

            <div class="table-wrap">

                <table id="tabelRiwayat">

                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Karyawan</th>
                            <th>Jabatan</th>
                            <th>Gaji Pokok</th>
                            <th>Tunjangan</th>
                            <th>Potongan</th>
                            <th>Gaji Bersih</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>

                    <?php if ($riwayat->num_rows > 0): ?>

                        <?php $no = 1; ?>

                        <?php while ($r = $riwayat->fetch_assoc()): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td><?= e($r['tanggal']) ?></td>

                            <td class="employee-name">
                                <?= e($r['nama']) ?>
                            </td>

                            <td class="employee-role">
                                <?= e($r['jabatan']) ?>
                            </td>

                            <td><?= rupiah($r['gaji_pokok']) ?></td>

                            <td><?= rupiah($r['tunjangan']) ?></td>

                            <td><?= rupiah($r['potongan']) ?></td>

                            <td class="money-green">
                                <?= rupiah($r['gaji_bersih']) ?>
                            </td>

                            <!-- TOMBOL SLIP GAJI -->
                            <td>
                                <a
                                    href="slip_gaji.php?id=<?= (int)$r['id'] ?>"
                                    class="btn btn-primary"
                                    target="_blank"
                                    rel="noopener"
                                >
                                    🧾 Slip Gaji
                                </a>
                            </td>

                        </tr>

                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="9" class="empty-state">
                                Belum ada riwayat penggajian.
                            </td>
                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </section>


        <!-- FOOTER -->
        <footer class="page-footer">
            © <?= date('Y') ?> PayManager. Sistem Informasi Penggajian Karyawan.
        </footer>

    </main>

</div>


<!-- JAVASCRIPT PENCARIAN -->
<script>

function aktifkanPencarian(inputId, tableId) {

    const input = document.getElementById(inputId);
    const table = document.getElementById(tableId);

    if (!input || !table) return;

    input.addEventListener('input', function() {

        const keyword = this.value.toLowerCase();

        const rows = table.querySelectorAll('tbody tr');

        rows.forEach(function(row) {

            const isi = row.textContent.toLowerCase();

            row.style.display = isi.includes(keyword) ? '' : 'none';

        });

    });

}

aktifkanPencarian('searchKaryawan', 'tabelKaryawan');

aktifkanPencarian('searchRiwayat', 'tabelRiwayat');

</script>

</body>
</html>
