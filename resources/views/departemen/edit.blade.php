@extends('layouts.admin.tabler')

@section('content')
<div class="page-header d-print-none">
  <div class="container-xl">
    <div class="row g-2 align-items-center">
      <div class="col">
        <h2 class="page-title">Edit Departemen</h2>
      </div>
    </div>
  </div>
</div>

<div class="page-body">
  <div class="container-xl">
    <div class="row">
      <div class="col-12">
        <div class="card">
          <div class="card-body">
            <form action="{{ route('admin.departemen.update', $departemen->kode_dept) }}" method="POST">
              @csrf
              @method('PUT')
              <div class="mb-3">
                <label class="form-label">Kode Departemen</label>
                <input type="text" class="form-control" name="kode_dept" value="{{ $departemen->kode_dept }}" placeholder="Kode Departemen">
              </div>
              <div class="mb-3">
                <label class="form-label">Nama Departemen</label>
                <input type="text" class="form-control" name="nama_dept" value="{{ $departemen->nama_dept }}" placeholder="Nama Departemen">
              </div>
              <div class="mt-4">
                <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
              </div>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
@endsection