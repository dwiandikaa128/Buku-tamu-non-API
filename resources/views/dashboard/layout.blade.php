<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body { margin: 0; font-family: Arial, sans-serif; background-color: #f4f4f4; }
        .container-fluid { display: flex; min-height: 100vh; }
        .sidebar { width: 250px; background-color: #728f9d; padding: 20px; color: white; }

        /* Semua tombol sidebar jadi bold */
        .sidebar-button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            background: #a8b0b5;
            color: white;
            border-radius: 6px;
            text-align: left;
            cursor: pointer;
            font-weight: bold;   /* FONT BOLD */
        }

        .sidebar-button:hover { background: #8c989f; }

        .content { flex-grow: 1; padding: 30px; }

        .stats-row {
            display: flex;
            gap: 30px;
            margin-bottom: 30px;
        }

        .stat-box {
            width: 248px;
            height: 208px;
            background-color: #728f9d;
            border-radius: 10px;
            padding: 20px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            box-shadow: 0 4px 8px rgba(0,0,0,0.1);
        }

        .stat-title {
            font-size: 20px;
            font-weight: bold;
            margin-bottom: 15px;
        }

        .stat-number {
            font-size: 48px;
            font-weight: bold;
        }

        .table-container {
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0,0,0,0.05);
            margin-top: 20px;
        }

        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: left; }
        th { background-color: #f2f2f2; }

        .pagination {
            margin-top: 20px;
            display: flex;
            justify-content: center;
        }
    </style>
</head>

<body>

<div class="container-fluid">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <a href="{{ route('dashboard') }}" style="text-decoration: none;">
            <button class="sidebar-button">BUKU TAMU</button>
        </a>

        <a href="{{ route('pengguna.index') }}" style="text-decoration: none;">
            <button class="sidebar-button">KELOLA PENGGUNA</button>
        </a>

        <!-- 🔥 Tombol Export Excel ditambahkan di sini -->
        <a href="{{ route('guestbooks.export.excel') }}" class="btn btn-success mb-3">
            <button class="sidebar-button" style="background:#5cb85c;">EXPORT EXCEL</button>
        </a>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 40px;">
            @csrf
            <button class="sidebar-button" style="background: red;">Logout</button>
        </form>

    </div>

    {{-- CONTENT AREA --}}
    <div class="content">
        @yield('content')
    </div>

</div>

</body>
</html>
