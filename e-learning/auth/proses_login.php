<?php
session_start();
include "../config/koneksi.php";

if (isset($_POST['login'])) {
    $username = mysqli_real_escape_string($conn, $_POST['username']);
    $password = $_POST['password'];

    $query = mysqli_query($conn, "SELECT * FROM users WHERE username='$username' AND status='aktif'");
    $user = mysqli_fetch_assoc($query);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['id_user'] = $user['id_user'];
        $_SESSION['nama'] = $user['nama'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] == 'admin') {
            header("Location: ../admin/dashboard.php");
        } elseif ($user['role'] == 'guru') {
            header("Location: ../guru/dashboard.php");
        } elseif ($user['role'] == 'siswa') {
            header("Location: ../siswa/dashboard.php");
        }
        exit;
    } else {
        header("Location: login.php?pesan=Username atau password salah");
        exit;
    }
} else {
    header("Location: login.php");
    exit;
}
?>