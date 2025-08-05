@extends('layouts.admin.tabler') {{-- Ganti jika kamu pakai layout lain --}}

@section('content')
<div class="page-header d-print-none mb-3">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Daftar Izin / Sakit</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    @if (session('success'))
      <div class="alert alert-success">
        {{ session('success') }}
      </div>
    @endif
    <div class="card">
      <div class="table-responsive">
        <table class="table card-table table-vcenter text-nowrap datatable">
          <thead>
            <tr>
              <th>#</th>
              <th>NIK</th>
              <th>Nama</th>
              <th>Tanggal Izin</th>
              <th>Status</th>
              <th>Keterangan</th>
              <th>Status Approval</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($data_izin as $index => $izin)
              <tr>
                <td>{{ $index + 1 }}</td>
                <td>{{ $izin->nik }}</td>
                <td>{{ $izin->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $izin->tgl_izin }}</td>
                <td>
                  @if ($izin->status == 'i')
                    Izin
                  @elseif ($izin->status == 's')
                    Sakit
                  @else
                    -
                  @endif
                </td>
                <td>{{ $izin->keterangan }}</td>
                <td>
                  @if ($izin->status_approved == 0)
                    <span class="badge bg-warning">Pending</span>
                  @elseif ($izin->status_approved == 1)
                    <span class="badge bg-success">Disetujui</span>
                  @elseif ($izin->status_approved == 2)
                    <span class="badge bg-danger">Ditolak</span>
                  @endif
                </td>
                <td>
                  @if ($izin->status_approved == 0)
                    <form method="POST" action="{{ route('admin.izin.approve', $izin->id) }}" style="display:inline-block;">
                      @csrf
                      <button class="btn btn-sm btn-success">Setujui</button>
                    </form>
                    <form method="POST" action="{{ route('admin.izin.reject', $izin->id) }}" style="display:inline-block;">
                      @csrf
                      <button class="btn btn-sm btn-danger">Tolak</button>
                    </form>
                  @else
                    <em>Tidak ada aksi</em>
                  @endif
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center">Tidak ada data izin</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
