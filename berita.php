<?php
include 'partials/header.php';
include 'config/db.php';

// Tentukan jumlah berita per halaman
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// Ambil kategori dari URL (jika ada)
$kategori = isset($_GET['kategori']) ? $_GET['kategori'] : null;

// Ambil keyword pencarian dari URL (jika ada)
$keyword = isset($_GET['q']) ? $_GET['q'] : null;

// Hitung total berita
$where = "1=1";
$params = [];
$types = "";

if ($kategori) {
  $where .= " AND k.nama_kategori=?";
  $params[] = $kategori;
  $types .= "s";
}
if ($keyword) {
  $where .= " AND (b.judul LIKE ? OR b.isi LIKE ?)";
  $params[] = "%$keyword%";
  $params[] = "%$keyword%";
  $types .= "ss";
}
// Ambil semua kategori
$kategori_result = $conn->query("SELECT nama_kategori FROM kategori");
$all_kategori = [];
while ($row_kat = $kategori_result->fetch_assoc()) {
  $all_kategori[] = $row_kat['nama_kategori'];
}
// Hitung total berita sesuai filter
$stmt = $conn->prepare("SELECT COUNT(*) AS total FROM berita b 
                        LEFT JOIN kategori k ON b.id_kategori=k.id_kategori 
                        WHERE $where");
if ($params) $stmt->bind_param($types, ...$params);
$stmt->execute();
$total_result = $stmt->get_result()->fetch_assoc();
$total_berita = $total_result['total'];
$stmt->close();

$total_pages = ceil($total_berita / $limit);

// Ambil berita sesuai filter + pagination
$stmt = $conn->prepare("SELECT b.*, k.nama_kategori 
                        FROM berita b 
                        LEFT JOIN kategori k ON b.id_kategori=k.id_kategori 
                        WHERE $where 
                        ORDER BY tanggal DESC 
                        LIMIT ? OFFSET ?");
$params2 = $params;
$types2 = $types . "ii";
$params2[] = $limit;
$params2[] = $offset;
$stmt->bind_param($types2, ...$params2);
$stmt->execute();
$result = $stmt->get_result();
?>

<main class="container">
<h2>Daftar Berita <?php echo $kategori ? "Kategori: $kategori" : ""; ?></h2>

<?php if ($kategori) { ?>
  <div class="kategori-lain">
    <strong>Kategori lain:</strong>
    <ul>
      <?php foreach ($all_kategori as $kat) {
        if ($kat != $kategori) { ?>
          <li>
            <a href="berita.php?kategori=<?php echo urlencode($kat); ?>">
              <?php echo $kat; ?>
            </a>
          </li>
      <?php } } ?>
    </ul>
  </div>
<?php } ?>
  <!-- Form pencarian -->
  <form method="get" action="berita.php" class="search-form">
    <?php if ($kategori) { ?>
      <input type="hidden" name="kategori" value="<?php echo $kategori; ?>">
    <?php } ?>
    <input type="text" name="q" placeholder="Cari berita..." value="<?php echo $keyword; ?>">
    <button type="submit">Cari</button>
  </form>

  <div class="daftar-berita">
    <?php while ($row = $result->fetch_assoc()) { ?>
      <article class="berita-card">
        <?php if (!empty($row['gambar'])) { ?>
          <div class="thumb-wrapper">
            <img src="admin/uploads/berita/<?php echo $row['gambar']; ?>" 
                 alt="<?php echo $row['judul']; ?>" 
                 class="thumb-berita">
          </div>
        <?php } ?>
        <div class="berita-content">
          <h3><a href="berita-detail.php?id=<?php echo $row['id_berita']; ?>">
            <?php echo $row['judul']; ?>
          </a></h3>
          <p class="meta">
            Kategori: <?php echo $row['nama_kategori']; ?> | 
            <?php echo date("d M Y", strtotime($row['tanggal'])); ?>
          </p>
          <p><?php echo substr(strip_tags($row['isi']), 0, 150); ?>...</p>
        </div>
      </article>
    <?php } ?>
  </div>

  <!-- Navigasi Pagination -->
  <div class="pagination">
    <?php if ($page > 1) { ?>
      <a href="berita.php?page=<?php echo $page - 1; ?><?php echo $kategori ? "&kategori=$kategori" : ""; ?><?php echo $keyword ? "&q=$keyword" : ""; ?>" class="btn-nav">← Prev</a>
    <?php } ?>

    <span>Halaman <?php echo $page; ?> dari <?php echo $total_pages; ?></span>

    <?php if ($page < $total_pages) { ?>
      <a href="berita.php?page=<?php echo $page + 1; ?><?php echo $kategori ? "&kategori=$kategori" : ""; ?><?php echo $keyword ? "&q=$keyword" : ""; ?>" class="btn-nav">Next →</a>
    <?php } ?>
  </div>
</main>

<?php include 'partials/footer.php'; ?>