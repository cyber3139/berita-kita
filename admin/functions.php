<?php
// Pastikan session sudah dimulai di file pemanggil
// (jangan start session di sini, biar tidak bentrok)

// Fungsi cek role: hanya izinkan role tertentu
function cekRole($roles = []) {
    if (!isset($_SESSION['role']) || !in_array($_SESSION['role'], $roles)) {
        // Jika role tidak sesuai, redirect ke halaman utama
        header("Location: index.php");
        exit;
    }
}

// Fungsi helper: cek apakah user admin
function isAdmin() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'admin');
}

// Fungsi helper: cek apakah user editor
function isEditor() {
    return (isset($_SESSION['role']) && $_SESSION['role'] === 'editor');
}

// Fungsi catat log aktivitas (opsional)
function catatLog($conn, $admin, $aksi) {
    $stmt = $conn->prepare("INSERT INTO log_aktivitas (admin, aksi, waktu) VALUES (?, ?, NOW())");
    $stmt->bind_param("ss", $admin, $aksi);
    $stmt->execute();
}
// Fungsi untuk memindahkan berita ke kategori lain
function pindahBeritaKategori($conn, $idBerita, $idKategoriBaru) {
    $stmt = $conn->prepare("UPDATE berita SET id_kategori=? WHERE id_berita=?");
    $stmt->bind_param("ii", $idKategoriBaru, $idBerita);
    return $stmt->execute();
}