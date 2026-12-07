
<?php

header("Content-Type: application/json");

try {
    include "koneksi.php";
    include "auth.php";

    // Memeriksa API Key
    cekApiKey();

    $id = $_GET['id'] ?? null;

    if (!$id || !ctype_digit((string)$id) || $id == 0) {
        http_response_code(404);

        echo json_encode([
            "pesan" => "Buku tidak ditemukan"
        ]);

        exit;
    }

    $query = $koneksi->prepare(
        "SELECT * FROM buku WHERE id = ?"
    );

    $query->execute([$id]);

    $data = $query->fetch(PDO::FETCH_ASSOC);

    if ($data) {
        echo json_encode($data, JSON_PRETTY_PRINT);
    } else {
        http_response_code(404);

        echo json_encode([
            "pesan" => "Buku tidak ditemukan"
        ]);
    }

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
