<div align="center">

# 🚨 JogjaRescue

### WebGIS Fasilitas Tanggap Darurat & Kawasan Bahaya Bencana DIY

Rumah sakit, pemadam kebakaran, pos SAR, BPBD, hingga lapisan bahaya bencana — semuanya dalam satu peta interaktif berbasis web.

[![HTML5](https://img.shields.io/badge/HTML5-E34F26?style=for-the-badge&logo=html5&logoColor=white)](https://developer.mozilla.org/)
[![CSS3](https://img.shields.io/badge/CSS3-1572B6?style=for-the-badge&logo=css3&logoColor=white)](https://developer.mozilla.org/)
[![Bootstrap 5.3.3](https://img.shields.io/badge/Bootstrap_5.3.3-7952B3?style=for-the-badge&logo=bootstrap&logoColor=white)](https://getbootstrap.com/)
[![Leaflet 1.9.4](https://img.shields.io/badge/Leaflet_1.9.4-199900?style=for-the-badge&logo=leaflet&logoColor=white)](https://leafletjs.com/)
[![MarkerCluster 1.5.3](https://img.shields.io/badge/MarkerCluster_1.5.3-2E7D32?style=for-the-badge)](https://github.com/Leaflet/Leaflet.markercluster)
[![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)](https://www.php.net/)
[![MySQL](https://img.shields.io/badge/MySQL-4479A1?style=for-the-badge&logo=mysql&logoColor=white)](https://www.mysql.com/)
[![GeoServer WMS](https://img.shields.io/badge/GeoServer_WMS-005A9C?style=for-the-badge)](https://geoserver.org/)

</div>

---

## 📖 Deskripsi Produk

**JogjaRescue** adalah aplikasi WebGIS akademik tematik untuk memetakan dan mengelola informasi fasilitas tanggap darurat (Rumah Sakit, Pemadam Kebakaran, Pos SAR, dan BPBD) di Daerah Istimewa Yogyakarta beserta lapisan kawasan bahaya bencana. Aplikasi ini menyediakan halaman beranda, peta interaktif berbasis Leaflet/MarkerCluster dengan layer WMS GeoServer, endpoint JSON (`api/fasilitas.php`), serta tabel atribut lengkap dengan fitur pencarian, filter wilayah/jenis, pagination, dan operasi CRUD (`input/`, `edit/`, `delete.php`).

> **Catatan:** Aplikasi ini ditujukan untuk keperluan akademik/responsif dan **bukan** layanan darurat *real-time* maupun petunjuk evakuasi resmi.

## 🛠️ Teknologi Pembangun

- **Frontend:** HTML5, CSS3, Bootstrap 5.3.3, JavaScript
- **Pemetaan & Spasial:** Leaflet 1.9.4, MarkerCluster 1.5.3, GeoServer WMS
- **Backend & API:** PHP native (PDO `db()`), JSON API (`api/fasilitas.php`), CRUD (`input/index.html`, `input/input.php`, `edit/index.php`, `edit/edit.php`, `delete.php`)
- **Database:** MySQL / MariaDB (`jogjarescue` — tabel `fasilitas_darurat` dan `kategori_fasilitas`)

## 🗂️ Sumber Data

- **Fasilitas tanggap darurat:** OpenStreetMap (ekstraksi melalui Overpass Turbo ke `data/fasilitas.json`, lalu diimpor ke MySQL)
- **Batas administrasi:** Badan Informasi Geospasial (BIG) / Geoportal DIY
- **Kawasan bahaya bencana:** InaRISK BNPB (banjir, longsor, dan layer kebencanaan terkait)
- **Validasi kontak:** Situs resmi instansi terkait *(atribut kontak merupakan data dataset dan belum diverifikasi secara langsung)*

## 🖼️ Tangkapan Layar Komponen Utama

### Beranda (`index.php`)
<img width="1899" height="948" alt="beranda" src="https://github.com/user-attachments/assets/db07f680-3165-4a9b-a3ba-f5193a46b485" />

### Peta Interaktif (`peta.php`)
<img width="1892" height="946" alt="peta" src="https://github.com/user-attachments/assets/effcc670-f90b-48b5-94e8-8abf5bccb679" />


### Tabel & Manajemen Data (`tabel.php`)
<img width="1896" height="948" alt="tabel" src="https://github.com/user-attachments/assets/c0d157f5-499b-4423-b62c-1aa7fd9326ff" />

