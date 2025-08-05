<!-- Navbar -->
<header class="navbar navbar-expand-md navbar-light d-none d-lg-flex d-print-none">
  <div class="container-xl">

    <!-- Toggle button for mobile -->
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbar-menu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <!-- Right side navbar -->
    <div class="navbar-nav flex-row order-md-last">

      <!-- Theme toggles -->
      <div class="d-none d-md-flex align-items-center me-3">
        <a href="?theme=dark" class="nav-link px-2 hide-theme-dark" title="Enable dark mode" data-bs-toggle="tooltip">
          <i class="fas fa-moon"></i>
        </a>
        <a href="?theme=light" class="nav-link px-2 hide-theme-light" title="Enable light mode" data-bs-toggle="tooltip">
          <i class="fas fa-sun"></i>
        </a>
      </div>

      <!-- User dropdown -->
      @php
          $admin = Auth::guard('user')->user();
      @endphp

      @if ($admin)
        <div class="nav-item dropdown">
          <a href="#" class="nav-link d-flex lh-1 text-reset p-0" data-bs-toggle="dropdown">
            <span class="avatar avatar-sm rounded-circle" style="background-image: url('{{ asset('storage/default-avatar.png') }}')"></span>
            <div class="d-none d-xl-block ps-2">
              <div>{{ $admin->name }}</div>
              <div class="mt-1 small text-muted">Administrator</div>
            </div>
          </a>
          <div class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
            <a href="{{ route('admin.dashboard') }}" class="dropdown-item">Dashboard</a>
            <a href="#" class="dropdown-item" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">Logout</a>
            <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
              @csrf
            </form>
          </div>
        </div>
      @endif

    </div>

    <!-- Search bar -->
    <div class="collapse navbar-collapse" id="navbar-menu">
      <form class="me-auto" action="#" method="GET" autocomplete="off">
        <div class="input-icon">
          <span class="input-icon-addon">
            <i class="fas fa-search"></i>
          </span>
          <input type="text" class="form-control" placeholder="Search…" aria-label="Search">
        </div>
      </form>
    </div>

  </div>
</header>
