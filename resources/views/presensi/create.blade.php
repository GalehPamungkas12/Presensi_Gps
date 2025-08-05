@extends('layouts.presensi')

@section('header')
<div class="appHeader bg-primary text-light">
    <div class="left">
        <a href="javascript:;" class="headerButton goBack">
            <ion-icon name="chevron-back-outline"></ion-icon>
        </a>
    </div>
    <div class="pageTitle">E-presensi</div>
    <div class="right"></div>
</div>

<style>
    .webcam-capture, .webcam-capture video {
        display: inline-block;
        width: 100% !important;
        margin: auto;
        height: auto !important;
        border-radius: 15px;
    }
    #map {
        height: 200px;
        margin-top: 15px;
        border-radius: 10px;
        z-index: 1;
    }
    .radius-info {
        margin-top: 10px;
        padding: 5px;
        background: #f8f9fa;
        border-radius: 5px;
        text-align: center;
        font-size: 14px;
    }
    .loading-location {
        text-align: center;
        padding: 10px;
        font-style: italic;
        color: #6c757d;
    }
    .btn-disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
    .jam-info {
        margin-top: 10px;
        padding: 5px;
        background: #f8f9fa;
        border-radius: 5px;
        text-align: center;
        font-size: 14px;
        font-weight: bold;
    }
</style>
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
@endsection

@section('content')
<div class="row" style="margin-top: 70px">
    <div class="col">
        <input type="hidden" id="lokasi" value="">
        <input type="hidden" id="accuracy" value="">
        <input type="hidden" id="statusabsen" value="{{ $statusabsen }}">
        <div class="webcam-capture"></div>
    </div>
</div>

<div class="row">
    <div class="col">
        <button id="takeabsen" class="btn {{ $statusabsen == 'out' ? 'btn-danger' : 'btn-primary' }} btn-block">
            <ion-icon name="camera-outline"></ion-icon> {{ $statusabsen == 'out' ? 'Absen Pulang' : 'Absen Masuk' }}
        </button>
    </div>
</div>

<div class="row mt-2">
    <div class="col">
        <div id="map"></div>
        <div class="radius-info">
            <div id="jarak-info" class="loading-location">Mendeteksi lokasi...</div>
        </div>
        <div class="jam-info">
            <div id="jam-info">
                @if($statusabsen == 'in')
                Absen masuk hanya bisa dilakukan setelah jam 07:00
                @elseif($statusabsen == 'out')
                Absen pulang hanya bisa dilakukan setelah jam 17:00
                @endif
            </div>
        </div>
    </div>
</div>

<audio id="notifikasi_in">
    <source src="{{ asset('assets/sound/notifikasi_in.mp3') }}" type="audio/mpeg">
</audio>
<audio id="notifikasi_out">
    <source src="{{ asset('assets/sound/notifikasi_out.mp3') }}" type="audio/mpeg">
</audio>
@endsection

@push('myscript')
<script src="https://cdnjs.cloudflare.com/ajax/libs/webcamjs/1.0.26/webcam.min.js"></script>
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const notifikasi_in = document.getElementById("notifikasi_in");
    const notifikasi_out = document.getElementById("notifikasi_out");
    const statusAbsen = document.getElementById("statusabsen").value;
    const jarakInfo = document.getElementById("jarak-info");
    const jamInfo = document.getElementById("jam-info");

    let isProcessing = false;
    let lastProcessedTime = 0;

    Webcam.set({
        width: 640,
        height: 480,
        image_format: 'jpeg',
        jpeg_quality: 80,
        constraints: { facingMode: "user" }
    });
    Webcam.attach('.webcam-capture');

    const kantorLat = -6.4331417260410015;
    const kantorLng = 106.80456714381798;
    const radiusMaksimal = 800;

    let map, marker, accuracyCircle, kantorCircle;

    function initMap(lat, lng) {
        map = L.map('map').setView([lat, lng], 18);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '© OpenStreetMap'
        }).addTo(map);

        marker = L.marker([lat, lng]).addTo(map).bindPopup("Lokasi Anda").openPopup();

        accuracyCircle = L.circle([lat, lng], {
            color: 'blue',
            fillColor: '#3f87f5',
            fillOpacity: 0.3,
            radius: document.getElementById('accuracy').value || 50
        }).addTo(map);

        kantorCircle = L.circle([kantorLat, kantorLng], {
            color: 'green',
            fillColor: '#2ecc40',
            fillOpacity: 0.2,
            radius: radiusMaksimal
        }).addTo(map);

        L.marker([kantorLat, kantorLng]).addTo(map).bindPopup('Lokasi Kantor');
    }

    function hitungJarak(lat1, lon1, lat2, lon2) {
        const R = 6371e3;
        const φ1 = lat1 * Math.PI / 180;
        const φ2 = lat2 * Math.PI / 180;
        const Δφ = (lat2 - lat1) * Math.PI / 180;
        const Δλ = (lon2 - lon1) * Math.PI / 180;

        const a = Math.sin(Δφ / 2) * Math.sin(Δφ / 2) +
            Math.cos(φ1) * Math.cos(φ2) *
            Math.sin(Δλ / 2) * Math.sin(Δλ / 2);
        const c = 2 * Math.atan2(Math.sqrt(a), Math.sqrt(1 - a));

        return R * c;
    }

    function updateJarakInfo(lat, lng) {
        const jarak = hitungJarak(kantorLat, kantorLng, lat, lng);
        const jarakBulat = Math.round(jarak);
        const status = jarak <= radiusMaksimal ?
            `<span class="text-success">Dalam Radius</span>` :
            `<span class="text-danger">Di Luar Radius</span>`;
        jarakInfo.innerHTML = `Jarak dari kantor: <b>${jarakBulat}m</b> | ${status} | Maks: ${radiusMaksimal}m`;
    }

    function getLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.watchPosition(
                position => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;
                    const acc = position.coords.accuracy;

                    document.getElementById('lokasi').value = `${lat},${lng}`;
                    document.getElementById('accuracy').value = acc;

                    if (!map) {
                        initMap(lat, lng);
                    } else {
                        marker.setLatLng([lat, lng]);
                        accuracyCircle.setLatLng([lat, lng]);
                        accuracyCircle.setRadius(acc);
                        map.setView([lat, lng]);
                    }

                    updateJarakInfo(lat, lng);
                },
                () => { jarakInfo.innerHTML = "Gagal mendapatkan lokasi. Aktifkan GPS."; },
                { enableHighAccuracy: true, timeout: 10000, maximumAge: 0 }
            );
        } else {
            jarakInfo.innerHTML = "Browser tidak mendukung geolokasi.";
        }
    }

    getLocation();

    function cekJamAbsen() {
        const jam = new Date().getHours();
        return (statusAbsen === 'in' && jam >= 7) || (statusAbsen === 'out' && jam >= 17);
    }

    setInterval(() => {
        const now = new Date();
        const jam = now.getHours().toString().padStart(2, '0');
        const menit = now.getMinutes().toString().padStart(2, '0');
        const detik = now.getSeconds().toString().padStart(2, '0');
        const waktu = `${jam}:${menit}:${detik}`;
        jamInfo.innerHTML = (statusAbsen === 'in' && jam < 7)
            ? `Menunggu jam 07:00 (Sekarang: ${waktu})`
            : (statusAbsen === 'out' && jam < 17)
                ? `Menunggu jam 17:00 (Sekarang: ${waktu})`
                : `Waktu absen tersedia (Sekarang: ${waktu})`;
    }, 1000);

    document.getElementById('takeabsen').addEventListener('click', function () {
        const now = Date.now();
        if (isProcessing || (now - lastProcessedTime < 10000)) {
            Swal.fire('Tunggu Sebentar', 'Permintaan sedang diproses.', 'warning');
            return;
        }

        isProcessing = true;
        lastProcessedTime = now;

        const btn = this;
        btn.disabled = true;
        btn.classList.add('btn-disabled');
        btn.innerHTML = `<ion-icon name="camera-outline"></ion-icon> Memproses...`;

        if (!cekJamAbsen()) {
            Swal.fire('Belum Waktunya', 'Belum masuk waktu absen.', 'warning');
            resetTombolAbsen();
            return;
        }

        const lokasi = document.getElementById('lokasi').value;
        if (!lokasi) {
            Swal.fire('Error!', 'Lokasi belum didapatkan. Aktifkan GPS.', 'error');
            resetTombolAbsen();
            return;
        }

        const [userLat, userLng] = lokasi.split(',').map(parseFloat);
        const jarak = hitungJarak(kantorLat, kantorLng, userLat, userLng);

        if (jarak > radiusMaksimal) {
            Swal.fire('Di Luar Radius!', `Jarak Anda: ${Math.round(jarak)}m`, 'error');
            resetTombolAbsen();
            return;
        }

        ambilFoto();
    });

    function ambilFoto() {
        Webcam.snap(function (data_uri) {
            fetch("{{ route('presensi.store') }}", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    lokasi: document.getElementById('lokasi').value,
                    accuracy: document.getElementById('accuracy').value,
                    image: data_uri,
                    timestamp: Date.now()
                })
            })
            .then(res => res.json())
            .then(data => {
                if (data.status === 0) {
                    const audio = (data.type === 'in') ? notifikasi_in : notifikasi_out;
                    audio.play();
                    audio.onended = function () {
                        Swal.fire('Berhasil!', data.message, 'success')
                        .then(() => window.location.href = data.redirect);
                    };
                } else {
                    Swal.fire('Gagal!', data.message, 'error');
                }
                resetTombolAbsen();
            })
            .catch(() => {
                Swal.fire('Error!', 'Server bermasalah.', 'error');
                resetTombolAbsen();
            });
        });
    }

    function resetTombolAbsen() {
        isProcessing = false;
        const btn = document.getElementById('takeabsen');
        btn.disabled = false;
        btn.classList.remove('btn-disabled');
        btn.innerHTML = (statusAbsen === 'in')
            ? `<ion-icon name="camera-outline"></ion-icon> Absen Masuk`
            : `<ion-icon name="camera-outline"></ion-icon> Absen Pulang`;
    }
});
</script>
@endpush