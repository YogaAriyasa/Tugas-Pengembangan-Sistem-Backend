
<?php
session_start();

if (!isset($_SESSION["user"])) {
    header("Location: login.php");
    exit;
}

function cekRole($role) {

    $userRole = $_SESSION["user"]["role"];

    // Admin memiliki akses ke semua halaman
    if ($userRole == "admin") {
        return;
    }

    // Pemeriksaan role pengguna
    if ($userRole != $role) {
        http_response_code(403);
        die("Akses ditolak! Anda tidak memiliki izin.");
    }
}
?>
