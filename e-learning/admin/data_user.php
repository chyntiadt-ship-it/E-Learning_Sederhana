<?php
include "../config/cek_admin.php";
include "../config/koneksi.php";

$query = mysqli_query($conn, "SELECT * FROM users ORDER BY id_user DESC");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data User</title>
</head>
<body>
    <h2>Data User</h2>

    <a href="dashboard.php">Kembali ke Dashboard</a> |
    <a href="tambah_user.php">Tambah User</a>
    <br><br>

    <table border="1" cellpadding="8" cellspacing="0">
        <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>

        <?php
        $no = 1;
        while ($data = mysqli_fetch_assoc($query)) {
        ?>
            <tr>
                <td><?php echo $no++; ?></td>
                <td><?php echo htmlspecialchars($data['nama']); ?></td>
                <td><?php echo htmlspecialchars($data['username']); ?></td>
                <td><?php echo htmlspecialchars($data['role']); ?></td>
                <td><?php echo htmlspecialchars($data['status']); ?></td>
                <td>
                    <a href="edit_user.php?id=<?php echo $data['id_user']; ?>">Edit</a> |
                    <a href="hapus_user.php?id=<?php echo $data['id_user']; ?>" onclick="return confirm('Yakin ingin menghapus user ini?')">Hapus</a>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>
</html>