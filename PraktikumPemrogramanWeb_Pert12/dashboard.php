<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['nama'])) {
    header("Location: auth.php");
    exit();
}

if (isset($_GET['hapus']) && $_SESSION['nama'] == "admin") {
    $id = $_GET['hapus'];

    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();

    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
</head>
<body>

<h2>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?>!</h2>

<a href="logout.php">
    <button>Logout</button>
</a>

<?php if ($_SESSION['nama'] == "admin") { ?>

    <hr>

    <h3>Menu Admin: Kelola Pengguna</h3>

    <table border="1" cellpadding="10" cellspacing="0">
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Aksi</th>
        </tr>

        <?php
        $result = $conn->query("SELECT id, nama FROM users ORDER BY id DESC");

        while ($row = $result->fetch_assoc()) {
        ?>

        <tr>
            <td><?php echo $row['id']; ?></td>
            <td><?php echo htmlspecialchars($row['nama']); ?></td>
            <td>
                 <button onclick="window.location.href='edit.php?id=<?php echo $row['id']; ?>'">
                    Edit
                 </button>

                 <button onclick="if(confirm('Yakin ingin menghapus data ini?')) { window.location.href='dashboard.php?hapus=<?php echo $row['id']; ?>'; }">
                    Hapus
                 </button>
            </td>
        </tr>

        <?php } ?>

    </table>

<?php } ?>

</body>
</html>