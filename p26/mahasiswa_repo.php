
<?php

require_once __DIR__ . '/db.php';

function mhs_semua(): array {
    global $pdo;

    $stmt = $pdo->query(
        "SELECT * FROM mahasiswa ORDER BY id DESC"
    );

    return $stmt->fetchAll();
}

function mhs_cari(int $id): ?array {
    global $pdo;

    $stmt = $pdo->prepare(
        "SELECT * FROM mahasiswa WHERE id = :id"
    );

    $stmt->execute(['id' => $id]);

    $data = $stmt->fetch();

    return $data ?: null;
}

function mhs_tambah(array $data): bool {
    global $pdo;

    $stmt = $pdo->prepare(
        "INSERT INTO mahasiswa (nama, nim, email)
         VALUES (:nama, :nim, :email)"
    );

    return $stmt->execute([
        'nama' => $data['nama'],
        'nim' => $data['nim'],
        'email' => $data['email']
    ]);
}

function mhs_ubah(int $id, array $data): bool {
    global $pdo;

    $stmt = $pdo->prepare(
        "UPDATE mahasiswa
         SET nama = :nama, nim = :nim, email = :email
         WHERE id = :id"
    );

    return $stmt->execute([
        'nama' => $data['nama'],
        'nim' => $data['nim'],
        'email' => $data['email'],
        'id' => $id
    ]);
}

function mhs_hapus(int $id): bool {
    global $pdo;

    $stmt = $pdo->prepare(
        "DELETE FROM mahasiswa WHERE id = :id"
    );

    return $stmt->execute(['id' => $id]);
}
