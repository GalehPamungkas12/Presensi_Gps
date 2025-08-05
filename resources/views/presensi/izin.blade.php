@extends('layouts.presensi') 

@section('title', 'Data Izin / Sakit')

@section('header')
<!-- App Header -->
<div class="appheader bg-primary text-light d-flex align-items-center justify-content-between px-2" style="height: 48px;">
    <a href="{{ route('dashboard') }}" class="headerButton">
        <ion-icon name="chevron-back-outline"></ion-icon>
    </a>
    <div class="pagetitle text-center flex-fill" style="margin: 0; font-weight: 500;">
        Data Izin / Sakit
    </div>
    <div style="width: 24px;"></div> <!-- Spacer -->
</div>
<!-- /App Header -->
@endsection

@section('content')
<div class="row" style="margin-top:70px">
    <div class="col">
        @php
            $messagesuccess = Session::get('success');   
            $messageerror = Session::get('error');   
        @endphp

        @if ($messagesuccess)
            <div class="alert alert-success">
                {{ $messagesuccess }}
            </div>
        @endif

        @if ($messageerror)
            <div class="alert alert-warning">
                {{ $messageerror }}
            </div>
        @endif
    </div>
</div>

<div class="section full mt-2">
    <div class="section-title">Data Izin / Sakit</div>
    <div class="wide-block pt-2 pb-2">
        @if ($dataIzin->isEmpty())
            <p class="text-center text-muted">Belum ada data izin / sakit.</p>
        @else
            @foreach ($dataIzin as $izin)
                <div class="card mb-2">
                    <div class="card-body">
                        <strong>{{ $izin->status == 'i' ? 'Izin' : 'Sakit' }}</strong><br>
                        <small>
                            {{ \Carbon\Carbon::parse($izin->tgl_izin)->translatedFormat('d F Y') }}
                        </small><br>
                        <div>{{ $izin->keterangan }}</div>

                        @if ($izin->bukti)
                            <div class="mt-1">
                                <a href="{{ asset('storage/uploads/bukti/' . $izin->bukti) }}" target="_blank" class="text-primary">
                                    Lihat Bukti
                                </a>
                            </div>
                        @endif

                        <div class="mt-1">
                            <span class="badge 
                                @if ($izin->status_approved == 1) bg-success
                                @elseif ($izin->status_approved == 2) bg-danger
                                @else bg-warning text-dark
                                @endif">
                                @if ($izin->status_approved == 1)
                                    Disetujui
                                @elseif ($izin->status_approved == 2)
                                    Ditolak
                                @else
                                    Menunggu Persetujuan
                                @endif
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        @endif
    </div>
</div>

<!-- Tombol Tambah Izin -->
<a href="{{ route('presensi.buatizin') }}" class="fab-button">
    <ion-icon name="add-outline"></ion-icon>
</a>

@endsection

@push('myscript')
<style>
    .fab-button {
        position: fixed;
        right: 20px;
        bottom: 80px;
        width: 56px;
        height: 56px;
        background-color: #007bff;
        border-radius: 50%;
        display: flex;
        justify-content: center;
        align-items: center;
        box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
        z-index: 999;
        transition: background-color 0.3s ease;
    }

    .fab-button ion-icon {
        font-size: 28px;
        color: white;
    }

    .fab-button:hover {
        background-color: #0056b3;
    }
</style>
@endpush
