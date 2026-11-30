
<?php
require_once "auth.php";

cekRole("admin");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Halaman Admin</title>
</head>

<?php include "tema.php"; ?>

<h2>Halaman Admin</h2>

<p>Selamat datang di halaman Admin!</p>
<p>Anda memiliki hak akses penuh.</p>

<a href="beranda.php">Kembali ke Beranda</a>
<br><br>

<a href="editor.php">Masuk Halaman Editor</a>
<br><br>

<a href="logout.php">Logout</a>

</html>
