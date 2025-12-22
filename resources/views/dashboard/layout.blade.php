<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        /* ================================================= */
        /* BASE LAYOUT STYLES */
        /* ================================================= */
        body { margin: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; background-color: #f0f2f5; }
        .container-fluid { display: flex; min-height: 100vh; padding: 0; }
        
        /* SIDEBAR STYLES */
        .sidebar { 
            width: 300px; /* <=== PERUBAHAN: Dilebarkan menjadi 300px */
            background-color: #343a40; 
            padding: 25px 30px; /* Padding disesuaikan */
            color: white; 
        }

        .sidebar-button {
            width: 100%;
            padding: 12px;
            margin-bottom: 15px;
            border: none;
            background: #495057;
            color: white;
            border-radius: 6px;
            text-align: center; /* Tombol dibuat rata tengah di sidebar yang lebih lebar */
            cursor: pointer;
            font-weight: bold;
            transition: background 0.3s;
        }

        .sidebar-button:hover { 
            background: #6c757d; 
        }
        
        /* Logout dan Export Button Coloring */
        .sidebar-button[style*="background: red"] {
            background: #dc3545 !important;
            box-shadow: 0 2px 5px rgba(220, 53, 69, 0.4);
        }
        .sidebar-button[style*="background:#5cb85c"] {
            background: #28a745 !important;
        }

        /* MAIN CONTENT AREA */
        .content { 
            flex-grow: 1; 
            padding: 30px; 
            background-color: #fff;
        }
        h1 {
            font-size: 2rem;
            font-weight: 600;
            color: #343a40;
            margin-bottom: 1.5rem;
        }

        /* ================================================= */
        /* BREADCRUMB STYLES */
        /* ================================================= */
        .breadcrumb {
            background-color: transparent !important;
            padding: 0;
            margin-bottom: 1.5rem;
            font-size: 0.95rem;
        }
        
        /* ================================================= */
        /* STATISTIC STYLES */
        /* ================================================= */
        .stats-row {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-box {
            flex: 1; 
            height: auto;
            min-height: 150px;
            padding: 30px 20px;
            border-radius: 12px;
            color: white;
            display: flex;
            flex-direction: column;
            justify-content: center;
            text-align: center;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.1);
            transition: transform 0.3s ease;
        }

        .stat-box:hover {
            transform: translateY(-5px); 
        }

        /* WARNA STAT BOX */
        .stats-row > div:nth-child(1) {
            background: linear-gradient(45deg, #20c997, #17a2b8); 
        }
        .stats-row > div:nth-child(2) {
            background: linear-gradient(45deg, #fd7e14, #ffc107);
        }

        .stat-title {
            font-size: 1.1rem;
            font-weight: 500;
            opacity: 0.9;
            margin-bottom: 8px;
        }

        .stat-number {
            font-size: 3.5rem;
            font-weight: 700;
            line-height: 1.2;
        }

        /* ================================================= */
        /* TABLE & ENTRIES CONTROLS (NEW/MODIFIED) */
        /* ================================================= */
        .table-container {
            background: white;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.08);
            margin-top: 20px;
        }
        
        /* Kontrol Entri dibuat rata kanan di view index.blade.php */
        .table-controls {
            display: flex;
            justify-content: flex-end; 
            align-items: center;
            margin-bottom: 15px;
            padding: 0 5px; /* Sedikit padding agar tidak terlalu mepet */
        }
        
        /* Teks "Tampilkan" dan "Entri" dibuat sedikit lebih kecil */
        .table-controls label, .table-controls span {
             font-size: 0.85rem;
        }

        /* Dropdown untuk "Tampilkan" */
        .form-control-sm {
            height: calc(1.5em + 0.5rem + 2px);
            padding: 0.25rem 0.5rem;
            font-size: 0.8rem; /* Membuat dropdown lebih kecil dan rapi */
            width: auto !important;
        }
        

        /* TABLE STYLES */
        table { 
            width: 100%; 
            border-collapse: collapse; 
        }
        
        th, td { 
            border: none;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 15px; /* Padding sedikit lebih besar */
            text-align: left; 
            font-size: 0.9rem;
        }
        
        th { 
            background-color: #f8f9fa; 
            color: #495057; 
            font-weight: 600; 
            border-top: 2px solid #e9ecef; /* Garis tebal di atas header */
        }

        tbody tr:nth-child(even) {
            background-color: #fafafa;
        }
        tbody tr:hover {
            background-color: #e9ecef;
        }

        /* ================================================= */
        /* PAGINATION STYLES (MODIFIED) */
        /* ================================================= */
        .pagination-container {
            display: flex;
            justify-content: center; /* <=== PERUBAHAN: Pindah ke tengah */
            padding-top: 20px;
            margin-top: 10px;
        }
        
        /* Menyesuaikan tampilan tombol pagination agar lebih modern */
        .pagination .page-item .page-link {
            border-radius: 4px;
            margin: 0 3px;
            transition: background-color 0.3s;
            color: #495057;
        }
        .pagination .page-item.active .page-link {
            background-color: #007bff;
            border-color: #007bff;
            color: white;
            box-shadow: 0 2px 5px rgba(0, 123, 255, 0.4);
        }
        .pagination .page-item:hover:not(.active) .page-link {
            background-color: #e9ecef;
        }

    </style>
</head>

<body>

<div class="container-fluid">

    {{-- SIDEBAR --}}
    <div class="sidebar">

        <h3 class="mb-4 text-center" style="color:#ffffff;">MENU</h3>
        
        <a href="{{ route('dashboard') }}" style="text-decoration: none;">
            <button class="sidebar-button">DASHBOARD</button> 
        </a>

        <a href="{{ route('pengguna.index') }}" style="text-decoration: none;">
            <button class="sidebar-button">KELOLA PENGGUNA</button>
        </a>

        <a href="{{ route('guestbooks.export.excel') }}" style="text-decoration: none;">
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>