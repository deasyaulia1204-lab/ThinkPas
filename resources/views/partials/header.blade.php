<header class="dashboard-header">

    {{-- JUDUL HALAMAN DAN BREADCRUMB --}}
    <div class="header-heading">
        <h1>@yield('page-title', 'Dashboard')</h1>

        <div class="breadcrumb-text">
            Beranda <span>/</span> @yield('breadcrumb', 'Dashboard')
        </div>
    </div>

    {{-- PROFIL PETUGAS --}}
    <div class="header-profile">

        {{-- DROPDOWN NOTIFIKASI --}}
        <div class="notification-wrapper">

            <button
                type="button"
                class="notification-button"
                id="notificationToggle"
                aria-label="Notifikasi"
                aria-expanded="false"
                aria-controls="notificationDropdown"
            >
                <i class="bi bi-bell"></i>

                @if(($jumlahBelumDibaca ?? 0) > 0)
                    <span class="notification-count">
                        {{ $jumlahBelumDibaca > 99 ? '99+' : $jumlahBelumDibaca }}
                    </span>
                @endif
            </button>

            <div class="notification-dropdown" id="notificationDropdown">

                <div class="notification-dropdown-header">
                    <div>
                        <h6>Notifikasi</h6>
                        <small>
                            {{ $jumlahBelumDibaca ?? 0 }} belum dibaca
                        </small>
                    </div>

                    @if(($jumlahBelumDibaca ?? 0) > 0)
                        <form action="{{ route('notifikasi.baca-semua') }}"
                              method="POST">
                            @csrf

                            <button type="submit" class="notification-read-all">
                                Tandai semua dibaca
                            </button>
                        </form>
                    @endif
                </div>

                <div class="notification-list">

                    @forelse(($daftarNotifikasi ?? collect()) as $notifikasi)

                        @php
                            $icon = match($notifikasi->jenis) {
                                'jadwal_hari_ini' => 'bi-calendar-check',
                                'jadwal_besok' => 'bi-calendar-plus',
                                'jadwal_terlambat' => 'bi-clock-history',
                                default => 'bi-bell'
                            };

                            $warna = match($notifikasi->jenis) {
                                'jadwal_hari_ini' => 'today',
                                'jadwal_besok' => 'upcoming',
                                'jadwal_terlambat' => 'late',
                                default => 'default'
                            };
                        @endphp

                        <form
                            action="{{ route('notifikasi.dibaca', $notifikasi->id) }}"
                            method="POST"
                            class="notification-item-form"
                        >
                            @csrf

                            <button
                                type="submit"
                                class="notification-item {{ $notifikasi->dibaca_pada ? 'is-read' : 'is-unread' }}"
                            >
                                <span class="notification-item-icon {{ $warna }}">
                                    <i class="bi {{ $icon }}"></i>
                                </span>

                                <span class="notification-item-content">
                                    <strong>{{ $notifikasi->judul }}</strong>

                                    <span class="notification-message">
                                        {{ $notifikasi->pesan }}
                                    </span>

                                    <small>
                                        {{ $notifikasi->created_at->diffForHumans() }}
                                    </small>
                                </span>

                                @if(!$notifikasi->dibaca_pada)
                                    <span class="notification-unread-dot"></span>
                                @endif
                            </button>
                        </form>

                    @empty

                        <div class="notification-empty">
                            <i class="bi bi-bell-slash"></i>
                            <strong>Belum ada notifikasi</strong>
                            <span>Informasi jadwal akan muncul di sini.</span>
                        </div>

                    @endforelse

                </div>

                <div class="notification-dropdown-footer">
                    <span>ThinkPas · Pengingat Wajib Lapor</span>
                </div>

            </div>
        </div>

        {{-- DROPDOWN PROFIL --}}
        <div class="profile-dropdown-wrapper">

            <button
                type="button"
                class="profile-info profile-dropdown-toggle"
                id="profileToggle"
                aria-expanded="false"
                aria-controls="profileDropdown"
            >

                <div class="profile-avatar">
                    <i class="bi bi-person-circle"></i>
                </div>

                <div class="profile-text">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>Petugas Bapas</small>
                </div>

                <i class="bi bi-chevron-down profile-chevron"></i>

            </button>

            {{-- ISI DROPDOWN PROFIL --}}
            <div class="profile-dropdown-menu" id="profileDropdown">

                <div class="profile-dropdown-heading">
                    <strong>{{ Auth::user()->name }}</strong>
                    <small>
                        {{ Auth::user()->isAdmin() ? 'Administrator' : 'Petugas' }}
                    </small>
                </div>

                <div class="profile-dropdown-divider"></div>

                {{-- MANAJEMEN AKUN KHUSUS ADMIN --}}
                @if(Auth::user()->isAdmin())

                    <a href="{{ route('akun.index') }}"
                       class="profile-dropdown-item {{ request()->routeIs('akun.*') ? 'active' : '' }}">
                        <i class="bi bi-person-gear"></i>
                        <span>Manajemen Akun</span>
                    </a>

                @endif

                {{-- PROFIL SAYA AKAN DITAMBAHKAN NANTI --}}

                <div class="profile-dropdown-divider"></div>

                {{-- KELUAR --}}
                <form action="{{ route('logout') }}" method="POST">
                    @csrf

                    <button type="submit"
                            class="profile-dropdown-item profile-logout">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Keluar</span>
                    </button>
                </form>

            </div>

        </div>

    </div>

</header>

{{-- JAVASCRIPT DROPDOWN --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    // DROPDOWN NOTIFIKASI
    const notificationToggle = document.getElementById('notificationToggle');
    const notificationDropdown = document.getElementById('notificationDropdown');

    // DROPDOWN PROFIL
    const profileToggle = document.getElementById('profileToggle');
    const profileDropdown = document.getElementById('profileDropdown');

    function closeDropdowns() {

        if (notificationDropdown) {
            notificationDropdown.classList.remove('show');
            notificationToggle.setAttribute('aria-expanded', 'false');
        }

        if (profileDropdown) {
            profileDropdown.classList.remove('show');
            profileToggle.setAttribute('aria-expanded', 'false');
        }

    }

    // KLIK NOTIFIKASI
    if (notificationToggle && notificationDropdown) {

        notificationToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = notificationDropdown.classList.contains('show');

            closeDropdowns();

            if (!isOpen) {
                notificationDropdown.classList.add('show');
                notificationToggle.setAttribute('aria-expanded', 'true');
            }
        });

        notificationDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

    }

    // KLIK PROFIL
    if (profileToggle && profileDropdown) {

        profileToggle.addEventListener('click', function (event) {
            event.stopPropagation();

            const isOpen = profileDropdown.classList.contains('show');

            closeDropdowns();

            if (!isOpen) {
                profileDropdown.classList.add('show');
                profileToggle.setAttribute('aria-expanded', 'true');
            }
        });

        profileDropdown.addEventListener('click', function (event) {
            event.stopPropagation();
        });

    }

    // KLIK DI LUAR DROPDOWN
    document.addEventListener('click', function () {
        closeDropdowns();
    });

    // TOMBOL ESCAPE
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            closeDropdowns();
        }
    });

});
</script>
