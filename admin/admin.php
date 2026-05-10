<?php
// Memanggil file koneksi pusat (Otomatis menangani session_start & database lokal)
require_once 'koneksi.php';

// 3. PROTEKSI HALAMAN
if (!isset($_SESSION['login_admin']) || $_SESSION['login_admin'] !== true) {
    header("Location: login.php");
    exit;
}

// 4. LOGIKA DASHBOARD (Sama seperti sebelumnya namun dengan variabel yang sudah diperbaiki)
$menu = isset($_GET['menu']) ? $_GET['menu'] : 'berita';

// Ambil statistik (Gunakan $koneksi yang sudah terhubung ke hosting)
$total_berita = mysqli_num_rows(mysqli_query($koneksi, "SELECT id FROM berita"));

$query_total_galeri = mysqli_query($koneksi, "SELECT id FROM galeri");
$total_galeri = $query_total_galeri ? mysqli_num_rows($query_total_galeri) : 0; 

$query_total_aspirasi = mysqli_query($koneksi, "SELECT id FROM aspirasi");
$total_aspirasi = $query_total_aspirasi ? mysqli_num_rows($query_total_aspirasi) : 0;
$total_pengunjung = 1254; 


// ==========================================
// PROSES 1: KELOLA BERITA (TAMBAH & HAPUS)
// ==========================================
if (isset($_POST['tambah_berita'])) {
    $judul = mysqli_real_escape_string($koneksi, $_POST['judul']);
    $isi = mysqli_real_escape_string($koneksi, $_POST['isi']);

    $query = "INSERT INTO berita (judul, isi) VALUES ('$judul', '$isi')";
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Berita berhasil ditambahkan!'); window.location='admin.php?menu=berita';</script>";
    } else {
        echo "<script>alert('Gagal menambahkan berita!');</script>";
    }
}

if (isset($_GET['hapus_berita'])) {
    $id_hapus = $_GET['hapus_berita'];
    $query_hapus = "DELETE FROM berita WHERE id = '$id_hapus'";
    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Berita berhasil dihapus!'); window.location='admin.php?menu=berita';</script>";
    }
}

// Ambil semua data berita
$ambil_berita = mysqli_query($koneksi, "SELECT * FROM berita ORDER BY tanggal_posting DESC");


// ==========================================
// PROSES 2: EDIT PROFIL SEKOLAH (SUDAH DIPERBAIKI)
// ==========================================
if (isset($_POST['update_profil'])) {
    $nama_sekolah = mysqli_real_escape_string($koneksi, $_POST['nama_sekolah']);
    $slogan = mysqli_real_escape_string($koneksi, $_POST['slogan']);
    $tentang = mysqli_real_escape_string($koneksi, $_POST['tentang']);
    
    // Perbarui data pada tabel 'profil_sekolah' dengan ID 1
    $query_update_profil = "UPDATE profil_sekolah SET 
                            nama_sekolah = '$nama_sekolah', 
                            slogan = '$slogan', 
                            tentang = '$tentang' 
                            WHERE id = 1";
                            
    if (mysqli_query($koneksi, $query_update_profil)) {
        echo "<script>alert('Profil sekolah berhasil diperbarui!'); window.location='admin.php?menu=profil';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui profil: " . mysqli_error($koneksi) . "');</script>";
    }
}

// Ambil data profil terbaru untuk ditampilkan di dalam form input
$ambil_profil = mysqli_query($koneksi, "SELECT * FROM profil_sekolah WHERE id = 1");
$data_profil = mysqli_fetch_assoc($ambil_profil);

// Backup data jika seandainya tabel di database belum terisi record pertama
if (!$data_profil) {
    $data_profil = [
        'nama_sekolah' => 'TK Tanwirul Fuad',
        'slogan' => 'Sentuhan Cinta untuk Tumbuh Kembang Anak',
        'tentang' => 'TK Tanwirul Fuad berdedikasi tinggi memberikan fondasi pendidikan karakter berbasis akhlakul karimah serta menumbuhkan minat belajar anak secara gembira.'
    ];
}


// ==========================================
// PROSES 3: KELOLA GALERI FOTO (DI-UPGRADE DENGAN DEBUG MODE)
// ==========================================
if (isset($_POST['tambah_foto'])) {
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    // Informasi file gambar
    $nama_file = $_FILES['gambar_galeri']['name'];
    $ukuran_file = $_FILES['gambar_galeri']['size'];
    $error = $_FILES['gambar_galeri']['error'];
    $tmp_name = $_FILES['gambar_galeri']['tmp_name'];

    // 1. Cek Error bawaan sistem PHP $_FILES
    if ($error !== 0) {
        if ($error === 4) {
            echo "<script>alert('Pilih gambar terlebih dahulu!'); window.location='admin.php?menu=galeri';</script>";
        } else {
            echo "<script>alert('Terjadi kesalahan sistem upload PHP. Kode Error: " . $error . "'); window.location='admin.php?menu=galeri';</script>";
        }
        exit;
    }

    // 2. Validasi ekstensi gambar
    $ekstensiGambarValid = ['jpg', 'jpeg', 'png'];
    $ekstensiGambar = explode('.', $nama_file);
    $ekstensiGambar = strtolower(end($ekstensiGambar));

    if (!in_array($ekstensiGambar, $ekstensiGambarValid)) {
        echo "<script>alert('Yang anda upload bukan gambar (Gunakan JPG/JPEG/PNG)!'); window.location='admin.php?menu=galeri';</script>";
        exit;
    }

    // 3. Batasi ukuran file (maks: 2MB)
    if ($ukuran_file > 2000000) {
        echo "<script>alert('Ukuran gambar terlalu besar! Maksimal 2MB.'); window.location='admin.php?menu=galeri';</script>";
        exit;
    }

    // 4. Cek ketersediaan folder target secara langsung sebelum pemindahan
    if (!is_dir(__DIR__ . '/uploads')) {
        echo "<script>alert('Gagal: Folder bernama \'uploads\' tidak ditemukan di direktori project kamu! Silakan buat folder baru bernama \'uploads\' terlebih dahulu.'); window.location='admin.php?menu=galeri';</script>";
        exit;
    }

    // Generate nama baru agar tidak ada file yang tabrakan/terganti di folder
    $namaFileBaru = uniqid() . '.' . $ekstensiGambar;

    // Tentukan folder tujuan
    $folder_tujuan = __DIR__ . '/uploads/' . $namaFileBaru;

    if (move_uploaded_file($tmp_name, $folder_tujuan)) {
        // Simpan ke database
        $query_galeri = "INSERT INTO galeri (gambar, keterangan) VALUES ('$namaFileBaru', '$keterangan')";
        if (mysqli_query($koneksi, $query_galeri)) {
            echo "<script>alert('Foto baru berhasil diunggah ke galeri!'); window.location='admin.php?menu=galeri';</script>";
        } else {
            // Jika database gagal menyimpan, hapus file yang telanjur dipindahkan agar folder uploads tetap bersih
            if (file_exists($folder_tujuan)) {
                unlink($folder_tujuan);
            }
            $error_db = mysqli_error($koneksi);
            echo "<script>alert('Gagal menyimpan info gambar ke database. Detail: " . addslashes($error_db) . "'); window.location='admin.php?menu=galeri';</script>";
        }
    } else {
        // Memberikan info penanganan error lebih rinci jika server menolak pemindahan file
        echo "<script>alert('Gagal memindahkan file ke server. Periksa hak izin menulis (write permission) folder \'uploads\' kamu!'); window.location='admin.php?menu=galeri';</script>";
    }
}

// LOGIKA UPDATE FOTO GALERI
if (isset($_POST['update_foto'])) {
    $id_foto = mysqli_real_escape_string($koneksi, $_POST['id_foto']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    
    $query_update = "UPDATE galeri SET keterangan = '$keterangan' WHERE id = '$id_foto'";
    if (mysqli_query($koneksi, $query_update)) {
        echo "<script>alert('Keterangan foto berhasil diperbarui!'); window.location='admin.php?menu=galeri';</script>";
    } else {
        echo "<script>alert('Gagal memperbarui keterangan!');</script>";
    }
}

// LOGIKA HAPUS FOTO GALERI
if (isset($_GET['hapus_foto'])) {
    $id_foto = $_GET['hapus_foto'];
    
    // Cari nama file lama untuk dihapus dari folder biar tidak menumpuk sampah file
    $ambil_foto = mysqli_query($koneksi, "SELECT gambar FROM galeri WHERE id = '$id_foto'");
    if (mysqli_num_rows($ambil_foto) > 0) {
        $data_foto = mysqli_fetch_assoc($ambil_foto);
        $file_lama = __DIR__ . '/uploads/' . $data_foto['gambar'];
        
        // Hapus fisik file di folder uploads jika ada
        if (file_exists($file_lama)) {
            unlink($file_lama);
        }
        
        // Hapus data dari database
        mysqli_query($koneksi, "DELETE FROM galeri WHERE id = '$id_foto'");
        echo "<script>alert('Foto berhasil dihapus!'); window.location='admin.php?menu=galeri';</script>";
    }
}

// ==========================================
// PROSES 4: KELOLA ASPIRASI (HAPUS)
// ==========================================
if (isset($_GET['hapus_aspirasi'])) {
    $id_hapus_aspirasi = $_GET['hapus_aspirasi'];
    $query_hapus_aspirasi = "DELETE FROM aspirasi WHERE id = '$id_hapus_aspirasi'";
    if (mysqli_query($koneksi, $query_hapus_aspirasi)) {
        echo "<script>alert('Aspirasi berhasil dihapus!'); window.location='admin.php?menu=aspirasi';</script>";
    } else {
        echo "<script>alert('Gagal menghapus aspirasi: " . mysqli_error($koneksi) . "');</script>";
    }
}
$ambil_aspirasi_admin = mysqli_query($koneksi, "SELECT * FROM aspirasi ORDER BY tanggal DESC");

// Ambil semua data galeri untuk ditampilkan di preview
$ambil_galeri = mysqli_query($koneksi, "SELECT * FROM galeri ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - TK Tanwirul Fuad</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="admin-body">

    <div class="apex-container">
        
        <aside class="apex-sidebar">
            <div class="sidebar-brand">
                <div class="brand">
                <img src="https://i.ibb.co.com/wZ9Pz7Mq/foto-logo-sekolah.jpg" alt="Logo TK Tanwirul Fuad" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover; margin-right: 15px;">
                <div>
                <h2>TK Tanwirul Fuad</h2>
            </div>
            
            <nav class="sidebar-nav-links">
                <a href="admin.php?menu=berita" class="nav-item <?= $menu == 'berita' ? 'active' : ''; ?>">
                    <span class="icon">📰</span> Dashboard & Berita
                </a>
                <a href="admin.php?menu=profil" class="nav-item <?= $menu == 'profil' ? 'active' : ''; ?>">
                    <span class="icon">🏫</span> Edit Profil Sekolah
                </a>
                <a href="admin.php?menu=galeri" class="nav-item <?= $menu == 'galeri' ? 'active' : ''; ?>">
                    <span class="icon">🖼️</span> Kelola Galeri
                </a>
                <a href="admin.php?menu=aspirasi" class="nav-item <?= $menu == 'aspirasi' ? 'active' : ''; ?>">
                    <span class="icon">💬</span> Kelola Aspirasi
                </a>

                <a href="../beranda.php" class="nav-item" style="margin-top: 2rem; border: 1px dashed rgba(255, 255, 255, 0.3);">
                    <span class="icon">🌐</span> Lihat Website
                </a>

                <div class="sidebar-footer">
                    <a href="logout.php" class="btn-logout-sidebar" onclick="return confirm('Yakin ingin keluar?');">
                        🚪 Keluar (Logout)
                    </a>
                </div>
            </nav>
        </aside>

        <main class="apex-main">
            <header class="apex-topbar">
                <div class="topbar-search">
                    <input type="text" placeholder="Cari data, informasi..." class="search-input">
                </div>
                <div class="topbar-user">
                    <span class="user-status">Online</span>
                    <div class="user-avatar">AD</div>
                </div>
            </header>

            <section class="apex-stats-grid">
                <div class="stat-card blue">
                    <div class="stat-info">
                        <h3><?= $total_berita; ?></h3>
                        <p>Total Berita Aktif</p>
                    </div>
                    <div class="stat-icon">📰</div>
                </div>
                <div class="stat-card orange">
                    <div class="stat-info">
                        <h3><?= $total_galeri; ?></h3>
                        <p>Koleksi Foto Galeri</p>
                    </div>
                    <div class="stat-icon">🖼️</div>
                </div>
                <div class="stat-card green">
                    <div class="stat-info">
                        <h3><?= $total_pengunjung; ?></h3>
                        <p>Estimasi Pengunjung</p>
                    </div>
                    <div class="stat-icon">📈</div>
                </div>
                <div class="stat-card purple">
                    <div class="stat-info">
                        <h3><?= $total_aspirasi; ?></h3>
                        <p>Total Aspirasi Masuk</p>
                    </div>
                    <div class="stat-icon">💬</div>
                </div>
            </section>

            <section class="apex-content-area">

                <?php if ($menu == 'berita') : ?>
                    <div class="content-header-title">
                        <h2>Kelola Berita & Pengumuman</h2>
                        <p>Tulis informasi baru atau hapus berita lama yang tampil di beranda website sekolah.</p>
                    </div>

                    <div class="apex-grid-layout">
                        <div class="apex-card form-card">
                            <h3>Buat Berita Baru</h3>
                            <form action="" method="POST">
                                <div class="form-group-apex">
                                    <label>Judul Berita</label>
                                    <input type="text" name="judul" class="input-flat-dash" required placeholder="Contoh: Pembagian Rapor Semester Ganjil">
                                </div>
                                <div class="form-group-apex" style="margin-top: 1.5rem;">
                                    <label>Isi Pengumuman Lengkap</label>
                                    <textarea name="isi" class="textarea-flat-dash" required placeholder="Tulis rincian pengumuman secara mendetail di sini..."></textarea>
                                </div>
                                <button type="submit" name="tambah_berita" class="btn-primary-apex">Terbitkan Berita</button>
                            </form>
                        </div>

                        <div class="apex-card table-card-full">
                            <h3>Daftar Berita Berjalan</h3>
                            <div class="table-wrapper-apex">
                                <table class="apex-table">
                                    <thead>
                                        <tr>
                                            <th>Tanggal</th>
                                            <th>Judul Pengumuman</th>
                                            <th style="text-align: center;">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php if (mysqli_num_rows($ambil_berita) > 0) : ?>
                                            <?php while ($row = mysqli_fetch_assoc($ambil_berita)) : ?>
                                                <tr>
                                                    <td class="date-col"><?= date('d M Y', strtotime($row['tanggal_posting'])); ?></td>
                                                    <td class="title-col"><?= htmlspecialchars($row['judul']); ?></td>
                                                    <td class="action-col">
                                                        <a href="admin.php?menu=berita&hapus_berita=<?= $row['id']; ?>" class="btn-delete-apex" onclick="return confirm('Hapus berita ini?');">Hapus</a>
                                                    </td>
                                                </tr>
                                            <?php endwhile; ?>
                                        <?php else : ?>
                                            <tr>
                                                <td colspan="3" class="empty-col">Belum ada berita yang diterbitkan.</td>
                                            </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                <?php elseif ($menu == 'profil') : ?>
                    <div class="content-header-title">
                        <h2>Edit Profil Utama Sekolah</h2>
                        <p>Ubah nama lembaga, slogan sambutan, dan deskripsi singkat profil sekolah.</p>
                    </div>

                    <div class="apex-card single-full-card">
                        <h3>Update Profil TK Tanwirul Fuad</h3>
                        <form action="" method="POST" style="margin-top: 1.5rem;">
                            <div class="form-group-apex">
                                <label>Nama Sekolah</label>
                                <input type="text" name="nama_sekolah" class="input-flat-dash" value="<?= htmlspecialchars($data_profil['nama_sekolah']); ?>" required>
                            </div>
                            <div class="form-group-apex" style="margin-top: 1.5rem;">
                                <label>Slogan Sambutan (Hero Title)</label>
                                <input type="text" name="slogan" class="input-flat-dash" value="<?= htmlspecialchars($data_profil['slogan']); ?>" required>
                            </div>
                            <div class="form-group-apex" style="margin-top: 1.5rem;">
                                <label>Tentang Sekolah (Profile Description)</label>
                                <textarea name="tentang" class="textarea-flat-dash" required style="min-height: 150px;"><?= htmlspecialchars($data_profil['tentang']); ?></textarea>
                            </div>
                            <button type="submit" name="update_profil" class="btn-primary-apex" style="width: auto; padding: 0.8rem 2.5rem;">Simpan Perubahan</button>
                        </form>
                    </div>

                <?php elseif ($menu == 'galeri') : ?>
                    <div class="content-header-title">
                        <h2>Kelola Galeri Foto Kegiatan</h2>
                        <p>Tambahkan dokumentasi foto baru atau hapus koleksi dokumentasi lama di website.</p>
                    </div>

                    <div class="apex-grid-layout">
                        <div class="apex-card form-card">
                            <?php
                            $is_edit = false;
                            $edit_data = null;
                            if (isset($_GET['edit_foto'])) {
                                $id_edit = mysqli_real_escape_string($koneksi, $_GET['edit_foto']);
                                $res_edit = mysqli_query($koneksi, "SELECT * FROM galeri WHERE id = '$id_edit'");
                                if ($edit_data = mysqli_fetch_assoc($res_edit)) {
                                    $is_edit = true;
                                }
                            }
                            ?>
                            <h3><?= $is_edit ? 'Edit Keterangan Foto' : 'Unggah Foto Kegiatan'; ?></h3>
                            <form action="" method="POST" enctype="multipart/form-data">
                                <?php if ($is_edit) : ?>
                                    <input type="hidden" name="id_foto" value="<?= $edit_data['id']; ?>">
                                    <div class="form-group-apex">
                                        <label>Pratinjau Gambar</label>
                                        <img src="uploads/<?= $edit_data['gambar']; ?>" style="width: 100%; height: 150px; object-fit: cover; border-radius: 0.5rem; margin-bottom: 1rem;">
                                    </div>
                                    <div class="form-group-apex">
                                        <label>Keterangan Foto</label>
                                        <input type="text" name="keterangan" class="input-flat-dash" value="<?= htmlspecialchars($edit_data['keterangan']); ?>" required>
                                    </div>
                                    <button type="submit" name="update_foto" class="btn-primary-apex">Simpan Perubahan</button>
                                    <a href="admin.php?menu=galeri" style="display: block; text-align: center; margin-top: 1rem; color: #64748b; font-size: 0.85rem; text-decoration: none;">Batal Edit</a>
                                <?php else : ?>
                                    <div class="form-group-apex">
                                        <label>Pilih Gambar (Format JPG/PNG)</label>
                                        <input type="file" name="gambar_galeri" class="input-flat-dash" required style="padding-top: 0.5rem;">
                                    </div>
                                    <div class="form-group-apex" style="margin-top: 1.5rem;">
                                        <label>Keterangan Foto</label>
                                        <input type="text" name="keterangan" class="input-flat-dash" placeholder="Contoh: Belajar menggambar di kelas" required>
                                    </div>
                                    <button type="submit" name="tambah_foto" class="btn-primary-apex">Upload ke Galeri</button>
                                <?php endif; ?>
                            </form>
                        </div>

                        <div class="apex-card table-card-full">
                            <h3>Foto Aktif Saat Ini</h3>
                            <div class="gallery-preview-grid">
                                <?php if ($ambil_galeri && mysqli_num_rows($ambil_galeri) > 0) : ?>
                                    <?php while ($foto = mysqli_fetch_assoc($ambil_galeri)) : ?>
                                        <div class="gallery-item-card">
                                            <img src="uploads/<?= $foto['gambar']; ?>" alt="<?= htmlspecialchars($foto['keterangan']); ?>">
                                            <div class="gallery-item-info">
                                                <span><?= htmlspecialchars($foto['keterangan']); ?></span>
                                                <div style="display: flex; gap: 5px;">
                                                    <a href="admin.php?menu=galeri&edit_foto=<?= $foto['id']; ?>" class="btn-delete-photo" style="text-decoration: none; background: #3b82f6;">Edit</a>
                                                    <a href="admin.php?menu=galeri&hapus_foto=<?= $foto['id']; ?>" class="btn-delete-photo" style="text-decoration: none;" onclick="return confirm('Hapus foto ini dari galeri?');">Hapus</a>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endwhile; ?>
                                <?php else : ?>
                                    <p style="grid-column: span 2; text-align: center; color: #64748b; font-size: 0.85rem;">Belum ada foto galeri.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php elseif ($menu == 'aspirasi') : ?>
                    <div class="content-header-title">
                        <h2>Kelola Aspirasi & Saran Pengguna</h2>
                        <p>Lihat dan kelola semua aspirasi, saran, atau kritik yang dikirimkan oleh pengguna.</p>
                    </div>

                    <div class="apex-card single-full-card">
                        <h3>Daftar Aspirasi Masuk</h3>
                        <div class="table-wrapper-apex">
                            <table class="apex-table">
                                <thead>
                                    <tr>
                                        <th>Tanggal</th>
                                        <th>Nama Pengirim</th>
                                        <th>Kelas/Status</th>
                                        <th>Pesan Aspirasi</th>
                                        <th style="text-align: center;">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if (mysqli_num_rows($ambil_aspirasi_admin) > 0) : ?>
                                        <?php while ($row = mysqli_fetch_assoc($ambil_aspirasi_admin)) : ?>
                                            <tr>
                                                <td class="date-col"><?= date('d M Y H:i', strtotime($row['tanggal'])); ?></td>
                                                <td class="title-col"><?= htmlspecialchars($row['nama']); ?></td>
                                                <td><?= htmlspecialchars($row['kelas']); ?></td>
                                                <td><?= nl2br(htmlspecialchars(substr($row['pesan'], 0, 100))) . (strlen($row['pesan']) > 100 ? '...' : ''); ?></td>
                                                <td class="action-col">
                                                    <a href="admin.php?menu=aspirasi&hapus_aspirasi=<?= $row['id']; ?>" class="btn-delete-apex" onclick="return confirm('Hapus aspirasi ini?');">Hapus</a>
                                                </td>
                                            </tr>
                                        <?php endwhile; ?>
                                    <?php else : ?>
                                        <tr>
                                            <td colspan="5" class="empty-col">Belum ada aspirasi yang masuk.</td>
                                        </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                <?php endif; ?>

            </section>
        </main>
    </div>

<style>
/* ==========================================================================
   11. APEX DASHBOARD STYLE (Gaya Desain Gambar Ke-2)
   ========================================================================== */
.admin-body {
    background: #f1f5f9;
    margin: 0;
    font-family: 'Poppins', sans-serif;
    color: #334155;
    overflow-x: hidden;
}

.apex-container {
    display: flex;
    min-height: 100vh;
}

/* Sidebar Navigasi Kiri (Warna Ungu/Biru Gelap Bergradasi) */
.apex-sidebar {
    width: 260px;
    /* Biru gelap dengan splash kuning menggunakan radial-gradient */
    background: radial-gradient(circle at top right, rgba(255, 215, 0, 0.2) 0%, transparent 60%), 
                linear-gradient(180deg, #1e3a8a 0%, #0f172a 100%); 
    color: rgba(255, 255, 255, 0.85);
    display: flex;
    flex-direction: column;
    padding: 1.5rem;
    position: fixed;
    height: 100vh;
    left: 0;
    top: 0;
    z-index: 99;
}

.sidebar-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    padding-bottom: 2rem;
    border-bottom: 1px solid rgba(255, 255, 255, 0.1);
}

.brand-icon {
    background: linear-gradient(135deg, #fbbf24, #f59e0b); /* Splash kuning pada ikon logo */
    color: white;
    font-weight: 800;
    width: 35px;
    height: 35px;
    display: grid;
    place-items: center;
    border-radius: 0.5rem;
    font-size: 0.85rem;
}

.sidebar-brand h2 {
    font-size: 0.95rem;
    margin: 0;
    font-weight: 700;
    color: white;
    letter-spacing: 0.05em;
}

.sidebar-nav-links {
    margin-top: 2rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    flex-grow: 1;
}

.nav-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    color: rgba(255, 255, 255, 0.7);
    text-decoration: none;
    font-size: 0.85rem;
    font-weight: 500;
    padding: 0.85rem 1rem;
    border-radius: 0.75rem;
    transition: all 0.25s ease;
}

.nav-item:hover, .nav-item.active {
    background: rgba(255, 255, 255, 0.1);
    color: white;
}

.nav-item.active {
    background: rgba(255, 255, 255, 0.1);
    color: #fbbf24; /* Teks menu aktif menjadi kuning */
    border-left: 3px solid #fbbf24; /* Garis samping menjadi kuning */
}

.view-web {
    margin-top: 1rem;
    border: 1px dashed rgba(255, 255, 255, 0.25);
}

.btn-logout-sidebar {
    display: block;
    width: 100%;
    text-align: center;
    background: rgba(239, 68, 68, 0.15);
    color: #f87171;
    text-decoration: none;
    padding: 0.75rem;
    border-radius: 0.75rem;
    font-weight: 600;
    font-size: 0.85rem;
    transition: all 0.2s ease;
}

.btn-logout-sidebar:hover {
    background: #ef4444;
    color: white;
}

/* Sisi Kanan: Konten Utama */
.apex-main {
    margin-left: 300px; /* Jarak untuk sidebar + ruang kosong */
    flex-grow: 1;
    padding: 2rem 2rem 2rem 1.8rem;
    max-width: calc(100% - 340px);
    min-width: 0;
}

/* Bar Atas Dashboard */
.apex-topbar {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
}

.search-input {
    background: white;
    border: 1px solid #e2e8f0;
    padding: 0.6rem 1.2rem;
    border-radius: 999px;
    width: 280px;
    outline: none;
    font-size: 0.85rem;
}

.topbar-user {
    display: flex;
    align-items: center;
    gap: 0.75rem;
}

.user-status {
    background: #dcfce7;
    color: #15803d;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.25rem 0.75rem;
    border-radius: 999px;
}

.user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: #3b82f6;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    display: grid;
    place-items: center;
}

/* Grid Kartu Statistik (Apex Ringkasan) */
.apex-stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2.5rem;
}

.stat-card {
    background: white;
    border-radius: 1rem;
    padding: 1.5rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    border: 1px solid #f1f5f9;
}

.stat-info h3 {
    margin: 0;
    font-size: 1.8rem;
    font-weight: 700;
    color: #1e293b;
}

.stat-info p {
    margin: 0.25rem 0 0;
    font-size: 0.8rem;
    color: #64748b;
    font-weight: 500;
}

.stat-icon {
    font-size: 2rem;
    opacity: 0.85;
}

/* Variasi Warna Aksen Card */
.stat-card.blue { border-left: 4px solid #3b82f6; }
.stat-card.orange { border-left: 4px solid #f97316; }
.stat-card.green { border-left: 4px solid #10b981; }

/* Judul Konten */
.content-header-title {
    margin-bottom: 1.5rem;
}

.content-header-title h2 {
    margin: 0;
    font-size: 1.4rem;
    color: #0f172a;
    font-weight: 700;
}

.content-header-title p {
    margin: 0.25rem 0 0;
    font-size: 0.85rem;
    color: #64748b;
}

/* Layout Grid Konten */
.apex-grid-layout {
    display: grid;
    grid-template-columns: 1fr 1.3fr;
    gap: 1.5rem;
    align-items: start;
}

.apex-card {
    background: white;
    padding: 1.5rem;
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    border: 1px solid #e2e8f0;
}

.single-full-card {
    background: white;
    padding: 2rem;
    border-radius: 1rem;
    box-shadow: 0 4px 12px rgba(15, 23, 42, 0.03);
    border: 1px solid #e2e8f0;
}

.apex-card h3, .single-full-card h3 {
    margin: 0 0 1rem;
    font-size: 1rem;
    font-weight: 600;
    color: #1e293b;
    border-bottom: 1px solid #f1f5f9;
    padding-bottom: 0.75rem;
}

/* Form Input Dashboard */
.form-group-apex {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group-apex label {
    font-size: 0.8rem;
    font-weight: 600;
    color: #475569;
}

.input-flat-dash, .textarea-flat-dash {
    border: 1px solid #cbd5e1;
    border-radius: 0.5rem;
    padding: 0.75rem;
    font-family: inherit;
    font-size: 0.85rem;
    outline: none;
    transition: all 0.2s ease;
    background: #f8fafc;
}

.input-flat-dash:focus, .textarea-flat-dash:focus {
    border-color: #3b82f6;
    background: white;
}

.textarea-flat-dash {
    min-height: 120px;
    resize: vertical;
}

.btn-primary-apex {
    width: 100%;
    margin-top: 1.25rem;
    background: #3b82f6;
    color: white;
    border: none;
    padding: 0.8rem;
    border-radius: 0.5rem;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: background 0.2s ease;
}

.btn-primary-apex:hover {
    background: #2563eb;
}

/* Tabel Panel Admin Apex */
.table-wrapper-apex {
    overflow-x: auto;
}

.apex-table {
    width: 100%;
    border-collapse: collapse;
}

.apex-table th, .apex-table td {
    padding: 0.85rem 1rem;
    text-align: left;
    font-size: 0.8rem;
    border-bottom: 1px solid #f1f5f9;
}

.apex-table th {
    background-color: #f8fafc;
    color: #475569;
    font-weight: 600;
    text-transform: uppercase;
}

.apex-table tr:hover {
    background-color: #f8fafc;
}

.date-col { color: #64748b; font-size: 0.75rem; }
.title-col { font-weight: 500; color: #1e293b; }
.action-col { text-align: center; }

.btn-delete-apex {
    background: #fee2e2;
    color: #ef4444;
    padding: 0.35rem 0.75rem;
    border-radius: 0.35rem;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.75rem;
    transition: all 0.2s ease;
}

.btn-delete-apex:hover {
    background: #ef4444;
    color: white;
}

/* Galeri Preview Grid */
.gallery-preview-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 1rem;
    margin-top: 0.5rem;
}

.gallery-item-card {
    border-radius: 0.75rem;
    overflow: hidden;
    border: 1px solid #e2e8f0;
    background: #f8fafc;
}

.gallery-item-card img {
    width: 100%;
    height: 120px;
    object-fit: cover;
}

.gallery-item-info {
    padding: 0.75rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 0.5rem;
}

.gallery-item-info span {
    font-size: 0.75rem;
    font-weight: 500;
    color: #334155;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.btn-delete-photo {
    background: #ef4444;
    color: white;
    border: none;
    font-size: 0.7rem;
    font-weight: 600;
    padding: 0.25rem 0.5rem;
    border-radius: 0.25rem;
    cursor: pointer;
}

/* RESPONSIVE LAYOUT UNTUK LAYAR TABLET / HP */
@media (max-width: 1024px) {
    .apex-stats-grid {
        grid-template-columns: 1fr;
        gap: 1rem;
    }
    .apex-grid-layout {
        grid-template-columns: 1fr;
    }
}

@media (max-width: 768px) {
    .apex-sidebar {
        width: 70px;
        padding: 1rem 0.5rem;
    }
    .sidebar-brand h2, .sidebar-brand span, .btn-logout-sidebar {
        display: none; /* Sembunyikan text di HP */
    }
    .nav-item {
        justify-content: center;
        padding: 0.75rem;
    }
    .nav-item .icon {
        font-size: 1.2rem;
    }
    .apex-main {
        margin-left: 70px;
        padding: 1rem;
    }
    .search-input {
        width: 180px;
    }
}
</style>
</body>
</html>