<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>JogjaRescue</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
  <link rel="stylesheet" href="assets/style.css?v=9">
</head>
<body>

  <nav class="navbar navbar-expand bg-dark navbar-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php" style="font-size: 2.6rem;">JogjaRescue</a>
      <div class="navbar-nav">
        <a class="nav-link active" href="index.php">Beranda</a>
        <a class="nav-link" href="peta.php">Peta</a>
        <a class="nav-link" href="tabel.php">Data</a>
      </div>
    </div>
  </nav>

  <main>
    <section class="hero">
      <div class="container py-5">
        <span class="eyebrow">DAERAH ISTIMEWA YOGYAKARTA · WEBGIS</span>
        <h1 class="display-6 fw-bold mt-3">Kenali fasilitas.<br>Siapkan diri.</h1>
        <p class="lead col-lg-7">Informasi spasial fasilitas tanggap darurat dan kawasan bahaya bencana sebagai pendukung kesiapsiagaan masyarakat.</p>
        <div class="d-flex flex-wrap gap-2 mt-4">
          <a class="btn btn-light btn-lg fw-semibold" href="peta.php">Jelajahi peta</a>
          <a class="btn btn-outline-light btn-lg" href="tabel.php">Lihat data</a>
        </div>
      </div>
    </section>

    <section class="container py-5">
      <h2 class="fw-bold">Fasilitas yang dipetakan</h2>
      <div class="row g-3 mt-2">
        <?php
        $kartuFasilitas = [
          ['Rumah Sakit', 'Fasilitas pelayanan kesehatan', '#c83d42'],
          ['Pemadam Kebakaran', 'Pos layanan pemadaman', '#e78529'],
          ['Pos SAR', 'Pos pencarian dan pertolongan', '#2266aa'],
          ['BPBD', 'Instansi penanggulangan bencana', '#7551a7'],
        ];
        foreach ($kartuFasilitas as [$nama, $deskripsi, $warna]):
        ?>
          <div class="col-md-6 col-lg-3">
            <div class="card facility-card h-100 p-3">
              <div class="d-flex align-items-center gap-2 mb-2">
                <span class="category-badge" style="background-color: <?= htmlspecialchars($warna) ?>;"></span>
                <h3 class="h5 fw-bold mb-0"><?= htmlspecialchars($nama) ?></h3>
              </div>
              <p class="text-secondary small mb-0"><?= htmlspecialchars($deskripsi) ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <h2 class="fw-bold mt-5">Tentang data</h2>
      <p class="text-secondary">Lokasi fasilitas bersumber dari OpenStreetMap melalui Overpass Turbo dan perlu diverifikasi melalui instansi terkait. Layer bahaya berasal dari dataset resmi yang diolah dan dipublikasikan melalui GeoServer.</p>
      <p class="alert alert-warning">Media informasi akademik, bukan layanan darurat real-time atau panduan rute evakuasi. Hubungi instansi resmi dalam keadaan darurat.</p>
    </section>
  </main>

  <footer class="container py-3 border-top small text-secondary">
    JogjaRescue · Proyek PGWEB · © OpenStreetMap contributors
  </footer>

</body>
</html>