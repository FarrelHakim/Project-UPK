<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informasi Kontak - Our School</title>
    <style>
        :root {
            --bg-body: #0B1120;
            --primary-blue: #4F86F7;
            --card-dark: #161B2E;
            --text-gray: #94A3B8;
        }

        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Inter', sans-serif; }
        body { background-color: var(--bg-body); color: white; }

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

        /* Main Section */
        .contact-container {
            padding: 60px 8%;
            display: flex;
            flex-direction: column;
            gap: 40px;
        }

        .page-title { font-size: 2.5rem; font-weight: bold; }

        .content-wrapper {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 50px;
            align-items: center;
        }

        /* Information Details */
        .info-label {
            background: rgba(79, 134, 247, 0.1);
            color: var(--primary-blue);
            padding: 5px 15px;
            border-radius: 4px;
            font-size: 0.75rem;
            font-weight: bold;
            display: inline-block;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        .main-heading { font-size: 2rem; margin-bottom: 20px; line-height: 1.2; }
        .sub-description { color: var(--text-gray); font-size: 0.95rem; margin-bottom: 40px; }

        /* Grid for Contact Items */
        .contact-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
        }

        .contact-item { display: flex; align-items: flex-start; gap: 15px; }
        .icon-box { font-size: 1.5rem; color: var(--text-gray); }
        .contact-text h4 { font-size: 0.9rem; color: var(--text-gray); margin-bottom: 5px; }
        .contact-text p { font-size: 0.95rem; font-weight: 500; }

        /* Footer */
        footer {
            border-top: 1px solid #1E293B;
            padding: 60px 8% 30px;
            margin-top: 50px;
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 50px;
        }
        .footer-logo { display: flex; align-items: center; gap: 10px; margin-bottom: 15px; font-weight: bold; }
        footer h4 { margin-bottom: 15px; font-size: 1rem; color: white; }
        footer p, footer li { color: var(--text-gray); font-size: 0.85rem; list-style: none; margin-bottom: 8px; }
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
            <a href="sekolah">Sekolah</a>
            <a href="informasi" class="active">Informasi Kontak</a>
        </nav>
        <button class="btn-top">Cari Sekolah</button>
    </header>

    <div class="contact-container">
        <h1 class="page-title">Informasi Kontak</h1>

        <div class="content-wrapper">
            <div class="visual-placeholder"></div>

            <div class="contact-details">
                <span class="info-label">Informasi Kontak</span>
                <h2 class="main-heading">Informasi Data Sekolah<br>se-Kota Semarang</h2>
                <p class="sub-description">
                    Website ini dikembangkan untuk membantu penyediaan informasi terkait pendidikan di Kota Semarang.
                </p>

                <div class="contact-grid">
                    <div class="contact-item">
                        <div class="icon-box">📍</div>
                        <div class="contact-text">
                            <h4>Alamat</h4>
                            <p>JL. Jalan</p> [cite: 97]
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon-box">✉️</div>
                        <div class="contact-text">
                            <h4>Email</h4>
                            <p>@gmail.com</p> [cite: 100]
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon-box">📞</div>
                        <div class="contact-text">
                            <h4>Telepon</h4>
                            <p>089673189872</p> [cite: 99]
                        </div>
                    </div>
                    <div class="contact-item">
                        <div class="icon-box">📷</div>
                        <div class="contact-text">
                            <h4>Instagram</h4>
                            <p>@farrelhakim5</p> [cite: 102]
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <footer>
        <div>
            <div class="footer-logo">🎓 Our School</div>
            <h4>Tentang Our School</h4>
            <p>Dari sekolah lah kehidupan bangsa dicerdaskan, dan dari tempat ini pulalah kita bisa menjadi seperti sekarang. Karena itu, mari bersama peduli dan membuat sekolah kita lebih baik...</p> [cite: 104-105]
        </div>
        <div>
            <h4>Navigasi</h4>
            <ul>
                <li>Beranda</li>
                <li>Sekolah</li>
                <li>Informasi Kontak</li>
            </ul> [cite: 107-108]
        </div>
        <div>
            <h4>Media Sosial</h4>
            <p>f | Instagram | YouTube | X</p> [cite: 110-111]
        </div>
    </footer>

</body>
</html>