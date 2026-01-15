<?php
if (!isset($_SESSION)) {
  session_start();
}
if (!isset($_SESSION['admin'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Admin Panel</title>
  <!-- CSS khusus admin -->
  <link rel="stylesheet" href="assets/css/admin.css">
</head>
<body>