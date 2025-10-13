<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Toko Mahasiswa')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
    <style>
        body {
            background-color: #f8f9fa;
            font-family: Arial, sans-serif;
        }
        header, footer {
            background-color: #b30000; /* warna merah utama */
            color: white;
            padding: 15px;
            text-align: center;
        }
        .content-wrapper {
            min-height: 70vh;
            background: white;
            margin: 30px auto;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            max-width: 800px;
        }
        .btn {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 5px;
            text-decoration: none;
        }
        .btn:hover {
            background-color: #0056b3;
        }
        .btn-danger {
            background-color: #dc3545;
        }
        .btn-danger:hover {
            background-color: #b02a37;
        }
    </style>
</head>
<body>
    {{-- Header --}}
    <header>
        <h2>Sistem Toko Mahasiswa</h2>
    </header>

    {{-- Konten --}}
    <div class="content-wrapper">
        @yield('content')
    </div>

    {{-- Footer --}}
    <footer>
        © {{ date('Y') }} Sistem Toko Mahasiswa
    </footer>
</body>
</html>
