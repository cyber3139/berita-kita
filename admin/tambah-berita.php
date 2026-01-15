<?php
session_start();
require_once 'functions.php';
cekRole(['admin','editor']);
require_once '../config/db.php';

// Proses form (POST)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Ambil data POST (sanitasi sesuai kebutuhan)
    $judul       = trim($_POST['judul'] ?? '');
    $isi         = trim($_POST['isi'] ?? '');
    $idKategori  = (int)($_POST['id_kategori'] ?? 0);
    $gambar      = $_FILES['gambar'] ?? null;

    // Validasi sederhana
    if ($judul === '' || $isi === '' || $idKategori === 0) {
        // Jangan header redirect di sini; tampilkan pesan di bawah
        $error = 'Judul, isi, dan kategori wajib diisi.';
    } else {
        // Handle upload gambar (opsional)
        $namaFile = null;
        if ($gambar && $gambar['error'] === UPLOAD_ERR_OK) {
            $ext = pathinfo($gambar['name'], PATHINFO_EXTENSION);
            $namaFile = 'berita_' . time() . '.' . strtolower($ext);
            $tujuan = __DIR__ . '/uploads/berita/' . $namaFile;
            move_uploaded_file($gambar['tmp_name'], $tujuan);
        }

        // Insert berita
        $stmt = $conn->prepare("INSERT INTO berita (judul, isi, id_kategori, gambar, tanggal) VALUES (?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssis", $judul, $isi, $idKategori, $namaFile);
        if ($stmt->execute()) {
            // Ambil ID baru
            $idBaru = $conn->insert_id;

            // Catat log (gunakan kolom 'admin' sesuai tabel kamu)
            catatLog($conn, $_SESSION['admin'], "Menambah berita ID $idBaru: $judul");

            // Redirect sebelum ada output
            header("Location: berita-list.php");
            exit;
        } else {
            $error = 'Gagal menyimpan berita. Silakan coba lagi.';
        }
    }
}

// Setelah blok proses di atas, boleh include template/HTML
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
?>

<main class="container">
  <section class="box-shadow">
    <h2>Tambah Berita</h2>

    <?php if (!empty($error)): ?>
      <p style="color:red;"><?php echo htmlspecialchars($error); ?></p>
    <?php endif; ?>

    <form method="post" enctype="multipart/form-data">
      <label>Judul</label>
      <input type="text" name="judul" required>

      <label>Isi</label>
      <textarea name="isi" rows="8" required></textarea>

      <label>Kategori</label>
      <select name="id_kategori" required>
        <?php
        $kategori = $conn->query("SELECT id_kategori, nama_kategori FROM kategori ORDER BY nama_kategori ASC");
        while ($row = $kategori->fetch_assoc()) {
            echo "<option value='{$row['id_kategori']}'>".htmlspecialchars($row['nama_kategori'])."</option>";
        }
        ?>
      </select>

      <label>Gambar (opsional)</label>
      <input type="file" name="gambar" accept="image/*">

      <button type="submit">Simpan</button>
    </form>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>