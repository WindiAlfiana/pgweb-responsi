<!doctype html>
<html lang="id">

<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Peta | JogjaRescue</title>

  <!-- Google Fonts -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

  <!-- Bootstrap CSS -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

  <!-- Leaflet CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">

  <!-- Marker Cluster CSS -->
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css">
  <link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css">

  <!-- CSS JogjaRescue -->
  <link rel="stylesheet" href="assets/style.css?v=9">

  <style>
    /* Tampilan peta */
    #map {
      width: 100%;
      height: 600px;
      border-radius: 12px;
      border: 1px solid #cbd5d5;
      box-shadow: 0 4px 16px rgba(16, 36, 41, 0.06);
    }

    #status {
      background: #ffffff;
      border: 1px solid #dce4e4;
      border-left: 4px solid #18343b;
      padding: 10px 14px;
      border-radius: 8px;
      font-size: 14px;
      color: #18343b;
    }

    /* Kontrol layer peta */
    .custom-layer-control {
      position: relative;
    }

    .custom-layer-toggle {
      width: 44px;
      height: 44px;
      background: #ffffff;
      color: #18343b;
      border: 2px solid rgba(24, 52, 59, 0.22);
      border-radius: 10px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      box-shadow: 0 2px 6px rgba(0, 0, 0, 0.14);
      margin-left: auto;
      padding: 0;
    }

    .custom-layer-toggle:hover {
      background: #f0f5f5;
    }

    .custom-layer-toggle[aria-expanded="true"] {
      background: #e6efef;
      border-color: #18343b;
    }

    .custom-layer-panel {
      position: absolute;
      top: 52px;
      right: 0;
      width: 245px;
      padding: 14px;
      background: #ffffff;
      border: 1px solid #dce4e4;
      border-radius: 10px;
      box-shadow: 0 4px 14px rgba(0, 0, 0, 0.18);
      font-size: 13px;
    }

    .custom-layer-panel[hidden] {
      display: none !important;
    }

    .custom-layer-title {
      font-size: 14px;
      font-weight: bold;
      color: #18343b;
      padding-bottom: 8px;
      margin-bottom: 10px;
      border-bottom: 1px solid #e2e8e8;
    }

    .custom-layer-panel label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-bottom: 9px;
      cursor: pointer;
      line-height: 1.5;
      color: #1c2c30;
    }

    .custom-layer-panel label:last-child {
      margin-bottom: 0;
    }

    .custom-layer-panel input {
      margin: 0;
      cursor: pointer;
      accent-color: #18343b;
      flex-shrink: 0;
    }

    /* Legenda fasilitas */
    .legend {
      background: rgba(255, 255, 255, 0.96);
      padding: 12px 14px;
      border: 1px solid #dce4e4;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.15);
      font-size: 12px;
      line-height: 1.5;
      color: #1c2c30;
    }

    .legend-title {
      font-size: 12px;
      font-weight: bold;
      color: #18343b;
      padding-bottom: 6px;
      margin-bottom: 6px;
      border-bottom: 1px solid #e2e8e8;
    }

    .legend-item {
      display: flex;
      align-items: center;
      gap: 8px;
      margin-top: 6px;
    }

    .legend-dot {
      display: inline-block;
      width: 12px;
      height: 12px;
      border-radius: 50%;
      flex-shrink: 0;
    }

    .legend-icon {
      display: inline-flex;
      justify-content: center;
      align-items: center;
      width: 24px;
      height: 24px;
      border: 2px solid;
      border-radius: 50%;
      background: white;
    }

    /* Legenda dinamis bahaya bencana */
    .legend-bahaya {
      background: #ffffff;
      min-width: 170px;
      max-width: 240px;
      max-height: 280px;
      overflow-y: auto;
      overflow-x: hidden;
      padding: 12px;
      border-radius: 10px;
      box-shadow: 0 2px 10px rgba(0, 0, 0, 0.16);
      font-size: 12px;
      line-height: 1.5;
    }

    .legend-bahaya[hidden] {
      display: none !important;
    }

    .hazard-legend-section {
      padding-top: 8px;
      padding-bottom: 8px;
      border-bottom: 1px solid #e5e7eb;
    }

    .hazard-legend-section:last-child {
      border-bottom: none;
      padding-bottom: 0;
    }

    .hazard-legend-title {
      font-size: 12px;
      font-weight: 600;
      color: #18343b;
      margin-bottom: 6px;
    }

    .hazard-legend-image {
      display: block;
      max-width: 100%;
      height: auto;
    }

    /* Marker fasilitas */
    .facility-div-icon {
      background: transparent;
      border: none;
    }

    .facility-marker {
      width: 34px;
      height: 34px;
      background: white;
      border: 3px solid;
      border-radius: 50%;
      display: flex;
      justify-content: center;
      align-items: center;
      font-size: 18px;
      box-shadow: 0 2px 5px rgba(0, 0, 0, 0.3);
    }

    /* Popup fasilitas */
    .facility-popup h6 {
      font-size: 16px;
      font-weight: bold;
      margin-bottom: 10px;
      color: #18343b;
      padding-bottom: 8px;
      border-bottom: 1px solid #e2e8e8;
    }

    .popup-row {
      font-size: 12px;
      margin-bottom: 5px;
      overflow-wrap: anywhere;
    }

    .popup-note {
      display: block;
      color: #647478;
      margin-top: 10px;
      margin-bottom: 10px;
      font-size: 11px;
    }

    .popup-link {
      display: inline-block;
      background: #18343b;
      color: white !important;
      padding: 7px 12px;
      border-radius: 6px;
      text-decoration: none;
      font-weight: 600;
    }

    .popup-link:hover {
      background: #102429;
    }

    /* Pengukuran jarak */
    .distance-tooltip {
      background: #ffffff;
      border: 1px solid #18343b;
      border-radius: 6px;
      padding: 5px 9px;
      font-weight: bold;
      color: #1c2c30;
    }

    /* Responsive */
    @media (max-width: 768px) {
      #map {
        height: 550px;
      }

      .legend {
        font-size: 10px;
        padding: 8px;
      }

      .legend-icon {
        width: 20px;
        height: 20px;
      }

      .legend-bahaya {
        min-width: 130px;
        max-width: 170px;
        max-height: 200px;
        padding: 8px;
        font-size: 10px;
      }

      .hazard-legend-title {
        font-size: 11px;
      }

      .custom-layer-panel {
        top: 48px;
        width: 215px;
        font-size: 12px;
      }

      .custom-layer-toggle {
        width: 40px;
        height: 40px;
      }
    }
  </style>
</head>

<body>

  <!-- Navbar -->
  <nav class="navbar navbar-dark bg-dark">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">JogjaRescue</a>
      <div class="navbar-nav flex-row gap-3">
        <a class="nav-link" href="index.php">Beranda</a>
        <a class="nav-link active" href="peta.php" aria-current="page">Peta</a>
        <a class="nav-link" href="tabel.php">Data</a>
      </div>
    </div>
  </nav>

  <!-- Konten utama -->
  <main class="container py-4">
    <div class="page-header">
      <h1>Peta Fasilitas Tanggap Darurat</h1>
      <p class="text-secondary mb-0">
        Jelajahi persebaran fasilitas Rumah Sakit, Pemadam Kebakaran, Pos SAR, dan BPBD serta kawasan
        bahaya bencana di Daerah Istimewa Yogyakarta. Klik ikon layer di pojok kanan atas peta untuk
        menampilkan pilihan layer bahaya.
      </p>
    </div>

    <!-- Pencarian dan filter -->
    <div class="control-card mb-3">
      <div class="row g-2 align-items-end">
        <div class="col-lg-4 col-md-6">
          <label for="search" class="form-label fw-semibold">Cari fasilitas</label>
          <input id="search" type="search" class="form-control" placeholder="Cari nama fasilitas atau wilayah">
        </div>

        <div class="col-lg-3 col-md-6">
          <label for="category" class="form-label fw-semibold">Kategori fasilitas</label>
          <select id="category" class="form-select">
            <option value="">Semua kategori</option>
            <option value="Rumah Sakit">Rumah Sakit</option>
            <option value="Pemadam Kebakaran">Pemadam Kebakaran</option>
            <option value="Pos SAR">Pos SAR</option>
            <option value="BPBD">BPBD</option>
          </select>
        </div>

        <div class="col-lg-5">
          <div class="d-flex flex-wrap gap-2">
            <button id="locate" type="button" class="btn btn-outline-dark">Lokasi saya</button>
            <button id="measure" type="button" class="btn btn-outline-dark">Ukur jarak</button>
            <button id="reset" type="button" class="btn btn-outline-secondary">Reset peta</button>
          </div>
        </div>
      </div>
    </div>

    <!-- Status peta -->
    <p id="status" role="status" aria-live="polite">Memuat data fasilitas...</p>

    <!-- Peta Leaflet -->
    <div id="map"></div>

    <!-- Informasi tambahan -->
    <div class="row g-3 mt-2">
      <!-- Petunjuk penggunaan -->
      <div class="col-md-6">
        <div class="info-card h-100">
          <h6 class="fw-bold">Petunjuk Penggunaan</h6>
          <ul class="small text-secondary mb-0">
            <li>Klik marker untuk melihat informasi Rumah Sakit, Pemadam Kebakaran, Pos SAR, atau BPBD.</li>
            <li>Klik marker cluster yang memiliki angka untuk melihat persebaran fasilitas secara lebih detail.</li>
            <li>Gunakan kolom pencarian untuk mencari nama fasilitas atau wilayah.</li>
            <li>Gunakan filter kategori untuk memilih Rumah Sakit, Pemadam Kebakaran, Pos SAR, atau BPBD.</li>
            <li>Klik ikon layer di kanan atas peta untuk membuka daftar layer.</li>
            <li>Centang layer bahaya bencana yang ingin ditampilkan.</li>
            <li>Klik kembali ikon layer untuk menutup panel pilihan layer.</li>
            <li>Klik Lokasi saya untuk mengetahui perkiraan posisi perangkat.</li>
            <li>Klik Ukur jarak dan pilih dua titik pada peta.</li>
            <li>Klik Reset peta untuk mengembalikan tampilan awal.</li>
          </ul>
        </div>
      </div>

      <!-- Sumber data -->
      <div class="col-md-6">
        <div class="info-card h-100">
          <h6 class="fw-bold">Sumber Data</h6>
          <ul class="small text-secondary mb-0">
            <li>
              Data fasilitas tanggap darurat (Rumah Sakit, Pemadam Kebakaran, Pos SAR, dan BPBD):
              <a href="https://www.openstreetmap.org/" target="_blank" rel="noopener noreferrer">OpenStreetMap</a>,
              melalui
              <a href="https://overpass-turbo.eu/" target="_blank" rel="noopener noreferrer">Overpass Turbo</a>.
            </li>
            <li>
              Data bahaya banjir, gempa bumi, letusan gunung api, longsor, dan tsunami:
              <a href="https://inarisk.bnpb.go.id/portal/Unduh" target="_blank" rel="noopener noreferrer">InaRISK BNPB</a>.
            </li>
            <li>Batas wilayah administrasi DIY: Ina-Geoportal.</li>
            <li>Peta dasar: OpenStreetMap.</li>
            <li>Penyimpanan database: MySQL.</li>
            <li>Publikasi data spasial: GeoServer.</li>
            <li>Visualisasi peta: Leaflet.</li>
          </ul>
        </div>
      </div>
    </div>

    <!-- Catatan -->
    <div class="alert alert-warning small mt-3">
      <strong>Catatan:</strong>
      Jarak yang diukur merupakan jarak garis lurus, bukan rute perjalanan atau rute evakuasi aman.
      Layer bahaya menunjukkan informasi kawasan bahaya berdasarkan dataset yang digunakan,
      bukan prediksi kejadian bencana saat ini. Informasi fasilitas dan kontak perlu diverifikasi kembali.
    </div>
  </main>

  <!-- Footer -->
  <footer class="bg-dark text-white text-center py-3 mt-4">
    <div class="container">
      <p class="fw-bold mb-1">JogjaRescue</p>
      <p class="small mb-0">WebGIS Fasilitas Tanggap Darurat Daerah Istimewa Yogyakarta</p>
    </div>
  </footer>

  <!-- Leaflet JS -->
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

  <!-- Marker Cluster JS -->
  <script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>

  <!-- JavaScript JogjaRescue -->
  <script src="assets/map.js?v=9"></script>

</body>

</html>
