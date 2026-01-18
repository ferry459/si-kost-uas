<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Sistem - Si-Kost</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* --- SETTING WARNA UTAMA --- */
        :root {
            --primary-color: #6a11cb; /* Ungu Dominan */
            --secondary-color: #2575fc; /* Biru sebagai aksen */
            --gradient-bg: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: var(--gradient-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .login-container {
            display: flex;
            background-color: #ffffff;
            border-radius: 24px;
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.25); /* Shadow lebih kuat biar mantap */
            overflow: hidden;
            width: 100%;
            max-width: 1000px;
            min-height: 600px;
        }

        /* --- BAGIAN KIRI (GAMBAR LORONG UNGU) --- */
        .login-image-side {
            flex: 1;
            position: relative;
            /* GAMBAR BARU: Lorong dengan nuansa ungu/biru yang selaras */
            background-image: url('https://images.unsplash.com/photo-1618221195710-dd6b41faaea6?q=80&w=1470&auto=format&fit=crop');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: flex-end;
            padding: 40px;
            color: white;
        }

        /* Overlay gradasi ungu agar teks terbaca dan makin "jreng" warnanya */
        .login-image-side::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            /* Gradasi overlay diperkuat ungunya */
            background: linear-gradient(to top, rgba(106, 17, 203, 0.9), rgba(37, 117, 252, 0.4));
            z-index: 1;
        }

        .image-text-content {
            position: relative;
            z-index: 2;
        }

        .image-text-content h2 {
            font-weight: 700;
            font-size: 2.5rem;
            line-height: 1.2;
            margin-bottom: 15px;
            text-shadow: 0 2px 4px rgba(0,0,0,0.3);
        }
        
        .image-text-content p {
            font-size: 1.1rem;
            opacity: 0.95;
            text-shadow: 0 1px 2px rgba(0,0,0,0.3);
        }

        /* --- BAGIAN KANAN (FORM) --- */
        .login-form-side {
            flex: 1;
            padding: 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: #fff;
        }

        .brand-wrapper {
            display: flex;
            align-items: center;
            gap: 12px;
            margin-bottom: 40px;
            color: var(--primary-color);
        }

        .brand-wrapper svg {
            width: 40px;
            height: 40px;
        }

        .brand-wrapper span {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.5px;
        }

        .form-title {
            font-weight: 700;
            color: #333;
            margin-bottom: 10px;
        }

        .form-subtitle {
            color: #666;
            margin-bottom: 30px;
        }

        .custom-input-group {
            margin-bottom: 25px;
        }

        .custom-input-group label {
            font-weight: 500;
            font-size: 0.9rem;
            color: #555;
            margin-bottom: 8px;
            display: block;
        }

        .form-control {
            padding: 15px 20px;
            border-radius: 12px;
            border: 2px solid #eee;
            background-color: #f8f9fa;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            box-shadow: none;
            border-color: var(--primary-color); /* Fokus warna ungu */
            background-color: #fff;
        }

        .btn-login {
            padding: 15px;
            border-radius: 12px;
            background: var(--gradient-bg);
            border: none;
            font-weight: 600;
            font-size: 1rem;
            letter-spacing: 0.5px;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px -10px rgba(106, 17, 203, 0.5); /* Shadow ungu saat hover */
        }

        /* Responsif */
        @media (max-width: 992px) {
            .login-container {
                flex-direction: column;
                min-height: auto;
                max-width: 500px;
            }
            .login-image-side {
                padding: 40px 30px;
                min-height: 220px;
            }
            .login-image-side h2 { font-size: 1.8rem; }
            .login-form-side { padding: 40px 30px; }
        }
    </style>
</head>
<body>

    <div class="login-container">
        <div class="login-image-side">
            <div class="image-text-content">
                <h2>Si-Kost</h2>
                <p>Manajemen hunian modern, senyaman warna senja.</p>
            </div>
        </div>

        <div class="login-form-side">
            <div class="brand-wrapper">
                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor">
                  <path d="M19 2H9c-1.103 0-2 .897-2 2v6H5c-1.103 0-2 .897-2 2v9a1 1 0 0 0 1 1h16a1 1 0 0 0 1-1V4c0-1.103-.897-2-2-2zM5 12h6v8H5v-8zm8 8v-8h6v8h-6zm6-10H9V4h10v6z"/>
                  <path d="M11 6h2v2h-2zm4 0h2v2h-2zm0 4.031h2V12h-2zM15 14h2v2h-2zm-8 .001h2v2H7z"/>
                </svg>
                <span>Si-Kost</span>
            </div>

            <h3 class="form-title">Selamat Datang Kembali!</h3>
            <p class="form-subtitle">Silakan login untuk cek kamar dan tagihan.</p>

            @if ($errors->any())
                <div class="alert alert-danger fade show" role="alert" style="border-radius: 12px; font-size: 0.9rem;">
                    Email atau password salah, coba cek lagi.
                </div>
            @endif

            <form action="/login" method="POST">
                @csrf
                <div class="custom-input-group">
                    <label for="email">Email Address</label>
                    <input type="email" id="email" name="email" class="form-control" placeholder="admin@sikost.com" required>
                </div>

                <div class="custom-input-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password" class="form-control" placeholder="••••••••••••" title="password123" required>
                </div>

                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" id="remember">
                        <label class="form-check-label small text-muted" for="remember">Ingat Saya</label>
                    </div>
                    <!-- <a href="#" class="small text-decoration-none text-muted" style="color: var(--primary-color) !important;">Lupa Password?</a> -->
                </div>

                <button type="submit" class="btn btn-primary btn-login w-100">Masuk Sekarang</button>
            </form>
        </div>
    </div>

</body>
</html>