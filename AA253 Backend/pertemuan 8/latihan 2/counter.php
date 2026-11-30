
<?php
session_start();

// Inisialisasi jumlah kunjungan
if (!isset($_SESSION['kunjungan'])) {
    $_SESSION['kunjungan'] = 0;
}

// Tambah jumlah kunjungan
$_SESSION['kunjungan']++;

// Reset jumlah kunjungan
if (isset($_POST['reset'])) {
    $_SESSION['kunjungan'] = 0;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Counter Kunjungan</title>
</head>
<body>

    <h2>Counter Kunjungan</h2>

    <p>
        Anda mengunjungi halaman ini
        <b><?php echo $_SESSION['kunjungan']; ?></b>
        kali.
    </p>

    <form method="POST">
        <button type="submit" name="reset">Reset</button>
    </form>

</body>
</html>
