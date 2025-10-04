@extends('layouts.app')

@section('title', 'Dashboard Pegawai')

@section('content')
<div class="container my-4">

  <!-- Profile Card -->
  <div class="card mb-4">
    <div class="card-body text-center">
      <img src="{{ asset($pegawai->foto) }}" alt="Profile Picture" class="rounded-circle mb-3" width="150" height="150">
      <h4>{{ $pegawai->nama ?? $user->name }}</h4>
      <p class="text-secondary mb-1">{{ $pegawai->jabatan ?? 'Jabatan tidak tersedia' }}</p>
      <p class="text-muted font-size-sm">{{ $pegawai->alamat ?? 'Alamat tidak tersedia' }}</p>
    </div>
  </div>

  <!-- Profile Details -->
  <div class="card mb-4">
    <div class="card-body">
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Nama Lengkap</div>
        <div class="col-sm-8">{{ $pegawai->nama ?? $user->name }}</div>
      </div>
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Email</div>
        <div class="col-sm-8">{{ $user->email }}</div>
      </div>
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Jabatan</div>
        <div class="col-sm-8">{{ $pegawai->jabatan ?? '-' }}</div>
      </div>
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Alamat</div>
        <div class="col-sm-8">{{ $pegawai->alamat ?? '-' }}</div>
      </div>
      <div class="row mb-3">
        <div class="col-sm-4 fw-bold">Tanggal Masuk</div>
        <div class="col-sm-8">{{ $pegawai->tanggal_masuk ?? '-' }}</div>
      </div>
    </div>
@endsection
