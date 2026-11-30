
<?php
$conn = new mysqli("localhost", "root", "", "db_login");

if ($conn->connect_error) {
    die("Koneksi database gagal: " . $conn->connect_error);
}
?>
