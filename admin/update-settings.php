<?php
session_start();
include '../config/db.php';
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';

// Cek login admin
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}

// Ambil settings
$stmt = $conn->prepare("SELECT * FROM settings LIMIT 1");
$stmt->execute();
$settings = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Update jika ada POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $site_name = trim($_POST['site_name']);
  $tagline   = trim($_POST['tagline']);
  $logo      = $settings['logo']; // default logo lama

  // Jika ada file logo baru
  if (!empty($_FILES['logo']['name'])) {
    $target_dir = "../uploads/logo/";
    if (!is_dir($target_dir)) {
      mkdir($target_dir, 0777, true);
    }
    $file_name = time() . "_" . basename($_FILES['logo']['name']);
    $target_file = $target_dir . $file_name;

    // Validasi tipe file
    $allowed_types = ['image/jpeg','image/png','image/gif'];
    if (in_array($_FILES['logo']['type'], $allowed_types)) {
      move_uploaded_file($_FILES['logo']['tmp_name'], $target_file);
      $logo = $file_name;
    }
  }

  $stmt = $conn->prepare("UPDATE settings SET site_name=?, tagline=?, logo=? WHERE id=?");
  $stmt->bind_param("sssi", $site_name, $tagline, $logo, $settings['id']);
  $stmt->execute();
  $stmt->close();

  $_SESSION['success'] = "Pengaturan website berhasil diperbarui!";
  header("Location: index.php");
  exit;
}
?>

<h2>Ubah Pengaturan Website</h2>

<?php if (isset($_SESSION['success'])) { ?>
  <div class="alert-success">
    <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
  </div>
<?php } ?>

<form method="post" class="form-setting" enctype="multipart/form-data">
  <div class="form-group">
    <label for="site_name">Nama Website:</label>
    <input type="text" id="site_name" name="site_name" 
           value="<?php echo htmlspecialchars($settings['site_name']); ?>" required>
  </div>

  <div class="form-group">
    <label for="tagline">Tagline:</label>
    <input type="text" id="tagline" name="tagline" 
           value="<?php echo htmlspecialchars($settings['tagline']); ?>" required>
  </div>

  <div class="form-group">
    <label for="logo">Logo Website:</label><br>
    <?php if (!empty($settings['logo'])) { ?>
      <img src="../uploads/logo/<?php echo $settings['logo']; ?>" alt="Logo" height="60"><br>
    <?php } ?>
    <input type="file" id="logo" name="logo" accept="image/*">
    <small>Format: JPG, PNG, GIF</small>
  </div>

  <button type="submit" class="btn-save">💾 Simpan</button>
</form>
<?php include 'partials/admin-footer.php'; ?>