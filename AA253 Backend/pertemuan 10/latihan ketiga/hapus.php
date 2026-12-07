
<?php

header("Content-Type: application/json");

try {
    include "koneksi.php";
    include "auth.php";

    cekBearerToken($koneksi);

    $id = $_GET['id'] ?? null;

    if (!$id || !ctype_digit((string)$id) || $id == 0) {
        http_response_code(404);

        echo json_encode([
            "pesan" => "Buku tidak ditemukan"
        ]);

        exit;
    }

    // Mengecek keberadaan buku
    $cek = $koneksi->prepare(
        "SELECT id FROM buku WHERE id = ?"
    );

    $cek->execute([$id]);

    if (!$cek->fetch()) {
        http_response_code(404);

        echo json_encode([
            "pesan" => "Buku tidak ditemukan"
        ]);

        exit;
    }

    // Menghapus buku
    $query = $koneksi->prepare(
        "DELETE FROM buku WHERE id = ?"
    );

    $query->execute([$id]);

    echo json_encode([
        "pesan" => "Buku berhasil dihapus"
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
