<?php
include 'koneksi.php';

// Ambil data berita
$query_berita = "SELECT * FROM berita ORDER BY tanggal_posting DESC";
$ambil_berita = mysqli_query($conn, $query_berita);

// Ambil data aspirasi
$query_aspirasi = "SELECT * FROM aspirasi ORDER BY tanggal DESC";
$result_aspirasi = mysqli_query($conn, $query_aspirasi);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Informasi - TK Tanwirul Fuad</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 font-sans">

    <nav class="bg-blue-600 text-white p-4 shadow-md">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">TK Tanwirul Fuad</h1>
            <div class="space-x-4">
                <a href="beranda.php" class="hover:underline">Beranda Utama</a>
                <a href="profil.php" class="hover:underline">Kirim Aspirasi</a>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-10">
        <div class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white p-8 rounded-2xl shadow-lg mb-10">
            <h2 class="text-3xl font-bold mb-2">Portal Informasi & Aspirasi</h2>
            <p class="text-blue-100 max-w-xl">Update berita terbaru sekolah dan lihat suara warga sekolah di sini.</p>
            <a href="profil.php" class="inline-block mt-4 bg-white text-blue-600 font-semibold px-5 py-2 rounded-lg shadow hover:bg-gray-100 transition">
                Tulis Aspirasi Sekarang &rarr;
            </a>
        </div>

        <div class="grid md:grid-cols-2 gap-10">
            <!-- Kolom Berita -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Berita & Pengumuman</h3>
                <?php if (mysqli_num_rows($ambil_berita) > 0): ?>
                    <div class="space-y-4">
                        <?php while ($row = mysqli_fetch_assoc($ambil_berita)): ?>
                            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                                <h4 class="font-bold text-lg text-blue-700"><?= htmlspecialchars($row['judul']); ?></h4>
                                <p class="text-xs text-gray-400 mb-2"><?= date('d M Y', strtotime($row['tanggal_posting'])); ?></p>
                                <p class="text-gray-600 text-sm"><?= nl2br(htmlspecialchars($row['isi'])); ?></p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500">Belum ada berita terbaru.</p>
                <?php endif; ?>
            </div>

            <!-- Kolom Aspirasi -->
            <div>
                <h3 class="text-2xl font-bold text-gray-800 mb-6">Aspirasi Masuk</h3>
                <?php if (mysqli_num_rows($result_aspirasi) > 0): ?>
                    <div class="space-y-4">
                        <?php while ($row = mysqli_fetch_assoc($result_aspirasi)): ?>
                            <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100 border-l-4 border-l-indigo-500">
                                <div class="flex justify-between items-center mb-2">
                                    <h4 class="font-bold text-gray-800"><?= htmlspecialchars($row['nama']); ?> <span class="text-xs font-normal text-gray-500">(<?= htmlspecialchars($row['kelas']); ?>)</span></h4>
                                    <span class="text-[10px] text-gray-400"><?= date('d/m/Y', strtotime($row['tanggal'])); ?></span>
                                </div>
                                <p class="text-gray-600 text-sm italic">"<?= nl2br(htmlspecialchars($row['pesan'])); ?>"</p>
                            </div>
                        <?php endwhile; ?>
                    </div>
                <?php else: ?>
                    <p class="text-gray-500">Belum ada aspirasi warga.</p>
                <?php endif; ?>
            </div>
        </div>
    </div>
</body>
</html>