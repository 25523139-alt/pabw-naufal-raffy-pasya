
<?php

function kirim_json($data, $status = 200) {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');

    echo json_encode($data, JSON_PRETTY_PRINT);
    exit;
}

function baca_json() {
    $raw = file_get_contents('php://input');
    $data = json_decode($raw, true);

    if (json_last_error() !== JSON_ERROR_NONE) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'JSON tidak valid'
        ], 400);
    }

    return $data;
}


set_exception_handler(function ($e) {
    error_log($e);

    kirim_json([
        'status' => 'error',
        'pesan' => 'Terjadi kesalahan pada server'
    ], 500);
});



function peran_dari_token(): string {
    $config = require __DIR__ . '/config.php';

    $headers = getallheaders();
    $authorization = $headers['Authorization'] ?? '';

    if (empty($authorization)) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'Token tidak ada'
        ], 401);
    }

    if (strpos($authorization, 'Bearer ') !== 0) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'Token tidak valid'
        ], 401);
    }

    $token = substr($authorization, 7);

    if (hash_equals($config['API_TOKEN_ADMIN'], $token)) {
        return 'admin';
    }

    if (hash_equals($config['API_TOKEN_BACA'], $token)) {
        return 'baca';
    }

    kirim_json([
        'status' => 'error',
        'pesan' => 'Token tidak valid'
    ], 401);
}
