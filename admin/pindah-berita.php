<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']); // admin & editor boleh

include '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
$berita = $conn->query("SELECT * FROM berita WHERE id_berita=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $idKategoriBaru = (int)$_POST['id_kategori'];
    if (pindahBeritaKategori($conn, $id, $idKategoriBaru)) {
        catatLog($conn, $_SESSION['admin'], "Pindah berita: {$berita['judul']} ke kategori $idKategoriBaru");
        header("Location: berita-list.php");
        exit;
    } else {
        echo "<p style='color:red;'>Gagal memindahkan berita.</p>";
    }
}

include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
?>

<main class="container">
  <section class="box-shadow">
    <h2>Pindah Berita ke Kategori Lain</h2>
    <form method="post">
      <p>Judul: <strong><?php echo htmlspecialchars($berita['judul']); ?></strong></p>
      <label>Kategori Baru</label>
      <select name="id_kategori" required>
        <?php
        $kategori = $conn->query("SELECT * FROM kategori");
        while ($row = $kategori->fetch_assoc()) {
          echo "<option value='{$row['id_kategori']}'>{$row['nama_kategori']}</option>";
        }
        ?>
      </select>
      <button type="submit">Pindahkan</button>
    </form>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>