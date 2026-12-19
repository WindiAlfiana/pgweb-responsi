<?php
require __DIR__ . '/../config.php';

$pdo = db();

$objectid = trim((string)($_POST['objectid'] ?? ''));
if ($objectid === '') {
    $max = (int)$pdo->query("SELECT COALESCE(MAX(CAST(objectid AS UNSIGNED)), 0) FROM fasilitas_darurat")->fetchColumn();
    $objectid = (string)($max + 1);
}

$stmt = $pdo->prepare(
    'INSERT INTO fasilitas_darurat
        (objectid, nama_fasilitas, id_kategori, tipe_fasilitas, alamat, kode_pos, telepon, email, x, y, kecamatan, kabupaten_kota)
     VALUES
        (:objectid, :nama, :id_kat, :tipe, :alamat, :kode_pos, :telepon, :email, :x, :y, :kec, :kab)'
);

$stmt->execute([
    ':objectid' => substr($objectid, 0, 8),
    ':nama'     => trim((string)($_POST['nama_fasilitas'] ?? '')),
    ':id_kat'   => (int)($_POST['id_kategori'] ?? 1),
    ':tipe'     => trim((string)($_POST['tipe_fasilitas'] ?? '')),
    ':alamat'   => trim((string)($_POST['alamat'] ?? '')),
    ':kode_pos' => trim((string)($_POST['kode_pos'] ?? '')),
    ':telepon'  => trim((string)($_POST['telepon'] ?? '')),
    ':email'    => trim((string)($_POST['email'] ?? '')),
    ':x'        => trim((string)($_POST['x'] ?? '')),
    ':y'        => trim((string)($_POST['y'] ?? '')),
    ':kec'      => trim((string)($_POST['kecamatan'] ?? '')),
    ':kab'      => trim((string)($_POST['kabupaten_kota'] ?? '')),
]);

header('Location: ../tabel.php');
exit;