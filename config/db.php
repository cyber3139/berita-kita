<?php
// Konfigurasi koneksi
$host     = "127.0.0.1";   // server database
$user     = "admin";        // username MySQL
$password = "1974352";            // password MySQL
$dbname   = "berita_kita"; // nama database

// Buat koneksi
$conn = new mysqli($host, $user, $password, $dbname);

// Cek koneksi
if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>