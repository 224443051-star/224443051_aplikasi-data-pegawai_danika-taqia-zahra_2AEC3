@extends('layouts.app')

@section('content')
<div class="container">
    <h3>Profil Pegawai</h3>

    <div class="single_advisor_profile">
        <div class="advisor_thumb">
            <img src="https://bootdey.com/img/Content/avatar/avatar1.png" alt="Profile Picture">
        </div>
        <div class="single_advisor_details_info">
            <h6>{{ $pegawai->nama ?? '-' }}</h6>
            <p class="designation">{{ $pegawai->jabatan ?? '-' }}</p>
            <p>Email: {{ $user->email ?? '-' }}</p>
            <p>Gaji: {{ $pegawai->gaji ? 'Rp ' . number_format($pegawai->gaji, 0, ',', '.') : '-' }}</p>
            <p>Alamat: {{ $pegawai->alamat ?? '-' }}</p>
            <p>Tanggal Masuk: {{ $pegawai->tanggal_masuk ? \Carbon\Carbon::parse($pegawai->tanggal_masuk)->format('d-m-Y') : '-' }}</p>
            <p>Jobdesk: {{ $pegawai->jobdesk ?? '-' }}</p>
        </div>
    </div>
</div>
@endsection
