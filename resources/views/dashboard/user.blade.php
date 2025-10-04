@extends('layouts.app')
@section('content')
<div class="container">
  <h2>Dashboard Pegawai</h2>
  <p>Halo, {{ $user->name }} — role: {{ $user->role }}</p>
  <form method="POST" action="{{ route('logout') }}" onsubmit="return confirm('Yakin logout?')">
    @csrf
    <button class="btn btn-danger">Logout</button>
  </form>
</div>
@endsection
