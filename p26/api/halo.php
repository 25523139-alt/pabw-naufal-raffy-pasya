
<?php
header('Content-Type: application/json; charset=utf-8');

$data = [
    "status" => "success",
    "pesan" => "Halo! REST API P26 berhasil dijalankan."
];

echo json_encode($data, JSON_PRETTY_PRINT);
