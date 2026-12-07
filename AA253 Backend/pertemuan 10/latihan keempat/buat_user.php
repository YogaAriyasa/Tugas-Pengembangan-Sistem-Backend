<?php

include "koneksi.php";

$username = "admin";
$password = "admin123";

$password_hash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

$query = $koneksi->prepare(
    "INSERT INTO users (username, password_hash)
     VALUES (?, ?)"
);

$query->execute([
    $username,
    $password_hash
]);

echo "User berhasil dibuat";

?>