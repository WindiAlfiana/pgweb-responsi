<?php
require __DIR__ . '/../config.php';

$id = trim((string)($_POST['objectid'] ?? ''));
if ($id === '') {
    die('ID tidak valid.');
}

$pdo = db();
$stmt = $pdo->prepare(
    'UPDATE fasilitas_darurat
     SET nama_fasilitas = :nama,
         id_kategori = :id_kat,
         tipe_fasilitas = :tipe,
         alamat = :alamat,
         kode_pos = :kode_pos,
         telepon = :telepon,
         email = :email,
         x = :x,
         y = :y,
         kecamatan = :kec,
         kabupaten_kota = :kab
     WHERE objectid = :id'
);

$stmt->execute([
    ':id'       => $id,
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