<?php
include "../config/cek_siswa.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Siswa</title>
</head>
<body>
    <h2>Dashboard Siswa</h2>
<?php if (isset($_GET['pesan'])) { ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($_GET['pesan']); ?>
    </p>
<?php } ?>
    <p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>

    <ul>
        <li><a href="materi.php">Lihat Materi</a></li>
        <li><a href="tugas.php">Lihat Tugas</a></li>
        <li><a href="nilai.php">Lihat Nilai</a></li>
    </ul>

    <a href="../auth/logout.php">Logout</a>
</body>
</html>