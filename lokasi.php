<?php
include 'koneksi.php'; 

$notif = "";
if (isset($_POST['kirim_aspirasi'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    if (!empty($nama) && !empty($kelas) && !empty($pesan)) {
        $query = "INSERT INTO aspirasi (nama, kelas, pesan) VALUES ('$nama', '$kelas', '$pesan')";
        if (mysqli_query($koneksi, $query)) {
            $notif = "<div class='notif-aspirasi' style='background: #dcfce7; color: #15803d;'>Aspirasi berhasil dikirim!</div>";
        } else {
            $notif = "<div class='notif-aspirasi' style='background: #fee2e2; color: #ef4444;'>Gagal mengirim aspirasi.</div>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TK Tanwirul Fuad - Informasi Sekolah</title>
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            background: radial-gradient(circle at 10% 20%, rgba(251, 191, 36, 0.12) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(251, 191, 36, 0.08) 0%, transparent 40%),
                        linear-gradient(160deg, #1e3a8a 0%, #111827 100%);
            color: #f1f5f9;
            font-family: 'Inter', 'Poppins', sans-serif;
            min-height: 100vh;
        }
    </style>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <div class="brand">
                <img src="https://i.ibb.co.com/wZ9Pz7Mq/foto-logo-sekolah.jpg" alt="Logo TK Tanwirul Fuad" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-right: 15px;">
                <div>
                    <p class="eyebrow">TK Tanwirul Fuad</p>
                    <h1>Sentuhan Cinta untuk Tumbuh Kembang Anak</h1>
                </div>
            </div>
            <?php
  // Mengambil nama file yang sedang dibuka (misal: beranda.php)
$halaman_sekarang = basename($_SERVER['PHP_SELF']); 
?>

<style>
    .button-container {
        display: flex;
        gap: 15px;
        padding: 20px;
    }

    .btn-nav {
        display: inline-flex;
        align-items: center;
        background-color: #e0e0e0; /* Warna abu-abu untuk tombol yang tidak aktif */
        color: #333;
        text-decoration: none;
        padding: 12px 25px;
        font-family: sans-serif;
        font-weight: bold;
        font-size: 16px;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    /* Ini yang membuat tombol jadi biru jika halamannya sesuai */
    .btn-nav.active {
        background-color: #2575fc; 
        color: white;
    }

    /* Efek hover: tulisan jadi hitam */
    .btn-nav:hover {
        background-color: #1a5bbd;
        color: black;
    }

    .icon {
        margin-right: 10px;
        font-size: 20px;
    }
</style>

<div class="button-container">
    <a href="beranda.php" class="btn-nav <?php echo ($halaman_sekarang == 'beranda.php') ? 'active' : ''; ?>">
        <span class="icon"></span> Beranda
    </a>
    
    <a href="profil.php" class="btn-nav <?php echo ($halaman_sekarang == 'profil.php') ? 'active' : ''; ?>">
        <span class="icon"></span> Profil
    </a>
    
    <a href="lokasi.php" class="btn-nav <?php echo ($halaman_sekarang == 'lokasi.php') ? 'active' : ''; ?>">
        <span class="icon"></span> Lokasi
    </a>
        </div>
    </header>

    <section class="hero">
        <div class="overlay"></div>
        <div class="hero-content container">
            <p class="hero-label">Lokasi & Kontak</p>
            <h2>Selamat Datang di TK Tanwirul Fuad</h2>
        </div>
    </section>
    <main>

        <section id="lokasi" class="section section-map">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Lokasi Sekolah</p>
                    <h2>Temukan TK Tanwirul Fuad di Google Maps</h2>
                    <p>Lihat letak sekolah secara langsung dengan peta interaktif di bawah ini.</p>
                </div>
                <div class="map-wrapper">
                    <iframe class="map-frame" src="https://maps.google.com/maps?q=Jl.%20Pintu%20Ledeng%20No.117,%20Ciomas&t=&z=15&ie=UTF8&iwloc=&output=embed" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>
        </section>

       
        <section id="kontak" class="section section-contact blue-splash-section">
            <div class="container">
                <div class="contact-card">
                    <div class="section-heading">
                        <p class="eyebrow">Hubungi Kami</p>
                        <h2>Siap Menyambut Anak Anda</h2>
                        <p>Hubungi tim kami untuk informasi pendaftaran, jadwal kunjungan, dan konsultasi pengasuhan anak usia dini.</p>
                    </div>
                    <ul class="contact-list">
                        <li style="color: white;"><strong>Alamat:</strong> Jl. Pintu Ledeng No.117, Ciomas, Kec. Ciomas, Kabupaten Bogor, Jawa Barat 16610</li>
                        <li style="color: white;"><strong>WhatsApp:</strong> <a href="https://wa.me/6283873018092?text=Halo%20TK%20Tanwirul%20Fuad" target="_blank" rel="noreferrer" style="color: #fbbf24;">+62 838-7301-8092</a></li>
                        <li style="color: white;"><strong>Email:</strong> <a href="mailto:contoh123@gmail.com" style="color: #fbbf24;">contoh123@gmail.com</a></li>
                    </ul>
                    <div class="contact-actions">
                        <a class="btn btn-primary" href="https://wa.me/6283873018092?text=Halo%20TK%20Tanwirul%20Fuad" target="_blank" rel="noreferrer">Hubungi via WA</a>
                    </div>
                </div>
            </div>
        </section>

    </main>

    <footer class="site-footer">
        <div class="container footer-inner">
            <p>© 2026 TK Tanwirul Fuad. Semua hak cipta dilindungi.</p>
        </div>
    </footer>

    <script>
        const hamburger = document.getElementById('hamburger');
        const navMenu = document.getElementById('navMenu');
        
        // Memastikan kode js hanya berjalan jika kedua element ditemukan di HTML
        if (hamburger && navMenu) {
            hamburger.addEventListener('click', () => {
                navMenu.classList.toggle('active');
                hamburger.classList.toggle('active');
            });

            // Tutup menu saat link diklik
            document.querySelectorAll('.nav-list a').forEach(link => {
                link.addEventListener('click', () => {
                    navMenu.classList.remove('active');
                    hamburger.classList.remove('active');
                });
            });
        }

        // Logika Dropdown Menu Hero (Titik Tiga)
        const heroMenuBtn = document.getElementById('heroMenuBtn');
        const heroDropdown = document.getElementById('heroDropdown');

        if (heroMenuBtn && heroDropdown) {
            heroMenuBtn.addEventListener('click', (e) => {
                // Mencegah klik menyebar agar window.onclick tidak langsung menutupnya
                e.stopPropagation();
                heroDropdown.classList.toggle('show');
            });

            // Tutup dropdown jika pengguna klik di luar menu
            window.addEventListener('click', (e) => {
                if (!heroMenuBtn.contains(e.target)) {
                    heroDropdown.classList.remove('show');
                }
            });
        }
    </script>
</body>
</html>