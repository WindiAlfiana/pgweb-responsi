<!doctype html>
<html lang="id">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Data | JogjaRescue</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700;800&display=swap" rel="stylesheet">

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">

    <link rel="stylesheet" href="assets/style.css?v=9">

    <style>

        .table-responsive {
            background: #ffffff;
            border: 1px solid #dce4e4;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(16, 36, 41, 0.05);
        }

        .table {
            margin-bottom: 0;
            font-size: 14px;
        }

        .table th {
            background: #18343b;
            color: white;
            white-space: nowrap;
            vertical-align: middle;
        }

        .table td {
            vertical-align: middle;
        }

        .kolom-nama {
            min-width: 240px;
        }

        .kolom-alamat {
            min-width: 300px;
        }

        .kolom-email {
            min-width: 230px;
        }

        .nowrap {
            white-space: nowrap;
        }

        .filter-box {
            background: #ffffff;
            padding: 20px;
            border: 1px solid #dce4e4;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(16, 36, 41, 0.04);
        }

    </style>

</head>

<body>

    <!-- Navbar -->

    <nav class="navbar navbar-dark bg-dark">

        <div class="container">

            <a class="navbar-brand fw-bold" href="index.php">
                JogjaRescue
            </a>

            <div class="navbar-nav flex-row gap-3">

                <a class="nav-link" href="index.php">
                    Beranda
                </a>

                <a class="nav-link" href="peta.php">
                    Peta
                </a>

                <a class="nav-link active" href="tabel.php" aria-current="page">
                    Data
                </a>

            </div>

        </div>

    </nav>

    <!-- Konten utama -->

    <main class="container-fluid px-lg-5 py-4">

        <div class="page-header">
            <h1>Database Fasilitas Tanggap Darurat</h1>

            <p class="text-secondary mb-0">
                Informasi fasilitas tanggap darurat (Rumah Sakit, Pemadam Kebakaran, Pos SAR, dan BPBD)
                di seluruh Daerah Istimewa Yogyakarta.
            </p>
        </div>

        <!-- Filter data -->

        <div class="filter-box mb-4">

            <div class="row g-3">

                <div class="col-lg-6">

                    <label for="q" class="form-label fw-semibold">
                        Pencarian fasilitas
                    </label>

                    <input
                        id="q"
                        class="form-control"
                        placeholder="Cari nama fasilitas, alamat atau wilayah">

                </div>

                <div class="col-lg-3 col-md-6">

                    <label for="kabupaten" class="form-label fw-semibold">
                        Kabupaten/Kota
                    </label>

                    <select id="kabupaten" class="form-select">

                        <option value="">
                            Semua Kabupaten/Kota
                        </option>

                    </select>

                </div>

                <div class="col-lg-3 col-md-6">

                    <label for="kecamatan" class="form-label fw-semibold">
                        Kecamatan
                    </label>

                    <select id="kecamatan" class="form-select">

                        <option value="">
                            Semua Kecamatan
                        </option>

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="jenis" class="form-label fw-semibold">
                        Tipe / Jenis Fasilitas
                    </label>

                    <select id="jenis" class="form-select">

                        <option value="">
                            Semua Tipe Fasilitas
                        </option>

                    </select>

                </div>

                <div class="col-md-4">

                    <label for="limit" class="form-label fw-semibold">
                        Jumlah data per halaman
                    </label>

                    <select id="limit" class="form-select">

                        <option value="10">10 data</option>
                        <option value="25" selected>25 data</option>
                        <option value="50">50 data</option>
                        <option value="100">100 data</option>

                    </select>

                </div>

                <div class="col-md-4 d-flex align-items-end">

                    <button
                        id="reset"
                        type="button"
                        class="btn btn-outline-dark w-100">

                        Reset Filter

                    </button>

                </div>

            </div>

        </div>

        <!-- Informasi jumlah data & aksi input -->

        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">

            <p id="count" role="status" class="fw-semibold mb-0">
                Memuat data...
            </p>

            <a href="input/index.html" class="btn btn-dark btn-sm">
                + Input Data
            </a>

        </div>

        <p class="small text-secondary">
            Geser tabel ke kanan untuk melihat seluruh atribut.
        </p>

        <!-- Tabel database -->

        <div class="table-responsive">

            <table class="table table-striped table-hover">

                <thead>

                    <tr>

                        <th>No.</th>
                        <th>Nama Fasilitas</th>
                        <th>Kategori</th>
                        <th>Tipe Fasilitas</th>
                        <th>Alamat</th>
                        <th>Kabupaten/Kota</th>
                        <th>Kecamatan</th>
                        <th>Kode Pos</th>
                        <th>Telepon</th>
                        <th>Email</th>
                        <th>Latitude</th>
                        <th>Longitude</th>
                        <th>Aksi</th>

                    </tr>

                </thead>

                <tbody id="rows"></tbody>

            </table>

        </div>

        <!-- Pagination -->

        <div class="d-flex flex-wrap justify-content-between
                    align-items-center gap-3 mt-3">

            <span id="pageInfo" class="text-secondary"></span>

            <div class="btn-group">

                <button id="prev" type="button" class="btn btn-outline-dark">
                    Sebelumnya
                </button>

                <button id="next" type="button" class="btn btn-outline-dark">
                    Selanjutnya
                </button>

            </div>

        </div>

        <!-- Sumber data -->

        <div class="info-card mt-4 small text-secondary">

            <p class="mb-1">

                <strong>Sumber data:</strong>
                OpenStreetMap (Overpass Turbo).

            </p>

            <p class="mb-0">

                Informasi kontak merupakan atribut dataset dan belum
                diverifikasi secara langsung.

            </p>

        </div>

    </main>

    <script>

        // Variabel
        let data = [];
        let currentPage = 1;

        const q = document.querySelector('#q');
        const tbody = document.querySelector('#rows');
        const count = document.querySelector('#count');

        const kabupaten = document.querySelector('#kabupaten');
        const kecamatan = document.querySelector('#kecamatan');
        const jenis = document.querySelector('#jenis');
        const limit = document.querySelector('#limit');

        const prev = document.querySelector('#prev');
        const next = document.querySelector('#next');
        const pageInfo = document.querySelector('#pageInfo');
        const reset = document.querySelector('#reset');

        // Membuat pilihan filter otomatis
        function isiFilter(element, values, label) {

            element.replaceChildren(
                new Option(label, '')
            );

            const unik = [...new Set(
                values.filter(v =>
                    v !== null &&
                    v !== undefined &&
                    String(v).trim() !== ''
                )
            )].sort((a, b) =>
                String(a).localeCompare(String(b), 'id')
            );

            unik.forEach(value => {

                element.add(
                    new Option(value, value)
                );

            });

        }

        function updateKecamatan() {

            const wilayah = data.filter(r =>
                !kabupaten.value ||
                r.kabupaten_kota === kabupaten.value
            );

            isiFilter(
                kecamatan,
                wilayah.map(r => r.kecamatan),
                'Semua Kecamatan'
            );

        }

        // Daftar field database
        const fields = [

            'nama',
            'kategori',
            'tipe_fasilitas',
            'alamat',
            'kabupaten_kota',
            'kecamatan',
            'kode_pos',
            'telepon',
            'email',
            'latitude',
            'longitude'

        ];

        // Menampilkan data
        function render() {

            tbody.replaceChildren();

            const keyword = q.value.trim().toLowerCase();

            const filtered = data.filter(r => {

                const teks = [

                    r.nama,
                    r.kategori,
                    r.tipe_fasilitas,
                    r.alamat,
                    r.kabupaten_kota,
                    r.kecamatan

                ]
                    .map(v => v ?? '')
                    .join(' ')
                    .toLowerCase();

                return (

                    teks.includes(keyword) &&

                    (!kabupaten.value ||
                        r.kabupaten_kota === kabupaten.value) &&

                    (!kecamatan.value ||
                        r.kecamatan === kecamatan.value) &&

                    (!jenis.value ||
                        r.tipe_fasilitas === jenis.value)

                );

            });

            const perPage = Number(limit.value);

            const totalPages = Math.max(
                1,
                Math.ceil(filtered.length / perPage)
            );

            currentPage = Math.min(
                currentPage,
                totalPages
            );

            const start = (currentPage - 1) * perPage;

            const rows = filtered.slice(
                start,
                start + perPage
            );

            // Jika data tidak ditemukan
            if (rows.length === 0) {

                const tr = document.createElement('tr');
                const td = document.createElement('td');

                td.colSpan = 13;

                td.className =
                    'text-center text-secondary py-4';

                td.textContent =
                    'Data fasilitas tidak ditemukan.';

                tr.append(td);
                tbody.append(tr);

            }

            // Membuat baris tabel
            rows.forEach((r, index) => {

                const tr = document.createElement('tr');

                const nomor = document.createElement('td');

                nomor.textContent = start + index + 1;

                tr.append(nomor);

                fields.forEach(key => {

                    const td = document.createElement('td');

                    const value = r[key];

                    td.textContent =

                        value === null ||
                        value === undefined ||
                        String(value).trim() === ''

                        ? '—'
                        : value;

                    if (key === 'nama') {

                        td.classList.add(
                            'kolom-nama',
                            'fw-semibold'
                        );

                    } else if (key === 'alamat') {

                        td.classList.add('kolom-alamat');

                    } else if (key === 'email') {

                        td.classList.add('kolom-email');

                    } else {

                        td.classList.add('nowrap');

                    }

                    tr.append(td);

                });

                const aksiTd = document.createElement('td');
                aksiTd.className = 'nowrap';

                const linkHapus = document.createElement('a');
                linkHapus.href = `delete.php?id=${encodeURIComponent(r.id)}`;
                linkHapus.textContent = 'Hapus';
                linkHapus.className = 'me-2 text-danger';
                linkHapus.addEventListener('click', (e) => {
                    if (!confirm(`Hapus fasilitas "${r.nama}"?`)) {
                        e.preventDefault();
                    }
                });

                const linkEdit = document.createElement('a');
                linkEdit.href = `edit/index.php?id=${encodeURIComponent(r.id)}`;
                linkEdit.textContent = 'Edit';

                aksiTd.append(linkHapus, linkEdit);
                tr.append(aksiTd);

                tbody.append(tr);

            });

            // Informasi jumlah data
            count.textContent =
                filtered.length +
                ' fasilitas ditemukan dari ' +
                data.length +
                ' total fasilitas.';

            // Informasi halaman
            pageInfo.textContent =

                'Halaman ' + currentPage +
                ' dari ' + totalPages +
                ' | Menampilkan ' +
                (filtered.length ? start + 1 : 0) +
                '–' +
                Math.min(start + perPage, filtered.length) +
                ' data';

            prev.disabled = currentPage <= 1;

            next.disabled = currentPage >= totalPages;

        }

        // Event pencarian dan filter
        function resetHalaman() {

            currentPage = 1;
            render();

        }

        q.addEventListener('input', resetHalaman);

        kabupaten.addEventListener('change', () => {

            updateKecamatan();
            resetHalaman();

        });

        kecamatan.addEventListener(
            'change',
            resetHalaman
        );

        jenis.addEventListener(
            'change',
            resetHalaman
        );

        limit.addEventListener(
            'change',
            resetHalaman
        );

        // Pagination
        prev.addEventListener('click', () => {

            if (currentPage > 1) {

                currentPage--;
                render();

            }

        });

        next.addEventListener('click', () => {

            currentPage++;
            render();

        });

        // Reset filter
        reset.addEventListener('click', () => {

            q.value = '';
            kabupaten.value = '';
            jenis.value = '';
            limit.value = '25';

            updateKecamatan();

            currentPage = 1;

            render();

        });

        // Mengambil data dari MySQL
        fetch('api/fasilitas.php', { cache: 'no-store' })

            .then(response => {

                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil data'
                    );

                }

                return response.json();

            })

            .then(result => {

                if (!Array.isArray(result)) {

                    throw new Error(
                        'Format data tidak sesuai'
                    );

                }

                data = result;

                isiFilter(

                    kabupaten,
                    data.map(r => r.kabupaten_kota),
                    'Semua Kabupaten/Kota'

                );

                isiFilter(

                    jenis,
                    data.map(r => r.tipe_fasilitas),
                    'Semua Tipe Fasilitas'

                );

                updateKecamatan();

                render();

            })

            .catch(error => {

                console.error(error);

                count.textContent =
                    'Gagal memuat database fasilitas.';

                prev.disabled = true;
                next.disabled = true;

            });

    </script>

</body>

</html>