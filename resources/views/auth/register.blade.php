<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi - Seacrest Indonesia</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Roboto, sans-serif;
        }

        body, html {
            height: 100%;
            width: 100%;
            display: flex;
            align-items: flex-start;
            justify-content: center;
            /* Latar belakang utama aplikasi */
            background: url('/images/lamunbg1.jpeg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
            overflow-x: hidden;
        }

        /* Container agar Card dan Dugong Belakang menempel saat discroll */
        .page-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 85%;
            max-width: 1000px;
            min-height: 100vh; 
            padding: 40px 0;
            margin-top: 0 20px; 
       }

        /* --- DUGONG DI BALIK CARD --- */
        .dugong-back {
            position: absolute;
            width: 400px;
            height: auto;
            right: 5%; 
            top: 41%; /* Menurunkan posisi dugong belakang */
            z-index: 1; 
            opacity: 1.0;
            pointer-events: none;
            filter: blur(1px) brightness(0.8);
            transform: scale(1.3);
        }

        .main-card {
            display: flex;
            width: 100%;
            height: auto; 
            /* OPSIONAL: Beri batas minimal agar kartu tidak terlalu pendek */
            min-height: 500px; 
            /* TAMBAHKAN INI: Agar ada ruang di atas & bawah saat konten bertambah */
            padding: 20px 0;
            /* Glassmorphism Effect dari kode pertama */
            background: rgba(111, 196, 245, 0.1); 
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-radius: 30px;
            position: relative;
            z-index: 2; 
            overflow: visible; 
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        /* Sisi Kiri: Form Registrasi */
        .login-box {
            width: 55%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 6%;
            z-index: 3;
        }

        h2 { 
            font-size: 60px; /* Ukuran disesuaikan agar tidak terlalu memenuhi layar */
            font-weight: 900;
            color: #fff;
            margin-bottom: 3px;
            letter-spacing: 5px;
            text-transform: uppercase;
        }

        .sub-text { 
            font-size: 15px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
        }

        .form-group {
            margin-bottom: 12px;
        }

        label { 
            display: block;
            margin-bottom: 5px;
            font-size: 14px;
            font-weight: 700;
            color: #fff;
        }

        /* Input gaya kode kedua (Putih Bulat) */
        input {
            width: 100%;
            padding: 10px 0;
            border: 0;
            border-bottom: 1px solid #fff; 
            background: transparent !important; 
            outline: none;
            font-size: 1.1rem;
            color: #fff;
            transition: 0.3s;
        }

        input:-webkit-autofill,
        input:-webkit-autofill:hover, 
        input:-webkit-autofill:focus {
            -webkit-text-fill-color: #fff;
            -webkit-box-shadow: 0 0 0px 1000px transparent inset;
            transition: background-color 5000s ease-in-out 0s;
        }

        input:focus {
            border-bottom: 2px solid #000;
        }

        .btn-mulai {
            margin-top: 20px;
            background: #000000;
            color: #fff;
            border: none;
            padding: 12px;
            width: 100%;
            border-radius: 0px;
            font-size: 16px;
            font-weight: 800;
            cursor: pointer;
            letter-spacing: 2px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-mulai:hover {
            background: #0d4a2d;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
        }

        /* Sisi Kanan: Area Logo & Dugong Depan */
        .logo-box {
            width: 45%;
            display: flex;             /* Mengaktifkan flexbox */
            align-items: center;       /* Mengetengahkan secara vertikal */
            justify-content: center;   /* Mengetengahkan secara horizontal */
            position: relative;
            min-height: 100%;          /* Memastikan dia setinggi form di kiri */
        }

        /* Dugong Depan tetap overlap */
        .dugong-floating {
            position: absolute;
            width: 110%; 
            max-width: 500px;
            height: auto;
            right: 3%; 
            top: 24.25%; /* Mengatur posisi turun dugong depan */
            z-index: 10; 
            transform: scale(1);
            pointer-events: none; 
        }

        .inner-hole {
            width: 85%;
            height: 80%;               /* Mengambil 80% dari tinggi card */
            min-height: 400px;         /* Batas minimal agar tidak terlalu kecil */
            border-radius: 30px;
            position: relative;        /* Penting agar dugong di dalamnya bisa diatur */
            z-index: 1;

            /* Efek Bolong Tetap */
            background: url('/images/lamunbg1.jpeg') no-repeat center center fixed;
            background-size: cover;
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        @media (max-width: 768px) {
            .main-card { flex-direction: column; height: auto; max-height: none; padding-bottom: 30px;}
            .login-box, .logo-box { width: 100%; }
            .logo-box { order: -1; padding: 40px 0; }
            .inner-hole { height: 200px; width: 70%; }
            .dugong-back { width: 200px; top: 85%; }
            h2 { font-size: 30px; text-align: center; }
        }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <img src="/images/dugong.jpg" class="dugong-back" alt="Dugong Background">

        <div class="main-card">
            <div class="login-box">
                <h2 style="text-align: center;">REGISTRASI</h2>
                <p class="sub-text" style="text-align: center;">Please enter your details.</p>
                
                <form action="{{ route('register') }}" method="POST">
                    @csrf
                    
                    <div class="form-group">
                        <label>Nama Lengkap</label>
                        <input type="text" name="name" value="{{ old('name') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" required>
                    </div>

                    <div class="form-group">
                        <label>Nomor WhatsApp</label>
                        <input type="tel" name="whatsapp" value="{{ old('whatsapp') }}" placeholder="08..." required>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" required>
                    </div>

                    <button type="submit" class="btn-mulai">MULAI</button>
                </form>
            </div>

            <div class="logo-box">
                <div class="inner-hole">
                    </div>
                <img src="/images/dugongg1.png" class="dugong-floating" alt="Dugong Floating">
            </div>
        </div>
    </div>

</body>
</html>