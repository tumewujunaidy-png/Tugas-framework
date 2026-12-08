
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - EduLearn</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #eef2ff, #f8fafc);
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
        }

        .container {
            display: flex;
            width: 950px;
            max-width: 100%;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 45px rgba(0,0,0,.08);
        }

        .left {
            width: 40%;
            background: linear-gradient(145deg, #312e81, #4f46e5, #6366f1);
            color: white;
            padding: 50px 35px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .left h1 {
            font-size: 32px;
            margin-bottom: 20px;
            line-height: 1.3;
        }

        .left p {
            line-height: 1.8;
            color: #e0e7ff;
            font-size: 14px;
        }

        .illustration {
            font-size: 100px;
            text-align: center;
            margin-top: 35px;
        }

        .right {
            flex: 1;
            padding: 40px 45px;
        }

        .logo {
            font-size: 26px;
            font-weight: bold;
            color: #4f46e5;
            margin-bottom: 20px;
        }

        h2 {
            font-size: 27px;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .subtitle {
            color: #64748b;
            margin-bottom: 22px;
            font-size: 14px;
        }

        .role-info {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 9px;
            padding: 12px 14px;
            margin-bottom: 20px;
            color: #1e40af;
            font-size: 13px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 16px;
        }

        label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 7px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            outline: none;
            font-size: 14px;
            background: white;
            transition: .2s;
        }

        input:focus {
            border-color: #4f46e5;
            box-shadow: 0 0 0 3px rgba(79,70,229,.1);
        }

        button {
            width: 100%;
            padding: 14px;
            background: #4f46e5;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            margin-top: 8px;
            transition: .2s;
        }

        button:hover {
            background: #3730a3;
            transform: translateY(-1px);
        }

        .bottom {
            text-align: center;
            margin-top: 20px;
            color: #64748b;
            font-size: 14px;
        }

        .bottom a {
            color: #4f46e5;
            text-decoration: none;
            font-weight: bold;
        }

        .bottom a:hover {
            text-decoration: underline;
        }

        .error {
            color: #dc2626;
            font-size: 13px;
            margin-top: 5px;
        }

        .error-box {
            background: #fef2f2;
            border: 1px solid #fecaca;
            border-radius: 8px;
            padding: 12px 15px;
            margin-bottom: 18px;
        }

        @media(max-width: 700px) {
            .left {
                display: none;
            }

            .right {
                padding: 35px 25px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    <div class="left">
        <h1>Bergabung Bersama EduLearn!</h1>

        <p>
            Buat akun Mahasiswa dan nikmati pengalaman
            pembelajaran digital yang lebih mudah,
            praktis, dan terorganisasi.
        </p>

        <div class="illustration">🎓</div>
    </div>

    <div class="right">

        <div class="logo">EduLearn.</div>

        <h2>Buat Akun Baru</h2>

        <p class="subtitle">
            Lengkapi informasi berikut untuk mendaftar.
        </p>

        <div class="role-info">
            <strong>Informasi Pendaftaran</strong><br>
            Pendaftaran umum hanya tersedia untuk Mahasiswa.
            Akun Dosen dibuat langsung oleh Admin EduLearn.
        </div>

        @if ($errors->any())
            <div class="error-box">
                <div class="error">
                    <ul style="padding-left:20px;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form method="POST" action="{{ route('register.store') }}">
            @csrf

            <div class="form-group">
                <label>Nama Lengkap</label>
                <input
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    placeholder="Masukkan nama lengkap"
                    required
                >
            </div>

            <div class="form-group">
                <label>Nomor Induk Mahasiswa (NIM)</label>
                <input
                    type="text"
                    name="nomor_induk"
                    value="{{ old('nomor_induk') }}"
                    placeholder="Masukkan NIM"
                    required
                >
            </div>

            <div class="form-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    placeholder="Masukkan email aktif"
                    required
                >
            </div>

            <div class="form-group">
                <label>Password</label>
                <input
                    type="password"
                    name="password"
                    placeholder="Minimal 8 karakter"
                    required
                >
            </div>

            <div class="form-group">
                <label>Konfirmasi Password</label>
                <input
                    type="password"
                    name="password_confirmation"
                    placeholder="Ulangi password"
                    required
                >
            </div>

            <button type="submit">Daftar Sebagai Mahasiswa</button>

        </form>

        <div class="bottom">
            Sudah memiliki akun?
            <a href="{{ route('login') }}">Login</a>
        </div>

        <div class="bottom">
            <a href="{{ route('home') }}">← Kembali ke Beranda</a>
        </div>

    </div>

</div>

</body>
</html>
