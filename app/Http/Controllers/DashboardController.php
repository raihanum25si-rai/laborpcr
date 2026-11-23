<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class DashboardController extends Controller
{
    private function getDefaultLabs(): array
    {
        return [
            [
                'nama' => 'Lab Komputer',
                'kode' => 'LAB-301',
                'kapasitas' => '40 PC',
                'status' => 'Tersedia',
                'fasilitas' => 'Core i7, RAM 16GB, Proyektor',
            ],
            [
                'nama' => 'Lab Jaringan',
                'kode' => 'LAB-302',
                'kapasitas' => '32 PC',
                'status' => 'Digunakan',
                'fasilitas' => 'Cisco Router, Mikrotik, Rack Server',
            ],
            [
                'nama' => 'Lab Multimedia',
                'kode' => 'LAB-305',
                'kapasitas' => '30 PC',
                'status' => 'Tersedia',
                'fasilitas' => 'iMac, Adobe Creative Cloud, Studio Audio',
            ],
        ];
    }

    private function getDefaultReservasi(): array
    {
        return [
            [
                'pemohon' => 'Raihanum Faiza',
                'lab' => 'Lab Komputer',
                'tanggal' => '2026-11-24',
                'jam' => '08:00 - 10:00',
                'keperluan' => 'Praktikum Web',
                'status' => 'Disetujui',
            ],
            [
                'pemohon' => 'Ahmad Fauzi',
                'lab' => 'Lab Jaringan',
                'tanggal' => '2026-11-24',
                'jam' => '10:00 - 12:00',
                'keperluan' => 'Konfigurasi Routing OSPF',
                'status' => 'Menunggu',
            ],
        ];
    }

    public function index()
    {
        $user = Auth::user();
        $role = $user->role ?? 'user';

        $laboratorium = session('laboratorium', $this->getDefaultLabs());
        $reservasi = session('reservasi', $this->getDefaultReservasi());

        // Jika role adalah user, filter riwayat miliknya sendiri
        if ($role !== 'admin') {
            $reservasi = array_values(array_filter($reservasi, function ($item) use ($user) {
                return $item['pemohon'] === $user->name;
            }));
        }

        return view('admin.dashboard', compact('user', 'role', 'laboratorium', 'reservasi'));
    }

    // Fungsi Pengguna: Ajukan Reservasi Baru
    public function storeReservasi(Request $request)
    {
        $request->validate([
            'lab_nama' => 'required|string',
            'tanggal' => 'required|date',
            'jam_mulai' => 'required',
            'jam_selesai' => 'required',
            'keperluan' => 'required|string|max:255',
        ]);

        $reservasi = session('reservasi', $this->getDefaultReservasi());

        array_unshift($reservasi, [
            'pemohon' => Auth::user()->name,
            'lab' => $request->lab_nama,
            'tanggal' => $request->tanggal,
            'jam' => $request->jam_mulai . ' - ' . $request->jam_selesai,
            'keperluan' => $request->keperluan,
            'status' => 'Menunggu',
        ]);

        session(['reservasi' => $reservasi]);

        return redirect()->route('dashboard')->with('success', 'Pengajuan reservasi ' . $request->lab_nama . ' berhasil dikirim!');
    }

    // Fungsi Admin: Setujui atau Tolak Reservasi
    public function updateStatusReservasi(Request $request, int $index)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $reservasi = session('reservasi', $this->getDefaultReservasi());

        if (isset($reservasi[$index])) {
            $reservasi[$index]['status'] = $request->input('status', 'Disetujui');
            session(['reservasi' => $reservasi]);
        }

        return redirect()->route('dashboard')->with('success', 'Status pengajuan reservasi berhasil diperbarui.');
    }

    // Fungsi Admin: Ubah Status Ketersediaan Lab (Tersedia / Digunakan)
    public function toggleLabStatus(int $index)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $laboratorium = session('laboratorium', $this->getDefaultLabs());

        if (isset($laboratorium[$index])) {
            $laboratorium[$index]['status'] = $laboratorium[$index]['status'] === 'Tersedia' ? 'Digunakan' : 'Tersedia';
            session(['laboratorium' => $laboratorium]);
        }

        return redirect()->route('dashboard')->with('success', 'Status ketersediaan laboratorium berhasil diubah.');
    }

    // Fungsi Admin: Halaman Kelola Data Pengguna (Database SQLite)
    public function users()
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function storeUser(Request $request)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,user',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('admin.users')->with('success', 'Akun pengguna baru berhasil ditambahkan.');
    }

    public function destroyUser($id)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        if (Auth::id() != $id) {
            User::findOrFail($id)->delete();
        }

        return redirect()->route('admin.users')->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
