<?php
session_start();
include '../config/db.php';
include 'functions.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = (int)$_GET['id'];

$conn->query("DELETE FROM berita WHERE id_kategori=$id");
$conn->query("DELETE FROM kategori WHERE id_kategori=$id");
catatLog($conn, $_SESSION['admin'], "Menghapus kategori ID $id beserta semua berita di dalamnya (paksa)");

header("Location: kategori-list.php");
exit;