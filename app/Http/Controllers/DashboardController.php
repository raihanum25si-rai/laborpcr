<?php
namespace App\Http\Controllers;

use App\Models\Reservasi;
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
                'nama'      => 'Lab Komputer',
                'kode'      => 'LAB-301',
                'kapasitas' => '40 PC',
                'status'    => 'Tersedia',
                'fasilitas' => 'Core i7, RAM 16GB, Proyektor',
            ],
            [
                'nama'      => 'Lab Jaringan',
                'kode'      => 'LAB-302',
                'kapasitas' => '32 PC',
                'status'    => 'Digunakan',
                'fasilitas' => 'Cisco Router, Mikrotik, Rack Server',
            ],
            [
                'nama'      => 'Lab Multimedia',
                'kode'      => 'LAB-305',
                'kapasitas' => '30 PC',
                'status'    => 'Tersedia',
                'fasilitas' => 'iMac, Adobe Creative Cloud, Studio Audio',
            ],
        ];
    }

    public function index(Request $request)
    {
        $user = Auth::user();
        $role = $user->role ?? 'user';

        $laboratorium = session(
            'laboratorium',
            $this->getDefaultLabs()
        );

        // Mengambil data reservasi
        $query = Reservasi::with('user')->latest();

        // User hanya melihat reservasi miliknya
        if ($role !== 'admin') {
            $query->where('user_id', $user->id);
        }

        // Search berdasarkan nama, lab, dan keperluan
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->where('lab', 'like', "%$search%")
                    ->orWhere('keperluan', 'like', "%$search%")
                    ->orWhereHas('user', function ($u) use ($search) {
                        $u->where('name', 'like', "%$search%");
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Menghitung seluruh data
        $totalReservasi = (clone $query)->count();

        // Menampilkan 10 data setiap halaman
        $reservasi = $query->paginate(10)->withQueryString();

        return view('admin.dashboard', compact(
            'user',
            'role',
            'laboratorium',
            'reservasi',
            'totalReservasi'
        ));
    }

    // User: Mengajukan reservasi
    public function storeReservasi(Request $request)
    {
        $request->validate([
            'lab_nama'    => 'required|in:Lab Komputer,Lab Jaringan,Lab Multimedia',
            'tanggal'     => 'required|date|after_or_equal:today',
            'jam_mulai'   => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
            'keperluan'   => 'required|string|max:255',
        ]);

        $bentrok = Reservasi::where('lab', $request->lab_nama)
            ->where('tanggal', $request->tanggal)
            ->where('status', 'Disetujui')
            ->where('jam_mulai', '<', $request->jam_selesai)
            ->where('jam_selesai', '>', $request->jam_mulai)
            ->exists();

        if ($bentrok) {
            return back()
                ->withErrors([
                    'jam_mulai' => 'Jadwal laboratorium sudah digunakan pada waktu tersebut.',
                ])
                ->withInput();
        }

        Reservasi::create([
            'user_id'     => Auth::id(),
            'lab'         => $request->lab_nama,
            'tanggal'     => $request->tanggal,
            'jam_mulai'   => $request->jam_mulai,
            'jam_selesai' => $request->jam_selesai,
            'keperluan'   => $request->keperluan,
            'status'      => 'Menunggu',
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Pengajuan reservasi berhasil dikirim!');
    }

    // Admin: Menyetujui atau menolak reservasi

    public function updateStatusReservasi(Request $request, int $index)
    {
        if ((Auth::user()->role ?? 'user') !== 'admin') {
            abort(403);
        }

        $request->validate([
            'status' => 'required|in:Disetujui,Ditolak',
        ]);

        $reservasi = Reservasi::findOrFail($index);

        // Periksa jadwal yang bertabrakan
        if ($request->status === 'Disetujui') {

            $bentrok = Reservasi::where('id', '!=', $reservasi->id)
                ->where('lab', $reservasi->lab)
                ->where('tanggal', $reservasi->tanggal)
                ->where('status', 'Disetujui')
                ->where('jam_mulai', '<', $reservasi->jam_selesai)
                ->where('jam_selesai', '>', $reservasi->jam_mulai)
                ->exists();

            if ($bentrok) {
                return redirect()->route('dashboard')
                    ->with('error', 'Jadwal sudah digunakan oleh reservasi lain.');
            }
        }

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
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:users,email',
            'role'     => 'required|in:admin,user',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'role'     => $request->role,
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
