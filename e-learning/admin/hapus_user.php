<?php
include "../config/cek_admin.php";
include "../config/koneksi.php";

$id = $_GET['id'];

if ($id == $_SESSION['id_user']) {
    echo "<script>
            alert('User yang sedang login tidak boleh dihapus');
            window.location='data_user.php';
          </script>";
    exit;
}

$query = mysqli_query($conn, "DELETE FROM users WHERE id_user='$id'");

if ($query) {
    echo "<script>
            alert('Data user berhasil dihapus');
            window.location='data_user.php';
          </script>";
} else {
    echo "<script>
            alert('Data user gagal dihapus. Kemungkinan user sudah terhubung dengan data lain.');
            window.location='data_user.php';
          </script>";
}
?>