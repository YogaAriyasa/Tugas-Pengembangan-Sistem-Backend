
<?php

// API Key untuk endpoint GET
define("API_KEY", "kunci_api_buku_2026");

// Memeriksa API Key
function cekApiKey() {

    $key = $_SERVER['HTTP_X_API_KEY'] ?? '';

    if (!hash_equals(API_KEY, $key)) {
        http_response_code(401);

        echo json_encode([
            "pesan" => "API Key tidak valid"
        ]);

        exit;
    }
}

// Memeriksa Bearer Token

function cekBearerToken($koneksi) {

    $header = $_SERVER['HTTP_AUTHORIZATION']
        ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION']
        ?? '';

    if (function_exists('getallheaders')) {
        $headers = getallheaders();

        foreach ($headers as $name => $value) {
            if (strtolower($name) === 'authorization') {
                $header = $value;
                break;
            }
        }
    }

    if (!preg_match('/^Bearer\s+(\S+)$/i', $header, $matches)) {
        http_response_code(401);

        echo json_encode([
            "pesan" => "Bearer Token diperlukan"
        ]);

        exit;
    }

    $token = $matches[1];

    $token_hash = hash('sha256', $token);

    $query = $koneksi->prepare(
        "SELECT * FROM api_tokens
         WHERE token_hash = ?
         AND expires_at > UTC_TIMESTAMP()"
    );

    $query->execute([$token_hash]);

    if (!$query->fetch(PDO::FETCH_ASSOC)) {
        http_response_code(401);

        echo json_encode([
            "pesan" => "Token tidak valid atau sudah kedaluwarsa"
        ]);

        exit;
    }
}
