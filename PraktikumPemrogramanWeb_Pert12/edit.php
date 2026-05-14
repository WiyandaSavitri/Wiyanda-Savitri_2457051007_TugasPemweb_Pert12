<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama']) || $_SESSION['nama'] != "admin") {
    header("Location: dashboard.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: dashboard.php");
    exit();
}

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT nama FROM users WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    header("Location: dashboard.php");
    exit();
}

$data = $result->fetch_assoc();

if (isset($_POST['update'])) {

    $nama_baru = trim($_POST['nama']);
    $password_baru = $_POST['password'];

    $hashed_password = password_hash($password_baru, PASSWORD_BCRYPT);

    $stmt_update = $conn->prepare("UPDATE users SET nama = ?, password = ? WHERE id = ?");
    $stmt_update->bind_param("ssi", $nama_baru, $hashed_password, $id);

    $stmt_update->execute();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Data Pengguna</title>
</head>
<body>

<h2>Edit Data Pengguna</h2>

<form method="POST">

    <label>Nama Pengguna:</label><br>
    <input type="text" name="nama"
           value="<?php echo htmlspecialchars($data['nama']); ?>"
           required>
    <br><br>

    <label>Password Baru:</label><br>
    <input type="password" name="password"
           placeholder="Masukkan password baru"
           required>
    <br><br>

    <button type="submit" name="update">
        Simpan Perubahan
    </button>

    <br><br>

    <a href="dashboard.php">
        <button type="button">Batal</button>
    </a>

</form>

</body>
</html>