<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container">
    <a class="navbar-brand" href="{{ url('/') }}">Online Shop</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item">
          <a class="nav-link {{ Request::is('/') ? 'active' : '' }}" href="{{ url('/') }}">Beranda</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('produk') ? 'active' : '' }}" href="{{ url('/produk') }}">Produk</a>
        </li>
        <li class="nav-item">
          <a class="nav-link {{ Request::is('keranjang') ? 'active' : '' }}" href="{{ url('/keranjang') }}">Keranjang</a>
        </li>
        {{-- Tautan Manajemen Produk (Hanya Admin) --}}
        @if(Auth::check() && Auth::user()->role === 'admin')
        <li class="nav-item">
          <a class="nav-link {{ Request::is('products*') ? 'active' : '' }}" href="{{ route('products.index') }}">Manajemen Produk</a>
        </li>
        @endif
        
        @if(Auth::check())
        <li class="nav-item dropdown">
          {{-- Tombol Dropdown --}}
          <a class="nav-link dropdown-toggle" href="#" id="profileDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            {{ Auth::user()->name }}
          </a>
          <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="profileDropdown">
            
            {{-- 1. Tautan Profile Pribadi (Sudah diperbaiki menggunakan route('profile')) --}}
            <li><a class="dropdown-item" href="{{ route('profile') }}">Profil Saya</a></li>

            {{-- 2. Tautan Manajemen Pengguna (Hanya Admin) --}}
            @if(Auth::user()->role === 'admin')
            <li><a class="dropdown-item text-success fw-bold" href="{{ route('admin.users.index') }}">Manajemen Pengguna (Admin)</a></li>
            @endif
            
            <li><hr class="dropdown-divider"></li>
            
            {{-- 3. Form Logout --}}
            <li>
              <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="dropdown-item" type="submit">Keluar (Logout)</button>
              </form>
            </li>
          </ul>
        </li>
        @else
        <li class="nav-item">
          <a class="nav-link {{ Request::is('login') ? 'active' : '' }}" href="{{ url('/login') }}">Login</a>
        </li>
        @endif
      </ul>
    </div>
  </div>
</nav>
