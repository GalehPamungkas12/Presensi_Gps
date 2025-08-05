<!-- Sidebar -->
<aside class="navbar navbar-vertical navbar-expand-lg navbar-dark">
  <div class="container-fluid">
    <!-- ... (bagian toggle, theme, dan user avatar tetap seperti sebelumnya) ... -->

    <div class="collapse navbar-collapse" id="sidebar-menu">
      <ul class="navbar-nav pt-lg-3">

        {{-- Home --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                   viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                   fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M5 12l-2 0l9 -9l9 9l-2 0"/>
                <path d="M5 12v7a2 2 0 0 0 2 2h10a2 2 0 0 0 2 -2v-7"/>
                <path d="M9 21v-6a2 2 0 0 1 2 -2h2a2 2 0 0 1 2 2v6"/>
              </svg>
            </span>
            <span class="nav-link-title">Dashboard</span>
          </a>
        </li>

        {{-- Data Master Dropdown --}}
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#navbar-base" data-bs-toggle="dropdown" role="button" aria-expanded="false">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24"
                   viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                   fill="none" stroke-linecap="round" stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M12 3l8 4.5v9l-8 4.5l-8 -4.5v-9z"/>
                <path d="M12 12l8 -4.5"/>
                <path d="M12 12v9"/>
                <path d="M12 12l-8 -4.5"/>
                <path d="M16 5.25l-8 4.5"/>
              </svg>
            </span>
            <span class="nav-link-title">Data Master</span>
          </a>
          <div class="dropdown-menu">
            <a class="dropdown-item" href="{{ route('admin.karyawan.index') }}">Data Karyawan</a>
            <a class="dropdown-item" href="{{ route('admin.departemen.index') }}">Departemen</a>
          </div>
        </li>

        {{-- Monitoring Presensi --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('presensi.monitoring') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                   viewBox="0 0 24 24" fill="none" stroke="currentColor"
                   stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                   class="icon icon-tabler icon-tabler-heart-rate-monitor">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M3 4m0 1a1 1 0 0 1 1 -1h16a1 1 0 0 1 1 1v10a1 1 0 0 1 -1 1h-16a1 1 0 0 1 -1 -1z"/>
                <path d="M7 20h10"/>
                <path d="M9 16v4"/>
                <path d="M15 16v4"/>
                <path d="M7 10h2l2 3l2 -6l1 3h3"/>
              </svg>
            </span>
            <span class="nav-link-title">Monitoring Presensi</span>
          </a>
        </li>

        {{-- Approval Izin --}}
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.izin.index') }}">
            <span class="nav-link-icon d-md-none d-lg-inline-block">
              <svg xmlns="http://www.w3.org/2000/svg" class="icon icon-tabler icon-tabler-calendar-check"
                   width="24" height="24" viewBox="0 0 24 24" stroke-width="2"
                   stroke="currentColor" fill="none" stroke-linecap="round"
                   stroke-linejoin="round">
                <path stroke="none" d="M0 0h24v24H0z" fill="none"/>
                <path d="M8 4v2"/>
                <path d="M16 4v2"/>
                <path d="M4 11h16"/>
                <path d="M11 15l2 2l4 -4"/>
                <path d="M5 7h14a2 2 0 0 1 2 2v11a2 2 0 0 1 -2 2h-14a2 2 0 0 1 -2 -2v-11a2 2 0 0 1 2 -2"/>
              </svg>
            </span>
            <span class="nav-link-title">Approval Izin</span>
          </a>
        </li>

      </ul>
    </div>
  </div>
</aside>
