// ==========================================
// 1. INISIALISASI PETA JOGJARESCUE
// ==========================================

const initialCenter = [-7.85, 110.42];
const initialZoom = 10;

const map = L.map('map').setView(initialCenter, initialZoom);

// Peta dasar OpenStreetMap
L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', {
    maxZoom: 19,
    attribution: '&copy; OpenStreetMap contributors'
}).addTo(map);

const status = document.querySelector('#status');

// ==========================================
// 2. WARNA MARKER FASILITAS
// ==========================================

const colors = {
    'Rumah Sakit': '#c83d42',
    'Pemadam Kebakaran': '#e78529',
    'Pos SAR': '#2266aa',
    'BPBD': '#7551a7'
};

// ==========================================
// 3. KONEKSI GEOSERVER WMS
// ==========================================

const wms = 'http://localhost:8080/geoserver/jogjarescue/wms';

function buatLayerWMS(namaLayer, opacity = 0.65) {
    const layer = L.tileLayer.wms(wms, {
        layers: 'jogjarescue:' + namaLayer,
        format: 'image/png',
        transparent: true,
        version: '1.1.1',
        opacity: opacity
    });

    layer.on('tileerror', function () {
        status.textContent =
            'Layer ' + namaLayer + ' gagal dimuat. Periksa GeoServer dan nama layer.';
    });

    return layer;
}

// ==========================================
// 4. DAFTAR ENAM LAYER GEOSERVER
// ==========================================

const overlays = {
    'Batas Administrasi DIY': buatLayerWMS('batas_kab', 1),
    'Bahaya Banjir': buatLayerWMS('Banjir'),
    'Bahaya Gempa': buatLayerWMS('Gempa'),
    'Bahaya Letusan Gunung Api': buatLayerWMS('LetusanGnApi'),
    'Bahaya Longsor': buatLayerWMS('longsor'),
    'Bahaya Tsunami': buatLayerWMS('tsunami')
};

// Batas administrasi aktif secara default
overlays['Batas Administrasi DIY'].addTo(map);

// ==========================================
// 5. KONTROL LAYER BUKA DAN TUTUP
// ==========================================

const layerControl = L.control({
    position: 'topright'
});

let tutupPanelLayer = function () {};

layerControl.onAdd = function () {
    const container = L.DomUtil.create('div', 'custom-layer-control');

    // Tombol ikon layer
    const toggle = L.DomUtil.create('button', 'custom-layer-toggle', container);
    toggle.type = 'button';
    toggle.title = 'Pilihan layer peta';
    toggle.setAttribute('aria-label', 'Pilihan layer peta');
    toggle.setAttribute('aria-expanded', 'false');
    toggle.setAttribute('aria-controls', 'layer-panel');

    toggle.innerHTML = `
        <svg width="25" height="25" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
            <path d="M12 2 2 7l10 5 10-5-10-5z"/>
            <path d="m2 12 10 5 10-5"/>
            <path d="m2 17 10 5 10-5"/>
        </svg>
    `;

    // Panel daftar layer
    const panel = L.DomUtil.create('div', 'custom-layer-panel', container);
    panel.id = 'layer-panel';

    // Panel tersembunyi secara default
    panel.hidden = true;

    const title = document.createElement('div');
    title.className = 'custom-layer-title';
    title.textContent = 'Layer Peta';
    panel.appendChild(title);

    // Membuat checkbox setiap layer
    Object.entries(overlays).forEach(([nama, layer]) => {
        const label = document.createElement('label');
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.checked = map.hasLayer(layer);

        checkbox.addEventListener('change', function () {
            if (this.checked) {
                map.addLayer(layer);
            } else {
                map.removeLayer(layer);
            }
        });

        // Sinkronisasi checkbox dengan layer aktif
        map.on('layeradd layerremove', function (e) {
            if (e.layer === layer) {
                checkbox.checked = map.hasLayer(layer);
            }
        });

        label.appendChild(checkbox);
        label.appendChild(document.createTextNode(nama));
        panel.appendChild(label);
    });

    // Fungsi menutup panel
    tutupPanelLayer = function () {
        panel.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    };

    // Klik ikon untuk membuka atau menutup panel
    toggle.addEventListener('click', function () {
        panel.hidden = !panel.hidden;
        toggle.setAttribute('aria-expanded', String(!panel.hidden));
    });

    // Tutup panel ketika area peta diklik
    map.on('click', tutupPanelLayer);

    // Tutup panel dengan tombol Escape
    container.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            tutupPanelLayer();
            toggle.focus();
        }
    });

    // Mencegah klik panel mengganggu peta
    L.DomEvent.disableClickPropagation(container);
    L.DomEvent.disableScrollPropagation(container);

    return container;
};

layerControl.addTo(map);

// ==========================================
// 6. MARKER CLUSTER FASILITAS
// ==========================================

const cluster = L.markerClusterGroup({
    showCoverageOnHover: false,
    zoomToBoundsOnClick: true,
    spiderfyOnMaxZoom: true
}).addTo(map);

// ==========================================
// 7. LEGENDA FASILITAS
// ==========================================

const legend = L.control({
    position: 'bottomright'
});

legend.onAdd = function () {
    const el = L.DomUtil.create('div', 'legend');
    const kategoriLegenda = ['Rumah Sakit', 'Pemadam Kebakaran', 'Pos SAR', 'BPBD'];

    el.innerHTML = `
        <div class="legend-title">
            Legenda Fasilitas
        </div>
        ${kategoriLegenda.map(k => `
            <div class="legend-item">
                <span class="legend-dot" style="background:${colors[k]}"></span>
                <span>${k}</span>
            </div>
        `).join('')}
    `;

    L.DomEvent.disableClickPropagation(el);
    return el;
};

legend.addTo(map);

// ==========================================
// 8. PENCARIAN DAN FILTER FASILITAS
// ==========================================

let data = [];

const search = document.querySelector('#search');
const category = document.querySelector('#category');

function render() {
    cluster.clearLayers();

    const keyword = search.value.trim().toLowerCase();

    const rows = data.filter(r => {
        const sesuaiKategori =
            !category.value ||
            r.kategori === category.value;

        const teksPencarian = [
            r.nama,
            r.kategori,
            r.tipe_fasilitas ?? r.jenis,
            r.alamat,
            r.kabupaten_kota,
            r.kecamatan
        ]
            .map(v => v ?? '')
            .join(' ')
            .toLowerCase();

        const sesuaiPencarian = teksPencarian.includes(keyword);

        return sesuaiKategori && sesuaiPencarian;
    });

    let jumlahMarker = 0;

    for (const r of rows) {
        // Validasi koordinat
        if (
            r.latitude === null ||
            r.longitude === null ||
            String(r.latitude ?? '').trim() === '' ||
            String(r.longitude ?? '').trim() === ''
        ) {
            continue;
        }

        const lat = Number(r.latitude);
        const lng = Number(r.longitude);

        if (
            !Number.isFinite(lat) ||
            !Number.isFinite(lng) ||
            lat < -90 ||
            lat > 90 ||
            lng < -180 ||
            lng > 180
        ) {
            continue;
        }

        // Marker lingkaran berwarna
        const icon = L.divIcon({
            className: 'facility-div-icon',
            html: `
                <span style="
                    display:block;
                    background:${colors[r.kategori] || '#555'};
                    width:18px;
                    height:18px;
                    border:2px solid white;
                    border-radius:50%;
                    box-shadow:0 1px 4px #555;
                "></span>
            `,
            iconSize: [18, 18],
            iconAnchor: [9, 9]
        });

        // ==================================
        // POPUP INFORMASI FASILITAS
        // ==================================

        const popup = document.createElement('div');
        popup.className = 'facility-popup';

        const title = document.createElement('h6');
        title.textContent = r.nama || 'Nama fasilitas belum tersedia';
        popup.appendChild(title);

        // Fungsi membuat baris informasi popup
        function tambahInformasi(label, value) {
            const row = document.createElement('div');
            row.className = 'popup-row';

            const strong = document.createElement('strong');
            strong.textContent = label + ': ';
            row.appendChild(strong);

            row.appendChild(
                document.createTextNode(
                    value === null || value === undefined || String(value).trim() === ''
                        ? '—'
                        : String(value)
                )
            );

            popup.appendChild(row);
        }

        tambahInformasi('Nama Fasilitas', r.nama);
        tambahInformasi('Kategori', r.kategori);
        tambahInformasi('Tipe Fasilitas', r.tipe_fasilitas ?? r.jenis);
        tambahInformasi('Alamat', r.alamat);
        tambahInformasi('Kabupaten/Kota', r.kabupaten_kota);
        tambahInformasi('Kecamatan', r.kecamatan);
        tambahInformasi('Kode Pos', r.kode_pos);
        tambahInformasi('Telepon', r.telepon);
        tambahInformasi('Email', r.email);
        tambahInformasi('Latitude', lat.toFixed(7));
        tambahInformasi('Longitude', lng.toFixed(7));
        tambahInformasi('Sumber data', r.sumber_data || 'OpenStreetMap (Overpass Turbo)');

        // Catatan verifikasi data
        const note = document.createElement('small');
        note.className = 'popup-note';
        note.textContent = 'Informasi fasilitas dan kontak perlu diverifikasi kembali.';
        popup.appendChild(note);

        // Tautan sumber data
        const a = document.createElement('a');
        a.href = 'https://www.openstreetmap.org/';
        a.textContent = 'OpenStreetMap';
        a.className = 'popup-link';
        a.target = '_blank';
        a.rel = 'noopener noreferrer';
        popup.appendChild(a);

        // Tambahkan marker ke cluster
        const marker = L.marker([lat, lng], { icon: icon }).bindPopup(popup, {
            maxWidth: 340,
            minWidth: 240
        });

        cluster.addLayer(marker);
        jumlahMarker++;
    }

    status.textContent = `${jumlahMarker} fasilitas ditampilkan dari ${data.length} data.`;
}

// Event pencarian dan filter
search.addEventListener('input', render);
category.addEventListener('change', render);

// ==========================================
// 9. MENGAMBIL DATA DARI DATABASE
// ==========================================

fetch('api/fasilitas.php', {
    cache: 'no-store'
})
    .then(r => {
        if (!r.ok) {
            throw Error('Gagal mengambil data');
        }
        return r.json();
    })
    .then(r => {
        if (!Array.isArray(r)) {
            throw Error('Format data tidak sesuai');
        }
        data = r;
        render();
    })
    .catch(error => {
        console.error(error);
        status.textContent =
            'Gagal membaca database. Periksa Apache, MySQL, dan config.php.';
    });

// ==========================================
// 10. FITUR LOKASI SAYA
// ==========================================

let userMarker;
let locating = false;

document.querySelector('#locate').onclick = () => {
    locating = true;
    status.textContent = 'Sedang mencari lokasi perangkat...';

    map.locate({
        setView: false,
        maxZoom: 15
    });
};

map.on('locationfound', e => {
    if (!locating) return;
    locating = false;

    if (userMarker) {
        map.removeLayer(userMarker);
    }

    userMarker = L.circleMarker(e.latlng, {
        radius: 9,
        color: '#087f68',
        fillColor: '#38bda2',
        fillOpacity: 0.5,
        weight: 3
    }).addTo(map);

    map.setView(e.latlng, 15);
    userMarker.bindPopup('Perkiraan lokasi perangkat').openPopup();
    status.textContent = 'Lokasi perangkat berhasil ditemukan.';
});

map.on('locationerror', () => {
    if (!locating) return;
    locating = false;

    status.textContent =
        'Lokasi tidak tersedia. Izinkan akses lokasi dan gunakan localhost atau HTTPS.';
});

// ==========================================
// 11. FITUR PENGUKURAN JARAK
// ==========================================

let measuring = false;
let points = [];
let line;
let measureMarkers = [];

const button = document.querySelector('#measure');

function hapusPengukuran() {
    points = [];

    if (line) {
        map.removeLayer(line);
        line = null;
    }

    measureMarkers.forEach(marker => {
        map.removeLayer(marker);
    });

    measureMarkers = [];
}

button.onclick = () => {
    measuring = !measuring;
    hapusPengukuran();

    button.textContent = measuring ? 'Selesai ukur' : 'Ukur jarak';
    button.classList.toggle('active', measuring);
    map.getContainer().style.cursor = measuring ? 'crosshair' : '';

    status.textContent = measuring
        ? 'Klik dua titik pada peta untuk mengukur jarak lurus.'
        : 'Pengukuran ditutup.';
};

map.on('click', e => {
    if (!measuring) return;

    if (points.length === 2) {
        hapusPengukuran();
    }

    points.push(e.latlng);

    const titik = L.circleMarker(e.latlng, {
        radius: 5,
        color: '#222',
        fillColor: '#fff',
        fillOpacity: 1,
        weight: 2
    }).addTo(map);

    measureMarkers.push(titik);

    if (points.length === 1) {
        status.textContent = 'Titik pertama dipilih. Klik titik kedua.';
    }

    if (points.length === 2) {
        line = L.polyline(points, {
            color: '#222',
            weight: 3,
            dashArray: '6 4'
        }).addTo(map);

        const jarak = map.distance(points[0], points[1]) / 1000;

        status.textContent = 'Jarak lurus: ' + jarak.toFixed(2) + ' km';

        line.bindTooltip(jarak.toFixed(2) + ' km', {
            permanent: true,
            direction: 'center',
            className: 'distance-tooltip'
        });
    }
});

// ==========================================
// 12. FITUR RESET PETA
// ==========================================

const reset = document.querySelector('#reset');

reset.onclick = () => {
    // Hentikan pencarian lokasi
    locating = false;
    map.stopLocate();

    // Kembalikan posisi awal
    map.setView(initialCenter, initialZoom);

    // Reset pencarian
    search.value = '';

    // Reset kategori
    category.value = '';

    // Hapus pengukuran
    measuring = false;
    hapusPengukuran();
    button.textContent = 'Ukur jarak';
    button.classList.remove('active');
    map.getContainer().style.cursor = '';

    // Hapus marker lokasi pengguna
    if (userMarker) {
        map.removeLayer(userMarker);
        userMarker = null;
    }

    // Nonaktifkan seluruh layer bahaya
    Object.entries(overlays).forEach(([nama, layer]) => {
        if (nama !== 'Batas Administrasi DIY') {
            map.removeLayer(layer);
        }
    });

    // Aktifkan kembali batas administrasi
    if (!map.hasLayer(overlays['Batas Administrasi DIY'])) {
        overlays['Batas Administrasi DIY'].addTo(map);
    }

    // Tutup popup
    map.closePopup();

    // Tutup panel layer
    tutupPanelLayer();

    // Tampilkan seluruh fasilitas
    render();
};

// ==========================================
// 7A. LEGENDA DINAMIS BAHAYA BENCANA
// ==========================================

// Daftar layer bahaya GeoServer
const daftarBahaya = {
    'Bahaya Banjir': 'Banjir',
    'Bahaya Gempa': 'Gempa',
    'Bahaya Letusan Gunung Api': 'LetusanGnApi',
    'Bahaya Longsor': 'longsor',
    'Bahaya Tsunami': 'tsunami'
};

// Membuat kontrol legenda bahaya
const legendaBahaya = L.control({
    position: 'bottomleft'
});

let containerLegendaBahaya;

// Membuat wadah legenda
legendaBahaya.onAdd = function () {
    containerLegendaBahaya = L.DomUtil.create('div', 'legend legend-bahaya');

    // Sembunyikan legenda saat pertama dibuka
    containerLegendaBahaya.hidden = true;

    // Mencegah interaksi legenda mengganggu peta
    L.DomEvent.disableClickPropagation(containerLegendaBahaya);
    L.DomEvent.disableScrollPropagation(containerLegendaBahaya);

    return containerLegendaBahaya;
};

legendaBahaya.addTo(map);

// ==========================================
// MEMBUAT URL LEGENDA DARI GEOSERVER
// ==========================================

function buatURLLegenda(namaLayer) {
    const params = new URLSearchParams({
        SERVICE: 'WMS',
        VERSION: '1.1.1',
        REQUEST: 'GetLegendGraphic',
        FORMAT: 'image/png',
        WIDTH: '20',
        HEIGHT: '20',
        LAYER: 'jogjarescue:' + namaLayer,
        LEGEND_OPTIONS: 'fontName:Arial;fontSize:12;forceLabels:on'
    });

    return wms + '?' + params.toString();
}

// ==========================================
// MEMPERBARUI LEGENDA BAHAYA
// ==========================================

function updateLegendaBahaya() {
    // Kosongkan legenda sebelumnya
    containerLegendaBahaya.replaceChildren();

    // Cari layer bahaya yang sedang aktif
    const layerAktif = Object.entries(daftarBahaya).filter(([nama, namaLayer]) => {
        return map.hasLayer(overlays[nama]);
    });

    // Jika tidak ada layer bahaya aktif
    if (layerAktif.length === 0) {
        containerLegendaBahaya.hidden = true;
        return;
    }

    // Tampilkan legenda
    containerLegendaBahaya.hidden = false;

    // Judul utama legenda
    const judul = document.createElement('div');
    judul.className = 'legend-title';
    judul.textContent = 'Legenda Bahaya Bencana';
    containerLegendaBahaya.appendChild(judul);

    // Membuat legenda setiap layer aktif
    layerAktif.forEach(([nama, namaLayer]) => {
        const bagian = document.createElement('div');
        bagian.className = 'hazard-legend-section';

        // Judul layer bahaya
        const namaBahaya = document.createElement('div');
        namaBahaya.className = 'hazard-legend-title';
        namaBahaya.textContent = nama;
        bagian.appendChild(namaBahaya);

        // Gambar legenda dari GeoServer
        const gambar = document.createElement('img');
        gambar.src = buatURLLegenda(namaLayer);
        gambar.alt = 'Legenda ' + nama;
        gambar.className = 'hazard-legend-image';

        // Jika legenda gagal dimuat
        gambar.onerror = function () {
            const pesan = document.createElement('small');
            pesan.textContent = 'Legenda gagal dimuat dari GeoServer.';
            pesan.style.color = '#b42318';
            gambar.replaceWith(pesan);
        };

        bagian.appendChild(gambar);
        containerLegendaBahaya.appendChild(bagian);
    });
}

// ==========================================
// EVENT PERUBAHAN LAYER
// ==========================================

// Perbarui legenda saat layer bahaya berubah
map.on('layeradd layerremove', function (e) {
    const merupakanLayerBahaya = Object.keys(daftarBahaya).some(nama => {
        return overlays[nama] === e.layer;
    });

    if (merupakanLayerBahaya) {
        updateLegendaBahaya();
    }
});

// Jalankan saat halaman pertama dibuka
updateLegendaBahaya();