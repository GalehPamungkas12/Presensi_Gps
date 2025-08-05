@extends('layouts.admin.tabler') {{-- Ubah jika kamu pakai layout lain --}}

@section('content')
<div class="page-header d-print-none mb-3">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Data Izin / Sakit</h2>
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
              <th>Status Approve</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @foreach ($data_izin as $i => $izin)
              <tr>
                <td>{{ $i + 1 }}</td>
                <td>{{ $izin->nik }}</td>
                <td>{{ $izin->karyawan->nama_lengkap ?? '-' }}</td>
                <td>{{ $izin->tgl_izin }}</td>
                <td>{{ $izin->status == 'i' ? 'Izin' : 'Sakit' }}</td>
                <td>{{ $izin->keterangan }}</td>
                <td>
                  @if ($izin->status_approved == 0)
                    <span class="badge bg-warning">Pending</span>
                  @elseif ($izin->status_approved == 1)
                    <span class="badge bg-success">Disetujui</span>
                  @else
                    <span class="badge bg-danger">Ditolak</span>
                  @endif
                </td>
                <td>
                  @if ($izin->status_approved == 0)
                    <form action="{{ route('admin.izin.approve', $izin->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-success">Setujui</button>
                    </form>
                    <form action="{{ route('admin.izin.reject', $izin->id) }}" method="POST" style="display:inline-block;">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-danger">Tolak</button>
                    </form>
                  @else
                    <em>-</em>
                  @endif
                </td>
              </tr>
            @endforeach
            @if ($data_izin->isEmpty())
              <tr>
                <td colspan="8" class="text-center">Tidak ada data izin</td>
              </tr>
            @endif
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
