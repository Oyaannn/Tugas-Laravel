@extends('layouts.app')

@section('content')
<a href="{{ route('mahasiswa.create') }}" class="btn btn-primary mb-3">
    + Tambah Mahasiswa
</a>

<table class="table table-bordered table-striped">
    <thead>
        <tr>
            <th>Foto</th>
            <th>Nama</th>
            <th>NIM</th>
            <th>Jurusan</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($data as $mhs)
        <tr>
            <td>
                @if($mhs->foto)
                    <img src="{{ asset('storage/'.$mhs->foto) }}" width="60">
                @endif
            </td>
            <td>{{ $mhs->nama }}</td>
            <td>{{ $mhs->nim }}</td>
            <td>{{ $mhs->jurusan }}</td>
            <td>
                <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-success btn-sm">Edit</a>

                <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm"
                        onclick="return confirm('Yakin hapus?')">
                        Hapus
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection