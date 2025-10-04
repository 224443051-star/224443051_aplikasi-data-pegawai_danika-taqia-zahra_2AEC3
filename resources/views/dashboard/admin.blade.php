@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container my-4">

  <!-- Cards -->
  <div class="row mb-4">
    <div class="col-md-3">
      <div class="card text-white bg-primary mb-3">
        <div class="card-body">
          <h5 class="card-title">Jumlah Pegawai</h5>
          <p class="card-text fs-2">{{ $totalPegawai }}</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-success mb-3">
        <div class="card-body">
          <h5 class="card-title">Hadir</h5>
          <p class="card-text fs-2">{{ $pegawaiHadir }}</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-danger mb-3">
        <div class="card-body">
          <h5 class="card-title">Tidak Hadir</h5>
          <p class="card-text fs-2">{{ $pegawaiTidakHadir }}</p>
        </div>
      </div>
    </div>
    <div class="col-md-3">
      <div class="card text-white bg-warning mb-3">
        <div class="card-body">
          <h5 class="card-title">Permintaan Izin</h5>
          <p class="card-text fs-2">{{ $pendingAbsences->count() }}</p>
        </div>
      </div>
    </div>
  </div>

  <!-- Pending Absence Requests -->
  @if($pendingAbsences->count() > 0)
  <div class="card mb-4">
    <div class="card-body">
      <h5 class="card-title">Permintaan Izin Pending</h5>
      <div class="table-responsive">
        <table class="table table-striped">
          <thead>
            <tr>
              <th>Nama Pegawai</th>
              <th>Tanggal</th>
              <th>Alasan</th>
              <th>Dokumen</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pendingAbsences as $absence)
            <tr>
              <td>{{ $absence->user->name ?? 'N/A' }}</td>
              <td>{{ \Carbon\Carbon::parse($absence->tanggal)->format('d-m-Y') }}</td>
              <td>{{ $absence->alasan }}</td>
              <td>
                @if($absence->dokumen)
                  <a href="{{ url('storage/absensi/' . $absence->dokumen) }}" target="_blank" class="btn btn-sm btn-info">Lihat Dokumen</a>
                @else
                  -
                @endif
              </td>
              <td>
                <form action="{{ route('absen.konfirmasi', $absence->id) }}" method="POST" class="d-inline">
                  @csrf
                  @method('PATCH')
                  <button type="submit" class="btn btn-sm btn-success">Konfirmasi</button>
                </form>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>
  @endif

  <!-- Filter Jabatan -->
  <div class="mb-3">
    <label for="filterJabatan" class="form-label">Filter Berdasarkan Jabatan:</label>
    <select id="filterJabatan" class="form-select" onchange="filterJabatan()">
      <option value="">Semua Jabatan</option>
      <option value="Manager">Manager</option>
      <option value="Staff">Staff</option>
      <option value="HR">HR</option>
    </select>
  </div>

  <!-- Tabel Pegawai -->
  <div class="card">
    <div class="card-body">
      <h5 class="card-title">Daftar Pegawai</h5>
      <div class="table-responsive">
        <table class="table table-striped" id="tabelPegawai">
          <thead>
            <tr>
              <th>#</th>
              <th>Nama</th>
              <th>Jabatan</th>
              <th>Status Kehadiran</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pegawai as $index => $p)
            @php
                $absensiHariIni = \App\Models\Absensi::where('user_id', $p->user_id)
                    ->where('tanggal', date('Y-m-d'))
                    ->where('is_confirmed', true)
                    ->first();
                $statusKehadiran = $absensiHariIni ? $absensiHariIni->status : 'Belum Absen';
            @endphp
            <tr data-jabatan="{{ $p->jabatan }}">
                <td>{{ $index + 1 }}</td>
                <td>{{ $p->nama }}</td>
                <td>{{ $p->jabatan }}</td>
                <td>{{ $statusKehadiran }}</td>
            </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </div>
  </div>

</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
  // Grafik Kehadiran
  const ctx = document.getElementById('chartKehadiran').getContext('2d');
  const chart = new Chart(ctx, {
    type: 'pie',
    data: {
      labels: ['Hadir', 'Tidak Hadir'],
      datasets: [{
        data: [{{ $pegawaiHadir }}, {{ $pegawaiTidakHadir }}],
        backgroundColor: ['#28a745', '#dc3545']
      }]
    },
    options: {
      responsive: true,
      plugins: {
        legend: { position: 'top' },
        title: { display: true, text: 'Kehadiran Pegawai' }
      }
    }
  });

  // Filter tabel berdasarkan jabatan
  function filterJabatan() {
    const filter = document.getElementById('filterJabatan').value.toLowerCase();
    const rows = document.querySelectorAll('#tabelPegawai tbody tr');
    rows.forEach(row => {
      const jabatan = row.getAttribute('data-jabatan').toLowerCase();
      row.style.display = filter === "" || jabatan === filter ? "" : "none";
    });
  }
</script>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

@endsection
