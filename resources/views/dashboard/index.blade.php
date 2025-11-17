@extends('dashboard.layout')

@section('content')

<h1>Dashboard</h1>

{{-- Statistik --}}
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

    @if (method_exists($guestbooks, 'links'))
       {{ $guestbooks->links('pagination::simple-bootstrap-4') }}
    @endif
</div>
@endsection
