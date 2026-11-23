<aside class="sidebar d-flex flex-column justify-content-between" id="sidebarMenu">
    <div>
        <div class="sidebar-brand">
            <div class="bg-primary bg-opacity-25 p-2 rounded-circle d-flex align-items-center justify-content-center" style="width: 42px; height: 42px;">
                <i class="bi bi-cpu-fill fs-4 text-info"></i>
            </div>
            <div>
                <h5 class="mb-0 fw-bold">PCR</h5>
                <small class="text-white-50" style="font-size: 11px;">Reservasi Laboratorium</small>
            </div>
        </div>

        <ul class="nav flex-column mt-3">
            <li class="nav-item">
                <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                    <i class="bi bi-house-door-fill"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            @if((auth()->user()->role ?? 'user') === 'admin')
                <div class="sidebar-heading">Menu Administrator</div>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}#tabelReservasi">
                        <i class="bi bi-check2-square"></i>
                        <span>Persetujuan Reservasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('admin.users') ? 'active' : '' }}" href="{{ route('admin.users') }}">
                        <i class="bi bi-people-fill"></i>
                        <span>Data User / Mahasiswa</span>
                    </a>
                </li>
            @else
                <div class="sidebar-heading">Menu Pengguna</div>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalReservasi">
                        <i class="bi bi-calendar-plus"></i>
                        <span>Reservasi</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="{{ route('dashboard') }}#tabelReservasi">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" data-bs-toggle="modal" data-bs-target="#modalProfil">
                        <i class="bi bi-person-circle"></i>
                        <span>Profil</span>
                    </a>
                </li>
            @endif
        </ul>
    </div>

    <div class="p-3 border-top border-white border-opacity-10">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button type="submit" class="btn btn-outline-light w-100 d-flex align-items-center justify-content-center gap-2 rounded-3">
                <i class="bi bi-box-arrow-left"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>
</aside>
