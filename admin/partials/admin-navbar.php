<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>
<nav class="admin-navbar">
  <div class="navbar-brand">Admin Panel</div>
  <button class="navbar-toggle" onclick="document.querySelector('.admin-navbar ul').classList.toggle('show')">☰</button>
  
  <ul>
    <li><a href="index.php" class="<?php echo $current_page=='index.php' ? 'active' : ''; ?>">🏠 Dashboard</a></li>
    <?php if ($_SESSION['role'] == 'admin') { ?>
      <li><a href="user-list.php" class="<?php echo $current_page=='user-list.php' ? 'active' : ''; ?>">👥 Kelola User</a></li>
      <li><a href="laporan.php" class="<?php echo $current_page=='laporan.php' ? 'active' : ''; ?>">📊 Laporan</a></li>
      <li><a href="log-aktivitas.php" class="<?php echo $current_page=='log-aktivitas.php' ? 'active' : ''; ?>">📜 Log Aktivitas</a></li>
      <li><a href="update-settings.php" class="<?php echo $current_page=='setting.php' ? 'active' : ''; ?>">⚙️ Website Setting</a></li>
    <?php } ?>
    <?php if ($_SESSION['role'] == 'editor' || $_SESSION['role'] == 'admin') { ?>
      <li class="dropdown">
        <button class="dropbtn">🛠️ CRUD ▼</button>
        <div class="dropdown-content">
          <a href="berita-list.php" class="<?php echo $current_page=='berita-list.php' ? 'active' : ''; ?>">📰 Berita</a>
          <a href="kategori-list.php" class="<?php echo $current_page=='kategori-list.php' ? 'active' : ''; ?>">📂 Kategori</a>
        </div>
      </li>
    <?php } ?>

    <li><a href="logout.php" class="<?php echo $current_page=='logout.php' ? 'active' : ''; ?>">🚪 Logout</a></li>
  </ul>
</nav>