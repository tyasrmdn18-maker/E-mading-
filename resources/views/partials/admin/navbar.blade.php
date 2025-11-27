<nav class="navbar navbar-expand-lg" style="padding: 15px 0;">
  <div class="container-fluid">
    <a class="navbar-brand" href="{{ route('admin.dashboard') }}" style="color: #2c3e50; font-weight: bold;">
      Admin Panel - SMK BAKTINUSANTARA 666
    </a>
    
    <div class="navbar-nav ms-auto">
      <div class="nav-item dropdown">
        <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color: #2c3e50;">
          {{ Auth::user()->nama }}
        </a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="{{ route('home') }}">Lihat Website</a></li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <form method="POST" action="{{ route('logout') }}">
              @csrf
              <button type="submit" class="dropdown-item">Logout</button>
            </form>
          </li>
        </ul>
      </div>
    </div>
  </div>
</nav>
