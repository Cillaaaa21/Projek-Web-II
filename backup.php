
<?php
require "koneksi.php";

// Nama database
$database = "db_penggajian";

// Nama file backup
$namaFile = "backup_penggajian_" . date("Y-m-d_H-i-s") . ".sql";

// Ambil seluruh tabel database
$tables = [];
$result = $conn->query("SHOW TABLES");

while ($row = $result->fetch_row()) {
    $tables[] = $row[0];
}

// Tempat menyimpan isi backup
$sqlBackup = "-- Backup Database PayManager\n";
$sqlBackup .= "-- Tanggal: " . date("d-m-Y H:i:s") . "\n\n";
$sqlBackup .= "CREATE DATABASE IF NOT EXISTS `$database`;\n";
$sqlBackup .= "USE `$database`;\n\n";
$sqlBackup .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

// Backup setiap tabel
foreach ($tables as $table) {

    // Struktur tabel
    $createTable = $conn->query("SHOW CREATE TABLE `$table`");
    $createRow = $createTable->fetch_assoc();

    $sqlBackup .= "-- Struktur tabel: $table\n";
    $sqlBackup .= "DROP TABLE IF EXISTS `$table`;\n";
    $sqlBackup .= $createRow['Create Table'] . ";\n\n";

    // Data tabel
    $data = $conn->query("SELECT * FROM `$table`");

    while ($record = $data->fetch_assoc()) {

        $columns = array_map(
            fn($column) => "`$column`",
            array_keys($record)
        );

        $values = [];

        foreach ($record as $value) {
            if ($value === null) {
                $values[] = "NULL";
            } else {
                $values[] = "'" . $conn->real_escape_string($value) . "'";
            }
        }

        $sqlBackup .= "INSERT INTO `$table` (" .
            implode(", ", $columns) .
            ") VALUES (" .
            implode(", ", $values) .
            ");\n";
    }

    $sqlBackup .= "\n";
}

$sqlBackup .= "SET FOREIGN_KEY_CHECKS=1;\n";

// Download file SQL
header("Content-Type: application/sql");
header("Content-Disposition: attachment; filename=\"$namaFile\"");
header("Content-Length: " . strlen($sqlBackup));

echo $sqlBackup;
exit;
?>
