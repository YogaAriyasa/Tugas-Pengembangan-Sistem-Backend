
<?php
// Menyimpan cookie selama 1 tahun
setcookie(
    "consent",
    "accepted",
    time() + (365 * 24 * 60 * 60),
    "/"
);

// Kembali ke halaman utama
header("Location: index.php");
exit;
?>
