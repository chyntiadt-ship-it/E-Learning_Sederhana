<?php
include "../config/cek_admin.php";
include "../config/koneksi.php";

if (isset($_POST['simpan'])) {
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    $cek = mysqli_query($conn, "SELECT * FROM users WHERE username='$username'");

    if (mysqli_num_rows($cek) > 0) {
        echo "<script>
                alert('Username sudah digunakan!');
                window.location='tambah_user.php';
              </script>";
        exit;
    }

    $query = mysqli_query($conn, "INSERT INTO users (nama, username, password, role, status)
                                  VALUES ('$nama', '$username', '$password', '$role', '$status')");

    if ($query) {
        echo "<script>
                alert('Data user berhasil ditambahkan');
                window.location='data_user.php';
              </script>";
    } else {
        echo "<script>
                alert('Data user gagal ditambahkan');
                window.location='tambah_user.php';
              </script>";
    }
}
?>