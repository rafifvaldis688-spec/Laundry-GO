<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function dashboard(): View
    {
        $week = collect(range(6, 0))->map(function (int $daysAgo) {
            $date = now()->startOfDay()->subDays($daysAgo);

            return [
                'label' => $date->translatedFormat('D'),
                'date' => $date->toDateString(),
                'revenue' => (float) Pembayaran::whereDate('tanggal_bayar', $date)
                    ->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])
                    ->sum('jumlah_bayar'),
            ];
        });

        return view('admin.dashboard', [
            'users' => User::orderBy('created_at', 'desc')->get(),
            'services' => Layanan::orderBy('nama_layanan')->get(),
            'orders' => Pesanan::with(['pelanggan.user', 'layanan', 'detailPesanans.layanan', 'pembayarans'])->latest()->get(),
            'revenue' => Pesanan::whereHas('pembayarans', fn ($q) => $q->whereIn('status_bayar', ['lunas', 'dibayar_sebagian']))
                ->with('pembayarans')->get()->sum(fn ($order) => $order->pembayarans->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])->sum('jumlah_bayar')),
            'customerCount' => User::where('role', 'pelanggan')->count(),
            'cashierCount' => User::where('role', 'kasir')->count(),
            'activeOrderCount' => Pesanan::whereNotIn('status', ['selesai', 'diambil'])->count(),
            'pendingOrderCount' => Pesanan::whereIn('status', ['menunggu', 'menunggu_timbang'])->count(),
            'monthlyRevenue' => Pembayaran::whereMonth('tanggal_bayar', now()->month)
                ->whereYear('tanggal_bayar', now()->year)
                ->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])
                ->sum('jumlah_bayar'),
            'week' => $week,
        ]);
    }

    public function storeUser(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:admin,kasir,pelanggan'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        $data['password'] = Hash::make($data['password']);
        $user = User::create($data);
        if ($user->role === 'pelanggan') {
            $user->pelanggan()->create(['tanggal_daftar' => now()->toDateString()]);
        }

        return back()->with('success', 'Akun pengguna berhasil dibuat.');
    }

    public function updateUser(Request $request, User $user): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,'.$user->id],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'role' => ['required', 'in:admin,kasir,pelanggan'],
            'password' => ['nullable', 'string', 'min:8'],
        ]);

        $password = $data['password'] ?? null;
        unset($data['password']);
        if ($user->is(auth()->user()) && $data['role'] !== 'admin') {
            return back()->withErrors(['user' => 'Peran akun admin yang sedang digunakan tidak dapat diubah.']);
        }
        if ($password) {
            $data['password'] = Hash::make($password);
        }
        $user->update($data);
        if ($user->role === 'pelanggan') {
            $user->pelanggan()->firstOrCreate([], ['tanggal_daftar' => now()->toDateString()]);
        }

        return back()->with('success', 'Data pengguna berhasil diperbarui.');
    }

    public function deleteUser(User $user): RedirectResponse
    {
        abort_if($user->is(auth()->user()), 422, 'Akun yang sedang digunakan tidak dapat dihapus.');
        if ($user->role === 'pelanggan' && $user->pelanggan()->whereHas('pesanans')->exists()) {
            return back()->withErrors(['user' => 'Pelanggan yang memiliki riwayat pesanan tidak dapat dihapus.']);
        }
        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function storeService(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255', 'unique:layanans,nama_layanan'],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:60'],
        ]);
        Layanan::create($data);

        return back()->with('success', 'Layanan berhasil ditambahkan.');
    }

    public function updateService(Request $request, Layanan $layanan): RedirectResponse
    {
        $data = $request->validate([
            'nama_layanan' => ['required', 'string', 'max:255', 'unique:layanans,nama_layanan,'.$layanan->id],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
            'estimasi_hari' => ['required', 'integer', 'min:1', 'max:60'],
        ]);
        $layanan->update($data);

        return back()->with('success', 'Harga dan detail layanan berhasil diperbarui.');
    }

    public function deleteService(Layanan $layanan): RedirectResponse
    {
        if ($layanan->detailPesanans()->exists() || Pesanan::where('layanan_id', $layanan->id)->exists()) {
            return back()->withErrors(['service' => 'Layanan yang sudah digunakan pada pesanan tidak dapat dihapus.']);
        }
        $layanan->delete();

        return back()->with('success', 'Layanan berhasil dihapus.');
    }
}
