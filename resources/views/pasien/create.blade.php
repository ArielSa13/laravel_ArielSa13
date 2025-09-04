@extends('layouts.app')

@section('content')
<h2>Tambah Pasien</h2>

<form action="{{ route('pasien.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" name="nama_pasien" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>No. Telp</label>
        <input type="text" name="no_telp" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rumah Sakit</label>
        <select name="rumah_sakit_id" class="form-control" required>
            <option value="">-- Pilih Rumah Sakit --</option>
            @foreach($rumahSakits as $rs)
            <option value="{{ $rs->id }}">{{ $rs->nama_rumah_sakit }}</option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Simpan</button>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection