@extends('layouts.admin.app')

@section('title', 'Dashboard')

@section('content')

    {{-- Pesan Sukses --}}
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-check-circle-fill me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan error --}}
    @if (session('error'))
        <div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm" role="alert">
            <i class="bi bi-exclamation-circle-fill me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- Pesan validasi --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Banner Sapaan -->
    <div class="card card-custom p-4 mb-4">
        <div class="row align-items-center g-3">
            <div class="col-md-8 d-flex align-items-center gap-3">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0b2545&color=fff&size=80"
                    alt="Foto Profil" class="rounded-circle shadow-sm border border-3 border-light" width="76"
                    height="76">

                <div>
                    <span class="text-muted small d-block">Selamat datang,</span>
                    <h3 class="fw-bold mb-1 text-dark">{{ $user->name }}!</h3>
                    <p class="text-muted mb-0 small">
                        @if ($role === 'admin')
                            Kelola status ketersediaan laboratorium, pengguna, dan persetujuan reservasi mahasiswa.
                        @else
                            Pantau ketersediaan ruang laboratorium PCR dan ajukan jadwal penggunaanmu.
                        @endif
                    </p>
                </div>
            </div>

            <div class="col-md-4 text-md-end">
                @if ($role === 'admin')
                    <a href="{{ route('admin.users') }}" class="btn btn-primary rounded-3 px-4 py-2">
                        <i class="bi bi-people me-1"></i> Kelola Pengguna
                    </a>
                @else
                    <button class="btn btn-primary rounded-3 px-4 py-2" data-bs-toggle="modal"
                        data-bs-target="#modalReservasi">
                        <i class="bi bi-plus-circle me-1"></i> Buat Reservasi
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Ringkasan Statistik -->
    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
                <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                    <i class="bi bi-building fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Total Laboratorium</small>
                    <h5 class="fw-bold mb-0">{{ count($laboratorium) }} Ruangan</h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
                <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                    <i class="bi bi-check-circle fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">Lab Tersedia</small>
                    <h5 class="fw-bold mb-0">
                        {{ collect($laboratorium)->where('status', 'Tersedia')->count() }} Ruangan
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-custom p-3 d-flex flex-row align-items-center gap-3">
                <div class="bg-warning bg-opacity-10 text-warning p-3 rounded-3">
                    <i class="bi bi-hourglass-split fs-4"></i>
                </div>
                <div>
                    <small class="text-muted d-block">
                        {{ $role === 'admin' ? 'Total Pengajuan Masuk' : 'Riwayat Reservasi Kamu' }}
                    </small>
                    <h5 class="fw-bold mb-0">{{ count($reservasi) }} Data</h5>
                </div>
            </div>
        </div>

    </div>

    <!-- Informasi Laboratorium -->
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="fw-bold mb-0">Informasi Laboratorium</h5>
        <span class="text-muted small">Politeknik Caltex Riau</span>
    </div>

    <div class="row g-4 mb-5">

        @foreach ($laboratorium as $idx => $lab)
            <div class="col-md-4">
                <div class="card lab-card h-100">

                    <div class="position-relative">
                        <img src="{{ $lab['gambar'] ?? asset('images/laboratorium.svg') }}"
                            alt="{{ $lab['nama'] ?? 'Laboratorium' }}">

                        <span
                            class="badge position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill
                            {{ $lab['status'] === 'Tersedia' ? 'bg-success' : 'bg-secondary' }}">
                            {{ $lab['status'] }}
                        </span>
                    </div>

                    <div class="card-body d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <h5 class="fw-bold mb-0">{{ $lab['nama'] }}</h5>
                                <small class="text-primary fw-semibold">{{ $lab['kode'] }}</small>
                            </div>

                            <p class="text-muted small mb-1">
                                <i class="bi bi-people me-1"></i>
                                Kapasitas: {{ $lab['kapasitas'] }}
                            </p>

                            <p class="text-muted small mb-3">
                                <i class="bi bi-tools me-1"></i>
                                {{ $lab['fasilitas'] }}
                            </p>
                        </div>

                        @if ($role === 'admin')
                            <form action="{{ route('admin.lab.toggle', $idx) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-outline-primary w-100 rounded-3 btn-sm py-2">
                                    <i class="bi bi-arrow-repeat me-1"></i>
                                    Ubah Status Lab
                                </button>
                            </form>
                        @else
                            <button type="button" onclick="pilihLab('{{ $lab['nama'] }}')"
                                class="btn btn-primary w-100 rounded-3 btn-sm py-2" data-bs-toggle="modal"
                                data-bs-target="#modalReservasi">

                                <i class="bi bi-calendar-check me-1"></i>
                                Reservasi Lab Ini
                            </button>
                        @endif


                    </div>
                </div>
            </div>
        @endforeach

    </div>


    <!-- Tabel Reservasi -->
    <div class="card card-custom p-4" id="tabelReservasi">

        <h5 class="fw-bold mb-3">
            {{ $role === 'admin' ? 'Daftar Pengajuan Reservasi Masuk' : 'Riwayat Reservasi Kamu' }}
        </h5>

        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">

                <thead class="table-light">
                    <tr>
                        <th>Pemohon</th>
                        <th>Laboratorium</th>
                        <th>Tanggal & Waktu</th>
                        <th>Keperluan</th>
                        <th>Status</th>

                        @if ($role === 'admin')
                            <th class="text-end">Aksi Admin</th>
                        @endif
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reservasi as $item)
                        <tr>

                            <!-- Nama Pemohon -->
                            <td class="fw-semibold">
                                {{ $item->user->name ?? '-' }}
                            </td>

                            <!-- Nama Laboratorium -->
                            <td>
                                {{ $item->lab }}
                            </td>

                            <!-- Tanggal dan Waktu -->
                            <td>
                                <span class="d-block small fw-medium">
                                    {{ $item->tanggal }}
                                </span>

                                <span class="text-muted small">
                                    {{ substr($item->jam_mulai, 0, 5) }}
                                    -
                                    {{ substr($item->jam_selesai, 0, 5) }}
                                </span>
                            </td>

                            <!-- Keperluan -->
                            <td class="small text-muted">
                                {{ $item->keperluan }}
                            </td>

                            <!-- Status -->
                            <td>
                                @if ($item->status === 'Disetujui')
                                    <span class="badge bg-success">
                                        Disetujui
                                    </span>
                                @elseif ($item->status === 'Ditolak')
                                    <span class="badge bg-danger">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="badge bg-warning text-dark">
                                        Menunggu
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi Admin -->
                            @if ($role === 'admin')
                                <td class="text-end">

                                    @if ($item->status === 'Menunggu')
                                        <form action="{{ route('admin.reservasi.status', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf

                                            <input type="hidden" name="status" value="Disetujui">

                                            <button type="submit" class="btn btn-success btn-sm">
                                                <i class="bi bi-check-lg"></i>
                                            </button>
                                        </form>

                                        <form action="{{ route('admin.reservasi.status', $item->id) }}" method="POST"
                                            class="d-inline">
                                            @csrf

                                            <input type="hidden" name="status" value="Ditolak">

                                            <button type="submit" class="btn btn-danger btn-sm">
                                                <i class="bi bi-x-lg"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">
                                            Selesai
                                        </span>
                                    @endif

                                </td>
                            @endif

                        </tr>

                    @empty
                        <tr>
                            <td colspan="{{ $role === 'admin' ? 6 : 5 }}" class="text-center text-muted py-4">
                                Belum ada data reservasi.
                            </td>
                        </tr>
                    @endforelse

                </tbody>

            </table>
        </div>
    </div>

    <!-- Modal Reservasi -->
    @if ($role !== 'admin')
        <div class="modal fade" id="modalReservasi" tabindex="-1" aria-hidden="true">

            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 rounded-4 shadow">

                    <div class="modal-header border-bottom-0 pb-0">
                        <h5 class="modal-title fw-bold">
                            Form Reservasi Laboratorium
                        </h5>

                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>

                    <form action="{{ route('reservasi.store') }}" method="POST">
                        @csrf

                        <div class="modal-body">

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Pilih Laboratorium
                                </label>

                                <select name="lab_nama" id="selectLabModal" class="form-select rounded-3" required>
                                    <option value="Lab Komputer">Lab Komputer (LAB-301)</option>
                                    <option value="Lab Jaringan">Lab Jaringan (LAB-302)</option>
                                    <option value="Lab Multimedia">Lab Multimedia (LAB-305)</option>
                                </select>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Tanggal Penggunaan
                                </label>

                                <input type="date" name="tanggal" class="form-control rounded-3" required>
                            </div>

                            <div class="row g-2 mb-3">

                                <div class="col-6">
                                    <label class="form-label small fw-semibold">
                                        Jam Mulai
                                    </label>

                                    <input type="time" name="jam_mulai" class="form-control rounded-3" required>
                                </div>

                                <div class="col-6">
                                    <label class="form-label small fw-semibold">
                                        Jam Selesai
                                    </label>

                                    <input type="time" name="jam_selesai" class="form-control rounded-3" required>
                                </div>

                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold">
                                    Keperluan
                                </label>

                                <textarea name="keperluan" rows="2" class="form-control rounded-3"
                                    placeholder="Contoh: Praktikum Pemrograman Web" required></textarea>
                            </div>

                        </div>

                        <div class="modal-footer border-top-0 pt-0">
                            <button type="button" class="btn btn-light rounded-3" data-bs-dismiss="modal">
                                Batal
                            </button>

                            <button type="submit" class="btn btn-primary rounded-3 px-4">
                                Kirim Pengajuan
                            </button>
                        </div>

                    </form>

                </div>
            </div>
        </div>
    @endif

    <!-- Modal Profil -->
    <div class="modal fade" id="modalProfil" tabindex="-1" aria-hidden="true">

        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 rounded-4 shadow">

                <div class="modal-header border-bottom-0">
                    <h5 class="modal-title fw-bold">Profil Pengguna</h5>

                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body text-center pb-4">

                    <img src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=0b2545&color=fff&size=90"
                        class="rounded-circle mb-3" width="84" height="84">

                    <h5 class="fw-bold mb-1">{{ $user->name }}</h5>

                    <p class="text-muted small mb-2">
                        {{ $user->email }}
                    </p>

                    <span class="badge bg-primary rounded-pill px-3 py-2 text-uppercase">
                        {{ $role }}
                    </span>

                </div>

            </div>
        </div>
    </div>

@endsection
