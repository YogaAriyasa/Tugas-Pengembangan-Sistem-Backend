
<?php
require_once "auth.php";

$username = $_SESSION["user"]["username"];
$role = $_SESSION["user"]["role"];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Beranda</title>
</head>

<?php include "tema.php"; ?>

<h2>Halaman Beranda</h2>

<p>Selamat datang, <?php echo htmlspecialchars($username); ?>!</p>
<p>Role Anda: <?php echo htmlspecialchars($role); ?></p>

<h3>Menu Halaman</h3>

<?php if ($role == "admin"): ?>

    <a href="admin.php">Masuk Halaman Admin</a>
    <br><br>

    <a href="editor.php">Masuk Halaman Editor</a>
    <br><br>

<?php elseif ($role == "editor"): ?>

    <a href="editor.php">Masuk Halaman Editor</a>
    <br><br>

<?php endif; ?>

<a href="logout.php">Logout</a>

</html>
