@extends('dashboard.layout')

@section('content')
<h2>Data Pengguna</h2>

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

@endsection
