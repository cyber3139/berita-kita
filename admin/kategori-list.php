<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include '../config/db.php';
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>
<?php include 'partials/admin-header.php'; ?>
<?php include 'partials/admin-navbar.php'; ?>

<body>
  <h1>Daftar Kategori</h1>
  <a href="tambah-kategori.php">+ Tambah Kategori</a>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Nama Kategori</th>
      <th>Jumlah Berita</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = $conn->query("SELECT k.id_kategori, k.nama_kategori, 
                                   COUNT(b.id_berita) AS jumlah_berita
                            FROM kategori k
                            LEFT JOIN berita b ON k.id_kategori = b.id_kategori
                            GROUP BY k.id_kategori
                            ORDER BY k.id_kategori DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id_kategori']}</td>
              <td>{$row['nama_kategori']}</td>
              <td>{$row['jumlah_berita']}</td>
              <td>
                <a href='edit-kategori.php?id={$row['id_kategori']}'>Edit</a> | 
                <a href='hapus-kategori-safe.php?id={$row['id_kategori']}' onclick=\"return confirm('Hapus kategori hanya jika tidak ada berita. Lanjutkan?');\">Hapus Aman</a> | 
                <a href='hapus-kategori-force.php?id={$row['id_kategori']}' onclick=\"return confirm('Hapus kategori beserta semua berita di dalamnya. Lanjutkan?');\">Hapus Paksa</a>
              </td>
            </tr>";
    }
    ?>
  </table>
</body>
<?php include 'partials/admin-footer.php'; ?>