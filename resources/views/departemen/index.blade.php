@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none mb-4">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Data Departemen</h2>
      </div>
      <div class="col-auto ms-auto">
        <button id="btnTambahDepartemen" class="btn btn-primary">
          <i class="ti ti-plus"></i> Tambah Departemen
        </button>
      </div>
    </div>
  </div>
</div>

<!-- Form Pencarian -->
<div class="container-xl mb-4">
  <form action="{{ route('admin.departemen.index') }}" method="GET">
    <div class="row g-2">
      <div class="col-md-10">
        <input type="text" name="search" class="form-control" placeholder="Cari Kode/Nama Departemen" value="{{ request('search') }}">
      </div>
      <div class="col-md-2">
        <button type="submit" class="btn btn-secondary w-100">
          <i class="ti ti-search"></i> Cari
        </button>
      </div>
    </div>
  </form>
</div>

<!-- Notifikasi -->
@if(session('success'))
<script>
  Swal.fire({
    icon: 'success',
    title: 'Sukses',
    text: '{{ session("success") }}',
    timer: 2000,
    showConfirmButton: false
  });
</script>
@endif

<!-- Tabel Departemen -->
<div class="page-body">
  <div class="container-xl">
    <div class="card shadow-sm">
      <div class="card-body border-bottom py-3">
        <div class="d-flex justify-content-between">
          <h3 class="card-title">Daftar Departemen</h3>
        </div>
      </div>
      <div class="table-responsive">
        <table class="table table-vcenter table-bordered table-hover text-nowrap">
          <thead class="bg-light text-dark">
            <tr>
              <th style="width: 5%">No</th>
              <th>Kode Departemen</th>
              <th>Nama Departemen</th>
              <th class="text-center" style="width: 20%">Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($departemen as $dept)
              <tr>
                <td>{{ $loop->iteration + $departemen->firstItem() - 1 }}</td>
                <td>{{ $dept->kode_dept }}</td>
                <td>{{ $dept->nama_dept }}</td>
                <td class="text-center">
                  <a href="{{ route('admin.departemen.edit', $dept->kode_dept) }}" class="btn btn-warning btn-sm me-1">
                    <i class="ti ti-edit"></i> Edit
                  </a>
                  <form method="POST" action="{{ route('admin.departemen.destroy', $dept->kode_dept) }}" onsubmit="return confirm('Yakin ingin hapus?')" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm">
                      <i class="ti ti-trash"></i> Hapus
                    </button>
                  </form>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="text-center text-muted py-4">Tidak ada data ditemukan</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
      <div class="card-footer text-center">
        {{ $departemen->links() }}
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah Departemen -->
<div class="modal fade" id="modal-input-departemen" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="{{ route('admin.departemen.store') }}" method="POST" id="frmdepartemen">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Departemen</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Kode Departemen</label>
            <input type="text" id="kode_dept" name="kode_dept" class="form-control" placeholder="Contoh: HRD01">
          </div>
          <div class="mb-3">
            <label class="form-label">Nama Departemen</label>
            <input type="text" id="nama_dept" name="nama_dept" class="form-control" placeholder="Contoh: Human Resource">
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary w-100">
            <i class="ti ti-device-floppy"></i> Simpan
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('myscript')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
  document.getElementById('btnTambahDepartemen').addEventListener('click', function () {
    new bootstrap.Modal(document.getElementById('modal-input-departemen')).show();
  });

  document.getElementById('frmdepartemen').addEventListener('submit', function (e) {
    const kode = document.getElementById('kode_dept').value.trim();
    const nama = document.getElementById('nama_dept').value.trim();

    if (!kode || !nama) {
      e.preventDefault();
      Swal.fire({
        icon: 'warning',
        title: 'Peringatan',
        text: 'Semua field wajib diisi!',
      });
    }
  });
</script>
@endpush
