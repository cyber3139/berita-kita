<?php
session_start();
include 'functions.php';
cekRole(['admin']);
include '../config/db.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Ambil data user lama
$user = $conn->query("SELECT * FROM users WHERE id=$id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    // Jika password diisi, hash baru
    if (!empty($password)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username=?, password=?, role=? WHERE id=?");
        $stmt->bind_param("sssi", $username, $hash, $role, $id);
    } else {
        // Jika password kosong, tidak diubah
        $stmt = $conn->prepare("UPDATE users SET username=?, role=? WHERE id=?");
        $stmt->bind_param("ssi", $username, $role, $id);
    }

    $stmt->execute();
    catatLog($conn, $_SESSION['admin'], "Edit user: $username");
    header("Location: user-list.php");
    exit;
}

include 'partials/admin-header.php';
include 'partials/admin-navbar.php';
?>

<main class="container">
  <section class="box-shadow">
    <h2>Edit User</h2>
    <form method="post">
      <label>Username</label>
      <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required>

      <label>Password (kosongkan jika tidak ingin diubah)</label>
      <input type="password" name="password">

      <label>Role</label>
      <select name="role" required>
        <option value="admin" <?php if ($user['role'] == 'admin') echo 'selected'; ?>>Admin</option>
        <option value="editor" <?php if ($user['role'] == 'editor') echo 'selected'; ?>>Editor</option>
      </select>

      <button type="submit">Update</button>
    </form>
  </section>
</main>

<?php include 'partials/admin-footer.php'; ?>