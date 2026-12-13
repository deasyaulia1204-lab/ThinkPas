<aside class="sidebar">

    {{-- LOGO THINKPAS --}}
    <div class="sidebar-brand">
        <img
            src="{{ asset('images/logo-thinkpas.png') }}"
            alt="Logo ThinkPas"
            class="thinkpas-logo"
        >
    </div>

    {{-- LABEL MENU --}}
    <div class="sidebar-label">
        MENU {{ auth()->user()->isAdmin() ? 'ADMINISTRATOR' : 'PETUGAS' }}
    </div>

    {{-- MENU NAVIGASI --}}
    <nav class="sidebar-menu">

        <a href="{{ route('dashboard') }}"
           class="menu-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <i class="bi bi-house-door"></i>
            <span>Dashboard</span>
        </a>

        <a href="{{ route('klien.index') }}"
           class="menu-link {{ request()->routeIs('klien.*') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Data Klien</span>
        </a>

        <a href="{{ route('jadwal.index') }}"
           class="menu-link {{ request()->routeIs('jadwal.*') ? 'active' : '' }}">
            <i class="bi bi-calendar3"></i>
            <span>Jadwal Wajib Lapor</span>
        </a>

        <a href="{{ route('pengingat.index') }}"
           class="menu-link {{ request()->routeIs('pengingat.*') ? 'active' : '' }}">
            <i class="bi bi-whatsapp"></i>
            <span>Pengingat</span>
        </a>

        <a href="{{ route('pelaporan.index') }}"
           class="menu-link {{ request()->routeIs('pelaporan.*') ? 'active' : '' }}">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Pelaporan</span>
        </a>

    </nav>

    {{-- TOMBOL KELUAR --}}
    <form action="{{ route('logout') }}"
          method="POST"
          class="sidebar-logout">
        @csrf

        <button type="submit" class="menu-link logout-link">
            <i class="bi bi-box-arrow-right"></i>
            <span>Keluar</span>
        </button>
    </form>

</aside>
