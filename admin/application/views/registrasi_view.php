<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Registrasi Akun | STORE HSMS</title>

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-yellow: #f6a800;
            --light-bg: #fffdf0; 
            --input-bg: #ffffff;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: var(--light-bg);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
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
            position: fixed;
            top: 0;
            width: 100%;
            z-index: 1000;
        }
        .navbar-brand-text { 
            font-weight: 800; 
            font-size: 1.4rem; 
            color: #000; 
            letter-spacing: 1px;
        }
        .nav-links { 
            display: flex; 
            gap: 2.5rem; 
        }
        .nav-links a { 
            text-decoration: none; 
            color: #000; 
            font-weight: 700; 
            font-size: 0.85rem; 
            text-transform: uppercase;
        }
        .btn-login-nav {
            background-color: var(--primary-yellow);
            color: black !important;
            font-weight: 800;
            height: 65px;
            display: flex;
            align-items: center;
            padding: 0 3.5rem;
            text-decoration: none;
            transition: 0.3s;
        }
        .btn-login-nav:hover { background-color: #e09800; }

        /* --- Main Layout --- */
        .wrapper {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 110px 20px 60px 20px;
        }

        .store-logo-container {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .logo-top {
            font-size: 1.8rem;
            font-weight: 700;
            color: #ccc;
            margin-bottom: -10px;
            letter-spacing: 2px;
        }
        .logo-main {
            font-size: 3.5rem;
            font-weight: 900;
            color: white;
            text-shadow: 
                -2px -2px 0 var(--primary-yellow),  
                 2px -2px 0 var(--primary-yellow),
                -2px  2px 0 var(--primary-yellow),
                 2px  2px 0 var(--primary-yellow);
            letter-spacing: 3px;
        }

        .reg-card {
            background: white;
            width: 100%;
            max-width: 550px;
            padding: 3.5rem 3rem;
            border-radius: 15px;
            box-shadow: 0 15px 35px rgba(0,0,0,0.03);
        }

        .reg-card h4 {
            font-weight: 800;
            text-align: center;
            margin-bottom: 2.5rem;
            letter-spacing: 1.5px;
            color: #000;
        }

        .form-label { 
            font-weight: 600; 
            font-size: 0.95rem; 
            color: #444; 
            margin-left: 5px;
        }
        
        .form-control {
            background-color: var(--input-bg);
            border: 1px solid #ced4da;
            border-radius: 25px;
            padding: 0.75rem 1.5rem;
            font-size: 0.9rem;
        }
        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-yellow);
        }

        .btn-eye {
            background-color: #dee2e6;
            border: none;
            border-radius: 0 25px 25px 0 !important;
            padding: 0 1.2rem;
            color: #555;
            transition: 0.2s;
        }
        .btn-eye:hover { background-color: #ced4da; }

        .btn-daftar {
            background-color: var(--primary-yellow);
            border: none;
            border-radius: 25px;
            color: black;
            font-weight: 800;
            padding: 1rem;
            width: 100%;
            margin-top: 1.5rem;
            text-transform: uppercase;
            font-size: 1rem;
            transition: 0.3s;
        }
        .btn-daftar:hover { 
            background-color: black; 
            color: white; 
            transform: translateY(-2px);
        }

        .footer-link {
            text-align: center;
            margin-top: 2rem;
            font-size: 0.9rem;
            font-weight: 500;
            color: #666;
        }
        .footer-link a { 
            color: black; 
            font-weight: 700; 
            text-decoration: none; 
            border-bottom: 2px solid var(--primary-yellow);
        }
    </style>
</head>
<body>

    <nav class="navbar-custom">
        <div class="navbar-brand-text">HSMS</div>
        <div class="nav-links d-none d-md-flex">
            <a href="<?= base_url() ?>">BERANDA</a>
            <a href="#">BLOG</a>
            <a href="#">FITUR</a>
            <a href="#">TENTANG KAMI</a>
        </div>
        <a href="<?= site_url('auth/login') ?>" class="btn-login-nav">LOGIN</a>
    </nav>

    <div class="wrapper">
        <div class="store-logo-container">
            <div class="logo-top">STORE</div>
            <div class="logo-main">HSMS</div>
        </div>

        <div class="reg-card">
            <h4>REGISTRASI</h4>

            <?php if(validation_errors()): ?>
                <div class="alert alert-danger py-2" style="border-radius: 15px; font-size: 0.85rem;">
                    <?= validation_errors(); ?>
                </div>
            <?php endif; ?>

            <?= form_open('auth/registrasi_process') ?>
                
                <div class="mb-3">
                    <label class="form-label">Nama Toko</label>
                    <input type="text" name="nama_toko" class="form-control" placeholder="Contoh: Toko Maju Jaya" value="<?= set_value('nama_toko') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <input type="text" name="username" class="form-control" placeholder="rudytabuti" value="<?= set_value('username') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="nomor_hp" class="form-control" placeholder="081234442121" value="<?= set_value('nomor_hp') ?>" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" placeholder="rudytabuti@gmail.com" value="<?= set_value('email') ?>" required>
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

                <button type="submit" class="btn btn-daftar shadow-sm">DAFTAR SEKARANG</button>

            <?= form_close() ?>

            <div class="footer-link">
                Sudah punya akun? <a href="<?= site_url('auth/login') ?>">Login Disini</a>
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
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>