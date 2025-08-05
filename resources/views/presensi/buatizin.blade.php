@extends('layouts.presensi')

@section('header')
<!-- App Header -->
<div class="appheader bg-primary text-light d-flex align-items-center justify-content-between px-2" style="height: 48px;">
    <a href="{{ route('dashboard') }}" class="headerButton d-flex align-items-center">
        <ion-icon name="chevron-back-outline" style="font-size: 24px;"></ion-icon>
    </a>
    <div class="pagetitle text-center flex-fill" style="margin: 0; font-weight: 500;">
        Form Izin / Sakit
    </div>
    <div style="width: 24px;"></div>
</div>
@endsection

@section('content')
<!-- Form Izin/Sakit -->
<div class="row" style="margin-top: 70px; padding: 0 16px;">
    <div class="col-12">
      <form method="POST" action="{{ route('presensi.storeizin') }}" enctype="multipart/form-data" id="frmizin">

            @csrf

            <!-- Tanggal Izin -->
            <div class="form-group mb-3">
                <label for="tgl_izin" class="form-label">Tanggal Izin / Sakit</label>
                <input type="text" id="tgl_izin" name="tgl_izin" class="form-control flatpickr-range" placeholder="Pilih rentang tanggal" autocomplete="off" required>
            </div>

            <!-- Status -->
            <div class="form-group mb-3">
                <label for="status" class="form-label">Jenis Izin</label>
                <select id="status" name="status" class="form-control" required>
                    <option value="">Pilih Jenis</option>
                    <option value="i">Izin</option>
                    <option value="s">Sakit</option>
                </select>
            </div>

            <!-- Keterangan -->
            <div class="form-group mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <textarea name="keterangan" id="keterangan" rows="4" class="form-control" placeholder="Masukkan keterangan" required></textarea>
            </div>

            <!-- Bukti -->
            <div class="form-group mb-3">
                <label for="bukti" class="form-label">Upload Bukti (Opsional)</label>
                <input type="file" name="bukti" id="bukti" class="form-control" accept="image/*,application/pdf">
            </div>

            <!-- Tombol Submit -->
            <div class="text-center mt-4">
                <button type="submit" class="btn btn-primary w-100">Kirim Izin / Sakit</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('myscript')
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<!-- Flatpickr -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/id.js"></script>

<!-- SweetAlert -->
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        flatpickr("#tgl_izin", {
            mode: "range",
            dateFormat: "Y-m-d",
            altInput: true,
            altFormat: "l, d F Y",
            locale: "id",
            allowInput: true
        });
    });

    $(function () {
        $('#frmizin').on('submit', function (e) {
            const tgl_izin = $('#tgl_izin').val().trim();
            const status = $('#status').val().trim();
            const keterangan = $('#keterangan').val().trim();

            if (tgl_izin === "") {
                e.preventDefault();
                Swal.fire('Oops!', 'Tanggal izin harus diisi.', 'warning');
                return false;
            }

            if (status === "") {
                e.preventDefault();
                Swal.fire('Oops!', 'Jenis izin harus dipilih.', 'warning');
                return false;
            }

            if (keterangan === "") {
                e.preventDefault();
                Swal.fire('Oops!', 'Keterangan harus diisi.', 'warning');
                return false;
            }
        });
    });
</script>
@endpush
