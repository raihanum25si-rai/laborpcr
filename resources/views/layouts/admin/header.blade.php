<header class="bg-white border-bottom px-4 py-3 d-flex justify-content-between align-items-center sticky-top">
    <div class="d-flex align-items-center gap-3">
        <button class="btn btn-light d-lg-none" id="sidebarToggle">
            <i class="bi bi-list fs-5"></i>
        </button>
        <h4 class="mb-0 fw-bold text-dark">@yield('title', 'Dashboard')</h4>
    </div>

    <div class="d-flex align-items-center gap-3">
        <span class="badge rounded-pill {{ (auth()->user()->role ?? 'user') === 'admin' ? 'bg-danger' : 'bg-primary' }} px-3 py-2">
            <i class="bi bi-shield-check me-1"></i>
            {{ (auth()->user()->role ?? 'user') === 'admin' ? 'Administrator' : 'Pengguna' }}
        </span>

        <div class="dropdown">
            <button class="btn btn-light position-relative rounded-circle p-2" data-bs-toggle="dropdown">
                <i class="bi bi-bell-fill text-dark"></i>
                <span class="position-absolute top-0 start-100 translate-middle p-1 bg-danger border border-light rounded-circle"></span>
            </button>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 p-2" style="width: 260px;">
                <li class="dropdown-header fw-bold text-dark">Notifikasi</li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <span class="dropdown-item-text small text-muted">
                        Selamat datang di Sistem Reservasi Lab PCR.
                    </span>
                </li>
            </ul>
        </div>
    </div>
</header>
