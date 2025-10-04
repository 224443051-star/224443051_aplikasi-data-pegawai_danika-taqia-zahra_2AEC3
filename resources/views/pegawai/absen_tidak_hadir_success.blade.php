@extends('layouts.app')

@section('title', 'Absen Tidak Hadir Berhasil')

@section('content')
<div class="container">
    <div class="alert alert-success">
        <h4>Absen Tidak Hadir Berhasil Dikirim</h4>
        <p>Permintaan absen tidak hadir Anda telah dikirim dan menunggu konfirmasi dari admin.</p>
    </div>
    <a href="{{ route('dashboard.pegawai') }}" class="btn btn-primary">Kembali ke Dashboard</a>
</div>
@endsection
