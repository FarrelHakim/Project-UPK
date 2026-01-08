<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Lengkap Sekolah - Our School</title>
    <style>
        :root {
            --bg-body: #0B1120;
            --bg-card: #161B2E;
            --primary-blue: #4F86F7;
            --text-gray: #94A3B8;
            --orange-tag: #F97316;
            --border: #2D3748;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-body); color: white; line-height: 1.6; }

        /* NAVBAR - Sticky */
        header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 15px 8%; background: #0f172a;
            position: sticky; top: 0; z-index: 1000;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        .logo { display: flex; align-items: center; gap: 12px; font-weight: bold; font-size: 18px; line-height: 1.1; }
        nav { display: flex; gap: 35px; }
        nav a { text-decoration: none; color: white; opacity: 0.7; font-size: 16px; transition: 0.3s; }
        nav a.active { opacity: 1; border-bottom: 2px solid var(--primary-blue); padding-bottom: 5px; }
        .btn-top { background: var(--primary-blue); color: white; border: none; padding: 12px 24px; border-radius: 6px; cursor: pointer; font-weight: bold; }

        /* HERO SECTION */
        .school-hero {
            width: 100%; height: 450px;
            background: linear-gradient(to bottom, rgba(11, 17, 32, 0.2), var(--bg-body)), 
                        url('https://images.unsplash.com/photo-1541339907198-e08759dfc3ef?q=80&w=2070&auto=format&fit=crop');
            background-size: cover; background-position: center;
            display: flex; align-items: flex-end; padding: 0 8% 40px;
        }

        .container { padding: 40px 8%; }

        /* GRID SYSTEM */
        .main-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 40px; }

        /* UNIVERSAL CARD */
        .content-card {
            background: var(--bg-card); border: 1px solid var(--border);
            border-radius: 16px; padding: 25px; margin-bottom: 30px;
        }
        .section-title {
            font-size: 1.2rem; color: var(--primary-blue); margin-bottom: 20px;
            display: flex; align-items: center; gap: 10px; text-transform: uppercase; letter-spacing: 1px;
        }

        /* DATA TABLE */
        .data-table { width: 100%; border-collapse: collapse; }
        .data-table tr { border-bottom: 1px solid var(--border); }
        .data-table td { padding: 12px 0; font-size: 0.95rem; }
        .label { color: var(--text-gray); width: 40%; }
        .value { font-weight: 600; text-align: right; }

        /* STATS GRID */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 15px; margin-bottom: 30px; }
        .stat-item { background: #0F172A; padding: 20px; border-radius: 12px; text-align: center; border: 1px solid var(--border); }
        .stat-item h3 { font-size: 1.8rem; color: var(--primary-blue); }
        .stat-item p { font-size: 0.8rem; color: var(--text-gray); }

        /* GALLERY */
        .gallery-scroll { display: grid; grid-template-columns: repeat(4, 1fr); gap: 10px; }
        .gallery-img { width: 100%; height: 120px; border-radius: 8px; object-fit: cover; border: 1px solid var(--border); }

        /* JURUSAN & PRESTASI */
        .list-item { 
            background: rgba(255,255,255,0.03); padding: 15px; 
            border-radius: 10px; margin-bottom: 10px; border-left: 4px solid var(--primary-blue);
        }
        .prestasi-card { border-left-color: var(--orange-tag); }

        /* TAGS */
        .tag-box { display: flex; flex-wrap: wrap; gap: 8px; }
        .tag { background: #1E293B; padding: 6px 14px; border-radius: 20px; font-size: 0.8rem; border: 1px solid var(--border); }

        footer { border-top: 1px solid var(--border); padding: 50px 8%; display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 50px; }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <img src="https://img.icons8.com/ios-filled/50/ffffff/graduation-cap.png" width="30">
            <span>Our<br>School</span>
        </div>
        <nav>
            <a href="dashboard">Beranda</a>
            <a href="sekolah" class="active">Sekolah</a>
            <a href="informasi">Informasi Kontak</a>
        </nav>
        <button class="btn-top">Cari Sekolah</button>
    </header>

    <div class="school-hero">
        <div>
            <span style="background: var(--orange-tag); padding: 4px 12px; border-radius: 4px; font-size: 0.8rem; font-weight: bold;">SWASTA</span>
            <h1 style="font-size: 3.5rem; margin: 10px 0;">SMK Texmaco Semarang</h1>
            <p style="font-size: 1.1rem; opacity: 0.8;">"Mencetak Generasi Unggul dan Berkarakter Teknologi"</p>
        </div>
    </div>

    <div class="container">
        <div class="stats-grid">
            <div class="stat-item"><h3>124</h3><p>Total Guru & Staf</p></div>
            <div class="stat-item"><h3>1,452</h3><p>Siswa Terdaftar</p></div>
            <div class="stat-item"><h3>48</h3><p>Fasilitas Ruang</p></div>
        </div>

        <div class="main-layout">
            <div class="content-left">
                
                <div class="content-card">
                    <h3 class="section-title">📁 Identitas Sekolah</h3>
                    <table class="data-table">
                        <tr><td class="label">NPSN</td><td class="value">20333139</td></tr>
                        <tr><td class="label">NSS</td><td class="value">264036312011</td></tr>
                        <tr><td class="label">Nama Kepala Sekolah</td><td class="value">Nur Alimah, S.Pd, S.ST</td></tr>
                        <tr><td class="label">Akreditasi</td><td class="value" style="color: var(--primary-blue);">A (Unggul)</td></tr>
                        <tr><td class="label">Bentuk Pendidikan</td><td class="value">SMK</td></tr>
                        <tr><td class="label">Status Kepemilikan</td><td class="value">Yayasan</td></tr>
                        <tr><td class="label">Kurikulum</td><td class="value">Kurikulum Merdeka</td></tr>
                    </table>
                </div>

                <div class="content-card">
                    <h3 class="section-title">⚙️ Kompetensi Keahlian (Jurusan)</h3>
                    <div class="list-item">
                        <strong>Teknik Komputer dan Jaringan (TKJ)</strong>
                        <p style="font-size: 0.85rem; color: var(--text-gray);">Fokus pada infrastruktur jaringan, server, dan keamanan siber.</p>
                    </div>
                    <div class="list-item">
                        <strong>Rekayasa Perangkat Lunak (RPL)</strong>
                        <p style="font-size: 0.85rem; color: var(--text-gray);">Pemrograman web, mobile apps, dan basis data.</p>
                    </div>
                    <div class="list-item">
                        <strong>Teknik Pemesinan</strong>
                        <p style="font-size: 0.85rem; color: var(--text-gray);">Pengoperasian mesin perkakas industri dan CNC.</p>
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="section-title">🏆 Prestasi Terbaru</h3>
                    <div class="list-item prestasi-card">
                        <span style="color: var(--orange-tag); font-weight: bold;">[NASIONAL]</span> Juara 1 LKS Web Technologies 2023
                    </div>
                    <div class="list-item prestasi-card">
                        <span style="color: var(--orange-tag); font-weight: bold;">[PROVINSI]</span> Juara 2 Robotik Inovatif 2022
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="section-title">🖼️ Galeri Kegiatan</h3>
                    <div class="gallery-scroll">
                        <img src="https://via.placeholder.com/150" class="gallery-img">
                        <img src="https://via.placeholder.com/150" class="gallery-img">
                        <img src="https://via.placeholder.com/150" class="gallery-img">
                        <img src="https://via.placeholder.com/150" class="gallery-img">
                    </div>
                </div>
            </div>

            <div class="content-right">
                
                <div class="content-card">
                    <h3 class="section-title">📍 Lokasi & Kontak</h3>
                    <div style="font-size: 0.9rem; margin-bottom: 15px;">
                        <p><strong>Alamat:</strong> Jl. Raya Mangkang KM. 16, Semarang.</p>
                        <p><strong>Email:</strong> info@texmaco.sch.id</p>
                        <p><strong>Telp:</strong> (024) 8661966</p>
                    </div>
                    <div style="background: #0B1120; padding: 15px; border-radius: 8px; border: 1px dashed var(--primary-blue);">
                        <p style="font-size: 0.75rem; color: var(--text-gray);">KOORDINAT GPS:</p>
                        <code style="font-size: 0.85rem;">Lat: -6.9716, Long: 110.2929</code>
                        <button class="btn-top" style="width: 100%; margin-top: 10px; padding: 8px;">Buka Map</button>
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="section-title">🏢 Fasilitas</h3>
                    <div class="tag-box">
                        <span class="tag">Lab CNC</span>
                        <span class="tag">Workshop RPL</span>
                        <span class="tag">Perpustakaan</span>
                        <span class="tag">Kantin</span>
                        <span class="tag">Lapangan Olahraga</span>
                        <span class="tag">Aula Serbaguna</span>
                    </div>
                </div>

                <div class="content-card">
                    <h3 class="section-title">🏀 Ekstrakurikuler</h3>
                    <div class="tag-box">
                        <span class="tag">Pramuka (Wajib)</span>
                        <span class="tag">Paskibra</span>
                        <span class="tag">PMR</span>
                        <span class="tag">Futsal</span>
                        <span class="tag">E-Sport</span>
                        <span class="tag">Paduan Suara</span>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <footer>
        <div>
            <div class="logo" style="margin-bottom: 15px;">
                <img src="https://img.icons8.com/ios-filled/50/ffffff/graduation-cap.png" width="30">
                <span>Our School</span>
            </div>
            <p>Sistem Informasi Data Sekolah Kota Semarang.</p>
        </div>
        <div>
            <h4>Tautan</h4>
            <ul><li>Dashboard</li><li>Semua Sekolah</li><li>Kontak</li></ul>
        </div>
        <div>
            <h4>Media Sosial</h4>
            <p>Instagram | Facebook | YouTube</p>
        </div>
    </footer>

</body>
</html>