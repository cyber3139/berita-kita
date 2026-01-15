<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
include '../config/db.php';
?>

<main class="admin-container">
  <h1>Daftar Berita</h1>
  <a href="tambah-berita.php">+ Tambah Berita</a>
  <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
  <thead>
    <tr>
      <th>Judul</th>
      <th>Kategori</th>
      <th>Tanggal</th>
      <th>Gambar</th> <!-- Tambahan kolom gambar -->
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php
    $result = $conn->query("SELECT b.*, k.nama_kategori 
                            FROM berita b 
                            LEFT JOIN kategori k ON b.id_kategori = k.id_kategori 
                            ORDER BY b.tanggal DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>";
      echo "<td>".htmlspecialchars($row['judul'])."</td>";
      echo "<td>".htmlspecialchars($row['nama_kategori'])."</td>";
      echo "<td>".$row['tanggal']."</td>";

      // tampilkan gambar jika ada
      if (!empty($row['gambar'])) {
        echo "<td><img src='uploads/berita/{$row['gambar']}' alt='gambar' width='100'></td>";
      } else {
        echo "<td><em>Tidak ada</em></td>";
      }

      echo "<td>
              <a href='edit-berita.php?id={$row['id_berita']}'>Edit</a> | 
              <a href='hapus-berita.php?id={$row['id_berita']}' onclick=\"return confirm('Yakin hapus?')\">Hapus</a> | 
              <a href='pindah-berita.php?id={$row['id_berita']}'>Pindah Kategori</a>
            </td>";
      echo "</tr>";
    }
    ?>
  </tbody>
</table>
  
</main>
<?php include 'partials/admin-footer.php'; ?>