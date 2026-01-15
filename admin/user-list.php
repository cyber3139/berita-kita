<?php
session_start();
include 'functions.php';
cekRole(['admin']);
include '../config/db.php';

// Cek login
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>
<?php include 'partials/admin-header.php'; ?>
<?php include 'partials/admin-navbar.php'; ?>

  <h1>Daftar User</h1>
  <a href="tambah-user.php">+ Tambah User</a>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>Username</th>
      <th>Role</th>
      <th>Aksi</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM users");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['username']}</td>
              <td>{$row['role']}</td>
              <td>
                <a href='edit-user.php?id={$row['id']}'>Edit</a> | 
                <a href='hapus-user.php?id={$row['id']}'>Hapus</a>
              </td>
            </tr>";
    }
    ?>
  </table>
<?php include 'partials/admin-footer.php'; ?>