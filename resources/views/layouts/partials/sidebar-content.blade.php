@if (empty($hideHeader))
    <div class="sidebar-brand d-flex align-items-center gap-3">
        <div class="sidebar-brand-icon bg-white p-1">
            <img src="{{ asset('images/logo-sdn-kencana-indah-02.webp') }}" alt="Logo SDN Kencana Indah 02" style="width: 32px; height: 32px; object-fit: contain;">
        </div>
        <div class="lh-sm">
            <div class="fw-bold">Arsip &amp; Dokumen</div>
            <div class="small text-white-50">SDN Kencana Indah 02</div>
        </div>
    </div>
@endif

<nav class="sidebar-nav p-3 flex-grow-1 d-flex flex-column justify-content-between">
    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </li>

        @if (auth()->user()?->isAdmin())
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-masuk.*') ? 'active' : '' }}" href="{{ route('surat-masuk.index') }}">
                    <i class="bi bi-envelope-arrow-down"></i>
                    <span>Arsip Surat Masuk</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('surat-keluar.*') ? 'active' : '' }}" href="{{ route('surat-keluar.index') }}">
                    <i class="bi bi-envelope-arrow-up"></i>
                    <span>Arsip Surat Keluar</span>
                </a>
            </li>
            @if (Route::has('admin.pengumpulan.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.pengumpulan.*') ? 'active' : '' }}" href="{{ route('admin.pengumpulan.index') }}">
                        <i class="bi bi-folder-check"></i>
                        <span>Pengumpulan Dokumen</span>
                    </a>
                </li>
            @endif
            @if (Route::has('admin.monitoring.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.monitoring.*') ? 'active' : '' }}" href="{{ route('admin.monitoring.index') }}">
                        <i class="bi bi-clipboard2-data"></i>
                        <span>Monitoring Guru</span>
                    </a>
                </li>
            @endif
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('admin.guru.*') ? 'active' : '' }}" href="{{ route('admin.guru.index') }}">
                    <i class="bi bi-people"></i>
                    <span>Manajemen Guru</span>
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('laporan.*') ? 'active' : '' }}" href="{{ route('laporan.index') }}">
                    <i class="bi bi-file-earmark-spreadsheet"></i>
                    <span>Laporan</span>
                </a>
            </li>
        @elseif (auth()->user()?->isGuru())
            @if (Route::has('guru.pengumpulan.index'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.pengumpulan.*') ? 'active' : '' }}" href="{{ route('guru.pengumpulan.index') }}">
                        <i class="bi bi-cloud-arrow-up"></i>
                        <span>Pengumpulan Dokumen</span>
                    </a>
                </li>
            @endif
            @if (Route::has('guru.riwayat'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.riwayat') ? 'active' : '' }}" href="{{ route('guru.riwayat') }}">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Pengumpulan</span>
                    </a>
                </li>
            @endif
            @if (Route::has('guru.profil.edit'))
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('guru.profil.*') ? 'active' : '' }}" href="{{ route('guru.profil.edit') }}">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
            @endif
        @endif
    </ul>

    <div class="pt-3 border-top border-white border-opacity-25">
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="sidebar-logout-btn">
                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</nav>
