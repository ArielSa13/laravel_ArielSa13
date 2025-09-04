@extends('layouts.app')

@section('content')
<div class="container">
    <h2>Data Rumah Sakit</h2>
    <a href="{{ route('rumah-sakit.create') }}" class="btn btn-primary mb-3">Tambah Rumah Sakit</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Email</th>
                <th>Telepon</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($rumahSakits as $rs)
            <tr id="row-{{ $rs->id }}">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $rs->nama_rumah_sakit }}</td>
                <td>{{ $rs->alamat }}</td>
                <td>{{ $rs->email }}</td>
                <td>{{ $rs->telepon }}</td>
                <td>
                    <a href="{{ route('rumah-sakit.edit', $rs->id) }}" class="btn btn-warning btn-sm">Edit</a>
                    <button class="btn btn-danger btn-sm btn-delete" data-id="{{ $rs->id }}">Hapus</button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).on('click', '.btn-delete', function() {
    let id = $(this).data('id');

    if (confirm("Yakin hapus data ini?")) {
        $.ajax({
            url: "/rumah-sakit/" + id,
            type: "DELETE",
            data: {
                _token: "{{ csrf_token() }}"
            },
            success: function(res) {
                if (res.success) {
                    $("#row-" + id).fadeOut(500, function() {
                        $(this).remove();
                    });
                }
            }
        });
    }
});
</script>
@endsection