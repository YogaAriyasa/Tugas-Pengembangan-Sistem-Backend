
<?php

try {
    $koneksi = new PDO(
        "mysql:host=localhost;dbname=db_perpustakaan;charset=utf8mb4",
        "root",
        ""
    );

    $koneksi->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $e) {
    http_response_code(500);

    header("Content-Type: application/json");

    echo json_encode([
        "pesan" => "Koneksi database gagal"
    ]);

    exit;
}

?>
