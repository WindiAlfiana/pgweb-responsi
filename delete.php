<?php
require __DIR__ . '/config.php';

$id = trim((string)($_GET['id'] ?? ''));
if ($id === '') {
    die('ID tidak valid.');
}

$pdo = db();
$stmt = $pdo->prepare('DELETE FROM fasilitas_darurat WHERE objectid = :id');
$stmt->execute([':id' => $id]);

header('Location: tabel.php');
exit;