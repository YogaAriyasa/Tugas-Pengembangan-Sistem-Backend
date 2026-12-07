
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

    // Mengecek ID buku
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

    // Mengambil data JSON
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

    $tahun = $data['tahun_terbit'] ?? '';

    if (!preg_match('/^[0-9]{4}$/', (string)$tahun)) {
        http_response_code(422);

        echo json_encode([
            "pesan" => "Tahun harus terdiri dari 4 digit angka"
        ]);

        exit;
    }

    $stok = $data['stok'] ?? 0;

    $sql = "UPDATE buku SET
            judul = :judul,
            penulis = :penulis,
            tahun_terbit = :tahun,
            stok = :stok
            WHERE id = :id";

    $query = $koneksi->prepare($sql);

    $query->execute([
        ':judul' => trim($data['judul']),
        ':penulis' => trim($data['penulis']),
        ':tahun' => $tahun,
        ':stok' => $stok,
        ':id' => $id
    ]);

    echo json_encode([
        "pesan" => "Buku berhasil diperbarui"
    ]);

} catch (PDOException $e) {
    http_response_code(500);

    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
