<?php
include "../config/cek_login.php";

if ($_SESSION['role'] != 'guru') {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php?pesan=Akses ditolak");
    } elseif ($_SESSION['role'] == 'siswa') {
        header("Location: ../siswa/dashboard.php?pesan=Akses ditolak");
    }
    exit;
}
?>