@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none mb-3">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Edit Data Karyawan</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <form action="{{ route('admin.karyawan.update', $karyawan->nik) }}" method="POST" enctype="multipart/form-data" class="card">
      @csrf
      @method('PUT')

      <div class="card-body">
        <div class="row g-3">
          <div class="col-md-6">
            <label for="nik" class="form-label">NIK</label>
            <input type="text" class="form-control" id="nik" name="nik" value="{{ $karyawan->nik }}" readonly>
          </div>

          <div class="col-md-6">
            <label for="nama_lengkap" class="form-label">Nama Lengkap</label>
            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" value="{{ $karyawan->nama_lengkap }}" required>
          </div>

          <div class="col-md-6">
            <label for="jabatan" class="form-label">Jabatan</label>
            <input type="text" class="form-control" id="jabatan" name="jabatan" value="{{ $karyawan->jabatan }}" required>
          </div>

          <div class="col-md-6">
            <label for="no_hp" class="form-label">No HP</label>
            <input type="text" class="form-control" id="no_hp" name="no_hp" value="{{ $karyawan->no_hp }}" required>
          </div>

          <div class="col-md-6">
            <label for="kode_dept" class="form-label">Departemen</label>
            <select name="kode_dept" id="kode_dept" class="form-select" required>
              <option value="">-- Pilih Departemen --</option>
              @foreach ($departemen as $d)
                <option value="{{ $d->kode_dept }}" {{ $d->kode_dept == $karyawan->kode_dept ? 'selected' : '' }}>
                  {{ $d->nama_dept }}
                </option>
              @endforeach
            </select>
          </div>

          <div class="col-md-6">
            <label for="foto" class="form-label">Foto (Opsional)</label><br>
            <img src="{{ $karyawan->foto ? asset('storage/uploads/karyawan/'.$karyawan->foto) : 'https://ui-avatars.com/api/?name='.urlencode($karyawan->nama_lengkap).'&background=random&color=fff&rounded=true' }}"
                 width="100" class="img-thumbnail rounded mb-2">
            <input type="file" class="form-control" name="foto" accept="image/*">
          </div>
        </div>
      </div>

      <div class="card-footer text-end">
        <button type="submit" class="btn btn-primary">
          <i class="fas fa-save"></i> Simpan Perubahan
        </button>
        <a href="{{ route('admin.karyawan.index') }}" class="btn btn-secondary">
          <i class="fas fa-arrow-left"></i> Kembali
        </a>
      </div>
    </form>
  </div>
</div>
@endsection
