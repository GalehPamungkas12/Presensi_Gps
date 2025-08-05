@extends('layouts.presensi')

@section('content')
@php
    use Illuminate\Support\Facades\Storage;

    $user = Auth::guard('karyawan')->user();
    $fotoFile = $user->foto;

    $fotoExists = $fotoFile && Storage::disk('public')->exists('uploads/karyawan/' . $fotoFile);

    $fotoPath = $fotoExists
        ? asset('storage/uploads/karyawan/' . $fotoFile)
        : asset('assets/img/sample/avatar/avatar1.jpg');
@endphp

<div class="section" id="user-section">
    <div id="user-detail">
        <div class="avatar">
            <img src="{{ $fotoPath }}?v={{ time() }}" alt="avatar" class="imaged rounded" style="width: 64px;">
        </div>
        <div id="user-info">
            <h2 id="user-name">{{ $user->nama_lengkap ?? 'User' }}</h2>
            <span id="user-role">{{ $user->jabatan ?? 'Karyawan' }}</span>
        </div>
    </div>
</div>
<div class="section" id="menu-section">
    <div class="card">
        <div class="card-body text-center">
            <div class="list-menu d-flex justify-content-between flex-wrap">

                <!-- Menu Profil -->
                <div class="item-menu text-center">
                    <div class="menu-icon">
                        <a href="{{ route('presensi.editprofile') }}" class="green" style="font-size: 40px;">
                            <ion-icon name="person-sharp"></ion-icon>
                        </a>
                    </div>
                    <div class="menu-name"><span>Profil</span></div>
                </div>

                <!-- Menu Cuti/Izin -->
                <div class="item-menu text-center">
                    <div class="menu-icon">
                        <a href="{{ route('presensi.izin') }}" class="danger" style="font-size: 40px;">
                            <ion-icon name="calendar-number"></ion-icon>
                        </a>
                    </div>
                    <div class="menu-name"><span>Cuti</span></div>
                </div>

                <!-- Menu Histori -->
                <div class="item-menu text-center">
                    <div class="menu-icon">
                        <a href="{{ route('presensi.history') }}" class="warning" style="font-size: 40px;">
                            <ion-icon name="document-text"></ion-icon>
                        </a>
                    </div>
                    <div class="menu-name"><span>Histori</span></div>
                </div>

                <!-- Menu Lokasi -->
                <div class="item-menu text-center">
                    <div class="menu-icon">
                        <a href="#" class="orange" style="font-size: 40px;">
                            <ion-icon name="location"></ion-icon>
                        </a>
                    </div>
                    <div class="menu-name"><span>Lokasi</span></div>
                </div>

            </div>
        </div>
    </div>
</div>

<div class="section mt-2" id="presence-section">
    <div class="todaypresence">
        <div class="row">
            <div class="col-6">
                <div class="card gradasigreen">
                    <div class="card-body">
                        <div class="presencecontent d-flex">
                            <div class="iconpresence me-2">
                                @if (!empty($presensihariini) && $presensihariini->foto_in)
                                    <img src="{{ asset('storage/uploads/absensi/' . $presensihariini->foto_in) }}" alt="Foto Masuk" class="imaged" style="width: 48px;">
                                @else
                                    <ion-icon name="camera"></ion-icon>
                                @endif
                            </div>
                            <div class="presencedetail">
                                <h4 class="presencetitle">Masuk</h4>
                                <span>{{ $presensihariini->jam_in ?? 'Belum Absen' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-6">
                <div class="card gradasired">
                    <div class="card-body">
                        <div class="presencecontent d-flex">
                            <div class="iconpresence me-2">
                                @if (!empty($presensihariini) && $presensihariini->foto_out)
                                    <img src="{{ asset('storage/uploads/absensi/' . $presensihariini->foto_out) }}" alt="Foto Pulang" class="imaged" style="width: 48px;">
                                @else
                                    <ion-icon name="camera"></ion-icon>
                                @endif
                            </div>
                            <div class="presencedetail">
                                <h4 class="presencetitle">Pulang</h4>
                                <span>{{ $presensihariini->jam_out ?? 'Belum Absen' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="presencetab mt-2">
        <ul class="nav nav-tabs style1" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#home" role="tab">Bulan Ini</a>
            </li>
            <li class="nav-item">
                <a class="nav-link" data-toggle="tab" href="#profile" role="tab">Leaderboard</a>
            </li>
        </ul>

        <div class="tab-content mt-2" style="margin-bottom:100px;">
            {{-- Tab Bulan Ini --}}
            <div class="tab-pane fade show active" id="home" role="tabpanel">
                {{-- Rekap Presensi --}}
                <div class="rekapabsensi mb-3">
                    <h3 class="mb-2">Rekap Presensi Bulan {{ $namabulan[(int)$bulanini] }} Tahun {{ $tahunini }}</h3>
                    <div class="row">
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <span class="badge bg-danger" style="position:absolute; top:3px; right:10px; font-size:0.6rem;">
                                        {{ $rekappresensi->jmlhadir ?? 0 }}
                                    </span>
                                    <ion-icon name="accessibility-outline" class="text-primary" style="font-size: 1.6rem;"></ion-icon><br>
                                    <span style="font-size: 0.8rem;">Hadir</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <span class="badge bg-danger" style="position:absolute; top:3px; right:10px; font-size:0.6rem;">
                                        {{ $rekapizin->jmlizin ?? 0 }}
                                    </span>
                                    <ion-icon name="newspaper-outline" class="text-success" style="font-size: 1.6rem;"></ion-icon><br>
                                    <span style="font-size: 0.8rem;">Izin</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <span class="badge bg-danger" style="position:absolute; top:3px; right:10px; font-size:0.6rem;">
                                        {{ $rekapizin->jmlsakit ?? 0 }}
                                    </span>
                                    <ion-icon name="medkit" class="text-warning" style="font-size: 1.6rem;"></ion-icon><br>
                                    <span style="font-size: 0.8rem;">Sakit</span>
                                </div>
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="card">
                                <div class="card-body text-center">
                                    <span class="badge bg-danger" style="position:absolute; top:3px; right:10px; font-size:0.6rem;">
                                        {{ $rekappresensi->jmlterlambat ?? 0 }}
                                    </span>
                                    <ion-icon name="alarm" class="text-danger" style="font-size: 1.6rem;"></ion-icon><br>
                                    <span style="font-size: 0.8rem;">Telat</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- List Absensi --}}
                <ul class="listview image-listview">
                    @foreach ($historybulanini as $d)
                        <li>
                            <div class="item">
                                <div class="icon-box bg-primary">
                                    <ion-icon name="finger-print-outline"></ion-icon>
                                </div>
                                <div class="in">
                                    <div>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</div>
                                    <span class="badge badge-success">{{ $d->jam_in }}</span>
                                    <span class="badge badge-danger">{{ $d->jam_out ?? 'Belum Absen' }}</span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>

            {{-- Tab Leaderboard --}}
            <div class="tab-pane fade" id="profile" role="tabpanel">
                <ul class="listview image-listview">
                    @foreach ($leaderboard as $d)
                        <li>
                            <div class="item">
                                <img src="{{ asset('assets/img/sample/avatar/avatar1.jpg') }}" alt="avatar" class="image">
                                <div class="in">
                                    <div>
                                        <b>{{ $d->nama_lengkap }}</b><br>
                                        <small class="text-muted">{{ $d->jabatan }}</small>
                                    </div>
                                    <span class="badge {{ $d->jam_in < '07:00' ? 'bg-success' : 'bg-danger' }}">
                                        {{ $d->jam_in }}
                                    </span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
