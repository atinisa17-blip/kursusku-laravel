<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Peserta - KursusKu</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 30px;
            font-family: Arial, sans-serif;
            background: #fff5f8;
            color: #333;
        }

        .container {
            max-width: 600px;
            margin: auto;
            padding: 30px;
            background: white;
            border-radius: 14px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.06);
        }

        h1 {
            color: #c2185b;
            margin-top: 0;
        }

        label {
            display: block;
            margin-top: 18px;
            margin-bottom: 7px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #e8b8ca;
            border-radius: 7px;
            font-size: 14px;
        }

        .btn {
            display: inline-block;
            margin-top: 22px;
            padding: 11px 18px;
            border: none;
            border-radius: 7px;
            background: #e91e63;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }

        .btn-kembali {
            background: #888;
        }

        .error {
            color: #c2185b;
            font-size: 13px;
            margin-top: 5px;
        }
    </style>
</head>

<body>

<div class="container">

    <h1>Tambah Peserta</h1>
    <p>Masukkan informasi peserta baru.</p>

    <form action="{{ route('participants.store') }}" method="POST">
        @csrf

        <label for="name">Nama Peserta</label>
        <input
            type="text"
            id="name"
            name="name"
            value="{{ old('name') }}"
            placeholder="Masukkan nama peserta"
            required
        >
        @error('name')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="email">Email</label>
        <input
            type="email"
            id="email"
            name="email"
            value="{{ old('email') }}"
            placeholder="Masukkan email peserta"
            required
        >
        @error('email')
            <div class="error">{{ $message }}</div>
        @enderror

        <label for="phone">Nomor HP</label>
        <input
            type="text"
            id="phone"
            name="phone"
            value="{{ old('phone') }}"
            placeholder="Masukkan nomor HP"
        >
        @error('phone')
            <div class="error">{{ $message }}</div>
        @enderror

        <button type="submit" class="btn">
            Simpan Peserta
        </button>

        <a href="{{ route('participants.index') }}" class="btn btn-kembali">
            Kembali
        </a>
    </form>

</div>

</body>
</html>
