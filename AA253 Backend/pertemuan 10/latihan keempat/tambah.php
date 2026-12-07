
<?php

header("Content-Type: application/json");

try {
    include "koneksi.php";
    include "auth.php";

    cekBearerToken($koneksi);

    $data = json_decode(file_get_contents("php://input"), true);

    if (
        empty(trim($data['judul'] ?? '')) ||
        empty(trim($data['penulis'] ?? ''))
    ) {
        http_response_code(400);

        echo json_encode([
            "pesan" => "Judul dan penulis wajib diisi"
        ]);

        exit;
    }

    $judul = trim($data['judul']);
    $penulis = trim($data['penulis']);
    $tahun = $data['tahun_terbit'] ?? '';

    if (!preg_match('/^[0-9]{4}$/', (string)$tahun)) {
        http_response_code(422);

        echo json_encode([
            "pesan" => "Tahun harus terdiri dari 4 digit angka"
        ]);

        exit;
    }

    $stok = $data['stok'] ?? 0;

    $sql = "INSERT INTO buku
            (judul, penulis, tahun_terbit, stok)
            VALUES (:judul, :penulis, :tahun, :stok)";

    $query = $koneksi->prepare($sql);

    $query->execute([
        ':judul' => $judul,
        ':penulis' => $penulis,
        ':tahun' => $tahun,
        ':stok' => $stok
    ]);

    http_response_code(201);

    echo json_encode([
        "pesan" => "Buku berhasil ditambahkan",
        "id" => $koneksi->lastInsertId()
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
