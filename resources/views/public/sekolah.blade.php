<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Sekolah - Our School</title>
    <style>
        :root {
            --bg-dark: #0f172a; /* Background dasar gelap */
            --card-bg: #1e293b; /* Background card */
            --primary-blue: #3b82f6; /* Warna tombol Biru */
            --text-gray: #94a3b8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', sans-serif; }
        body { background-color: var(--bg-dark); color: white; }

        /* Navbar */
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

        /* Content Header */
        .container { padding: 40px 8%; }
        .title-section h1 { font-size: 32px; margin-bottom: 10px; }
        .title-section p { color: var(--text-gray); margin-bottom: 30px; }

        /* Search Bar */
        .search-box {
            background: rgba(30, 41, 59, 0.5); border: 1px solid #334155;
            padding: 20px; border-radius: 10px; display: flex; gap: 15px; margin-bottom: 50px;
        }
        .search-box input {
            flex: 1; background: #0f172a; border: 1px solid #334155;
            padding: 12px; color: white; border-radius: 5px;
        }

        /* School Grid */
        .school-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }
        .school-card {
            background: var(--card-bg); border-radius: 12px; overflow: hidden;
            border: 1px solid #334155; transition: transform 0.2s;
        }
        .school-card:hover { transform: translateY(-5px); }
        .image-placeholder {
            height: 180px; background: #475569; display: flex;
            align-items: center; justify-content: center;
        }
        .card-body { padding: 20px; }
        .tag-swasta { color: #f97316; font-size: 12px; font-weight: bold; margin-bottom: 5px; display: block; }
        .card-body h3 { font-size: 18px; margin-bottom: 5px; }
        .card-body p { color: var(--text-gray); font-size: 13px; margin-bottom: 15px; }
        
        .btn-lihat {
            width: 100%; background: var(--primary-blue); color: white;
            border: none; padding: 10px; border-radius: 5px; cursor: pointer;
            font-weight: bold; transition: 0.3s;
        }
        .btn-lihat:hover { background: #2563eb; }

        /* Footer */
        footer {
            background: #0f172a; padding: 60px 8% 20px; border-top: 1px solid #334155;
            display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px;
        }
        .footer-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 20px; }
        footer h4 { margin-bottom: 15px; color: white; }
        footer p, footer li { color: var(--text-gray); font-size: 13px; list-style: none; margin-bottom: 10px; }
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

    <div class="container">
        <div class="title-section">
            <h1>Sekolah</h1>
            <p>(Data Verifikasi, sesuai update sekolah)</p>
        </div>

        <div class="search-box">
            <input type="text" placeholder="Cari nama sekolah">
            <button class="btn-top">Cari</button>
        </div>

        <div class="school-grid">
            <div class="school-card">
                <div class="image-placeholder">
                    <img src="https://img.icons8.com/ios/100/ffffff/image.png" width="40">
                </div>
                <div class="card-body">
                    <span class="tag-swasta">Swasta</span>
                    <h3>SMK Texmaco Semarang</h3>
                    <p>NPSN : 00000000 <br> 📍 Jl. Raya Raya</p>
                    <button class="btn-lihat" onclick="window.location.href='detail'">Lihat</button>
                </div>
            </div>

            <div class="school-card">
                <div class="image-placeholder">
                    <img src="https://img.icons8.com/ios/100/ffffff/image.png" width="40">
                </div>
                <div class="card-body">
                    <span class="tag-swasta">Swasta</span>
                    <h3>SMK Bina Nusantara</h3>
                    <p>NPSN : 00000000 <br> 📍 Jl. Raya Raya</p>
                    <button class="btn-lihat" onclick="alert('Membuka profil SMK Bina Nusantara')">Lihat</button>
                </div>
            </div>

            <script>
                // Script untuk menduplikasi card agar mirip desain Anda yang berisi 6 card
                const container = document.querySelector('.school-grid');
                for(let i=0; i<4; i++) {
                    container.innerHTML += container.children[0].outerHTML;
                }
            </script>
        </div>
    </div>

    <footer>
        <div>
            <div class="footer-logo">
                <img src="https://img.icons8.com/ios-filled/50/ffffff/graduation-cap.png" width="30">
                <span>Our School</span>
            </div>
            <h4>Tentang Our School</h4>
            <p>Dari sekolah lah kehidupan bangsa dicerdaskan, dan dari tempat ini pulalah kita bisa menjadi seperti sekarang. Karena itu, mari bersama peduli dan membuat sekolah kita lebih baik...</p>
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
            <p>Facebook | Instagram | YouTube | X</p>
        </div>
    </footer>

</body>
</html>