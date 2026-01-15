<?php
session_start();
include 'functions.php';
cekRole(['admin','editor']);
include '../config/db.php';

if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

$id = (int)$_GET['id'];
$kategori = $conn->query("SELECT * FROM kategori WHERE id_kategori=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $nama = trim($_POST['nama_kategori']);
  $nama = $conn->real_escape_string($nama);

  $cek = $conn->prepare("SELECT COUNT(*) AS jml FROM kategori WHERE nama_kategori=? AND id_kategori<>?");
  $cek->bind_param("si", $nama, $id);
  $cek->execute();
  $result = $cek->get_result()->fetch_assoc();

  if ($result['jml'] > 0) {
    echo "Kategori dengan nama <b>$nama</b> sudah ada. <a href='kategori-list.php'>Kembali</a>";
  } else {
    $conn->query("UPDATE kategori SET nama_kategori='$nama' WHERE id_kategori=$id");
    catatLog($conn, $_SESSION['admin'], "Mengedit kategori ID $id menjadi: $nama");
    header("Location: kategori-list.php");
    exit;
  }
}
?>
<?php include 'partials/admin-header.php'; ?>
<?php include 'partials/admin-navbar.php'; ?>
<h2>Edit Kategori</h2>
<form method="post">
  Nama Kategori: <input type="text" name="nama_kategori" value="<?php echo $kategori['nama_kategori']; ?>" required>
  <button type="submit">Update</button>
</form>