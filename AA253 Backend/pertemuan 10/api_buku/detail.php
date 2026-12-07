<?php

header("Content-Type: application/json");

include "koneksi.php";

if (!isset($_GET['id'])) {
    http_response_code(400);

    echo json_encode([
        "pesan" => "ID buku harus diisi"
    ]);

    exit;
}

$id = intval($_GET['id']);

$query = mysqli_query(
    $koneksi,
    "SELECT * FROM buku WHERE id = $id"
);

if (mysqli_num_rows($query) > 0) {

    $data = mysqli_fetch_assoc($query);

    echo json_encode($data, JSON_PRETTY_PRINT);

} else {

    http_response_code(404);

    echo json_encode([
        "pesan" => "Buku tidak ditemukan"
    ]);

}

?>