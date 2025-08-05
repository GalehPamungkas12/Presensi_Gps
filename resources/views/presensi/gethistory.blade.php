@php
function selisih($jam_masuk, $jam_keluar)
{
    list($h1, $m1, $s1) = explode(":", $jam_masuk);
    list($h2, $m2, $s2) = explode(":", $jam_keluar);
    
    $dtAwal = mktime($h1, $m1, $s1, 1, 1, 1);
    $dtAkhir = mktime($h2, $m2, $s2, 1, 1, 1);
    
    $dtSelisih = $dtAkhir - $dtAwal;
    $totalMenit = $dtSelisih / 60;

    $jam = floor($totalMenit / 60);
    $menit = $totalMenit % 60;

    return $jam . " jam " . $menit . " menit";
}
@endphp

@if ($histori->isEmpty())
    <div class="alert alert-outline-warning">
        <p class="text-center m-0">Data presensi belum tersedia.</p>
    </div>
@else
    @foreach ($histori as $d)
        @php
            $fotoIn = $d->foto_in ? Storage::url('uploads/absensi/' . $d->foto_in) : asset('img/nofoto.png');
            $fotoOut = $d->foto_out ? Storage::url('uploads/absensi/' . $d->foto_out) : asset('img/nofoto.png');
        @endphp

        <ul class="listview image-listview">
            <li>
                {{-- Foto Masuk --}}
                <div class="item">
                    <img src="{{ $fotoIn }}" alt="Foto Masuk" class="image" style="object-fit: cover; border-radius: 10px;" />

                    <div class="in">
                        <div>
                            <b>{{ date('d-m-Y', strtotime($d->tgl_presensi)) }}</b><br>
                            <small class="text-muted">{{ $d->jabatan ?? '-' }}</small><br>

                            {{-- Jam Masuk --}}
                            <span class="badge {{ $d->jam_in < '07:00' ? 'bg-success' : 'bg-danger' }}">
                                Masuk: {{ $d->jam_in ?? '-' }}
                            </span>

                            @php
                                if ($d->jam_in > '07:00:00') {
                                    $jamterlambat = selisih('07:00:00', $d->jam_in);
                                }
                            @endphp

                            @if ($d->jam_in > '07:00:00')
                                <span class="badge bg-danger">Terlambat {{ $jamterlambat }}</span>
                            @else
                                <span class="badge bg-success">Tepat Waktu</span>
                            @endif

                            {{-- Jam Pulang --}}
                            @if ($d->jam_out)
                                <span class="badge bg-info ms-1">
                                    Pulang: {{ $d->jam_out }}
                                </span>
                            @else
                                <span class="badge bg-secondary ms-1">
                                    Pulang: -
                                </span>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Foto Pulang --}}
                <div class="item mt-2">
                    <img src="{{ $fotoOut }}" alt="Foto Pulang" class="image" style="object-fit: cover; border-radius: 10px;" />
                    <div class="in">
                        <div><small class="text-muted">Foto Pulang</small></div>
                    </div>
                </div>
            </li>
        </ul>
    @endforeach
@endif
