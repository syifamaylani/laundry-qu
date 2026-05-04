<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Laundry-Qu</title>

    {{-- AdminLTE --}}
    <link rel="stylesheet" href="{{ asset('AdminLTE-4.0.0-rc7/dist/css/adminlte.min.css') }}">
    <link rel="stylesheet" href="{{ asset('adminlte/plugins/fontawesome-free/css/all.min.css') }}">

    {{-- Bootstrap Icons (biar sama kayak layout bawah) --}}
    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

</head>

<body class="layout-fixed sidebar-expand-lg bg-body-tertiary">

<div class="app-wrapper">

    {{-- ================= NAVBAR ================= --}}
    <nav class="app-header navbar navbar-expand bg-white shadow-sm">
        <div class="container-fluid">

            {{-- Sidebar toggle --}}
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link" data-lte-toggle="sidebar" href="#">
                        <i class="bi bi-list"></i>
                    </a>
                </li>

                <li class="nav-item d-none d-md-block">
                    <span class="nav-link text-muted">Laundry-Qu</span>
                </li>
            </ul>

        </div>
    </nav>

    {{-- ================= SIDEBAR ================= --}}
    <aside class="app-sidebar bg-dark shadow" data-bs-theme="dark">

        {{-- BRAND --}}
        <div class="sidebar-brand p-3">
            <a href="/admin" class="text-white text-decoration-none fw-bold">
                🧺 Laundry-Qu
            </a>
        </div>

        {{-- MENU --}}
        <div class="sidebar-wrapper">

            <nav>
                <ul class="nav sidebar-menu flex-column">

                    <li class="nav-item">
                        <a href="/admin"
                           class="nav-link {{ request()->is('admin') ? 'active' : '' }}">
                            <i class="nav-icon bi bi-speedometer2"></i>
                            <p>Dashboard</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/pelanggan" class="nav-link">
                            <i class="nav-icon bi bi-people"></i>
                            <p>Pelanggan</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/paket" class="nav-link">
                            <i class="nav-icon bi bi-box"></i>
                            <p>Paket</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/petugas" class="nav-link">
                            <i class="nav-icon bi bi-person-badge"></i>
                            <p>Petugas</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/status" class="nav-link">
                            <i class="nav-icon bi bi-check-circle"></i>
                            <p>Status</p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="/transaksi" class="nav-link">
                            <i class="nav-icon bi bi-receipt"></i>
                            <p>Transaksi</p>
                        </a>
                    </li>

                </ul>
            </nav>

        </div>
    </aside>

    {{-- ================= CONTENT ================= --}}
    <main class="app-main">

        <div class="app-content-header">
            <div class="container-fluid">
                <h3>@yield('title')</h3>
            </div>
        </div>

        <div class="app-content">
            <div class="container-fluid">

                @yield('content')

            </div>
        </div>

    </main>

</div>

{{-- JS --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="{{ asset('AdminLTE-4.0.0-rc7/dist/js/adminlte.min.js') }}"></script>

</body>
</html>