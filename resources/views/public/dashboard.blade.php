<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Our School - Kota Semarang</title>
    <style>
        :root {
            --navy-blue: #0A2D81; /* Warna background utama */
            --dark-navy: #111827; /* Warna background konten bawah */
            --bright-blue: #4A90E2; /* Warna tombol dan aksen */
            --card-dark: #161B22; /* Warna box pencarian */
            --text-gray: #A0AEC0;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--dark-navy); color: white; }

        /* Navigation */
       header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 8%; background: #0f172a;
            position: sticky; 
            top: 0;
            z-index: 1000;
        }
        .logo { display: flex; align-items: center; gap: 10px; font-weight: bold; }
        nav { display: flex; gap: 30px; }
        nav a { text-decoration: none; color: white; opacity: 0.7; font-size: 14px; transition: 0.3s; }
        nav a:hover, nav a.active { opacity: 1; border-bottom: 2px solid var(--primary-blue); padding-bottom: 5px; }
        .btn-top { background: var(--primary-blue); color: white; border: none; padding: 10px 20px; border-radius: 5px; cursor: pointer; font-weight: bold; }

        /* Hero Section */
        .hero {
            background-color: var(--navy-blue);
            padding: 60px 5% 100px 5%;
            text-align: left;
        }
        .badge-welcome { background: var(--bright-blue); padding: 5px 15px; border-radius: 20px; font-size: 0.8rem; display: inline-block; margin-bottom: 20px; }
        .hero h1 { font-size: 3rem; font-weight: 800; max-width: 600px; margin-bottom: 20px; line-height: 1.1; }
        .hero p { opacity: 0.9; font-size: 1rem; }

        /* Floating Search Box */
        .search-box {
            background-color: var(--card-dark);
            border: 1px solid #30363d;
            border-radius: 15px;
            padding: 40px;
            max-width: 900px;
            margin: -60px auto 60px auto;
            text-align: center;
        }
        .search-box h3 { margin-bottom: 25px; font-weight: 500; }
        .input-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px; }
        select { background: #0d1117; color: white; border: 1px solid #30363d; padding: 12px; border-radius: 5px; width: 100%; appearance: none; }
        
        .filter-row { display: flex; justify-content: space-between; align-items: center; }
        .status-toggle { background: #0d1117; display: flex; border-radius: 5px; overflow: hidden; border: 1px solid #30363d; }
        .status-toggle button { background: none; border: none; color: white; padding: 10px 20px; cursor: pointer; }
        .status-toggle button.active { background: #21262d; }
        .btn-submit { background: var(--bright-blue); color: white; border: none; padding: 10px 60px; border-radius: 5px; cursor: pointer; font-weight: bold; }

        /* Info Section */
        .info-section { padding: 60px 5%; display: flex; justify-content: flex-end; }
        .info-content { max-width: 500px; }
        .info-content h2 { font-size: 2rem; margin-bottom: 20px; line-height: 1.2; }
        .info-content p { color: var(--text-gray); font-size: 0.9rem; margin-bottom: 30px; }

        /* Checklist Grid */
        .checklist-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .check-item { background: rgba(74, 144, 226, 0.1); border: 1px solid rgba(74, 144, 226, 0.3); padding: 8px 15px; border-radius: 5px; font-size: 0.8rem; display: flex; align-items: center; gap: 8px; color: var(--bright-blue); }

        /* Footer */
        footer {background-color:#1F2937}
        footer { border-top: 1px solid #30363d; padding: 60px 5%; display: grid; grid-template-columns: 1.5fr 1fr 1fr 1fr; gap: 40px; font-size: 0.85rem; }
        footer h4 { margin-bottom: 20px; color: white; }
        footer p, footer li { color: var(--text-gray); list-style: none; margin-bottom: 10px; }
    </style>
</head>
<body>

    <header>
        <div class="logo">
            <img src="https://img.icons8.com/ios-filled/50/ffffff/graduation-cap.png" width="30">
            <span>Our<br>School</span>
        </div>
        <nav>
            <a href="dashboard" class="active">Beranda</a>
            <a href="sekolah">Sekolah</a>
            <a href="informasi">Informasi Kontak</a>
        </nav>
        <button class="btn-top">Cari Sekolah</button>
    </header>

    <section class="hero">
        <span class="badge-welcome">Selamat Datang</span>
        <h1>Temukan Sekolah Impian Kamu di Kota Semarang</h1>
        <p>Lihat profil dan peta lokasi seluruh sekolah yang ada di Kota Semarang</p>
    </section>

    <section class="search-box">
        <h3>Sekolah mana yang ingin kamu ketahui?</h3>
        <div class="input-row">
            <select><option>Pilih Kecamatan</option></select>
            <select><option>Pilih Desa</option></select>
        </div>
        <div class="filter-row">
            <div class="status-toggle">
                <button class="active">Semua</button>
                <button>Negeri</button>
                <button>Swasta</button>
            </div>
            <button class="btn-submit">Cari</button>
        </div>
    </section>

    <section class="info-section">
        <div class="info-content">
            <h2>Media informasi tentang seluruh sekolah yang ada di kota semarang</h2>
            <p>Dari sekolah lah kehidupan bangsa dicerdaskan, dan dari tempat ini pulalah kita bisa menjadi seperti sekarang. Karena itu, mari bersama peduli dan membuat sekolah kita lebih baik...</p>
            
            <p><strong>Yang perlu kamu tahu sebelum memilih sekolah</strong></p>
            <div class="checklist-grid">
                <div class="check-item"><span>✓</span> Guru</div>
                <div class="check-item"><span>✓</span> Fasilitas</div>
                <div class="check-item"><span>✓</span> Lokasi</div>
                <div class="check-item"><span>✓</span> Ruang Kelas</div>
                <div class="check-item"><span>✓</span> Kurikulum</div>
                <div class="check-item"><span>✓</span> Kepala Sekolah</div>
                <div class="check-item"><span>✓</span> Akreditasi</div>
            </div>
        </div>
    </section>

    <footer>
        <div>
            <div class="logo-container" style="margin-bottom: 20px;">
                <svg width="30" height="30" viewBox="0 0 24 24" fill="white"><path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z"/></svg>
                <div class="logo-text">Our<br>School</div>
            </div>
            <h4>Tentang Our School</h4>
            <p>Dari sekolah lah kehidupan bangsa dicerdaskan, dan dari tempat ini pulalah kita bisa menjadi seperti sekarang. Karena itu, mari bersama peduli dan membuat sekolah kita lebih baik untuk menyiapkan anak kita menjadi generasi pemenang di masa depan.</p>
        </div>
        <div>
            <h4>Navigasi</h4>
            <ul>
                <li>Beranda</li>
                <li>Sekolah</li>
                <li>Informasi Kontak</li>
            </ul>
        </div>
        <div>
            <h4>Media Sosial</h4>
            <div style="display: flex; gap: 15px; font-size: 1.2rem;">
                <span></span> <span></span> <span></span> <span></span>
            </div>
        </div>
    </footer>

</body>
</html>