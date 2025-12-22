<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Instansi - BDI Denpasar</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        body {
            background-color: white; /* BACKGROUND PUTIH SESUAI PERMINTAAN */
            font-family: 'Inter', sans-serif;
            min-height: 100vh; /* Agar bisa centering vertikal */
            display: flex;
            align-items: center; /* Centering vertikal */
            justify-content: center; /* Centering horizontal */
        }
        /* Mengganti .card-tamu menjadi card-container agar lebih deskriptif */
        .card-container {
            max-width: 950px; /* Lebar lebih besar untuk side-by-side */
            width: 90%;
            margin: 20px auto;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
            border-radius: 1.5rem; /* Sudut lebih membulat */
            overflow: hidden; /* Penting untuk gambar */
            background-color: white;
            padding: 0; /* Hapus padding default card */
        }
        .form-section {
            padding: 3rem 2rem; /* Padding untuk konten form */
        }
        .image-section {
            background-color: #f8f9fa; /* Warna latar belakang untuk gambar (opsional) */
            padding: 2rem;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .guest-image {
            max-width: 100%;
            height: auto;
        }
        .form-control, .form-select {
            border-radius: 0.5rem;
            border-color: #ced4da; /* Border abu-abu */
        }
        /* Style untuk success notification yang lebih mirip gambar */
        .alert-custom-success {
            background-color: #d1e7dd; 
            border-color: #badbcc;
            color: #0f5132;
            border-radius: 0.5rem;
            padding: 0.75rem 1.25rem;
            margin-bottom: 1.5rem;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="card-container">
    <div class="row g-0">
        <div class="col-md-5 image-section">
            <img src="https://bdi.gapurahost.net/wp-content/uploads/2021/06/ilustrasi-01-2.png" class="guest-image" alt="Ilustrasi Selamat Datang">
        </div>

        <div class="col-md-7 form-section">
            
            <h2 class="text-center mb-4 fw-bold text-dark">SELAMAT DATANG DI BDI DENPASAR</h2>

            @if (session('success'))
                <div class="alert alert-custom-success text-center" role="alert" style="border: 2px solid green;">
                    Pendaftaran tamu berhasil! Notifikasi sudah dikirim.
                </div>
            @endif

            <form method="POST" action="{{ route('bukutamu.store') }}">
                @csrf

                <div class="mb-3">
                    <label for="tanggal" class="form-label mb-0 fw-bold">1. Tanggal Hari Ini</label>
                    <input type="text" class="form-control" value="{{ date('d F Y') }}" readonly>
                    <input type="hidden" name="tanggal" value="{{ date('Y-m-d') }}">
                </div>

                <div class="mb-3">
                    <label for="nama" class="form-label mb-0 fw-bold">2. Nama Lengkap</label>
                    <input type="text" class="form-control" id="nama" name="nama" required placeholder="">
                </div>

                <div class="mb-3">
                    <label for="no_tlp" class="form-label mb-0 fw-bold">3. Nomor HP</label>
                    <input type="tel" class="form-control" id="no_tlp" name="no_tlp" required placeholder="Contoh: 6281234567890">
                </div>

                <div class="mb-3">
                    <label for="asal_instansi" class="form-label mb-0 fw-bold">4. Asal Instansi/Perusahaan</label>
                    <input type="text" class="form-control" id="asal_instansi" name="asal_instansi" required placeholder="">
                </div>
                
                <!-- Perubahan di file view (tamu.blade.php atau sejenisnya) -->
                <div class="mb-3">
                    <label for="tujuan_bertemu" class="form-label mb-0 fw-bold">5. Tujuan Bertemu (Pegawai)</label>
                    <select class="form-select" id="tujuan_bertemu" name="tujuan_bertemu" required>
                        <option value="" disabled selected>-- Pilih Nama --</option>
                        
                        <!-- PENTING: Value di sini harus SAMA PERSIS dengan key di $employeeChats di Controller -->
                        <option value="I Kadek Dwi Andika">I Kadek Dwi Andika - Presiden</option>
                        <!-- Tambahkan pegawai lain di sini -->
                        
                    </select>
                </div>

                <div class="mb-4">
                    <label for="keperluan" class="form-label mb-0 fw-bold">6. Keperluan (Deskripsi)</label>
                    <textarea class="form-control" id="keperluan" name="keperluan" rows="3" required></textarea>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg fw-bold" style="background-color: #007bff; border-color: #007bff;">
                        SUBMIT
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>