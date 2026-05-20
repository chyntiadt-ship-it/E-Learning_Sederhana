<?php
include "../config/cek_admin.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Tambah User</title>
</head>
<body>
    <h2>Tambah User</h2>

    <a href="data_user.php">Kembali</a>
    <br><br>

    <form action="proses_tambah_user.php" method="POST">
        <label>Nama</label><br>
        <input type="text" name="nama" required><br><br>

        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <label>Role</label><br>
        <select name="role" required>
            <option value="">-- Pilih Role --</option>
            <option value="admin">Admin</option>
            <option value="guru">Guru</option>
            <option value="siswa">Siswa</option>
        </select><br><br>

        <label>Status</label><br>
        <select name="status" required>
            <option value="aktif">Aktif</option>
            <option value="nonaktif">Nonaktif</option>
        </select><br><br>

        <button type="submit" name="simpan">Simpan</button>
    </form>
</body>
</html>