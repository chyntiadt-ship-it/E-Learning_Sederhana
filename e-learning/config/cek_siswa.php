<?php
include "../config/cek_login.php";

if ($_SESSION['role'] != 'siswa') {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php?pesan=Akses ditolak");
    } elseif ($_SESSION['role'] == 'guru') {
        header("Location: ../guru/dashboard.php?pesan=Akses ditolak");
    }
    exit;
}
?>