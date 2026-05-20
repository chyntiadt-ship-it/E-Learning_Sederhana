<?php
include "../config/cek_admin.php";
include "../config/koneksi.php";

$id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM users WHERE id_user='$id'");
$data = mysqli_fetch_assoc($query);

if (!$data) {
    echo "<script>
            alert('Data user tidak ditemukan');
            window.location='data_user.php';
          </script>";
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>

    <a href="data_user.php">Kembali</a>
    <br><br>

    <form action="proses_edit_user.php" method="POST">
        <input type="hidden" name="id_user" value="<?php echo $data['id_user']; ?>">

        <label>Nama</label><br>
        <input type="text" name="nama" value="<?php echo htmlspecialchars($data['nama']); ?>" required><br><br>

        <label>Username</label><br>
        <input type="text" name="username" value="<?php echo htmlspecialchars($data['username']); ?>" required><br><br>

        <label>Password Baru</label><br>
        <input type="password" name="password">
        <small>Kosongkan jika tidak ingin mengubah password</small>
        <br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="admin" <?php if ($data['role'] == 'admin') echo 'selected'; ?>>Admin</option>
            <option value="guru" <?php if ($data['role'] == 'guru') echo 'selected'; ?>>Guru</option>
            <option value="siswa" <?php if ($data['role'] == 'siswa') echo 'selected'; ?>>Siswa</option>
        </select><br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="aktif" <?php if ($data['status'] == 'aktif') echo 'selected'; ?>>Aktif</option>
            <option value="nonaktif" <?php if ($data['status'] == 'nonaktif') echo 'selected'; ?>>Nonaktif</option>
        </select><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>