<nav class="navbar navbar-expand-lg fixed-top" style="background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%); padding: 20px 0; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
    <div class="container-fluid">
        <a class="navbar-brand d-flex align-items-center" href="{{ route('home') }}" style="color: #2c3e50; font-weight: bold; font-size: 20px;">
            <img src="{{ asset('img/logo1.png') }}" alt="Logo" style="height: 40px; margin-right: 10px;">
            InfoKita    
        </a>
        
        <div class="navbar-nav ms-auto">
            <a class="nav-link" href="{{ route('home') }}" style="color: #2c3e50; font-weight: {{ request()->routeIs('home') ? '600' : '500' }}; padding: 10px 20px;">Home</a>
            <a class="nav-link" href="{{ request()->routeIs('home') ? '#featured' : route('home') . '#featured' }}" style="color: #2c3e50; font-weight: 500; padding: 10px 20px;">Artikel</a>
            <div class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color: #2c3e50; font-weight: 500; padding: 10px 20px;">
                    Kategori
                </a>
                <ul class="dropdown-menu">
                    @php
                        $categories = \App\Models\kategori::all();
                    @endphp 
                    @foreach($categories as $category)
                        <li><a class="dropdown-item" href="{{ route('home') }}#categories">{{ $category->nama_kategori }}</a></li>
                    @endforeach
                </ul>
            </div>
            @guest
                <a class="nav-link" href="{{ route('login') }}" style="color: #fff; background: #2c3e50; padding: 10px 25px; border-radius: 25px; margin-left: 10px; font-weight: 600;">Login</a>
            @else
                <div class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" style="color: #2c3e50; font-weight: 500; padding: 10px 20px;">
                        {{ Auth::user()->nama }}
                    </a>
                    <ul class="dropdown-menu">
                        @if(Auth::user()->role == 'admin')
                        <li><a class="dropdown-item" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Admin</a></li>
                        @elseif(Auth::user()->role == 'guru')
                        <li><a class="dropdown-item" href="{{ route('guru.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Guru</a></li>
                        @elseif(Auth::user()->role == 'siswa')
                        <li><a class="dropdown-item" href="{{ route('siswa.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard Siswa</a></li>
                        @endif
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form id="logout-form" method="POST" action="{{ route('logout') }}" style="display: none;">
                                @csrf
                            </form>
                            <a class="dropdown-item" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="bi bi-box-arrow-right"></i> Logout</a>
                        </li>
                    </ul>
                </div>
            @endguest
        </div>
    </div>
</nav>