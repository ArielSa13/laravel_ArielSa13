@extends('layouts.app')

@section('content')
<h2>Data Pasien</h2>

<a href="{{ route('pasien.create') }}" class="btn btn-primary mb-3">Tambah Pasien</a>

<form method="GET" action="{{ route('pasien.index') }}">
    <select name="rumah_sakit_id" class="form-control w-25 d-inline" onchange="this.form.submit()">
        <option value="">-- Semua Rumah Sakit --</option>
        @foreach($rumahSakits as $rs)
        <option value="{{ $rs->id }}" {{ request('rumah_sakit_id') == $rs->id ? 'selected' : '' }}>
            {{ $rs->nama_rumah_sakit }}
        </option>
        @endforeach
    </select>
</form>

<table class="table mt-3">
    <thead>
        <tr>
            <th>No</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>No. Telp</th>
            <th>Rumah Sakit</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse($pasiens as $pasien)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $pasien->nama_pasien }}</td>
            <td>{{ $pasien->alamat }}</td>
            <td>{{ $pasien->no_telp }}</td>
            <td>{{ $pasien->rumahSakit->nama_rumah_sakit ?? '-' }}</td>
            <td>
                <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('pasien.destroy', $pasien) }}" method="POST" class="d-inline"
                    onsubmit="return confirm('Yakin hapus pasien ini?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6">Tidak ada data pasien</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection