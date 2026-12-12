
<?php
require "koneksi.php";

// Memeriksa ID penggajian
$id = filter_var(
    $_GET['id'] ?? null,
    FILTER_VALIDATE_INT
);

if (!$id || $id < 1) {
    exit("ID penggajian tidak valid.");
}

// Mengambil data slip gaji
$stmt = $conn->prepare(
    "SELECT
        p.id,
        p.tanggal,
        p.gaji_pokok,
        p.tunjangan,
        p.potongan,
        p.gaji_bersih,
        k.nama,
        k.jabatan
     FROM penggajian p
     JOIN karyawan k ON p.karyawan_id = k.id
     WHERE p.id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$slip = $stmt->get_result()->fetch_assoc();

if (!$slip) {
    exit("Data slip gaji tidak ditemukan.");
}

// Format tanggal Indonesia
$bulan = [
    1 => 'Januari',
    2 => 'Februari',
    3 => 'Maret',
    4 => 'April',
    5 => 'Mei',
    6 => 'Juni',
    7 => 'Juli',
    8 => 'Agustus',
    9 => 'September',
    10 => 'Oktober',
    11 => 'November',
    12 => 'Desember'
];

$tanggal = new DateTime($slip['tanggal']);

$tanggalIndonesia =
    $tanggal->format('d') . ' ' .
    $bulan[(int)$tanggal->format('m')] . ' ' .
    $tanggal->format('Y');

$totalPendapatan =
    (float)$slip['gaji_pokok'] +
    (float)$slip['tunjangan'];

?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Slip Gaji - <?= e($slip['nama']) ?></title>

    <style>

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: Arial, sans-serif;
        background: #f1f4f9;
        color: #25334a;
        padding: 35px 15px;
    }

    .container {
        max-width: 750px;
        margin: auto;
    }

    .actions {
        display: flex;
        justify-content: space-between;
        margin-bottom: 20px;
        gap: 10px;
    }

    .btn {
        padding: 11px 18px;
        border-radius: 7px;
        border: none;
        text-decoration: none;
        cursor: pointer;
        font-size: 13px;
        font-weight: bold;
    }

    .btn-back {
        background: #e3e9f3;
        color: #33435c;
    }

    .btn-print {
        background: #2457d6;
        color: white;
    }

    .slip {
        background: white;
        padding: 45px;
        border-radius: 12px;
        box-shadow: 0 5px 25px #0000000d;
    }

    .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        padding-bottom: 25px;
        border-bottom: 3px solid #2457d6;
        gap: 15px;
    }

    .brand h1 {
        font-size: 23px;
        color: #2457d6;
        margin-bottom: 6px;
    }

    .brand p {
        color: #8490a3;
        font-size: 12px;
    }

    .slip-label {
        text-align: right;
    }

    .slip-label h2 {
        font-size: 19px;
        color: #25334a;
        margin-bottom: 7px;
    }

    .slip-label p {
        font-size: 12px;
        color: #8490a3;
    }

    .employee-info {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 20px;
        padding: 25px 0;
        border-bottom: 1px solid #e9edf4;
    }

    .info-item {
        margin-bottom: 15px;
    }

    .info-item small {
        display: block;
        color: #8b96a8;
        margin-bottom: 6px;
        font-size: 11px;
    }

    .info-item strong {
        font-size: 13px;
        color: #263650;
    }

    .section-title {
        font-size: 14px;
        font-weight: bold;
        margin: 25px 0 12px;
    }

    table {
        width: 100%;
        border-collapse: collapse;
    }

    th {
        background: #f4f7fc;
        color: #6d7a91;
        font-size: 11px;
        text-align: left;
        padding: 13px;
    }

    td {
        padding: 15px 13px;
        border-bottom: 1px solid #edf0f5;
        font-size: 12px;
    }

    .amount {
        text-align: right;
        font-weight: bold;
    }

    .deduction {
        color: #df535b;
    }

    .total-box {
        background: #eef3ff;
        border-radius: 10px;
        padding: 22px;
        margin-top: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 15px;
    }

    .total-box p {
        color: #52688e;
        font-size: 12px;
        margin-bottom: 7px;
    }

    .total-box h2 {
        color: #2457d6;
        font-size: 23px;
    }

    .total-icon {
        font-size: 32px;
    }

    .footer {
        text-align: center;
        margin-top: 35px;
        padding-top: 20px;
        border-top: 1px solid #e9edf4;
        color: #929daf;
        font-size: 11px;
        line-height: 1.8;
    }

    @media (max-width: 550px) {
        .slip {
            padding: 22px 15px;
        }

        .header {
            align-items: flex-start;
        }

        .brand h1 {
            font-size: 18px;
        }

        .slip-label h2 {
            font-size: 15px;
        }

        .total-box h2 {
            font-size: 18px;
        }
    }

    @media print {

        @page {
            size: A4;
            margin: 15mm;
        }

        body {
            background: white;
            padding: 0;
        }

        .container {
            max-width: none;
        }

        .actions {
            display: none;
        }

        .slip {
            box-shadow: none;
            border-radius: 0;
            padding: 10px;
        }

        .total-box {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }

        th {
            -webkit-print-color-adjust: exact;
            print-color-adjust: exact;
        }
    }

    </style>
</head>

<body>

<div class="container">

    <div class="actions">

        <a href="index.php#riwayat" class="btn btn-back">
            ← Kembali
        </a>

        <button onclick="window.print()" class="btn btn-print">
            🖨 Cetak Slip Gaji
        </button>

    </div>


    <div class="slip">

        <!-- HEADER -->
        <div class="header">

            <div class="brand">
                <h1>💼 PayManager</h1>
                <p>Payroll Management System</p>
            </div>

            <div class="slip-label">
                <h2>SLIP GAJI</h2>
                <p>Dokumen Penggajian Karyawan</p>
            </div>

        </div>


        <!-- INFORMASI KARYAWAN -->
        <div class="employee-info">

            <div>

                <div class="info-item">
                    <small>Nama Karyawan</small>
                    <strong><?= e($slip['nama']) ?></strong>
                </div>

                <div class="info-item">
                    <small>Jabatan</small>
                    <strong><?= e($slip['jabatan']) ?></strong>
                </div>

            </div>

            <div>

                <div class="info-item">
                    <small>Nomor Slip</small>
                    <strong>SLP-<?= str_pad($slip['id'], 5, '0', STR_PAD_LEFT) ?></strong>
                </div>

                <div class="info-item">
                    <small>Tanggal Penggajian</small>
                    <strong><?= e($tanggalIndonesia) ?></strong>
                </div>

            </div>

        </div>


        <!-- RINCIAN GAJI -->
        <h3 class="section-title">
            Rincian Penghasilan
        </h3>

        <table>

            <thead>
                <tr>
                    <th>Keterangan</th>
                    <th class="amount">Jumlah</th>
                </tr>
            </thead>

            <tbody>

                <tr>
                    <td>Gaji Pokok</td>
                    <td class="amount">
                        <?= rupiah($slip['gaji_pokok']) ?>
                    </td>
                </tr>

                <tr>
                    <td>Tunjangan</td>
                    <td class="amount">
                        <?= rupiah($slip['tunjangan']) ?>
                    </td>
                </tr>

                <tr>
                    <td>Total Pendapatan</td>
                    <td class="amount">
                        <?= rupiah($totalPendapatan) ?>
                    </td>
                </tr>

                <tr>
                    <td>Potongan</td>
                    <td class="amount deduction">
                        - <?= rupiah($slip['potongan']) ?>
                    </td>
                </tr>

            </tbody>

        </table>


        <!-- TOTAL GAJI -->
        <div class="total-box">

            <div>
                <p>TOTAL GAJI BERSIH</p>

                <h2>
                    <?= rupiah($slip['gaji_bersih']) ?>
                </h2>
            </div>

            <div class="total-icon">💰</div>

        </div>


        <!-- FOOTER -->
        <div class="footer">

            <p>
                Slip gaji ini dibuat secara otomatis oleh PayManager.
            </p>

            <p>
                Terima kasih atas kerja keras dan dedikasi Anda.
            </p>

        </div>

    </div>

</div>

</body>
</html>
