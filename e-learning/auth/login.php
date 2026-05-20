<?php
session_start();

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] == 'admin') {
        header("Location: ../admin/dashboard.php");
    } elseif ($_SESSION['role'] == 'guru') {
        header("Location: ../guru/dashboard.php");
    } elseif ($_SESSION['role'] == 'siswa') {
        header("Location: ../siswa/dashboard.php");
    }
    exit;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login E-Learning</title>
</head>
<body>
    <h2>Login E-Learning</h2>

    <?php if (isset($_GET['pesan'])) { ?>
        <p style="color:red;">
            <?php echo htmlspecialchars($_GET['pesan']); ?>
        </p>
    <?php } ?>

    <form action="proses_login.php" method="POST">
        <label>Username</label><br>
        <input type="text" name="username" required><br><br>

        <label>Password</label><br>
        <input type="password" name="password" required><br><br>

        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>