@extends('layouts.app')

@section('content')
<h2>Edit Pasien</h2>

<form action="{{ route('pasien.update', $pasien) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nama Pasien</label>
        <input type="text" name="nama_pasien" value="{{ $pasien->nama_pasien }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Alamat</label>
        <input type="text" name="alamat" value="{{ $pasien->alamat }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>No. Telp</label>
        <input type="text" name="no_telp" value="{{ $pasien->no_telp }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Rumah Sakit</label>
        <select name="rumah_sakit_id" class="form-control" required>
            @foreach($rumahSakits as $rs)
            <option value="{{ $rs->id }}" {{ $pasien->rumah_sakit_id == $rs->id ? 'selected' : '' }}>
                {{ $rs->nama_rumah_sakit }}
            </option>
            @endforeach
        </select>
    </div>
    <button type="submit" class="btn btn-success">Update</button>
    <a href="{{ route('pasien.index') }}" class="btn btn-secondary">Kembali</a>
</form>
@endsection