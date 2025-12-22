@extends('dashboard.layout')

@section('content')

{{-- Judul dan Breadcrumb berada di atas Statistik --}}

<h1>Dashboard</h1>

{{-- ========================================================= --}}
{{-- START: PENAMBAHAN FITUR BREADCRUMB --}}
@php
    // Definisikan item breadcrumb
    $breadcrumbs = [
        'Home' => url('/'), // Ganti dengan URL halaman utama Anda
        'Dashboard' => url()->current(), // Halaman saat ini
    ];
@endphp

{{-- Asumsi Anda memiliki komponen Blade bernama 'breadcrumb' --}}
<x-breadcrumb :items="$breadcrumbs" />
{{-- END: PENAMBAHAN FITUR BREADCRUMB --}}
{{-- ========================================================= --}}

<div class="stats-row">

    <div class="stat-box">
        <div class="stat-title">Bulan Ini</div>
        <div class="stat-number">{{ $visitorCountMonth }}</div>
    </div>

    <div class="stat-box">
        <div class="stat-title">Tahun Ini</div>
        <div class="stat-number">{{ $visitorCountYear }}</div>
    </div>

</div>

{{-- Tabel Data Buku Tamu --}}
<div class="table-container">
    
    {{-- KONTROL ENTRI DIBUNGKUS DENGAN KELAS table-controls DAN DIRATAKAN KANAN --}}
    {{-- Ini akan bekerja dengan CSS .table-controls yang ada di layout Anda --}}
    <div class="table-controls"> 
        <form id="pagination-form" method="GET" action="{{ url()->current() }}" class="d-flex align-items-center">
            
            <label for="per_page" class="mr-2 mb-0">Tampilkan:</label>
            <select name="per_page" id="per_page" class="form-control form-control-sm" style="width: auto;" 
                    onchange="document.getElementById('pagination-form').submit();">
                
                {{-- Opsi yang diminta --}}
                <option value="10" {{ request('per_page') == 10 ? 'selected' : '' }}>10</option>
                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                <option value="35" {{ request('per_page') == 35 ? 'selected' : '' }}>35</option>
                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
            </select>
            <span class="ml-2">Entri</span>

            {{-- Penting: Jika ada parameter GET lain (misalnya, pencarian), tambahkan juga --}}
            @foreach(request()->except(['per_page', 'page']) as $key => $value)
                <input type="hidden" name="{{ $key }}" value="{{ $value }}">
            @endforeach
        </form>
    </div>
    
    {{-- TABEL --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>No HP</th>
                <th>Asal Instansi</th>
                <th>Keperluan</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($guestbooks as $guest)
            <tr>
                <td>{{ $guest->tanggal }}</td>
                <td>{{ $guest->nama }}</td>
                <td>{{ $guest->no_tlp }}</td>
                <td>{{ $guest->asal_instansi }}</td>
                <td>{{ $guest->keperluan }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{-- Link Paginasi - DIBUNGKUS DENGAN DIV UNTUK RATA TENGAH --}}
    @if (method_exists($guestbooks, 'links'))
        {{-- Menggunakan kelas .pagination-container untuk menengahkan pagination --}}
        <div class="pagination-container">
            {{-- Menggunakan 'pagination::bootstrap-5' untuk kompatibilitas dengan CDN Anda --}}
            {{ $guestbooks->appends(request()->except('page'))->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection