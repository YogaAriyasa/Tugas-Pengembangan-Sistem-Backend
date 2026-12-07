<?php
$buku = [
    [
        "judul" => "Pemrograman PHP",
        "penulis" => "Budi",
        "tahun" => 2024
    ],
    [
        "judul" => "Basis Data",
        "penulis" => "Andi",
        "tahun" => 2023
    ]
];

$json = json_encode($buku);

echo $json;

$data = json_decode($json, true);

echo $data[1]["judul"];
?>