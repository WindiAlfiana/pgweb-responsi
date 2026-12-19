<?php
require __DIR__ . '/../config.php';

$id = trim((string)($_GET['id'] ?? ''));
if ($id === '') {
    die('ID tidak valid.');
}

$pdo = db();
$stmt = $pdo->prepare('SELECT * FROM fasilitas_darurat WHERE objectid = :id LIMIT 1');
$stmt->execute([':id' => $id]);
$row = $stmt->fetch();

if (!$row) {
    die('Data tidak ditemukan.');
}
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Fasilitas | JogjaRescue</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>
<body class="bg-light">
<div class="container py-4" style="max-width: 720px;">
    <h2 class="mb-3">Form Edit Fasilitas</h2>

    <form action="edit.php" method="post" class="card card-body">
        <input type="hidden" name="objectid" value="<?= htmlspecialchars($row['objectid']) ?>">

        <div class="mb-2">
            <label class="form-label">Nama Fasilitas</label>
            <input type="text" name="nama_fasilitas" class="form-control" value="<?= htmlspecialchars((string)$row['nama_fasilitas']) ?>" required>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-6">
                <label class="form-label">ID Kategori</label>
                <input type="number" name="id_kategori" class="form-control" value="<?= (int)$row['id_kategori'] ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Tipe Fasilitas</label>
                <input type="text" name="tipe_fasilitas" class="form-control" value="<?= htmlspecialchars((string)$row['tipe_fasilitas']) ?>">
            </div>
        </div>
        <div class="mb-2">
            <label class="form-label">Alamat</label>
            <input type="text" name="alamat" class="form-control" value="<?= htmlspecialchars((string)$row['alamat']) ?>">
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-6">
                <label class="form-label">Kabupaten/Kota</label>
                <input type="text" name="kabupaten_kota" class="form-control" value="<?= htmlspecialchars((string)$row['kabupaten_kota']) ?>">
            </div>
            <div class="col-md-6">
                <label class="form-label">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control" value="<?= htmlspecialchars((string)$row['kecamatan']) ?>">
            </div>
        </div>
        <div class="row g-2 mb-2">
            <div class="col-md-4">
                <label class="form-label">Kode Pos</label>
                <input type="text" name="kode_pos" class="form-control" value="<?= htmlspecialchars((string)$row['kode_pos']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Telepon</label>
                <input type="text" name="telepon" class="form-control" value="<?= htmlspecialchars((string)$row['telepon']) ?>">
            </div>
            <div class="col-md-4">
                <label class="form-label">Email</label>
                <input type="text" name="email" class="form-control" value="<?= htmlspecialchars((string)$row['email']) ?>">
            </div>
        </div>
        <div class="row g-2 mb-3">
            <div class="col-md-6">
                <label class="form-label">Longitude (x)</label>
                <input type="text" name="x" class="form-control" value="<?= htmlspecialchars((string)$row['x']) ?>" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Latitude (y)</label>
                <input type="text" name="y" class="form-control" value="<?= htmlspecialchars((string)$row['y']) ?>" required>
            </div>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-dark">Simpan Perubahan</button>
            <a href="../tabel.php" class="btn btn-outline-secondary">Batal</a>
        </div>
    </form>
</div>
</body>
</html>