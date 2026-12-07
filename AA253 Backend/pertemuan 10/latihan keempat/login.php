
<?php

header("Content-Type: application/json");

try {
    include "koneksi.php";

    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        http_response_code(405);
        echo json_encode([
            "pesan" => "Gunakan method POST"
        ]);
        exit;
    }

    // Mengambil dan membaca data JSON
    $json = file_get_contents("php://input");
    $data = json_decode($json, true);

    if (!is_array($data)) {
        http_response_code(400);
        echo json_encode([
            "pesan" => "Format JSON tidak valid"
        ]);
        exit;
    }

    $username = $data['username'] ?? '';
    $password = $data['password'] ?? '';

    if (!is_string($username) || !is_string($password)
        || $username === '' || $password === '') {
        http_response_code(400);
        echo json_encode([
            "pesan" => "Username dan password wajib diisi"
        ]);
        exit;
    }

    // Memeriksa akun pengguna
    $query = $koneksi->prepare(
        "SELECT * FROM users WHERE username = ?"
    );

    $query->execute([$username]);
    $user = $query->fetch(PDO::FETCH_ASSOC);

    if (!$user || !password_verify(
        $password,
        $user['password_hash']
    )) {
        http_response_code(401);
        echo json_encode([
            "pesan" => "Username atau password salah"
        ]);
        exit;
    }

    // Membuat token acak
    $token = bin2hex(random_bytes(32));

    // Menyimpan hash token
    $token_hash = hash('sha256', $token);

    $sql = "INSERT INTO api_tokens
            (user_id, token_hash, expires_at)
            VALUES (?, ?, DATE_ADD(UTC_TIMESTAMP(), INTERVAL 1 HOUR))";

    $insert = $koneksi->prepare($sql);

    $insert->execute([
        $user['id'],
        $token_hash
    ]);

    // Mengirim token kepada pengguna
    http_response_code(200);

    echo json_encode([
        "pesan" => "Login berhasil",
        "token_type" => "Bearer",
        "access_token" => $token,
        "expires_in" => 3600
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        "pesan" => "Terjadi kesalahan pada server"
    ]);
}

?>
