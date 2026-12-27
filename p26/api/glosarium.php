
<?php

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../db.php';

$peran = peran_dari_token();

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $peran !== 'admin') {
    kirim_json([
        'status' => 'error',
        'pesan' => 'Akses ditolak. Hanya admin yang boleh mengubah data.'
    ], 403);
}

switch ($_SERVER['REQUEST_METHOD']) {

    case 'GET':

        if (isset($_GET['id'])) {
            $id = $_GET['id'];

            if (!ctype_digit((string) $id)) {
                kirim_json([
                    'status' => 'error',
                    'pesan' => 'ID harus berupa angka'
                ], 400);
            }

            $stmt = $pdo->prepare(
                "SELECT * FROM glosarium WHERE id = :id"
            );

            $stmt->execute(['id' => (int) $id]);
            $data = $stmt->fetch();

            if (!$data) {
                kirim_json([
                    'status' => 'error',
                    'pesan' => 'Glosarium tidak ditemukan'
                ], 404);
            }

            kirim_json([
                'status' => 'success',
                'data' => $data
            ]);
        }

        $stmt = $pdo->query(
            "SELECT * FROM glosarium ORDER BY id DESC"
        );

        kirim_json([
            'status' => 'success',
            'data' => $stmt->fetchAll()
        ]);

        break;

    case 'POST':

        $data = json_decode(file_get_contents('php://input'), true);

        if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
            kirim_json([
                'status' => 'error',
                'pesan' => 'JSON tidak valid'
            ], 400);
        }

        $istilah = trim($data['istilah'] ?? '');
        $arti = trim($data['arti'] ?? '');

        $errors = [];

        if ($istilah === '') {
            $errors[] = 'Istilah wajib diisi.';
        } elseif (mb_strlen($istilah) > 80) {
            $errors[] = 'Istilah maksimal 80 karakter.';
        }

        if ($arti === '') {
            $errors[] = 'Arti wajib diisi.';
        }

        if (!empty($errors)) {
            kirim_json([
                'status' => 'error',
                'pesan' => 'Validasi gagal',
                'rinci' => $errors
            ], 422);
        }

        try {
            $stmt = $pdo->prepare(
                "INSERT INTO glosarium (istilah, arti)
                 VALUES (:istilah, :arti)"
            );

            $stmt->execute([
                'istilah' => $istilah,
                'arti' => $arti
            ]);

            $id = (int) $pdo->lastInsertId();

            $stmt = $pdo->prepare(
                "SELECT * FROM glosarium WHERE id = :id"
            );

            $stmt->execute(['id' => $id]);

            kirim_json([
                'status' => 'success',
                'pesan' => 'Glosarium berhasil ditambahkan',
                'data' => $stmt->fetch()
            ], 201);

        } catch (PDOException $e) {
            if ($e->getCode() === '23000') {
                kirim_json([
                    'status' => 'error',
                    'pesan' => 'Istilah sudah tersedia'
                ], 409);
            }

            throw $e;
        }

        break;

    default:

        kirim_json([
            'status' => 'error',
            'pesan' => 'Metode tidak diizinkan'
        ], 405);
}
