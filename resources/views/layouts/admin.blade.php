<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Admin Dashboard - SMK BAKTINUSANTARA 666')</title>
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.css') }}">
  
  <style>
    body { 
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
      margin: 0;
      padding: 0;
    }
    .navbar { 
      position: fixed; 
      top: 0; 
      width: 100%; 
      z-index: 1030;
      height: 60px;
      background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%) !important;
      box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    }
    .sidebar-wrapper {
      position: fixed;
      top: 60px;
      left: 0;
      width: 250px;
      height: calc(100vh - 60px);
      background: linear-gradient(180deg, #f5f7fa 0%, #c3cfe2 100%);
      overflow-y: auto;
      z-index: 1020;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }
    .sidebar-wrapper .nav-link {
      color: #2c3e50;
      padding: 12px 20px;
      border-radius: 5px;
      margin: 5px 15px;
      transition: all 0.3s;
    }
    .sidebar-wrapper .nav-link:hover,
    .sidebar-wrapper .nav-link.active {
      background: rgba(44,62,80,0.1);
      color: #2c3e50;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .main-content {
      margin-left: 250px;
      margin-top: 60px;
      padding: 30px;
      min-height: calc(100vh - 60px);
      background: #f8f9fa;
    }
    .card { 
      border: none;
      border-radius: 15px;
      box-shadow: 0 4px 15px rgba(0,0,0,0.1);
      transition: transform 0.3s;
    }
    .card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }
  </style>
</head>
<body>
  @include('partials.admin.navbar')
  @include('partials.admin.sidebar')
  
  <div class="main-content">
    @yield('content')
    
    <!-- Footer -->
    <footer class="mt-5 py-4 border-top" style="background: rgba(255,255,255,0.8); border-radius: 15px; margin: 20px 0;">
      <div class="container-fluid">
        <div class="row align-items-center">
          <div class="col-md-6">
            <p class="mb-0 text-muted">
              <i class="bi bi-c-circle"></i> {{ date('Y') }} SMK BAKTINUSANTARA 666. All rights reserved.
            </p>
          </div>
          <div class="col-md-6 text-end">
            <small class="text-muted">
              <i class="bi bi-person-badge"></i> Admin Dashboard | 
              <i class="bi bi-clock"></i> {{ date('d M Y, H:i') }}
            </small>
          </div>
        </div>
      </div>
    </footer>
  </div>

  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  @stack('scripts')
</body>
</html>
