<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function register(): View
    {
        return view('auth.register');
    }

    public function storeRegistration(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'],
                'password' => Hash::make($data['password']),
                'role' => 'pelanggan',
            ]);

            Pelanggan::create([
                'user_id' => $user->id,
                'alamat' => $data['alamat'],
                'tanggal_daftar' => now()->toDateString(),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('pelanggan.dashboard')->with('success', 'Registrasi berhasil. Selamat datang di LaundryGo!');
    }

    public function dashboard(): View
    {
        $pelanggan = Pelanggan::firstOrCreate(
            ['user_id' => Auth::id()],
            ['tanggal_daftar' => now()->toDateString()]
        );

        $orders = Pesanan::with(['layanan', 'detailPesanans.layanan', 'pembayarans'])
            ->where('pelanggan_id', $pelanggan->id)
            ->latest('tanggal_pesanan')
            ->get();

        return view('customer.dashboard', [
            'pelanggan' => $pelanggan,
            'orders' => $orders,
            'services' => Layanan::orderBy('nama_layanan')->get(),
            'totalOrders' => $orders->count(),
            'activeOrders' => $orders->whereNotIn('status', ['selesai', 'diambil'])->count(),
            'unpaidTotal' => $orders->sum(fn ($order) => max(0, (float) $order->total_harga - (float) $order->pembayarans->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])->sum('jumlah_bayar'))),
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'layanan_id' => ['required', 'exists:layanans,id'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
        ]);

        $pelanggan = Pelanggan::firstOrCreate(
            ['user_id' => Auth::id()],
            ['tanggal_daftar' => now()->toDateString()]
        );
        $order = DB::transaction(function () use ($pelanggan, $data) {
            $order = Pesanan::create([
                'pelanggan_id' => $pelanggan->id,
                'tanggal_pesanan' => now()->toDateString(),
                'layanan_id' => $data['layanan_id'],
                'berat' => null,
                'total_harga' => 0,
                'status' => 'menunggu_timbang',
            ]);
            Pembayaran::create([
                'pesanan_id' => $order->id,
                'metode_bayar' => $data['metode_bayar'],
                'jumlah_bayar' => 0,
                'status_bayar' => 'belum_lunas',
            ]);

            return $order;
        });

        return redirect()->route('pelanggan.dashboard')->with('success', 'Permintaan pesanan #'.$order->id.' berhasil dibuat. Kasir akan menimbang cucian dan memperbarui total biaya.');
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:255'],
        ]);

        $user = Auth::user();
        $user->update(['name' => $data['name'], 'no_hp' => $data['no_hp']]);
        $user->pelanggan()->updateOrCreate([], ['alamat' => $data['alamat']]);

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
