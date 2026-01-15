<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data berita untuk cek gambar
$berita = $conn->query("SELECT * FROM berita WHERE id_berita=$id")->fetch_assoc();

if ($berita) {
    // Hapus file gambar jika ada
    if (!empty($berita['gambar'])) {
        $filePath = "uploads/berita/" . $berita['gambar'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }
    }

    // Hapus berita dari database
    $conn->query("DELETE FROM berita WHERE id_berita=$id");

    catatLog($conn, $_SESSION['admin'], "Hapus berita: {$berita['judul']}");

    // Redirect sebelum ada HTML
    header("Location: berita-list.php?status=deleted");
    exit;
} else {
    // Jika ID tidak ditemukan
    header("Location: berita-list.php?status=notfound");
    exit;
}