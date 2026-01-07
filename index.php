<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portofolio Eka Lestari</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<!-- ===== HEADER ===== -->
<header class="header" id="header">
    <div class="judul">
        <h1>Portofolio Eka Lestari✨</h1>
        <p class="tagline">Jika orang lain bisa, maka kamu juga harus bisa</p>
    </div>

    <nav class="navbar" id="navbar">
        <ul>
            <li><a href="#tentang">Tentang</a></li>
            <li><a href="#keahlian">Keahlian</a></li>
            <li><a href="#proyek">Proyek</a></li>
            <li><a href="#kontak">Kontak</a></li>
        </ul>
    </nav>

    <!-- Tombol Interaktif -->
    <div class="interaksi-btn">
        <button id="themeBtn">🌙 Dark Mode</button>
        <button id="greetBtn">👋 Sapa Saya</button>
    </div>
</header>

<!-- ===== MAIN CONTENT ===== -->
<main>

    <!-- TENTANG -->
    <section id="tentang" class="section">
        <h2 class="section-title">Tentang Saya</h2>

        <div class="tentang-container">
            <div class="foto">
                <img src="Eka lestari.jpeg" alt="Foto Eka Lestari">
            </div>

            <div class="deskripsi">
                <p class="intro">
                    Saya seorang mahasiswi yang menyukai lingkungan belajar kolaboratif 
                    karena bisa membangun relasi, melatih percaya diri, serta meningkatkan
                    kemampuan komunikasi.
                </p>

                <div class="info-box">
                    <h3>Informasi Pribadi</h3>
                    <ul>
                        <li><strong>Nama:</strong> Eka Lestari</li>
                        <li><strong>Alamat:</strong> Maccedde, Kel. BajoE</li>
                        <li><strong>Pendidikan:</strong> Universitas Muhammadiyah Bone</li>
                    </ul>
                </div>

                <div class="info-box">
                    <h3>Media Sosial</h3>
                    <ul>
                        <li><a href="https://www.instagram.com/spamekls_tarii">Instagram</a></li>
                        <li><a href="https://www.tiktok.com/@ekhaauuv2jk">Tiktok</a></li>
                    </ul>
                </div>

            </div>
        </div>
    </section>

    <!-- KEAHLIAN -->
    <section id="keahlian" class="section">
        <h2 class="section-title">Keahlian</h2>

        <div class="keahlian-container">
            <div class="card">Microsoft Word</div>
            <div class="card">Presentasi PowerPoint</div>
            <div class="card">Memasak</div>
        </div>
    </section>

    <!-- PROYEK -->
    <section id="proyek" class="section">
        <h2 class="section-title">Proyek</h2>
        <p class="proyek-desc">
            Saya mampu membuat desain presentasi PowerPoint yang rapi, estetik, 
            dan mudah dipahami saat dipresentasikan.
        </p>
    </section>

    <section id="kontak-form" style="padding: 40px 20px; background-color: #fff3cd; border-radius: 15px; margin: 20px auto; max-width: 800px; box-shadow: 0 0 10px rgba(0,0,0,0.1);">
    <h2 style="text-align: center; color: #4e342e; margin-bottom: 20px;">Kirim Pesan (Express API)</h2>
    <form action="/contact" method="POST" style="display: flex; flex-direction: column; gap: 15px;">
        <div>
            <label style="font-weight: bold;">Nama:</label>
            <input type="text" name="name" placeholder="Minimal 3 karakter" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;">
        </div>
        <div>
            <label style="font-weight: bold;">Pesan:</label>
            <textarea name="message" placeholder="Minimal 10 karakter" rows="4" required style="width: 100%; padding: 10px; border-radius: 8px; border: 1px solid #ccc;"></textarea>
        </div>
        <button type="submit" style="background-color: #81c784; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer;">
            Kirim ke Server
        </button>
    </form>
  </section>

</main>

<!-- ===== FOOTER ===== -->
<footer id="kontak" class="footer">
    <div class="footer-content">
        <h3>Kontak</h3>
        <p>
            <a href="mailto:ekhaaaaa1509@gmail.com">
                ekhaaaaa1509@gmail.com
            </a>
        </p>

        <p>&copy; 2025 Eka Lestari. Semua hak cipta dilindungi.</p>
    </div>
</footer>

<script src="script.js"></script>
</body>
</html>