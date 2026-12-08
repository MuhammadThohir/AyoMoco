<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Anggota - Perpustakaan</title>
    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 18px rgba(0,0,0,.08);
        }

        h2 {
            text-align: center;
            margin-bottom: 8px;
            color: #333;
        }

        .subtitle {
            text-align: center;
            color: #777;
            margin-bottom: 25px;
        }

        label {
            display: block;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input, textarea {
            width: 100%;
            padding: 11px;
            margin-bottom: 17px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #4e73df;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background: #375ac2;
        }

        .error {
            color: #dc3545;
            font-size: 13px;
            margin-top: -12px;
            margin-bottom: 12px;
        }

        .login {
            text-align: center;
            margin-top: 20px;
        }

        .login a {
            color: #4e73df;
            text-decoration: none;
        }

        .alert {
            padding: 12px;
            background: #f8d7da;
            color: #842029;
            border-radius: 6px;
            margin-bottom: 15px;
        }
    </style>
</head>
<body>

<div class="container">

    <h2>Registrasi Anggota</h2>
    <p class="subtitle">Sistem Inventory Perpustakaan</p>

    @if ($errors->any())
        <div class="alert">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}">
        @csrf

        <label>Nama Lengkap</label>
        <input type="text" name="name"
               value="{{ old('name') }}"
               placeholder="Masukkan nama lengkap" required>

        <label>Email</label>
        <input type="email" name="email"
               value="{{ old('email') }}"
               placeholder="Masukkan email" required>

        <label>Nomor Telepon</label>
        <input type="text" name="phone"
               value="{{ old('phone') }}"
               placeholder="Masukkan nomor telepon">

        <label>Alamat</label>
        <textarea name="address"
                  placeholder="Masukkan alamat">{{ old('address') }}</textarea>

        <label>Password</label>
        <input type="password" name="password"
               placeholder="Minimal 8 karakter" required>

        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation"
               placeholder="Ulangi password" required>

        <button type="submit">Daftar Sekarang</button>
    </form>

    <div class="login">
        Sudah punya akun?
        <a href="{{ route('login') }}">Login di sini</a>
    </div>

</div>

</body>
</html>
