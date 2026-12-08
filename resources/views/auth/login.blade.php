
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - EduLearn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            background: #f1f5ff;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            display: flex;
            width: 900px;
            max-width: 100%;
            min-height: 550px;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.08);
        }

        .left {
            width: 45%;
            background: linear-gradient(145deg, #4338ca, #6366f1);
            color: white;
            padding: 55px 40px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h1 {
            font-size: 35px;
            margin-bottom: 20px;
        }

        .left p {
            line-height: 1.8;
            color: #e0e7ff;
        }

        .illustration {
            font-size: 100px;
            margin-top: 40px;
            text-align: center;
        }

        .right {
            flex: 1;
            padding: 55px 45px;
        }

        .logo {
            font-size: 27px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 35px;
        }

        .right h2 {
            font-size: 28px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 30px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            font-size: 14px;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
        }

        input:focus {
            border-color: #4f46e5;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 20px;
            font-size: 14px;
            color: #64748b;
        }

        .remember input {
            width: auto;
        }

        button {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            font-weight: bold;
            cursor: pointer;
        }

        button:hover {
            background: #3730a3;
        }

        .bottom {
            text-align: center;
            margin-top: 25px;
            font-size: 14px;
            color: #64748b;
        }

        .bottom a {
            color: #4f46e5;
            font-weight: bold;
            text-decoration: none;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 6px;
        }

        @media(max-width: 700px) {
            .left {
                display: none;
            }

            .right {
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <h1>Selamat Datang Kembali!</h1>

        <p>
            Masuk ke akun EduLearn Anda dan lanjutkan
            perjalanan pembelajaran digital bersama
            dosen dan mahasiswa.
        </p>

        <div class="illustration">📚</div>
    </div>

    <div class="right">

        <div class="logo">EduLearn.</div>

        <h2>Login Akun</h2>

        <p class="subtitle">
            Silakan masukkan email dan password Anda.
        </p>

        @if ($errors->any())
            <div class="error" style="margin-bottom:15px">
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email"
                    required
                    autofocus
                >
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Masukkan password"
                    required
                >
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="remember">
                <input type="checkbox" name="remember" value="1">
                <span>Ingat saya</span>
            </div>

            <button type="submit">Login Sekarang</button>

        </form>

        <div class="bottom">
            Belum memiliki akun?
            <a href="{{ route('register') }}">Daftar Sekarang</a>
        </div>

        <div class="bottom">
            <a href="{{ route('home') }}">← Kembali ke Beranda</a>
        </div>

    </div>

</div>

</body>
</html>
