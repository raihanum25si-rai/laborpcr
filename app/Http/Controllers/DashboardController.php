<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Reservasi;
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

    public function index()
    {
        $user = Auth::user();
        $role = $user->role ?? 'user';

        $laboratorium = session(
            'laboratorium',
            $this->getDefaultLabs()
        );

        // Ambil reservasi dari database MySQL
        $query = Reservasi::with('user')->latest();

        // User hanya melihat reservasi miliknya
        if ($role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        $reservasi = $query->get()->map(function ($item) {
            return [
                'id' => $item->id,
                'pemohon' => $item->user->name ?? '-',
                'lab' => $item->lab,
                'tanggal' => $item->tanggal,
                'jam' => substr($item->jam_mulai, 0, 5)
                    . ' - ' .
                    substr($item->jam_selesai, 0, 5),
                'keperluan' => $item->keperluan,
                'status' => $item->status,
            ];
        })->toArray();

        return view('admin.dashboard', compact(
            'user',
            'role',
            'laboratorium',
            'reservasi'
        ));
    }

    // User: Mengajukan reservasi
    public function storeReservasi(Request $request)
    {
        $request->validate([
            'lab_nama' => 'required|string',
            'tanggal' => 'required|date|after_or_equal:today',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan' => 'required|string|max:255',
        ]);

        Reservasi::create([
            'user_id' => Auth::id(),
            'lab' => $request->lab_nama,
            'tanggal' => $request->tanggal,
            'jam_mulai' => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan' => $request->keperluan,
            'status' => 'Menunggu',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan reservasi berhasil dikirim!');
    }

    // Admin: Menyetujui atau menolak reservasi
    public function updateStatusReservasi(Request $request, int $id)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
        ]);

        $reservasi = Reservasi::findOrFail($id);

        $reservasi->update([
            'status' => $request->status,
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Status reservasi berhasil diperbarui.');
    }

    // Admin: Mengubah status laboratorium
    public function toggleLabStatus(int $index)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $laboratorium = session(
            'laboratorium',
            $this->getDefaultLabs()
        );

        if (isset($laboratorium[$index])) {
            $laboratorium[$index]['status'] =
                $laboratorium[$index]['status'] === 'Tersedia'
                ? 'Digunakan'
                : 'Tersedia';

            session(['laboratorium' => $laboratorium]);
        }

        return redirect()->route('dashboard')
            ->with('success', 'Status laboratorium berhasil diubah.');
    }

    // Admin: Melihat seluruh pengguna
    public function users()
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $users = User::latest()->get();

        return view('admin.users', compact('users'));
    }

    // Admin: Menambahkan pengguna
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

        return redirect()->route('admin.users')
            ->with('success', 'Akun pengguna berhasil ditambahkan.');
    }

    // Admin: Menghapus pengguna
    public function destroyUser($id)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        if (Auth::id() != $id) {
            User::findOrFail($id)->delete();
        }

        return redirect()->route('admin.users')
            ->with('success', 'Akun pengguna berhasil dihapus.');
    }
}
