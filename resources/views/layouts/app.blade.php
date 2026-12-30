<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Informasi Arsip Surat Sekolah')</title>
    <link rel="icon" href="{{ asset('images/logo-sdn-kencana-indah-02.webp') }}" type="image/webp">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
</head>
<body>
    <div class="app-wrapper">
        {{-- Sidebar Desktop --}}
        <aside class="app-sidebar d-none d-lg-flex">
            @include('layouts.partials.sidebar-content')
        </aside>

        {{-- Sidebar Mobile Offcanvas --}}
        <div class="offcanvas offcanvas-start app-sidebar text-white d-lg-none" tabindex="-1" id="mobileSidebar" aria-labelledby="mobileSidebarLabel">
            <div class="offcanvas-header border-bottom border-white border-opacity-25">
                <div class="d-flex align-items-center gap-2">
                    <span class="rounded bg-white p-1 d-inline-flex align-items-center justify-content-center">
                        <img src="{{ asset('images/logo-sdn-kencana-indah-02.webp') }}" alt="Logo SDN Kencana Indah 02" style="width: 24px; height: 24px; object-fit: contain;">
                    </span>
                    <h6 class="offcanvas-title fw-bold mb-0" id="mobileSidebarLabel">SDN Kencana Indah 02</h6>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button>
            </div>
            <div class="offcanvas-body p-0 d-flex flex-column">
                @include('layouts.partials.sidebar-content', ['hideHeader' => true])
            </div>
        </div>

        <div class="app-main">
            {{-- Top Navbar --}}
            <header class="app-navbar d-flex align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-2">
                    <button class="btn btn-outline-primary btn-sm d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#mobileSidebar" aria-controls="mobileSidebar">
                        <i class="bi bi-list fs-5"></i>
                    </button>
                    <div>
                        <h1 class="h5 mb-0 fw-bold text-dark">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-subtitle')
                            <div class="small text-muted">@yield('page-subtitle')</div>
                        @endif
                    </div>
                </div>

                <div class="d-flex align-items-center gap-3">
                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle d-none d-sm-inline-flex align-items-center gap-1 py-2 px-3">
                        <i class="bi bi-calendar3"></i>
                        {{ now()->translatedFormat('d M Y') }}
                    </span>
                    <div class="d-flex align-items-center gap-2">
                        <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center fw-semibold" style="width: 36px; height: 36px;">
                            {{ strtoupper(substr(auth()->user()->name ?? 'P', 0, 1)) }}
                        </div>
                        <div class="d-none d-md-block lh-sm">
                            <div class="fw-semibold small text-dark d-flex align-items-center gap-1">
                                <span>{{ auth()->user()->name ?? 'Petugas' }}</span>
                                <span class="badge {{ auth()->user()?->isAdmin() ? 'bg-primary' : 'bg-info text-dark' }}" style="font-size: 0.65rem;">
                                    {{ strtoupper(auth()->user()->role ?? 'USER') }}
                                </span>
                            </div>
                            <div class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email ?? '' }}</div>
                        </div>
                    </div>
                </div>
            </header>

            {{-- Main Content --}}
            <main class="app-content">
                <x-alert />
                @yield('content')
            </main>

            <footer class="bg-white border-top px-4 py-2 text-muted small d-flex justify-content-between flex-wrap gap-2">
                <span>Sistem Informasi Arsip Surat Sekolah</span>
                <span>&copy; {{ date('Y') }} Tata Usaha Sekolah</span>
            </footer>
        </div>
    </div>

    <x-delete-modal />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const deleteModal = document.getElementById('deleteConfirmModal');
            if (!deleteModal) return;

            deleteModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                if (!button) return;

                const actionUrl = button.getAttribute('data-delete-url');
                const targetName = button.getAttribute('data-delete-name') || 'Data surat ini';

                const form = document.getElementById('deleteConfirmForm');
                const label = document.getElementById('deleteTargetName');
                if (form && actionUrl) form.setAttribute('action', actionUrl);
                if (label) label.textContent = targetName;
            });
        });
    </script>
    @stack('scripts')
</body>
</html>
