<?php
session_start();
include 'functions.php';
cekRole(['admin']); // hanya admin yang boleh

include '../config/db.php';
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';

// Ambil jumlah berita per kategori
$sql = "SELECT k.nama_kategori, COUNT(b.id_berita) AS jumlah 
        FROM kategori k
        LEFT JOIN berita b ON k.id_kategori = b.id_kategori
        GROUP BY k.id_kategori";
$result = $conn->query($sql);
?>

<main class="container">
  <section class="box-shadow">
    <h2>Laporan Jumlah Berita per Kategori</h2>
    <table border="1" cellpadding="8" cellspacing="0" style="width:100%; border-collapse:collapse;">
      <thead>
        <tr>
          <th>Kategori</th>
          <th>Jumlah Berita</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $result->fetch_assoc()) { ?>
          <tr>
            <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
            <td><?php echo $row['jumlah']; ?></td>
          </tr>
        <?php } ?>
      </tbody>
    </table>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>