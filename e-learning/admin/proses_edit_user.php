<?php
include "../config/cek_admin.php";
include "../config/koneksi.php";

if (isset($_POST['update'])) {
    $id_user = $_POST['id_user'];
    $nama = mysqli_real_escape_string($conn, $_POST['nama']);
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $status = mysqli_real_escape_string($conn, $_POST['status']);

    if (!empty($_POST['password'])) {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

        $query = mysqli_query($conn, "UPDATE users SET 
                                      nama='$nama',
                                      username='$username',
                                      password='$password',
                                      role='$role',
                                      status='$status'
                                      WHERE id_user='$id_user'");
    } else {
        $query = mysqli_query($conn, "UPDATE users SET 
                                      nama='$nama',
                                      username='$username',
                                      role='$role',
                                      status='$status'
                                      WHERE id_user='$id_user'");
    }

    if ($query) {
        echo "<script>
                alert('Data user berhasil diupdate');
                window.location='data_user.php';
              </script>";
    } else {
        echo "<script>
                alert('Data user gagal diupdate');
                window.location='data_user.php';
              </script>";
    }
}
?>