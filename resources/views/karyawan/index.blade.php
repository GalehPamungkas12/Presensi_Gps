@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Data Karyawan</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <div class="card">
      <div class="card-body border-bottom py-3">
        <div class="row mb-2">
          <div class="col-12">
            @if (session('success'))
              <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            @if (session('warning'))
              <div class="alert alert-warning alert-dismissible fade show" role="alert">
                {{ session('warning') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
              </div>
            @endif
            <a href="#" class="btn btn-primary" id="btnTambahkaryawan">
              <i class="fas fa-plus"></i> Tambah Data
            </a>
          </div>
        </div>

        <!-- Form Pencarian -->
        <form action="{{ route('admin.karyawan.index') }}" method="GET">
          <div class="row mb-3">
            <div class="col-md-6">
              <input type="text" name="nama_karyawan" class="form-control" placeholder="Nama Karyawan" value="{{ request('nama_karyawan') }}">
            </div>
            <div class="col-md-4">
              <select name="kode_dept" class="form-select">
                <option value="">-- Pilih Departemen --</option>
                @foreach ($departemen as $d)
                  <option value="{{ $d->kode_dept }}" {{ request('kode_dept') == $d->kode_dept ? 'selected' : '' }}>
                    {{ $d->nama_dept }}
                  </option>
                @endforeach
              </select>
            </div>
            <div class="col-md-2">
              <button type="submit" class="btn btn-primary w-100">
                <i class="fas fa-search"></i> Cari
              </button>
            </div>
          </div>
        </form>

        <!-- Info jumlah -->
        <div class="text-muted">
          Menampilkan {{ $karyawan->firstItem() }} - {{ $karyawan->lastItem() }} dari <strong>{{ $karyawan->total() }}</strong> karyawan
        </div>
      </div>

      <!-- Table -->
      <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover">
          <thead class="bg-primary text-white text-center">
            <tr>
              <th>No</th>
              <th>NIK</th>
              <th>Nama Lengkap</th>
              <th>Departemen</th>
              <th>Jabatan</th>
              <th>No HP</th>
              <th>Foto</th>
              <th>Aksi</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($karyawan as $item)
              @php
                $fotoPath = $item->foto ? Storage::url('uploads/karyawan/' . $item->foto) : null;
                $defaultAvatar = 'https://ui-avatars.com/api/?name=' . urlencode($item->nama_lengkap) . '&background=random&color=fff&rounded=true';
              @endphp
              <tr class="align-middle text-center">
                <td>{{ $loop->iteration + $karyawan->firstItem() - 1 }}</td>
                <td>{{ $item->nik }}</td>
                <td>{{ $item->nama_lengkap }}</td>
                <td>{{ $item->departemen->nama_dept ?? '-' }}</td>
                <td>{{ $item->jabatan }}</td>
                <td>{{ $item->no_hp }}</td>
                <td>
                  <img src="{{ $fotoPath ? asset($fotoPath) : $defaultAvatar }}" width="60" class="img-thumbnail rounded-circle" alt="Foto">
                </td>
              <td class="text-center">
  <div class="btn-list justify-content-center">
    <a href="{{ route('admin.karyawan.edit', $item->nik) }}" class="btn btn-warning btn-icon" title="Edit">
      <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
        stroke-linecap="round" stroke-linejoin="round">
        <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
        <path d="M15 6l3 3l-9 9h-3v-3z" />
        <path d="M18 3l3 3" />
      </svg>
    </a>

    <form action="{{ route('admin.karyawan.destroy', $item->nik) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus data?')">
      @csrf
      @method('DELETE')
      <button class="btn btn-danger btn-icon" title="Hapus">
        <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
          viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
          stroke-linecap="round" stroke-linejoin="round">
          <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
          <line x1="4" y1="7" x2="20" y2="7" />
          <line x1="10" y1="11" x2="10" y2="17" />
          <line x1="14" y1="11" x2="14" y2="17" />
          <path d="M5 7l1 12a2 2 0 0 0 2 2h8a2 2 0 0 0 2 -2l1 -12" />
          <path d="M9 7v-3h6v3" />
        </svg>
      </button>
    </form>
  </div>
</td>

              </tr>
            @empty
              <tr>
                <td colspan="8" class="text-center text-muted">Data karyawan belum tersedia.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>

      <div class="mt-3 px-3">
        {{ $karyawan->withQueryString()->links('pagination::bootstrap-5') }}
      </div>
    </div>
  </div>
</div>
<!-- Modal Tambah -->
<div class="modal fade" id="modal-inputkaryawan" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.karyawan.store') }}" method="POST" id="frmkaryawan" enctype="multipart/form-data">
        @csrf
        <div class="modal-header">
          <h5 class="modal-title">Tambah Data Karyawan</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <input type="text" id="nik" class="form-control" name="nik" placeholder="NIK">
          </div>
          <div class="mb-3">
            <input type="text" id="nama_lengkap" class="form-control" name="nama_lengkap" placeholder="Nama Lengkap">
          </div>
          <div class="mb-3">
            <input type="text" id="jabatan" class="form-control" name="jabatan" placeholder="Jabatan">
          </div>
          <div class="mb-3">
            <input type="text" id="no_hp" class="form-control" name="no_hp" placeholder="NO.HP">
          </div>
          <div class="mb-3">
            <input type="file" class="form-control" name="foto" accept="image/*">
          </div>
          <div class="mb-3">
            <select name="kode_dept" id="kode_dept" class="form-select">
              <option value="">-- Pilih Departemen --</option>
              @foreach ($departemen as $d)
                <option value="{{ $d->kode_dept }}">{{ $d->nama_dept }}</option>
              @endforeach
            </select>
          </div>
          <button type="submit" class="btn btn-primary w-100">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection

@push('myscript')
<script>
  document.getElementById('btnTambahkaryawan').addEventListener('click', function () {
    new bootstrap.Modal(document.getElementById('modal-inputkaryawan')).show();
  });

  document.getElementById('frmkaryawan').addEventListener('submit', function (e) {
    const nik = document.getElementById('nik').value.trim();
    const nama = document.getElementById('nama_lengkap').value.trim();
    const jabatan = document.getElementById('jabatan').value.trim();
    const nohp = document.getElementById('no_hp').value.trim();
    const dept = document.getElementById('kode_dept').value.trim();

    if (!nik || !nama || !jabatan || !nohp || !dept) {
      e.preventDefault(); // Hentikan submit form
      Swal.fire({
        title: 'Peringatan',
        text: 'Semua field wajib diisi (kecuali foto)!',
        icon: 'warning',
        confirmButtonText: 'OK'
      });
    }
  });
</script>
@endpush
