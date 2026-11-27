<?php
$host = "127.0.0.1";
$user = "root";
$pass = "root";
$db   = "db_kripto_xor";
$port = 3307;

// Kunci simetris untuk enkripsi & dekripsi
$MASTER_KEY = "VaultKey#2026";

// Coba koneksi ke MySQL (port 3307 UwAmp)
$koneksi = @mysqli_connect($host, $user, $pass, $db, $port);

// Kalau gagal, coba port 3306 (XAMPP)
if (!$koneksi) {
    $koneksi = @mysqli_connect($host, $user, $pass, $db, 3306);
}

if (!$koneksi) {
    die("Koneksi database gagal: " . mysqli_connect_error());
}
?>
