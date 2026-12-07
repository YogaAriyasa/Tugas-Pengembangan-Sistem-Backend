<?php
$json = '{"judul":"Basis Data","penulis":"Andi","tahun":2023}';

$data = json_decode($json, true);

echo $data["judul"];
?>