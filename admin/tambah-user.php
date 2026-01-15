<?php
session_start();
include 'functions.php';
cekRole(['admin']);
include '../config/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
  $username = $_POST['username'];
  $password = password_hash($_POST['password'], PASSWORD_DEFAULT); // lebih aman
  $role = $_POST['role'];

  $conn->query("INSERT INTO users (username, password, role) VALUES ('$username', '$password', '$role')");
  header("Location: user-list.php");
}
?>
<?php include 'partials/admin-header.php'; ?>
<?php include 'partials/admin-navbar.php'; ?>
<h2>Tambah User</h2>
<form method="post">
  Username: <input type="text" name="username" required><br>
  Password: <input type="password" name="password" required><br>
  Role: 
  <select name="role">
    <option value="admin">Admin</option>
    <option value="editor">Editor</option>
  </select><br>
  <button type="submit">Simpan</button>
</form>