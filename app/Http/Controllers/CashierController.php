<?php

namespace App\Http\Controllers;

use App\Models\DetailPesanan;
use App\Models\Layanan;
use App\Models\Pembayaran;
use App\Models\Pelanggan;
use App\Models\Pesanan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function dashboard(): View
    {
        return view('cashier.dashboard', [
            'orders' => Pesanan::with(['pelanggan.user', 'layanan', 'detailPesanans.layanan', 'pembayarans'])->latest()->get(),
            'customers' => Pelanggan::with('user')->latest()->get(),
            'services' => Layanan::orderBy('nama_layanan')->get(),
            'todayOrderCount' => Pesanan::whereDate('tanggal_pesanan', today())->count(),
            'activeOrderCount' => Pesanan::whereNotIn('status', ['selesai', 'diambil'])->count(),
            'readyOrderCount' => Pesanan::where('status', 'siap_diambil')->count(),
            'todayRevenue' => Pembayaran::whereDate('tanggal_bayar', today())
                ->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])
                ->sum('jumlah_bayar'),
        ]);
    }

    public function storeOrder(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'pelanggan_id' => ['required', 'exists:pelanggans,id'],
            'layanan_id' => ['required', 'exists:layanans,id'],
            'berat' => ['required', 'numeric', 'min:0.1', 'max:500'],
        ]);
        $service = Layanan::findOrFail($data['layanan_id']);
        $weight = (float) $data['berat'];
        $total = round($weight * (float) $service->harga_per_kg, 2);

        $order = DB::transaction(function () use ($data, $service, $weight, $total) {
            $order = Pesanan::create([
                'pelanggan_id' => $data['pelanggan_id'],
                'kasir_id' => auth()->id(),
                'layanan_id' => $service->id,
                'tanggal_pesanan' => now()->toDateString(),
                'berat' => $weight,
                'total_harga' => $total,
                'status' => 'menunggu',
            ]);
            DetailPesanan::create([
                'pesanan_id' => $order->id,
                'layanan_id' => $service->id,
                'berat' => $weight,
                'harga_per_kg' => $service->harga_per_kg,
                'subtotal' => $total,
            ]);
            Pembayaran::create(['pesanan_id' => $order->id, 'jumlah_bayar' => 0, 'status_bayar' => 'belum_lunas']);

            return $order;
        });

        return back()->with('success', 'Pesanan #'.$order->id.' berhasil dicatat. Total biaya Rp '.number_format($total, 0, ',', '.').'.');
    }

    public function updateWeight(Request $request, Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->berat !== null) {
            return back()->withErrors(['weight' => 'Pesanan ini sudah ditimbang.']);
        }

        $data = $request->validate([
            'berat' => ['required', 'numeric', 'min:0.1', 'max:500'],
        ]);
        $service = $pesanan->layanan;
        if (!$service) {
            return back()->withErrors(['weight' => 'Layanan pada pesanan ini tidak ditemukan.']);
        }
        $weight = (float) $data['berat'];
        $total = round($weight * (float) $service->harga_per_kg, 2);

        DB::transaction(function () use ($pesanan, $service, $weight, $total) {
            $pesanan->update([
                'kasir_id' => auth()->id(),
                'layanan_id' => $service->id,
                'berat' => $weight,
                'total_harga' => $total,
                'status' => 'menunggu',
            ]);
            DetailPesanan::create([
                'pesanan_id' => $pesanan->id,
                'layanan_id' => $service->id,
                'berat' => $weight,
                'harga_per_kg' => $service->harga_per_kg,
                'subtotal' => $total,
            ]);
        });

        return back()->with('success', 'Berat pesanan #'.$pesanan->id.' tercatat '.$weight.' kg. Total biaya Rp '.number_format($total, 0, ',', '.').'.');
    }

    public function updateStatus(Request $request, Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->berat === null) {
            return back()->withErrors(['status' => 'Timbang cucian sebelum memperbarui status pesanan.']);
        }
        $data = $request->validate(['status' => ['required', 'in:menunggu,dicuci,disetrika,siap_diambil,selesai,diambil']]);
        $pesanan->update(['status' => $data['status'], 'kasir_id' => auth()->id()]);

        return back()->with('success', 'Status pesanan #'.$pesanan->id.' diperbarui.');
    }

    public function processPayment(Request $request, Pesanan $pesanan): RedirectResponse
    {
        if ($pesanan->berat === null) {
            return back()->withErrors(['payment' => 'Timbang cucian sebelum menerima pembayaran.']);
        }
        $data = $request->validate([
            'jumlah_bayar' => ['required', 'numeric', 'min:1'],
            'metode_bayar' => ['required', 'in:tunai,transfer,qris'],
        ]);
        $paid = (float) $pesanan->pembayarans()->whereIn('status_bayar', ['lunas', 'dibayar_sebagian'])->sum('jumlah_bayar');
        $remaining = max(0, (float) $pesanan->total_harga - $paid);
        if ((float) $data['jumlah_bayar'] > $remaining) {
            return back()->withErrors(['payment' => 'Pembayaran melebihi sisa tagihan Rp '.number_format($remaining, 0, ',', '.').'.']);
        }

        $newPaid = $paid + (float) $data['jumlah_bayar'];
        Pembayaran::create([
            'pesanan_id' => $pesanan->id,
            'tanggal_bayar' => now(),
            'metode_bayar' => $data['metode_bayar'],
            'jumlah_bayar' => $data['jumlah_bayar'],
            'status_bayar' => $newPaid >= (float) $pesanan->total_harga ? 'lunas' : 'dibayar_sebagian',
        ]);

        return back()->with('success', $newPaid >= (float) $pesanan->total_harga ? 'Pembayaran pesanan #'.$pesanan->id.' lunas.' : 'Pembayaran diterima. Sisa tagihan Rp '.number_format($remaining - (float) $data['jumlah_bayar'], 0, ',', '.').'.');
    }

    public function updateCustomer(Request $request, Pelanggan $pelanggan): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
        ]);
        $pelanggan->user->update(['name' => $data['name'], 'no_hp' => $data['no_hp'] ?? null]);
        $pelanggan->update(['alamat' => $data['alamat'] ?? null]);

        return back()->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function storeCustomer(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string', 'max:255'],
            'password' => ['required', 'string', 'min:8'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'no_hp' => $data['no_hp'] ?? null,
                'password' => Hash::make($data['password']),
                'role' => 'pelanggan',
            ]);
            $user->pelanggan()->create([
                'alamat' => $data['alamat'] ?? null,
                'tanggal_daftar' => now()->toDateString(),
            ]);
        });

        return back()->with('success', 'Akun pelanggan baru berhasil dibuat.');
    }
}
