<?php 
include 'partials/admin-header.php';   // Header admin (cek login + HTML head)
include 'partials/admin-navbar.php';   // Navbar admin
?>

<main class="admin-container">
  <h1>Dashboard Admin</h1>
  <p>Selamat datang, <?php echo $_SESSION['admin']; ?>!</p>

  <section class="box-shadow">
    <h2>Ringkasan</h2>
    <ul>
      <li>Total Kategori: 
        <?php 
          include '../config/db.php';
          $jmlKategori = $conn->query("SELECT COUNT(*) AS total FROM kategori")->fetch_assoc();
          echo $jmlKategori['total'];
        ?>
      </li>
      <li>Total Berita: 
        <?php 
          $jmlBerita = $conn->query("SELECT COUNT(*) AS total FROM berita")->fetch_assoc();
          echo $jmlBerita['total'];
        ?>
      </li>
    </ul>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>   <!-- Footer admin -->