<?php
// bersihkan-isi.php
include 'config/db.php';

// Jalankan query replace untuk semua berita
$sql = "UPDATE berita 
        SET isi = REPLACE(REPLACE(isi, '\r\n', '\n'), '\r', '')";

if ($conn->query($sql) === TRUE) {
    echo "✅ Semua isi berita berhasil dibersihkan dari karakter \\r\\n.";
} else {
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>