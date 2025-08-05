@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none mb-3">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Monitoring Presensi</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <form method="GET" action="{{ route('presensi.monitoring') }}" class="row g-3 mb-4">
      <div class="col-md-4">
        <input type="text" name="tanggal" id="tanggal" class="form-control flatpickr-single"
          placeholder="Pilih tanggal" value="{{ request('tanggal', date('Y-m-d')) }}" autocomplete="off">
      </div>
      <div class="col-md-3">
        <button type="submit" class="btn btn-primary">
          <i class="ti ti-search"></i> Tampilkan
        </button>
      </div>
    </form>

    <div class="card">
      <div class="card-body table-responsive">
        <table class="table table-bordered table-striped">
          <thead class="bg-light text-center align-middle">
            <tr>
              <th>No.</th>
              <th>NIK</th>
              <th>Nama Karyawan</th>
              <th>Departemen</th>
              <th>Jam Masuk</th>
              <th>Foto Masuk</th>
              <th>Jam Pulang</th>
              <th>Foto Pulang</th>
              <th>Keterangan</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($data as $item)
              <tr class="align-middle text-center">
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->nik }}</td>
                <td class="text-start">{{ $item->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $item->karyawan->departemen->nama_dept ?? '-' }}</td>

                {{-- Jam Masuk --}}
                <td>
                  {{ $item->jam_in ?? '-' }}
                </td>

                {{-- Foto Masuk --}}
                <td>
                  @if ($item->foto_in)
                    <img src="{{ asset('storage/uploads/absensi/' . $item->foto_in) }}" width="60" alt="Foto Masuk">
                  @else
                    -
                  @endif
                </td>

                {{-- Jam Pulang --}}
                <td>
                  {{ $item->jam_out ?? '-' }}
                </td>

                {{-- Foto Pulang --}}
                <td>
                  @if ($item->foto_out)
                    <img src="{{ asset('storage/uploads/absensi/' . $item->foto_out) }}" width="60" alt="Foto Pulang">
                  @else
                    -
                  @endif
                </td>

                {{-- Keterangan --}}
                <td>
                  @if (!$item->jam_in)
                    <span class="badge bg-secondary">Belum Absen Masuk</span>
                  @elseif ($item->jam_in > '08:00:00')
                    <span class="badge bg-danger">Terlambat</span>
                  @else
                    <span class="badge bg-success">Tepat Waktu</span>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="9" class="text-center">Tidak ada data presensi</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection

@push('myscript')
<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>
<script>
  flatpickr("#tanggal", {
    dateFormat: "Y-m-d",
    altInput: true,
    altFormat: "l, d F Y",
    locale: "id",
    defaultDate: "{{ request('tanggal', date('Y-m-d')) }}"
  });
</script>
@endpush
