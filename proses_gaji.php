
<?php
require "koneksi.php";

// Pastikan data dikirim melalui POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

// Ambil data dari form
$id = filter_var(
    $_POST['karyawan_id'] ?? null,
    FILTER_VALIDATE_INT
);

$potongan = filter_var(
    $_POST['potongan'] ?? null,
    FILTER_VALIDATE_FLOAT
);

$tanggal = $_POST['tanggal'] ?? '';

// Validasi tanggal
$date = DateTimeImmutable::createFromFormat(
    '!Y-m-d',
    $tanggal
);

if (
    !$id ||
    $potongan === false ||
    $potongan < 0 ||
    !$date ||
    $date->format('Y-m-d') !== $tanggal
) {
    exit("Data penggajian tidak valid.");
}

// =====================================
// ATURAN 1: TIDAK BOLEH GAJIAN BULAN DEPAN
// =====================================

$bulanInput = $date->format('Y-m');
$bulanSekarang = date('Y-m');

if ($bulanInput > $bulanSekarang) {
    exit(
        "Penggajian untuk bulan tersebut belum dapat dilakukan."
    );
}

// =====================================
// ATURAN 2: SATU KALI GAJIAN PER BULAN
// =====================================

$cek = $conn->prepare(
    "SELECT id FROM penggajian
     WHERE karyawan_id = ?
     AND YEAR(tanggal) = YEAR(?)
     AND MONTH(tanggal) = MONTH(?)"
);

$cek->bind_param("iss", $id, $tanggal, $tanggal);
$cek->execute();

$hasilCek = $cek->get_result();

if ($hasilCek->num_rows > 0) {
    exit(
        "Karyawan ini sudah menerima gaji pada bulan tersebut."
    );
}

// =====================================
// AMBIL DATA KARYAWAN
// =====================================

$stmt = $conn->prepare(
    "SELECT gaji_pokok, tunjangan
     FROM karyawan WHERE id = ?"
);

$stmt->bind_param("i", $id);
$stmt->execute();

$karyawan = $stmt->get_result()->fetch_assoc();

if (!$karyawan) {
    exit("Karyawan tidak ditemukan.");
}

// =====================================
// HITUNG GAJI
// =====================================

$gaji_pokok = (float)$karyawan['gaji_pokok'];
$tunjangan = (float)$karyawan['tunjangan'];

if ($potongan > $gaji_pokok + $tunjangan) {
    exit("Potongan melebihi total gaji.");
}

$gaji_bersih =
    $gaji_pokok + $tunjangan - $potongan;

// =====================================
// SIMPAN DATA PENGGAJIAN
// =====================================

$simpan = $conn->prepare(
    "INSERT INTO penggajian
    (karyawan_id, tanggal, gaji_pokok,
     tunjangan, potongan, gaji_bersih)
    VALUES (?, ?, ?, ?, ?, ?)"
);

$simpan->bind_param(
    "isdddd",
    $id,
    $tanggal,
    $gaji_pokok,
    $tunjangan,
    $potongan,
    $gaji_bersih
);

$simpan->execute();

header("Location: index.php");
exit;
?>
