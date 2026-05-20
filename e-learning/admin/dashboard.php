<?php
include "../config/cek_admin.php";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Dashboard Admin</title>
</head>
<body>
    <h2>Dashboard Admin</h2>

<?php if (isset($_GET['pesan'])) { ?>
    <p style="color:red;">
        <?php echo htmlspecialchars($_GET['pesan']); ?>
    </p>
<?php } ?>

<p>Selamat datang, <?php echo $_SESSION['nama']; ?></p>

    <ul>
        <li><a href="data_user.php">Data User</a></li>
        <li><a href="data_kelas.php">Data Kelas</a></li>
        <li><a href="data_mapel.php">Data Mata Pelajaran</a></li>
        <li><a href="mapping_kelas.php">Mapping Kelas</a></li>
    </ul>

    <a href="../auth/logout.php">Logout</a>
</body>
</html>