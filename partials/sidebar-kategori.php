<?php
include 'config/db.php';

// Ambil kategori dari database
$kategori = $conn->query("SELECT * FROM kategori");
?>

<aside class="sidebar-kategori">
  <h4>Kategori</h4>
  <ul>
    <?php while ($row = $kategori->fetch_assoc()) { ?>
      <li><a href="berita.php?kategori=<?php echo $row['nama_kategori']; ?>">
        <?php echo $row['nama_kategori']; ?>
      </a></li>
    <?php } ?>
  </ul>
</aside>