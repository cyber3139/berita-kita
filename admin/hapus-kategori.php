<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include '../config/db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = (int)$_GET['id'];

// Cek jumlah berita di kategori ini
$cek = $conn->query("SELECT COUNT(*) AS jml FROM berita WHERE id_kategori=$id")->fetch_assoc();

if ($cek['jml'] > 0) {
  echo "Kategori tidak bisa dihapus karena masih ada {$cek['jml']} berita. 
        <a href='kategori-list.php'>Kembali</a>";
} else {
  $conn->query("DELETE FROM kategori WHERE id_kategori=$id");
  header("Location: kategori-list.php");
  exit;
}