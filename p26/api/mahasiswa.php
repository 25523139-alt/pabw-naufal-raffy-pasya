
<?php

require_once __DIR__ . '/../api_helpers.php';
require_once __DIR__ . '/../helpers.php';
require_once __DIR__ . '/../db.php';
require_once __DIR__ . '/../mahasiswa_repo.php';


$peran = peran_dari_token();

if ($_SERVER['REQUEST_METHOD'] !== 'GET' && $peran !== 'admin') {
    kirim_json([
        'status' => 'error',
        'pesan' => 'Akses ditolak. Hanya admin yang boleh mengubah data.'
    ], 403);
}


function isian_mhs(): array {
    $data = baca_json();

    $errors = validasi_mhs($data);

    if (!empty($errors)) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'Validasi gagal',
            'rinci' => $errors
        ], 422);
    }

    return [
        'nama' => trim($data['nama']),
        'nim' => trim($data['nim']),
        'email' => trim($data['email'])
    ];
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

            $data = mhs_cari((int) $id);

            if (!$data) {
                kirim_json([
                    'status' => 'error',
                    'pesan' => 'Mahasiswa tidak ditemukan'
                ], 404);
            }

            kirim_json([
                'status' => 'success',
                'data' => $data
            ]);
        }

        kirim_json([
            'status' => 'success',
            'data' => mhs_semua()
        ]);

        break;

    case 'POST':

        $data = isian_mhs();

        if (mhs_tambah($data)) {
            global $pdo;

            $id = (int) $pdo->lastInsertId();

            kirim_json([
                'status' => 'success',
                'pesan' => 'Mahasiswa berhasil ditambahkan',
                'data' => mhs_cari($id)
            ], 201);
        }

        kirim_json([
            'status' => 'error',
            'pesan' => 'Gagal menambahkan mahasiswa'
        ], 500);

        break;


case 'PUT':

    if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'ID wajib berupa angka'
        ], 400);
    }

    $id = (int) $_GET['id'];

    if (!mhs_cari($id)) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'Mahasiswa tidak ditemukan'
        ], 404);
    }

    $data = isian_mhs();

    if (mhs_ubah($id, $data)) {
        kirim_json([
            'status' => 'success',
            'pesan' => 'Mahasiswa berhasil diubah',
            'data' => mhs_cari($id)
        ]);
    }

    kirim_json([
        'status' => 'error',
        'pesan' => 'Gagal mengubah mahasiswa'
    ], 500);

    break;


case 'DELETE':

    if (!isset($_GET['id']) || !ctype_digit((string) $_GET['id'])) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'ID wajib berupa angka'
        ], 400);
    }

    $id = (int) $_GET['id'];

    if (!mhs_cari($id)) {
        kirim_json([
            'status' => 'error',
            'pesan' => 'Mahasiswa tidak ditemukan'
        ], 404);
    }

    if (mhs_hapus($id)) {
        kirim_json([
            'status' => 'success',
            'pesan' => 'Mahasiswa berhasil dihapus'
        ]);
    }

    kirim_json([
        'status' => 'error',
        'pesan' => 'Gagal menghapus mahasiswa'
    ], 500);

    break;


    default:

        kirim_json([
            'status' => 'error',
            'pesan' => 'Metode tidak diizinkan'
        ], 405);
}
