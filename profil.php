<!DOCTYPE html>
<html lang="id">
<?php
include 'admin/koneksi.php';

$notif = "";
if (isset($_POST['kirim_aspirasi'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama']);
    $kelas = mysqli_real_escape_string($koneksi, $_POST['kelas']);
    $pesan = mysqli_real_escape_string($koneksi, $_POST['pesan']);

    if (!empty($nama) && !empty($kelas) && !empty($pesan)) {
        $query = "INSERT INTO aspirasi (nama, kelas, pesan) VALUES ('$nama', '$kelas', '$pesan')";
        if (mysqli_query($koneksi, $query)) {
            $notif = "<div style='padding: 15px; background: #dcfce7; color: #15803d; border-radius: 10px; margin-bottom: 20px;'>Aspirasi berhasil dikirim! Admin akan melihatnya di dashboard.</div>";
        } else {
            $notif = "<div style='padding: 15px; background: #fee2e2; color: #ef4444; border-radius: 10px; margin-bottom: 20px;'>Gagal mengirim aspirasi.</div>";
        }
    }
}
?>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Sekolah - TK Tanwirul Fuad</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        .loader-active { opacity: 1 !important; visibility: visible !important; }
        body {
            background: radial-gradient(circle at 10% 20%, rgba(251, 191, 36, 0.12) 0%, transparent 40%),
                        radial-gradient(circle at 90% 80%, rgba(251, 191, 36, 0.08) 0%, transparent 40%),
                        linear-gradient(160deg, #1e3a8a 0%, #111827 100%);
            color: #f1f5f9; /* Warna teks terang untuk kontras dengan background gelap */
            font-family: 'Inter', 'Poppins', sans-serif; /* Memastikan font konsisten */
            min-height: 100vh; /* Memastikan background menutupi seluruh tinggi viewport */
        }
        </style>
</head>
<body>
    <!-- Loading Animation -->
    <div class="loading-overlay" id="pageLoader">
        <div class="loader-spinner"></div>
        <div class="loader-text">MOHON TUNGGU...</div>
    </div>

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
        background-color: #111ce4; 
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
            <p class="hero-label">Profil Sekolah</p>
            <h2>TK Tanwirul Fuad</h2>
            <p>Ruang Belajar Yang Ramah Anak</p>
        </div>
    </section>

    <main>
        <section class="section section-profile blue-splash-section">
            <div class="container profile-grid">
                <div class="profile-image">
                    <img src="https://i.ibb.co.com/cMsQ9mK/foto-sekolah.jpg" alt="Profil TK Tanwirul Fuad">
                </div>
                <div class="profile-content">
                    <p class="eyebrow">Profil Sekolah</p>
                    <h2>TK Tanwirul Fuad — Ruang Belajar Yang Ramah Anak</h2>
                    <p>Didikkan untuk memberikan pendidikan dini yang seimbang antara akademik dan karakter, TK Tanwirul Fuad menghadirkan suasana belajar yang hangat, aman, dan penuh semangat.</p>
                    <ul class="profile-list">
                        <li><strong>Lokasi strategis:</strong> Dekat akses transportasi dan lingkungan keluarga.</li>
                        <li><strong>Fasilitas:</strong> Ruang kelas, area bermain.</li>
                        <li><strong>Kurikulum seimbang:</strong> Edukasi Islami, kreativitas, literasi awal dan karakter.</li>
                        <li><strong>Pengasuhan personal:</strong> Guru mendampingi setiap anak dengan kasih sayang.</li>
                    </ul>
                </div>
            </div>
        </section>



        <section id="galeri" class="section section-gallery blue-splash-section">
            <div class="container">
                <div class="section-heading">
                    <p class="eyebrow">Galeri Sekolah</p>
                    <h2>Suasana Belajar dan Kegiatan Anak</h2>
                    <p>Foto-foto kegiatan (siswa / Guru Dan Kepsek) TK Tanwirul Fuad di dalam kelas dan kegiatan belajar bersama.</p>
                </div>
                <div class="galeri-grid">
                    <?php 
                    // Mengambil data dari database
                    $ambil_galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
                    
                    if ($ambil_galeri && mysqli_num_rows($ambil_galeri) > 0) {
                        while ($foto = mysqli_fetch_assoc($ambil_galeri)) { 
                        ?>
                            <div class="galeri-item">
                                <img src="admin/uploads/<?php echo $foto['gambar']; ?>" alt="<?php echo htmlspecialchars($foto['keterangan']); ?>">
                                <div class="galeri-info">
                                    <p><?php echo htmlspecialchars($foto['keterangan']); ?></p>
                                </div>
                            </div>
                        <?php 
                        } 
                    } else {
                        echo "<p class='empty-gallery'>Belum ada dokumentasi foto saat ini.</p>";
                    }
                    ?>
                </div>
            </div>
        </section>

            <!-- Kodingan CSS -->
<style>
    .section-aspiration {
        padding-top: 0;
    }

    .aspiration-wrapper {
        display: flex;
        /* Mengubah ke flex-start agar ke kiri, tapi tetap dalam container agar ada jarak */
        justify-content: flex-start; 
        padding: 40px 0;
    }

    .aspiration-card {
        background: radial-gradient(circle at top right, rgba(255, 255, 255, 0.2) 0%, transparent 70%), #ffffff;
        border-radius: 1.5rem;
        padding: 2.5rem;
        width: 100%;
        max-width: 600px;
        box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        color: #ffffff;
        /* Menghilangkan margin auto agar tidak ke tengah */
        margin-left: 20px; 
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    .aspiration-header h2 {
        color: #000000 !important;
        margin-bottom: 0.5rem;
        font-size: 1.8rem;
        font-weight: 800;
        margin-top: 0;
    }

    .aspiration-header p {
        color: rgba(255, 255, 255, 0.8) !important;
        margin-bottom: 2rem;
        font-size: 0.95rem;
    }

    .aspiration-form {
        display: flex;
        flex-direction: column;
        gap: 1.5rem;
    }

    .form-group {
        display: flex;
        flex-direction: column;
        gap: 0.5rem;
        text-align: left;
    }

    .form-group label {
        font-weight: 600;
        font-size: 0.9rem;
        color: #fbbf24; /* Menggunakan warna kuning splash agar label terlihat jelas */
    }

    .form-group input, 
    .form-group textarea {
        padding: 0.8rem 1rem;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        font-family: inherit;
        font-size: 0.95rem;
        transition: all 0.3s ease;
        background-color: #f8fafc;
    }

    .form-group input:focus, 
    .form-group textarea:focus {
        outline: none;
        border-color: #2575fc;
        box-shadow: 0 0 0 3px rgba(37, 117, 252, 0.1);
        background-color: #fff;
    }

    .btn-submit {
        background-color: #2575fc;
        color: white;
        padding: 1rem;
        border: none;
        border-radius: 0.75rem;
        font-weight: 700;
        font-size: 1rem;
        cursor: pointer;
        transition: all 0.3s ease;
        margin-top: 0.5rem;
    }

    .btn-submit:hover {
        background-color: #1a5bbd;
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(37, 117, 252, 0.3);
        color: black;
    }

    /* Responsif untuk HP */
    @media (max-width: 640px) {
        .aspiration-wrapper {
            justify-content: center; /* Di HP tetap bagus kalau di tengah */
        }
        .aspiration-card {
            margin-left: 0;
            padding: 1.5rem;
        }
    }
</style>

<!-- Kodingan HTML -->
<section class="section section-aspiration blue-splash-section">
    <div class="container">
        <div class="section-heading">
            <p class="eyebrow">Kirim Aspirasi</p>
            <h2>Suara Siswa & Wali Murid</h2>
            <p>Sampaikan aspirasi, saran, atau kritik Anda demi kemajuan sekolah kita.</p>
        </div>
        <div class="aspiration-wrapper">
            <div class="aspiration-card">
                <div class="aspiration-header">
                    <h2>Suara Siswa & Wali Murid</h2>
                    <p>Sampaikan aspirasi, saran, atau kritik Anda demi kemajuan sekolah kita.</p>
                </div>
                
                <?php echo $notif; ?>

                <form action="" method="POST" class="aspiration-form">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Contoh: Budi Santoso / Wali Murid" required>
                    </div>

                    <div class="form-group">
                        <label for="kelas">Kelas / Status</label>
                        <input type="text" id="kelas" name="kelas" placeholder="Contoh: XII PPLG / Orang Tua Siswa" required>
                    </div>

                    <div class="form-group">
                        <label for="pesan">Aspirasi / Pesan</label>
                        <textarea id="pesan" name="pesan" rows="5" placeholder="Tuliskan aspirasi atau saran Anda di sini..." required></textarea>
                    </div>

                    <button type="submit" name="kirim_aspirasi" class="btn-submit">Kirim Aspirasi</button>
                </form>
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
        
        hamburger.addEventListener('click', () => {
            navMenu.classList.toggle('active');
            hamburger.classList.toggle('active');
        });

        // Close menu when a link is clicked
        document.querySelectorAll('.nav-list a').forEach(link => {
            link.addEventListener('click', () => {
                navMenu.classList.remove('active');
                hamburger.classList.remove('active');
            });
        });
    </script>
</body>
</html>