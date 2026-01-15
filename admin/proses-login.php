<?php
session_start();
include '../config/db.php';

$username = $_POST['username'];
$password = $_POST['password'];

// Ambil user dari database
$stmt = $conn->prepare("SELECT * FROM users WHERE username=?");
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();

if ($user) {
  // Cek password
  if (
    // Untuk user lama yang pakai MD5
    (strlen($user['password']) === 32 && md5($password) === $user['password']) ||

    // Untuk user baru yang pakai bcrypt
    (strlen($user['password']) > 32 && password_verify($password, $user['password']))
  ) {
    $_SESSION['admin'] = $user['username'];
    $_SESSION['role'] = $user['role'];
    header("Location: index.php");
    exit;
  }
}

echo "<p style='color:red;'>Login gagal. Username atau password salah.</p>";