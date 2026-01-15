<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data berita lama
$berita = $conn->query("SELECT * FROM berita WHERE id_berita=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];

    // Bersihkan newline literal \r\n agar jadi \n
    $isi = str_replace(["\r\n","\r"], "\n", $_POST['isi']);

    $id_kategori = (int)$_POST['id_kategori'];

    $fileName = $berita['gambar']; // default gambar lama
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "uploads/berita/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFile = $targetDir . $fileName;
        move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile);
    }

    // Gunakan prepared statement, tidak perlu real_escape_string
    $stmt = $conn->prepare("UPDATE berita SET judul=?, isi=?, id_kategori=?, gambar=? WHERE id_berita=?");
    $stmt->bind_param("ssisi", $judul, $isi, $id_kategori, $fileName, $id);
    $stmt->execute();
//catat log aktifitas
    catatLog($conn, $_SESSION['admin'], "Edit berita ID $id: $judul");

    // Redirect sebelum ada HTML
    header("Location: berita-list.php");
    exit;
}

// Baru include header setelah tidak ada redirect
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
?>

<main class="container">
  <section class="box-shadow">
    <h2>Edit Berita</h2>
    <form method="post" enctype="multipart/form-data">
      <label>Judul</label>
      <input type="text" name="judul" value="<?php echo htmlspecialchars($berita['judul']); ?>" required>

      <label>Isi</label>
      <textarea name="isi" rows="6" required><?php echo htmlspecialchars($berita['isi']); ?></textarea>

      <label>Kategori</label>
      <select name="id_kategori" required>
        <?php
        $kategori = $conn->query("SELECT * FROM kategori");
        while ($row = $kategori->fetch_assoc()) {
          $selected = $row['id_kategori'] == $berita['id_kategori'] ? "selected" : "";
          echo "<option value='{$row['id_kategori']}' $selected>{$row['nama_kategori']}</option>";
        }
        ?>
      </select>

      <label>Gambar</label>
      <?php if (!empty($berita['gambar'])) { ?>
        <img src="uploads/berita/<?php echo $berita['gambar']; ?>" alt="Preview" width="150"><br>
      <?php } ?>
      <input type="file" name="gambar">

      <button type="submit">Update</button>
    </form>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>