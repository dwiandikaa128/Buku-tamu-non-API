@extends('dashboard.layout')

@section('content')

{{-- ========================================================= --}}
{{-- START: PENAMBAHAN FITUR BREADCRUMB --}}
@php
    // Definisikan item breadcrumb
    $breadcrumbs = [
        'Home' => url('/'), 
        // Anda harus menggunakan route() jika Anda mendefinisikan nama rute di routes/web.php
        'Dashboard' => route('dashboard'), 
        'Kelola Pengguna' => url()->current(), // Halaman saat ini
    ];
@endphp

{{-- Panggil komponen breadcrumb --}}
{{-- Pastikan Anda sudah memiliki komponen Blade di resources/views/components/breadcrumb.blade.php --}}
<x-breadcrumb :items="$breadcrumbs" />
{{-- END: PENAMBAHAN FITUR BREADCRUMB --}}
{{-- ========================================================= --}}

<h2>Data Pengguna</h2>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $u)
                <tr>
                    <td>{{ $u->name }}</td>
                    <td>{{ $u->email }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>

@endsection