<?php
include 'config/db.php';

// Ambil data settings dari database
$settings = $conn->query("SELECT * FROM settings LIMIT 1")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?php echo $settings['site_name']; ?></title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <!-- Top bar: logo + tagline + navbar -->
  <div class="top-bar">
  <div class="logo-area">
    <h1><?php echo $settings['site_name']; ?></h1>
    <p class="tagline"><?php echo $settings['tagline']; ?></p>
  </div>
  <?php include 'navbar.php'; ?>
</div>