<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>UKS</title>
    <style>
        * { box-sizing: border-box; }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f1f3f6;
            color: #333;
        }

        /* Menu atas */
        .menu {
            background: #b92b27;
            padding: 0 40px;
            display: flex;
            align-items: center;
        }
        .menu .logo {
            color: white;
            font-size: 20px;
            font-weight: bold;
            margin-right: 30px;
        }
        .menu a {
            color: white;
            text-decoration: none;
            padding: 18px 18px;
        }
        .menu a:hover { background: rgba(0,0,0,.15); }

        /* Kotak isi */
        .isi {
            max-width: 900px;
            margin: 30px auto;
            padding: 30px;
            background: white;
            border-radius: 8px;
            box-shadow: 0 2px 6px rgba(0,0,0,.08);
        }

        /* Judul di kiri, tombol tambah di kanan */
        .judul {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .judul h2 { margin: 0; }

        /* Tabel */
        table { width: 100%; border-collapse: collapse; }
        th {
            background: #b92b27;
            color: white;
            text-align: left;
            padding: 10px;
        }
        td {
            padding: 10px;
            border-bottom: 1px solid #ddd;
        }
        tr:hover td { background: #f7f7f7; }

        /* Tombol edit dan hapus berdampingan */
        .aksi { display: flex; gap: 6px; }
        .aksi form { margin: 0; }

        /* Form */
        .form-box { max-width: 500px; }
        h2.form-judul { margin-top: 0; }
        label {
            display: block;
            font-weight: bold;
            margin-bottom: 5px;
        }
        input, select, textarea {
            width: 100%;
            padding: 9px;
            margin-bottom: 16px;
            border: 1px solid #ccc;
            border-radius: 4px;
            font-size: 14px;
            font-family: inherit;
        }
        textarea { min-height: 80px; }
        .tombol { display: flex; gap: 8px; }

        /* Tombol */
        .btn {
            display: inline-block;
            padding: 8px 14px;
            border: none;
            border-radius: 4px;
            color: white;
            font-size: 14px;
            text-decoration: none;
            cursor: pointer;
        }
        .biru   { background: #2c7be5; }
        .kuning { background: #e69a00; }
        .merah  { background: #d9534f; }
        .hijau  { background: #2e9e4f; }

        /* Detail */
        .detail { max-width: 500px; }
        .detail td:first-child { width: 150px; font-weight: bold; }

        /* Pesan */
        .sukses {
            background: #e3f6e8;
            border-left: 4px solid #2e9e4f;
            padding: 10px 14px;
            margin-bottom: 20px;
        }
        .error {
            background: #fdeaea;
            border-left: 4px solid #d9534f;
            padding: 10px 14px;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="menu">
    <span class="logo">UKS</span>
    <a href="/siswa">Siswa</a>
    <a href="/obat">Obat</a>
    <a href="/kunjungan">Kunjungan</a>
</div>

<div class="isi">
    @if(session('success'))
        <div class="sukses">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="error">
            @foreach($errors->all() as $e)
                <div>{{ $e }}</div>
            @endforeach
        </div>
    @endif

    @yield('content')
</div>

</body>
</html>
