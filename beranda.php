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
            color: #ffffff;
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
        background-color: #ffffff; /* Warna abu-abu untuk tombol yang tidak aktif */
        color: #282828;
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
        background-color: #0077ff; 
        color: white;
    }

    /* Efek hover: tulisan jadi hitam */
    .btn-nav:hover {
        background-color: #2200ff;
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
            <p class="hero-label">Beranda</p>
            <h2>Selamat Datang di TK Tanwirul Fuad</h2>
            <p>Lingkungan belajar aman, kreatif, dan hangat untuk anak-anak usia dini.</p>

        </div>
    </section>
    <main>
        <section id="about" class="section section-about blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Kenapa Pilih Kami?</p>
                    <h2>Wujudkan Generasi Ceria dan Berkarakter</h2>
                    <p>TK Tanwirul Fuad menggabungkan kreativitas, nilai Islam, dan metode bermain yang mendukung perkembangan sosial, emosional, dan akademik anak.</p>
                </div>
                <div class="grid cards-grid">
                    <article class="feature-card">
                        <h3>Pembimbing Profesional</h3>
                        <p>Guru berpengalaman memberikan perhatian personal agar anak nyaman dan percaya diri.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Metode Belajar</h3>
                        <p>Belajar melalui permainan edukatif, seni, dan eksplorasi untuk menumbuhkan rasa ingin tahu.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Nilai Islami</h3>
                        <p>Akhlak baik, sopan santun, dan kerja sama menjadi bagian dari aktivitas sehari-hari.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="info" class="section section-info blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Informasi Sekolah</p>
                    <h2>Semua yang Perlu Anda Ketahui Tentang TK Tanwirul Fuad</h2>
                    <p>Kami menyajikan lingkungan belajar memadai dengan keseimbangan antara pendidikan, karakter, dan kebahagiaan anak.</p>
                </div>
                <div class="grid info-grid">
                    <article class="feature-card">
                        <h3>Visi Misi</h3>
                        <p>Menciptakan anak " regenerasi yang Qur' ani dan berakhlakul Karimah "</p>
                    </article>
                    <article class="feature-card">
                        <h3>Profil Sekolah</h3>
                        <p>Terletak di pusat kota Bogor, TK Tanwirul Fuad siap menjadi tempat tumbuh kembang anak dengan fasilitas aman dan nyaman.</p>
                    </article>
                     <article class="feature-card">
                        <h3>Pendekatan Kurikulum</h3>
                        <p>Kurikulum kami menggabungkan aktivitas belajar, bermain, seni, bahasa, dan adab sehari-hari.</p>
                    </article>
                </div>
                <div class="grid info-grid">
                    <article class="feature-card">
                        <h3>Pendidik Profesional</h3>
                        <p>Tenaga pengajar kompeten yang penuh kasih, telaten, dan berpengalaman membimbing anak dengan hangat.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Komunikasi Orang Tua</h3>
                        <p>Komunikasi transparan dengan wali murid untuk perkembangan anak yang terpantau dan terkoordinasi.</p>
                    </article>
                    <article class="feature-card">
                        <h3>Aktivitas Rutin</h3>
                        <p>Kegiatan harian mencakup doa bersama, bahasa, seni, olahraga ringan, dan permainan edukatif.</p>
                    </article>
                </div>
            </div>
        </section>

        <section id="program" class="section section-program blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Program Unggulan</p>
                    <h2>Program Belajar Disusun Khusus</h2>
                </div>
                <div class="grid program-grid">
                    <div class="program-card">
                        <h3>Literasi Awal</h3>
                        <p>Penguatan membaca, menulis, dan komunikasi dengan kegiatan menyenangkan.</p>
                    </div>
                    <div class="program-card">
                        <h3>Kreativitas Seni</h3>
                        <p>Seni, musik, dan kerajinan tangan untuk mengembangkan imajinasi dan motorik halus.</p>
                    </div>
                    <div class="program-card">
                        <h3>Penguatan Karakter</h3>
                        <p>Belajar nilai-nilai seperti saling tolong, disiplin, dan tanggung jawab dalam praktik sehari-hari.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="fasilitas" class="section section-fasilitas blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Fasilitas</p>
                    <h2>Ruang Belajar Nyaman dan Aman</h2>
                </div>
                <div class="grid facilities-grid">
                    <div class="facility-card">
                        <h3>Ruang Kelas</h3>
                        <p>Tempat belajar cerah, bersih, dan dirancang ramah anak.</p>
                    </div>
                    <div class="facility-card">
                        <h3>Area Bermain</h3>
                        <p>Tempat bermain aman untuk perkembangan motorik dan interaksi sosial.</p>
                    </div>
                </div>
            </div>
        </section>

        <section id="berita" class="section section-news blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Informasi Terbaru</p>
                    <h2>Berita & Kegiatan</h2>
                    <p>Dapatkan update terbaru tentang kegiatan, program, dan informasi penting lainnya dari TK Tanwirul Fuad.</p>
                </div>
                <div class="grid news-grid">
                    <?php 
                    // Ambil berita terbaru (maksimal 3)
                    
                    $ambil_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal_posting DESC LIMIT 3");
                    
                    if ($ambil_berita && mysqli_num_rows($ambil_berita) > 0) {
                        while ($berita = mysqli_fetch_assoc($ambil_berita)) { 
                            // Format tanggal
                            $tanggal = date('d M Y', strtotime($berita['tanggal_posting'] ?? date('Y-m-d')));
                        ?>
                            <article class="news-card">
                                <div class="news-card-header">
                                    <div class="news-badge"><?php echo $tanggal; ?></div>
                                </div>
                                <div class="news-card-content">
                                    <h3 class="news-card-title"><?php echo htmlspecialchars($berita['judul']); ?></h3>
                                    <p class="news-card-excerpt">
                                        <?php 
                                        // Tampilkan 120 karakter pertama
                                        $isi = strip_tags($berita['isi']);
                                        echo substr($isi, 0, 120) . (strlen($isi) > 120 ? '...' : '');
                                        ?>
                                    </p>
                                </div>
                            </article>
                        <?php 
                        } 
                    } else {
                        echo "<div class='no-news' style='grid-column: 1 / -1; text-align: center; padding: 40px; color: #62758a;'>Belum ada berita saat ini</div>";
                    }
                    ?>
                </div>
            </div>
             <!-- Tombol Login Admin di bawah card pengumuman -->
                <div style="text-align: center; margin-top: 40px;">
                    <a href="admin/admin.php" class="btn-nav" style="background-color: #0523AD; border: 1px solid #cbd5e1;">
                        <span class="icon">🔒</span>Admin
                    </a>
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