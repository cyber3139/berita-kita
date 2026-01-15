<?php
session_start();
if (isset($_SESSION['admin'])) {
  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
  <h2>Login Admin</h2>
  <form action="proses-login.php" method="post" class="box-shadow" style="max-width:300px;">
    <label>Username:</label>
    <input type="text" name="username" required>
    <label>Password:</label>
    <input type="password" name="password" required>
    <button type="submit">Login</button>
  </form>
</body>
</html>