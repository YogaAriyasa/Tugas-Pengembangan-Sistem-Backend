
<?php
// Cek apakah form sudah dikirim
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = trim($_POST["nama"]);

    if ($nama != "") {
        setcookie("nama_pengunjung", $nama, [
            "expires" => time() + (30 * 24 * 60 * 60),
            "path" => "/",
            "httponly" => true,
            "samesite" => "Lax"
        ]);

        header("Location: pengunjung.php");
        exit;
    }
}

// Ambil nama dari cookie
$namaPengunjung = $_COOKIE["nama_pengunjung"] ?? "";
?>

<!DOCTYPE html>
<html>
<head>
    <title>Pengunjung</title>
</head>
<body>

<?php if ($namaPengunjung != ""): ?>

    <h2>
        Selamat datang kembali,
        <?= htmlspecialchars($namaPengunjung, ENT_QUOTES, "UTF-8"); ?>!
    </h2>

<?php else: ?>

    <h2>Selamat datang!</h2>

    <form method="POST">
        <label>Masukkan nama:</label>
        <input type="text" name="nama" required>
        <button type="submit">Simpan Nama</button>
    </form>

<?php endif; ?>

</body>
</html>
