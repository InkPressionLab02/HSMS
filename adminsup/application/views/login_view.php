<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Area | STORE HSMS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-yellow: #f6a800;
            --light-bg: #fffdf0; 
            --input-bg: #eef4ff; /* Biru muda sesuai gambar */
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- Navbar Area --- */
        .navbar-custom {
            background-color: white;
            padding: 0 0 0 2.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            height: 65px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            width: 100%;
        }
        .navbar-brand-text { font-weight: 800; font-size: 1.4rem; color: #000; }
        .nav-links a { text-decoration: none; color: #000; font-weight: 700; font-size: 0.85rem; margin: 0 1.2rem; text-transform: uppercase; }
        .btn-daftar-nav {
            background-color: var(--primary-yellow);
            color: black !important;
            font-weight: 800;
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 3rem;
            text-decoration: none;
        }

        /* --- Content Layout --- */
        .login-container {
            flex: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem;
        }

        /* Logo Store HSMS Style */
        .logo-top { font-size: 1.8rem; font-weight: 700; color: #ccc; margin-bottom: -10px; letter-spacing: 2px; }
        .logo-main {
            font-size: 3.5rem; font-weight: 900; color: white;
            text-shadow: -2px -2px 0 var(--primary-yellow), 2px -2px 0 var(--primary-yellow), -2px 2px 0 var(--primary-yellow), 2px 2px 0 var(--primary-yellow);
            letter-spacing: 3px; margin-bottom: 1.5rem;
        }

        /* --- Login Card --- */
        .login-card {
            background: white;
            width: 100%;
            max-width: 480px;
            padding: 3.5rem 3rem;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        }

        .login-card h4 { font-weight: 800; text-align: center; margin-bottom: 2rem; letter-spacing: 1.5px; }

        .form-label { font-weight: 600; font-size: 0.95rem; color: #444; }
        
        .form-control {
            background-color: var(--input-bg);
            border: 1px solid #d1d9e6;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
        }
        .form-control:focus { background-color: #e8effa; box-shadow: none; border-color: var(--primary-yellow); }

        .btn-eye {
            background-color: #c4ccd9;
            border: none;
            border-radius: 0 25px 25px 0 !important;
            padding: 0 1.2rem;
        }

        .btn-masuk {
            background-color: var(--primary-yellow);
            border: none;
            border-radius: 25px;
            color: black;
            font-weight: 800;
            padding: 0.9rem;
            width: 100%;
            margin-top: 1.5rem;
            text-transform: uppercase;
        }

        .footer-link { text-align: center; margin-top: 2rem; font-size: 0.9rem; }
        .footer-link a { color: black; font-weight: 700; text-decoration: none; border-bottom: 2px solid var(--primary-yellow); }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <div class="navbar-brand-text">HSMS</div>
        <div class="nav-links d-none d-md-flex">
            <a href="<?= base_url() ?>">BERANDA</a>
            <a href="#">FITUR</a>
            <a href="#">KONTAK</a>
        </div>
        <a href="<?= site_url('registrasi') ?>" class="btn-daftar-nav">DAFTAR</a>
    </nav>

    <div class="login-container">
        <div class="logo-top">STORE</div>
        <div class="logo-main">HSMS</div>

        <div class="login-card">
            <h4>LOGIN AREA</h4>

            <?php if ($this->session->flashdata('error')): ?>
                <div class="alert alert-danger text-center p-2 small border-0"><?= $this->session->flashdata('error') ?></div>
            <?php endif; ?>
            <?php if ($this->session->flashdata('success')): ?>
                <div class="alert alert-success text-center p-2 small border-0"><?= $this->session->flashdata('success') ?></div>
            <?php endif; ?>

            <?= form_open('login') ?>
                
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="arsenal@gmail.com" required>
                </div>

                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <input type="password" name="password" id="password" class="form-control" style="border-radius: 25px 0 0 25px;" placeholder="••••••••••••" required>
                        <button class="btn btn-eye" type="button" id="togglePassword">
                            <i class="bi bi-eye-fill" id="eyeIcon"></i>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn btn-masuk shadow-sm">MASUK SEKARANG</button>

            <?= form_close() ?>

            <div class="footer-link">
                Belum punya akun? <a href="<?= site_url('registrasi') ?>">Daftar Disini</a>
            </div>
            <div class="text-center mt-3">
                <small><a href="<?= base_url() ?>" class="text-secondary text-decoration-none">Kembali ke Beranda</a></small>
            </div>
        </div>
    </div>

    <script>
        const togglePassword = document.querySelector('#togglePassword');
        const passwordInput = document.querySelector('#password');
        const eyeIcon = document.querySelector('#eyeIcon');

        togglePassword.addEventListener('click', function () {
            const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passwordInput.setAttribute('type', type);
            eyeIcon.classList.toggle('bi-eye-fill');
            eyeIcon.classList.toggle('bi-eye-slash-fill');
        });
    </script>

</body>
</html>