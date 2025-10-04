@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Daftar Pegawai</h3>

    <a href="{{ route('pegawai.create') }}" class="btn btn-primary mb-3">Tambah Pegawai</a>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>Jabatan</th>
                <th>Gaji</th>
                <th>Alamat</th>
                <th>Tanggal Masuk</th>
                <th>Jobdesk</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($pegawai as $p)
            <tr>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->user ? $p->user->email : 'N/A' }}</td>
                <td>{{ $p->jabatan }}</td>
                <td>{{ $p->gaji }}</td>
                <td>{{ $p->alamat }}</td>
                <td>{{ $p->tanggal_masuk }}</td>
                <td>{{ $p->jobdesk }}</td>
                <td>
                    <a href="{{ route('pegawai.edit', $p->id) }}" class="btn btn-sm btn-warning">Edit</a>
                    <form method="POST" action="{{ route('pegawai.destroy', $p->id) }}" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Apakah Anda yakin?')">Hapus</button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

    {{ $pegawai->links() }}
</div>
@endsection
