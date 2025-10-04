@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Edit Profil</h3>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pegawai.update', $pegawai->id) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label class="form-label">Nama</label>
            <input type="text" class="form-control" name="nama" value="{{ old('nama', $pegawai->nama) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" class="form-control" name="email" value="{{ old('email', $pegawai->user->email) }}" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Password (Kosongkan jika tidak ingin mengubah)</label>
            <input type="password" class="form-control" name="password">
        </div>
        <div class="mb-3">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" class="form-control" name="password_confirmation">
        </div>
        <div class="mb-3">
            <label class="form-label">Jabatan</label>
            <input type="text" class="form-control" name="jabatan" value="{{ old('jabatan', $pegawai->jabatan) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Gaji</label>
            <input type="number" class="form-control" name="gaji" value="{{ old('gaji', $pegawai->gaji) }}" readonly>
        </div>
        <div class="mb-3">
            <label class="form-label">Foto</label><br>
            @if($pegawai->foto)
                <img src="{{ asset($pegawai->foto) }}" alt="Foto Pegawai" width="150" class="mb-2"><br>
            @endif
            <input type="file" class="form-control" name="foto" accept="image/*">
        </div>
        <div class="mb-3">
            <label class="form-label">Alamat</label>
            <textarea class="form-control" name="alamat">{{ old('alamat', $pegawai->alamat) }}</textarea>
        </div>
        <div class="mb-3">
            <label class="form-label">Tanggal Masuk</label>
            <input type="date" class="form-control" name="tanggal_masuk" value="{{ old('tanggal_masuk', $pegawai->tanggal_masuk) }}">
        </div>
        <div class="mb-3">
            <label class="form-label">Jobdesk</label>
            <textarea class="form-control" name="jobdesk">{{ old('jobdesk', $pegawai->jobdesk) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</div>
@endsection
