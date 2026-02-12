<!DOCTYPE html>
<html lang="en">
  <head>
    <base href="./">
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, shrink-to-fit=no">
    <meta name="jwt-token" content="{{ session('jwt_token') }}">
    <title>Admin Dashboard - Zaity</title>
    <!-- CoreUI CSS -->
    <link href="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/css/coreui.min.css" rel="stylesheet">
    <!-- Simplebar CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.css">
    <!-- CoreUI Icons -->
    <link rel="stylesheet" href="https://unpkg.com/@coreui/icons/css/all.min.css">
    @yield('styles')
    <style>
      .sidebar-brand-full { font-weight: bold; font-size: 1.5rem; color: #fff; text-decoration: none; }
      .sidebar-brand-narrow { font-weight: bold; color: #fff; text-decoration: none; }
    </style>
  </head>
  <body>
    <!-- Sidebar -->
    <div class="sidebar sidebar-dark sidebar-fixed border-end" id="sidebar">
      <div class="sidebar-header border-bottom">
        <div class="sidebar-brand">
          <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-full">ZAITY</a>
          <a href="{{ route('admin.dashboard') }}" class="sidebar-brand-narrow">Z</a>
        </div>
        <button class="btn-close d-lg-none" type="button" data-coreui-theme="dark" aria-label="Close" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()"></button>
      </div>
      <ul class="sidebar-nav" data-coreui="navigation" data-simplebar>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('admin.dashboard') }}">
            <i class="nav-icon cil-speedometer"></i> Dashboard
          </a>
        </li>
        <li class="nav-title">Management</li>
        <li class="nav-item">
          <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
            <i class="nav-icon cil-people"></i> Users
          </a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">
            <i class="nav-icon cil-description"></i> Report
          </a>
        </li>
      </ul>
      <div class="sidebar-footer border-top d-none d-md-flex">     
        <button class="sidebar-toggler" type="button" data-coreui-toggle="unfoldable"></button>
      </div>
    </div>

    <!-- Wrapper -->
    <div class="wrapper d-flex flex-column min-vh-100">
      <!-- Header -->
      <header class="header header-sticky p-0 mb-4">
        <div class="container-fluid border-bottom px-4">
          <button class="header-toggler" type="button" onclick="coreui.Sidebar.getInstance(document.querySelector('#sidebar')).toggle()" style="margin-inline-start: -14px;">
            <i class="icon icon-lg cil-menu"></i>
          </button>
          <ul class="header-nav d-none d-lg-flex">
            <li class="nav-item"><a class="nav-link" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
          </ul>
          <ul class="header-nav ms-auto">
            <li class="nav-item">
              <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger btn-sm me-3 border-0">
                  <i class="icon icon-lg cil-account-logout me-2"></i>Logout
                </button>
              </form>
            </li>
            <li class="nav-item">
              <a class="nav-link" href="#">
                <i class="icon icon-lg cil-bell"></i>
              </a>
            </li>
          </ul>
          <ul class="header-nav">
            <li class="nav-item py-1">
              <div class="vr h-100 mx-2 text-body text-opacity-75"></div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link py-0 pe-0" data-coreui-toggle="dropdown" href="#" role="button" aria-haspopup="true" aria-expanded="false">
                <div class="avatar avatar-md border d-flex align-items-center justify-content-center">
                  <i class="cil-user icon-lg"></i>
                </div>
              </a>
              <div class="dropdown-menu dropdown-menu-end pt-0">
                <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Account</div>
                <a class="dropdown-item" href="#">
                  <i class="icon me-2 cil-user"></i> Profile
                </a>
                <a class="dropdown-item" href="#">
                  <i class="icon me-2 cil-settings"></i> Settings
                </a>
                <div class="dropdown-divider"></div>
                <form action="{{ route('logout') }}" method="POST">
                  @csrf
                  <button type="submit" class="dropdown-item text-danger">
                    <i class="icon me-2 cil-account-logout"></i> Logout
                  </button>
                </form>
              </div>
            </li>
          </ul>
        </div>
        <div class="container-fluid px-4">
          <nav aria-label="breadcrumb">
            <ol class="breadcrumb my-0">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><span>Dashboard</span></li>
            </ol>
          </nav>
        </div>
      </header>

      <!-- Content wrapper -->
      <div class="body flex-grow-1">
        <div class="container-lg px-4">
          <!-- Alerts -->
          @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
              <i class="cil-check-circle me-2"></i> {{ session('success') }}
              <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm mb-4" role="alert">
              <i class="cil-x-circle me-2"></i> {{ session('error') }}
              <button type="button" class="btn-close" data-coreui-dismiss="alert" aria-label="Close"></button>
            </div>
          @endif

          @yield('content')
        </div>
      </div>

      <!-- Footer -->
      <footer class="footer px-4">
        <div><a href="#">Zaity </a> &copy; 2026 Admin Panel.</div>
        <div class="ms-auto">Powered by CoreUI</div>
      </footer>
    </div>

    <!-- CoreUI Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/@coreui/coreui@5.4.3/dist/js/coreui.bundle.min.js"></script>
    <!-- Simplebar JS -->
    <script src="https://cdn.jsdelivr.net/npm/simplebar@latest/dist/simplebar.min.js"></script>
    <script>
      const header = document.querySelector('header.header');
      document.addEventListener('scroll', () => {
        if (header) {
          header.classList.toggle('shadow-sm', document.documentElement.scrollTop > 0);
        }
      });
    </script>
    @yield('scripts')
  </body>
</html>
