<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'AzulShore Admin') }}</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.min.css" rel="stylesheet">

    <style>
      :root {
        --admin-bg: #eff4f1;
        --admin-surface: #ffffff;
        --admin-surface-soft: #f7faf7;
        --admin-text: #0d1b1a;
        --admin-muted: #667a73;
        --admin-primary: #0f8c76;
        --admin-primary-dark: #0a5f47;
        --admin-accent: #4ac5a2;
      }

      body {
        min-height: 100vh;
        background: var(--admin-bg);
        color: var(--admin-text);
        font-family: 'Poppins', system-ui, Arial, sans-serif;
      }

      .sidebar {
        min-height: 100vh;
        background: #0c2b27;
      }

      .sidebar .nav-link {
        color: rgba(255,255,255,0.82);
      }

      .sidebar .nav-link.active,
      .sidebar .nav-link:hover {
        color: #fff;
        background: rgba(74,197,162,0.12);
      }

      .sidebar-brand {
        color: #fff;
        font-weight: 700;
        letter-spacing: 0.12em;
      }

      .card-rounded {
        border-radius: 1.5rem;
        border: none;
        box-shadow: 0 20px 55px rgba(10, 35, 40, 0.08);
      }

      .status-badge.pending {
        background: #f6d365;
        color: #5d4b0b;
      }

      .status-badge.approved {
        background: #bae6fd;
        color: #0f459d;
      }

      .status-badge.declined {
        background: #fecaca;
        color: #7f1d1d;
      }

      .table-responsive {
        overflow-x: auto;
      }

      .admin-topbar {
        background: #ffffff;
        border-bottom: 1px solid #e5ece8;
      }

      .admin-topbar .btn-primary {
        background: var(--admin-primary);
        border-color: var(--admin-primary);
      }
    </style>
  </head>
  <body>
    <div class="d-flex">
      <aside class="sidebar p-4 d-none d-lg-block">
        <div class="mb-5">
          <a href="{{ route('admin.dashboard') }}" class="sidebar-brand text-decoration-none">AzulShore Admin</a>
        </div>
        <nav class="nav flex-column gap-1">
          <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
          <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="fa-solid fa-users me-2"></i> Clients</a>
          <a class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings') }}"><i class="fa-solid fa-calendar-check me-2"></i> Bookings</a>
          <a class="nav-link {{ request()->routeIs('admin.calendar') ? 'active' : '' }}" href="{{ route('admin.calendar') }}"><i class="fa-solid fa-calendar-days me-2"></i> Calendar</a>
          <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="fa-solid fa-file-lines me-2"></i> Reports</a>
        </nav>
      </aside>

      <div class="offcanvas offcanvas-start" tabindex="-1" id="adminSidebar" aria-labelledby="adminSidebarLabel">
        <div class="offcanvas-header">
          <h5 class="offcanvas-title" id="adminSidebarLabel">AzulShore Admin</h5>
          <button type="button" class="btn-close text-reset" data-bs-dismiss="offcanvas" aria-label="Close"></button>
        </div>
        <div class="offcanvas-body">
          <nav class="nav flex-column gap-1">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="fa-solid fa-gauge-high me-2"></i> Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.users*') ? 'active' : '' }}" href="{{ route('admin.users') }}"><i class="fa-solid fa-users me-2"></i> Clients</a>
            <a class="nav-link {{ request()->routeIs('admin.bookings*') ? 'active' : '' }}" href="{{ route('admin.bookings') }}"><i class="fa-solid fa-calendar-check me-2"></i> Bookings</a>
            <a class="nav-link {{ request()->routeIs('admin.calendar') ? 'active' : '' }}" href="{{ route('admin.calendar') }}"><i class="fa-solid fa-calendar-days me-2"></i> Calendar</a>
            <a class="nav-link {{ request()->routeIs('admin.reports') ? 'active' : '' }}" href="{{ route('admin.reports') }}"><i class="fa-solid fa-file-lines me-2"></i> Reports</a>
          </nav>
        </div>
      </div>

      <div class="flex-fill">
        <header class="admin-topbar px-4 py-3 d-flex justify-content-between align-items-center">
          <div>
            <button class="btn btn-outline-secondary d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#adminSidebar" aria-controls="adminSidebar"><i class="fa-solid fa-bars"></i></button>
          </div>
          <div class="d-flex align-items-center gap-3">
            @auth
              <div class="dropdown">
                <a class="d-flex align-items-center text-decoration-none dropdown-toggle" href="#" id="adminProfileDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                  <img src="{{ auth()->user()->avatar_url ?? 'https://ui-avatars.com/api/?name='.urlencode(auth()->user()->name).'&background=0D9488&color=fff&rounded=true' }}" alt="avatar" class="rounded-circle" width="36" height="36">
                  <div class="ms-2 d-none d-md-block text-start">
                    <div class="small">{{ auth()->user()->name }}</div>
                    <div class="small text-muted">Administrator</div>
                  </div>
                </a>
                <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="adminProfileDropdown">
                  <li><a class="dropdown-item" href="{{ route('admin.users.edit', auth()->user()) }}">My Profile</a></li>
                  <li><a class="dropdown-item" href="#">Account Settings</a></li>
                  <li><a class="dropdown-item" href="#">Change Password</a></li>
                  <li><hr class="dropdown-divider"></li>
                  <li>
                    <form method="POST" action="{{ route('logout') }}" class="m-0">
                      @csrf
                      <button type="submit" class="dropdown-item">Logout</button>
                    </form>
                  </li>
                </ul>
              </div>
            @endauth
          </div>
        </header>

        <main class="p-4">
          @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
          @endif
          @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
          @endif

          @yield('content')
        </main>
      </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
    @if(session('toast'))
      @php $t = session('toast'); @endphp
      <script>
        document.addEventListener('DOMContentLoaded', function () {
          Swal.fire({
            title: {!! json_encode($t['title']) !!},
            html: {!! json_encode(nl2br(e($t['message']))) !!},
            icon: {!! json_encode($t['type'] ?? 'success') !!},
            timer: 3000,
            timerProgressBar: true,
            showConfirmButton: false,
          });
        });
      </script>
    @endif
    @stack('scripts')
  </body>
</html>
