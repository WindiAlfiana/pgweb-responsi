<?php

require __DIR__ . '/../config.php';

header('Content-Type: application/json; charset=utf-8');

try {

    $kategoriFilter = isset($_GET['kategori']) ? trim((string) $_GET['kategori']) : '';

    $sql = "
        SELECT
            f.objectid AS id,
            f.id_kategori,
            f.nama_fasilitas AS nama,
            COALESCE(k.nama_kategori, 'Lainnya') AS kategori,
            f.tipe_fasilitas,
            f.tipe_fasilitas AS jenis,
            f.alamat,
            f.kabupaten_kota,
            f.kecamatan,
            f.kode_pos,
            f.telepon,
            f.email,
            CAST(f.y AS DECIMAL(10,7)) AS latitude,
            CAST(f.x AS DECIMAL(10,7)) AS longitude,
            'OpenStreetMap (Overpass Turbo)' AS sumber_data

        FROM fasilitas_darurat f
        LEFT JOIN kategori_fasilitas k ON f.id_kategori = k.id_kategori

        WHERE TRIM(f.objectid) REGEXP '^[0-9]+$'
          AND TRIM(f.x) REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
          AND TRIM(f.y) REGEXP '^-?[0-9]+(\\.[0-9]+)?$'
    ";

    $params = [];

    if (
        $kategoriFilter !== '' &&
        strtolower($kategoriFilter) !== 'semua' &&
        strtolower($kategoriFilter) !== 'semua kategori'
    ) {
        $sql .= " AND LOWER(COALESCE(k.nama_kategori, 'Lainnya')) = LOWER(:kategori)";
        $params[':kategori'] = $kategoriFilter;
    }

    $sql .= " ORDER BY f.id_kategori ASC, f.nama_fasilitas ASC";

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    $data = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE |
        JSON_INVALID_UTF8_SUBSTITUTE |
        JSON_THROW_ON_ERROR
    );

} catch (Throwable $e) {

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Data fasilitas gagal dimuat.'
    ]);

}