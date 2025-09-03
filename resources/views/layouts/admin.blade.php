<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <title>@yield('title','Panel Admin')</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  {{-- Tu build de Vite: incluye jQuery, AdminLTE y jquery-knob --}}
  @vite(['resources/css/admin.scss','resources/js/admin.js'])
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">
  {{-- Navbar --}}
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#"><i class="fas fa-bars"></i></a>
      </li>
    </ul>
  </nav>

  {{-- Sidebar --}}
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <a href="#" class="brand-link">
      <span class="brand-text font-weight-light">Mi Admin</span>
    </a>
    <div class="sidebar">
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column">
          <li class="nav-item">
            <a href="{{ route('admin.dashboard') }}" class="nav-link">
              <i class="nav-icon fas fa-home"></i>
              <p>Dashboard</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.roles.index') }}" class="nav-link">
              <i class="nav-icon fas fa-user-shield"></i>
              <p>Roles</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.universidades.index') }}" class="nav-link">
              <i class="nav-icon fas fa-university"></i>
              <p>Universidades</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.necesidades.index') }}" class="nav-link">
              <i class="nav-icon fas fa-list"></i>
              <p>Necesidades</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="{{ route('admin.capacitaciones.index') }}" class="nav-link">
              <i class="nav-icon fas fa-chalkboard-teacher"></i>
              <p>Capacitaciones</p>
            </a>
          </li>
        </ul>
      </nav>
    </div>
  </aside>

  {{-- Contenido --}}
  <div class="content-wrapper">
    <section class="content pt-3">
      <div class="container-fluid">
        @yield('content')
      </div>
    </section>
  </div>

  {{-- Footer --}}
  <footer class="main-footer text-sm">
    <strong>&copy; {{ date('Y') }}</strong>
    <div class="float-right d-none d-sm-inline">AdminLTE + Laravel</div>
  </footer>
</div>

{{-- Punto de inyección para scripts específicos de las vistas --}}
@stack('scripts')
</body>
</html>
