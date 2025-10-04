@extends('layouts.app')

@section('title', 'Halaman Absen')

@section('content')
<div class="container my-4">

  <h2 class="mb-4">Halo, {{ $pegawai->nama ?? $user->name }}! Silakan absen hari ini</h2>

  <!-- Form Absen -->
  <div class="card mb-4">
    <div class="card-body text-center">
      <div class="row">
        <div class="col-md-6">
          <form id="formAbsen" method="POST" action="{{ route('absen.hadir') }}">
            @csrf
            <button id="btnAbsen" type="submit" class="btn btn-success btn-lg" {{ $absensi->where('tanggal', date('Y-m-d'))->count() ? 'disabled' : '' }}>
              {{ $absensi->where('tanggal', date('Y-m-d'))->count() ? 'Sudah Absen' : 'Absen Hadir' }}
            </button>
          </form>
        </div>
        <div class="col-md-6">
          <a href="{{ route('absen.tidakHadir.form') }}" class="btn btn-warning btn-lg">Absen Tidak Hadir</a>
        </div>
      </div>
      @if(session('message'))
        <div class="alert alert-info mt-3" role="alert">
          {{ session('message') }}
        </div>
      @endif
    </div>
  </div>

  <!-- Riwayat Absen -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Riwayat Absen Anda</h5>
      <div class="table-responsive">
        <table class="table table-striped" id="tabelAbsen">
          <thead>
            <tr>
              <th>#</th>
              <th>Status Kehadiran</th>
              <th>Tanggal</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($absensi as $index => $a)
            <tr>
              <td>{{ $index + 1 }}</td>
              <td>{{ $a->status }}</td>
              <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d-m-Y') }}</td>
            </tr>
            @empty
            <tr>
              <td colspan="3" class="text-center">Belum ada data absen</td>
            </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>
@endsection
