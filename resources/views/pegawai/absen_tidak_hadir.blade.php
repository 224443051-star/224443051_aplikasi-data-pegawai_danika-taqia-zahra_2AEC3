@extends('layouts.app')

@section('title', 'Form Ketidakhadiran')

@section('content')
<div class="container my-4">

  <h2 class="mb-4">Form Ketidakhadiran</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul>
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <div class="card">
    <div class="card-body">
      <form action="{{ route('absen.tidakHadir') }}" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Alasan Ketidakhadiran</label>
          <textarea class="form-control" name="alasan" rows="3" placeholder="Jelaskan alasan ketidakhadiran Anda..." required>{{ old('alasan') }}</textarea>
        </div>
        <a href="{{ route('absen.tidakHadir.success') }}" type="submit" class="btn btn-primary">Kirim Permintaan</a>
        <a href="{{ route('pegawai.absen') }}" class="btn btn-secondary">Kembali</a>
      </form>
    </div>
  </div>

</div>
@endsection
