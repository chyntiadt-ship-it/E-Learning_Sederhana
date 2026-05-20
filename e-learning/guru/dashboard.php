<?php
include "../config/cek_guru.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Guru</title>
</head>
<body>
    <h2>Dashboard Guru</h2>
<?php if (isset($_GET['pesan'])) { ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($_GET['pesan']); ?>
    </p>
<?php } ?>

    <p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>

    <ul>
        <li><a href="materi.php">Kelola Materi</a></li>
        <li><a href="tugas.php">Kelola Tugas</a></li>
        <li><a href="pengumpulan.php">Pengumpulan Tugas</a></li>
        <li><a href="input_nilai.php">Input Nilai</a></li>
    </ul>

    <a href="../auth/logout.php">Logout</a>
</body>
</html>