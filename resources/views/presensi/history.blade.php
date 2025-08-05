@extends('layouts.presensi')

@section('header')
<!-- App Header -->
<div class="appheader bg-primary text-light d-flex align-items-center justify-content-between px-2" style="height: 48px;">
    <a href="/dashboard" class="headerButton">
        <ion-icon name="chevron-back-outline"></ion-icon>
    </a>
    <div class="pagetitle text-center flex-fill" style="margin: 0; font-weight: 500;">
        History Profile
    </div>
    <div style="width: 24px;"></div> <!-- dummy element untuk menjaga jarak kanan -->
</div>
<!-- /App Header -->
@endsection

@section('content')
<div class="row" style="margin-top:70px">
    <div class="col">
        <div class="row mb-2">
            <div class="col-12">
                <div class="form-group">
                    <select name="bulan" id="bulan" class="form-control">
                        <option value="">Bulan</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ date("m") == $i ? 'selected' : '' }}>
                                {{ $namabulan[$i] }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>
        <div class="row mb-2">
            <div class="col-12">
                <div class="form-group">
                    <select name="tahun" id="tahun" class="form-control">
                        <option value="">Tahun</option>
                        @php
                            $tahunmulai = 2022;
                            $tahunskrg = date("Y");
                        @endphp
                        @for ($tahun = $tahunmulai; $tahun <= $tahunskrg; $tahun++)
                            <option value="{{ $tahun }}" {{ $tahun == $tahunskrg ? 'selected' : '' }}>
                                {{ $tahun }}
                            </option>
                        @endfor
                    </select>
                </div>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-12">
                <div class="form-group">
                    <button class="btn btn-primary btn-block" id="getdata">
                        <ion-icon name="search-outline"></ion-icon> Search
                    </button>
                </div>
            </div>
        </div>

        <!-- Tempat hasil history ditampilkan -->
        <div id="showhistory" class="mb-3">
            <div class="text-center text-muted">Silakan pilih bulan & tahun, lalu klik search.</div>
        </div>
    </div>
</div>
@endsection

@push('myscript')
<script>
    $(function() {
        $("#getdata").click(function(e) {
            e.preventDefault();
            var bulan = $("#bulan").val();
            var tahun = $("#tahun").val();

            if (bulan === "" || tahun === "") {
                alert("Bulan dan Tahun harus dipilih!");
                return;
            }

            $.ajax({
                type: 'POST',
                url: '{{ url("/presensi/gethistory") }}',
                data: {
                    _token: "{{ csrf_token() }}",
                    bulan: bulan,
                    tahun: tahun
                },
                cache: false,
                success: function(respond) {
                    $("#showhistory").html(respond);
                },
                error: function() {
                    $("#showhistory").html('<div class="text-danger text-center">Terjadi kesalahan saat memuat data. Silakan coba lagi.</div>');
                }
            });
        });
    });
</script>
@endpush
