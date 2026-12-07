
<?php

header("Content-Type: application/json");

try {
    include "koneksi.php";
    include "auth.php";

    // Memeriksa API Key
    cekApiKey();

    $query = $koneksi->query(
        "SELECT * FROM buku"
    );

    echo json_encode(
        $query->fetchAll(PDO::FETCH_ASSOC),
        JSON_PRETTY_PRINT
    );

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
