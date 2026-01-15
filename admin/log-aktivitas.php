<?php
session_start();
include 'functions.php';
cekRole(['admin']);
include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
include '../config/db.php';
?>

<main class="admin-container">
  <h1>Log Aktivitas Admin</h1>
  <table border="1" cellpadding="8" cellspacing="0">
    <tr>
      <th>ID</th>
      <th>Admin</th>
      <th>Aksi</th>
      <th>Waktu</th>
    </tr>
    <?php
    $result = $conn->query("SELECT * FROM log_aktivitas ORDER BY waktu DESC");
    while ($row = $result->fetch_assoc()) {
      echo "<tr>
              <td>{$row['id_log']}</td>
              <td>{$row['admin']}</td>
              <td>{$row['aksi']}</td>
              <td>{$row['waktu']}</td>
            </tr>";
    }
    ?>
  </table>
</main>

<?php include 'partials/admin-footer.php'; ?>