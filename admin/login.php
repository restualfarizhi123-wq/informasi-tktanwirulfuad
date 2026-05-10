<?php
require 'koneksi.php';

// Jika admin sudah login sebelumnya, langsung arahkan ke dashboard admin
if (isset($_SESSION['login_admin']) && $_SESSION['login_admin'] === true) {
    header("Location: admin.php");
    exit;
}

$error = "";

if (isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Username & Password statis
    if ($username === "admin" && $password === "admin123") {
        $_SESSION['login_admin'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - TK Tanwirul Fuad</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700;800&display=swap" rel="stylesheet">
</head>
<body class="login-body">

    <div class="login-wrapper-full">
        <div class="login-split-card">
           
            <div class="login-left">
                <a href="../beranda.php" class="btn-nav" style="margin-bottom: 1.5rem; text-decoration: none; color: #3182ce; font-weight: 600; font-size: 0.85rem; display: inline-block;">
                    <span class="icon"></span> < Kembali
                </a>
                <div class="login-brand">
                    <span class="login-brand-name">TK TANWIRUL FUAD</span>
                </div>
                
                <div class="login-welcome">
                    <h2>Login untuk akunmu</h2>
                    <p>Masukkan akses administrator untuk mengelola sistem informasi sekolah.</p>
                </div>

                <?php if (!empty($error)) : ?>
                    <div class="error-msg"><?= $error; ?></div>
                <?php endif; ?>

                <form action="" method="POST" class="login-form-fields" autocomplete="off">
                    <div class="form-group-login">
                        <input type="text" name="username" class="input-flat" required placeholder="Username" autocomplete="off">
                        <span class="input-line"></span>
                    </div>
                    <div class="form-group-login">
                        <input type="password" name="password" class="input-flat" required placeholder="Password" autocomplete="new-password">
                        <span class="input-line"></span>
                    </div>
                    <button type="submit" name="login" class="btn-gradient-login">LOGIN</button>
                </form>
            </div>

            <div class="login-right">
                <div class="login-right-content">
                    <div class="login-illustration-circle">
                        <svg viewBox="0 0 200 200" xmlns="http://www.w3.org/2000/svg" class="login-svg">
                            <circle cx="100" cy="100" r="80" fill="rgba(255, 255, 255, 0.15)" />
                            <circle cx="140" cy="60" r="25" fill="rgba(255, 255, 255, 0.2)" />
                            <circle cx="60" cy="150" r="15" fill="rgba(255, 255, 255, 0.1)" />
                            <path d="M70,140 Q100,60 130,140" fill="none" stroke="white" stroke-width="8" stroke-linecap="round"/>
                            <circle cx="100" cy="65" r="18" fill="#FFF" />
                            <path d="M85,110 Q100,120 115,110" fill="none" stroke="white" stroke-width="5" stroke-linecap="round"/>
                        </svg>
                    </div>
                    <h3>Login Admin</h3>
                    <p>Kelola data sekolah dengan mudah, cepat, dan aman dalam satu dashboard terintegrasi.</p>
                </div>
            </div>

        </div>
    </div>

    <style>
       /* ==========================================================================
   8. NEW SPLIT LOGIN PAGE (Sesuai Referensi Gambar)
   ========================================================================== */
.login-body {
    background: #eef2f7;
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    font-family: 'Poppins', sans-serif;
}

.login-wrapper-full {
    width: 100%;
    max-width: 960px;
    padding: 1.5rem;
}

.login-split-card {
    background: var(--surface);
    border-radius: 2rem;
    box-shadow: 0 20px 60px rgba(15, 34, 58, 0.08);
    display: grid;
    grid-template-columns: 1.1fr 0.9fr; /* Membagi kolom kiri dan kanan */
    overflow: hidden;
    min-height: 550px;
    border: 1px solid rgba(221, 227, 240, 0.5);
}

/* Bagian Kiri: Form Input */
.login-left {
    padding: 3.5rem;
    display: flex;
    flex-direction: column;
    justify-content: center;
}

.login-brand {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    margin-bottom: 2.5rem;
}

.login-logo-mark {
    background: linear-gradient(135deg, #1e3c72, #2a5298);
    color: white;
    font-weight: 800;
    width: 38px;
    height: 38px;
    display: grid;
    place-items: center;
    border-radius: 0.65rem;
    font-size: 0.9rem;
}

.login-brand-name {
    font-weight: 700;
    font-size: 0.95rem;
    color: #1e3c72;
    letter-spacing: 0.05em;
}

.login-welcome h2 {
    color: #1a202c;
    font-size: 1.6rem;
    font-weight: 700;
    margin: 0 0 0.5rem 0;
}

.login-welcome p {
    color: #718096;
    font-size: 0.85rem;
    line-height: 1.5;
    margin: 0 0 2rem 0;
}

/* Form Input Flat Minimalis (Hanya Garis Bawah seperti Gambar Referensi) */
.login-form-fields {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group-login {
    position: relative;
    width: 100%;
}

.input-flat {
    width: 100%;
    border: none;
    border-bottom: 2px solid #e2e8f0;
    padding: 0.75rem 0;
    font-size: 0.95rem;
    color: #2d3748;
    background: transparent;
    outline: none;
    transition: border-color 0.3s ease;
}

.input-flat::placeholder {
    color: #a0aec0;
}

.input-flat:focus {
    border-bottom-color: #3182ce;
}

/* Tombol Gradient Login */
.btn-gradient-login {
    background: linear-gradient(135deg, #3182ce, #2b6cb0);
    color: white;
    border: none;
    padding: 1rem;
    border-radius: 0.75rem;
    font-weight: 700;
    font-size: 0.95rem;
    cursor: pointer;
    margin-top: 1.5rem;
    transition: all 0.3s ease;
    box-shadow: 0 10px 20px rgba(49, 130, 206, 0.25);
    letter-spacing: 0.05em;
}

.btn-gradient-login:hover {
    background: linear-gradient(135deg, #2b6cb0, #2c5282);
    transform: translateY(-2px);
    box-shadow: 0 12px 24px rgba(49, 130, 206, 0.35);
}

/* Bagian Kanan: Visual Biru Gradasi */
.login-right {
    background: linear-gradient(135deg, #3182ce 0%, #1a365d 100%);
    color: white;
    padding: 3.5rem;
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    position: relative;
}

.login-right-content {
    position: relative;
    z-index: 2;
    max-width: 320px;
}

.login-illustration-circle {
    width: 160px;
    height: 160px;
    margin: 0 auto 2rem;
    background: rgba(255, 255, 255, 0.1);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    backdrop-filter: blur(5px);
    border: 1px solid rgba(255, 255, 255, 0.2);
}

.login-svg {
    width: 120px;
    height: 120px;
}

.login-right h3 {
    font-size: 1.4rem;
    font-weight: 700;
    margin: 0 0 0.75rem 0;
}

.login-right p {
    font-size: 0.85rem;
    line-height: 1.6;
    color: rgba(255, 255, 255, 0.8);
    margin: 0;
}

/* Responsive Layout untuk HP */
@media (max-width: 768px) {
    .login-split-card {
        grid-template-columns: 1fr; /* Sembunyikan panel kanan di layar HP kecil agar form tidak sempit */
    }
    
    .login-right {
        display: none; 
    }
    
    .login-left {
        padding: 2.5rem;
    }
}
</style>
</body>
</html>