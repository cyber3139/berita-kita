<?php
include 'partials/header.php';
include 'config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil berita berdasarkan ID
$berita = $conn->query("SELECT b.*, k.nama_kategori 
                        FROM berita b 
                        LEFT JOIN kategori k ON b.id_kategori=k.id_kategori 
                        WHERE b.id_berita=$id")->fetch_assoc();

// Cari berita sebelumnya
$prev = $conn->query("SELECT id_berita, judul 
                      FROM berita 
                      WHERE id_berita < $id 
                      ORDER BY id_berita DESC LIMIT 1")->fetch_assoc();

// Cari berita berikutnya
$next = $conn->query("SELECT id_berita, judul 
                      FROM berita 
                      WHERE id_berita > $id 
                      ORDER BY id_berita ASC LIMIT 1")->fetch_assoc();

// Ambil kategori lain (selain kategori berita ini)
$kategori_lain = [];
if ($berita) {
  $stmt = $conn->prepare("SELECT nama_kategori 
                          FROM kategori 
                          WHERE nama_kategori != ? 
                          ORDER BY nama_kategori ASC 
                          LIMIT 5");
  $stmt->bind_param("s", $berita['nama_kategori']);
  $stmt->execute();
  $result_kat = $stmt->get_result();
  while($row = $result_kat->fetch_assoc()) {
    $kategori_lain[] = $row['nama_kategori'];
  }
  $stmt->close();
}

// Ambil berita terkait (kategori sama, selain berita ini)
$berita_terkait = [];
if ($berita) {
  $stmt3 = $conn->prepare("SELECT id_berita, judul, tanggal 
                           FROM berita 
                           WHERE id_kategori = ? AND id_berita != ? 
                           ORDER BY tanggal DESC 
                           LIMIT 3");
  $stmt3->bind_param("ii", $berita['id_kategori'], $id);
  $stmt3->execute();
  $result_related = $stmt3->get_result();
  while($row = $result_related->fetch_assoc()) {
    $berita_terkait[] = $row;
  }
  $stmt3->close();
}
?>

<main class="container">
  <section class="box-shadow berita-detail">
    <?php if ($berita) { ?>
      
      <!-- Hero image -->
      <div class="hero-image">
        <?php if (!empty($berita['gambar'])) { ?>
          <img src="admin/uploads/berita/<?php echo $berita['gambar']; ?>" 
               alt="<?php echo htmlspecialchars($berita['judul']); ?>">
        <?php } else { ?>
          <img src="assets/img/no-image.png" alt="No image available">
        <?php } ?>
      </div>

      <!-- Judul + meta -->
      <div class="hero-text">
        <h1><?php echo htmlspecialchars($berita['judul']); ?></h1>
        <p class="meta">
          Kategori: <strong><?php echo $berita['nama_kategori']; ?></strong> | 
          Tanggal: <?php echo $berita['tanggal']; ?> | 
          Penulis: <?php echo $berita['penulis']; ?>
        </p>
      </div>

      <article class="isi-berita">
        <?php 
          $isiBersih = str_replace(["\\r\\n","\\r","\\n"], "\n", $berita['isi']);
          echo nl2br(htmlspecialchars($isiBersih));
        ?>
      </article>

      <!-- Blok kategori lain -->
      <?php if (!empty($kategori_lain)) { ?>
        <aside class="kategori-lain">
          <strong>Kategori lain:</strong>
          <ul>
            <?php foreach ($kategori_lain as $kat) { ?>
              <li>
                <a href="berita.php?kategori=<?php echo urlencode($kat); ?>">
                  <?php echo htmlspecialchars($kat); ?>
                </a>
              </li>
            <?php } ?>
          </ul>
        </aside>
      <?php } ?>

      <!-- Berita terkait -->
      <?php if (!empty($berita_terkait)) { ?>
        <aside class="berita-terkait">
          <strong>Berita terkait:</strong>
          <ul>
            <?php foreach ($berita_terkait as $bt) { ?>
              <li>
                <a href="berita-detail.php?id=<?php echo $bt['id_berita']; ?>">
                  <?php echo htmlspecialchars($bt['judul']); ?>
                </a> 
                <span class="meta">(<?php echo date("d M Y", strtotime($bt['tanggal'])); ?>)</span>
              </li>
            <?php } ?>
          </ul>
        </aside>
      <?php } ?>

      <!-- Navigasi -->
      <div class="nav-berita">
        <?php if ($prev) { ?>
          <a href="berita-detail.php?id=<?php echo $prev['id_berita']; ?>" class="btn-nav">← <?php echo htmlspecialchars($prev['judul']); ?></a>
        <?php } ?>
        
        <a href="berita.php" class="btn-back">Kembali ke daftar berita</a>
        
        <?php if ($next) { ?>
          <a href="berita-detail.php?id=<?php echo $next['id_berita']; ?>" class="btn-nav"><?php echo htmlspecialchars($next['judul']); ?> →</a>
        <?php } ?>
      </div>

    <?php } else { ?>
      <p>Berita tidak ditemukan.</p>
    <?php } ?>
  </section>
</main>

<?php include 'partials/footer.php'; ?>