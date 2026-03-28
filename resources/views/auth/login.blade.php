<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Seacrest Indonesia</title>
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
            overflow-x: hidden; /* Mencegah scroll horizontal karena dugong melayang */
        }

        /* Pembungkus agar Card dan Dugong Belakang menempel saat discroll */
        .page-wrapper {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            width: 85%;
            max-width: 1000px;
            padding: 40px 0;
        }

        .main-card {
            display: flex;
            width: 100%; /* Mengikuti container page-wrapper */
            height: 600px;
            /* Glassmorphism Effect */
            background: rgba(111, 196, 245, 0.1); 
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            border-radius: 30px;
            position: relative;
            z-index: 2; /* Di depan dugong belakang */
            overflow: visible; /* Supaya dugong depan bisa keluar kotak */
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        /* --- DUGONG DI BALIK CARD --- */
        .dugong-back {
            position: absolute;
            width: 400px;
            height: auto;
            right: 6%; 
            top: 35%; /* Menurunkan posisi dugong belakang */
            z-index: 1; /* Di belakang main-card */
            opacity: 1.0;
            pointer-events: none;
            filter: blur(1px) brightness(0.8);
            transform: scale(1.3);
        }

        .login-box {
            width: 55%;
            height: 100%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 0 8%;
        }

        h2 { 
            font-size: 80px;
            font-weight: 900;
            color: #fff;
            margin-bottom: 5px;
            letter-spacing: 2px;
        }

        .sub-text { 
            font-size: 15px;
            margin-bottom: 30px;
            color: rgba(255, 255, 255, 0.9);
        }

        .green-link {
            color: #000000;
            text-decoration: none;
            font-weight: 700;
        }

        /* Pesan Error Laravel */
        .error-msg {
            background: #ff4d4d;
            color: #fff;
            padding: 10px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 600;
        }

        .form-group {
            margin-bottom: 25px;
        }

        label { 
            display: block;
            margin-bottom: 5px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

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
            margin-top: 15px;
            background: #000;
            color: #fff;
            border: none;
            padding: 15px;
            width: 100%;
            border-radius: 0px;
            font-size: 18px;
            font-weight: 900;
            cursor: pointer;
            letter-spacing: 4px;
            text-transform: uppercase;
            transition: 0.3s;
        }

        .btn-mulai:hover {
            background: #222;
            transform: translateY(-2px);
        }

        /* --- DUGONG DEPAN (MELAYANG) --- */
        .logo-box {
            width: 45%;
            height: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
        }

        .dugong-floating {
            position: absolute;
            width: 110%; 
            max-width: 500px;
            height: auto;
            right: 5.5%; 
            top: 19.5%; /* Mengatur posisi turun dugong depan */
            z-index: 10; 
            transform: scale(1);
            pointer-events: none; /* Supaya tidak mengganggu klik */
        }

        .inner-hole {
            width: 80%;
            height: 70%;
            border-radius: 30px;
            border: none;
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: visible;
            
            /* Trik Background Fixed agar terlihat tembus ke lamunn.png */
            background: url('/images/lamunbg1.jpeg') no-repeat center center fixed;
            background-size: cover;
            background-position: center;
        }

        @media (max-width: 768px) {
            .main-card { flex-direction: column; height: auto; width: 90%; padding-bottom: 30px;}
            .login-box, .logo-box { width: 100%; }
            .logo-box { order: -1; padding: 40px 0; }
            .inner-hole { height: 200px; width: 70%; }
            .dugong-back { width: 200px; top: 80%; }
        }
    </style>
</head>
<body>

    <div class="page-wrapper">
        <img src="/images/dugong.jpg" class="dugong-back" alt="Dugong Background">

        <div class="main-card">
            <div class="login-box">
                <h2>LOGIN</h2>
                <p class="sub-text">Pengguna baru? <a href="{{ route('register') }}" class="green-link">Sign Up here!</a></p>

                {{-- Logika Error Laravel --}}
                @if($errors->any())
                    <div class="error-msg">
                        Email atau password salah.
                    </div>
                @endif

                <form action="{{ route('login') }}" method="POST">
                    @csrf
                    <div class="form-group">
                        <label>E-mail</label>
                        <input type="email" name="email" value="{{ old('email') }}" required autofocus>
                    </div>
                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" required>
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