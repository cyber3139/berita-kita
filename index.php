<?php include 'partials/header.php'; ?>
<?php include 'config/db.php'; ?>

<main class="container">

  <!-- Baris 1: Hero + Berita Terbaru -->
  <section class="row first-row">
    <div class="col-left hero box-shadow">
  <?php
  // Ambil berita terbaru untuk hero
  $hero = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 3")->fetch_assoc();
  ?>
  <?php if (!empty($hero['gambar'])) { ?>
    <img src="admin/uploads/berita/<?php echo $hero['gambar']; ?>" 
         alt="<?php echo $hero['judul']; ?>" 
         class="hero-img">
  <?php } else { ?>
    <img src="assets/img/no-image.png" 
         alt="No image available" 
         class="hero-img">
  <?php } ?>
  <div class="hero-text">
    <h2><?php echo $hero['judul']; ?></h2>
    <p><?php echo substr($hero['isi'], 0, 100); ?>...</p>
    <a href="berita-detail.php?id=<?php echo $hero['id_berita']; ?>">Baca selengkapnya</a>
  </div>
</div>

    <div class="col-right box-shadow">
      <aside class="sidebar-terbaru">
        <h3>Berita Terbaru</h3>
        <ul>
          <?php
          $terbaru = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 5");
          while ($row = $terbaru->fetch_assoc()) {
            echo "<li><a href='berita-detail.php?id={$row['id_berita']}'>{$row['judul']}</a></li>";
          }
          ?>
        </ul>
      </aside>
    </div>
  </section>

  <!-- Baris 2: Daftar Berita -->
  <section class="row second-row">
    <div class="col-left box-shadow">
<!-- Search bar -->
      <form method="get" action="berita.php" class="search-form">
        <input type="text" name="q" placeholder="Cari berita..." required>
        <button type="submit">Cari</button>
      </form>
      <?php include 'partials/sidebar-kategori.php'; ?>
    </div>

    <div class="col-right box-shadow">
      <?php
      $daftar = $conn->query("SELECT * FROM berita ORDER BY tanggal DESC LIMIT 10");
      while ($row = $daftar->fetch_assoc()) {
        echo "<article class='berita-item'>";
        echo "<h3><a href='berita-detail.php?id={$row['id_berita']}'>{$row['judul']}</a></h3>";
        echo "<p>" . substr($row['isi'], 0, 150) . "...</p>";
        echo "</article>";
      }
      ?>
    </div>
  </section>

</main>

<?php include 'partials/footer.php'; ?>