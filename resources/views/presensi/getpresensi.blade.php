@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none mb-3">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Histori Presensi</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <form method="GET" action="{{ route('presensi.history') }}" class="mb-4">
      <div class="row">
        <div class="col-md-4">
          <label class="form-label">Pilih Bulan</label>
          <input type="month" name="bulan" value="{{ $bulan }}" class="form-control">
        </div>
        <div class="col-md-2 align-self-end">
          <button type="submit" class="btn btn-primary w-100">Filter</button>
        </div>
      </div>
    </form>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Presensi Bulan {{ $nama_bulan }}</h3>
      </div>
      <div class="table-responsive">
        <table class="table table-vcenter table-bordered card-table">
          <thead class="bg-secondary text-white">
            <tr>
              <th>#</th>
              <th>Tanggal</th>
              <th>Jam Masuk</th>
              <th>Jam Pulang</th>
              <th>Status</th>
              <th>Foto Masuk</th>
              <th>Foto Pulang</th>
            </tr>
          </thead>
          <tbody>
            @forelse($presensi as $index => $item)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ \Carbon\Carbon::parse($item->tgl)->format('d-m-Y') }}</td>
                <td>{{ $item->jam_masuk ?? '-' }}</td>
                <td>{{ $item->jam_pulang ?? '-' }}</td>
                <td>
                  @if ($item->status == 'h')
                    Hadir
                  @elseif ($item->status == 'i')
                    Izin
                  @elseif ($item->status == 's')
                    Sakit
                  @else
                    -
                  @endif
                </td>
                <td>
                  @if ($item->foto_masuk)
                    <img src="{{ asset('storage/uploads/absensi/' . $item->foto_masuk) }}" width="80" class="img-thumbnail">
                  @else
                    -
                  @endif
                </td>
                <td>
                  @if ($item->foto_pulang)
                    <img src="{{ asset('storage/uploads/absensi/' . $item->foto_pulang) }}" width="80" class="img-thumbnail">
                  @else
                    -
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="7" class="text-center">Tidak ada data presensi untuk bulan ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
