<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;
use App\Models\Menu;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /**
     * Generate kode transaksi otomatis dengan prefix sesuai metode pembayaran.
     */
    private function generateKodeTransaksi($metode)
    {
        $prefix = '';
        if ($metode == 'Tunai') {
            $prefix = 'TT';
        } elseif ($metode == 'QRIS') {
            $prefix = 'TQ';
        } elseif ($metode == 'Transfer') {
            $prefix = 'TF';
        } else {
            $prefix = 'TR';
        }

        $last = Transaksi::where('kode_transaksi', 'like', $prefix . '%')
            ->orderBy('id', 'desc')
            ->first();

        if ($last) {
            $lastNumber = (int) substr($last->kode_transaksi, strlen($prefix));
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix . str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }

    public function index()
    {
        $menus = \App\Models\Menu::with('category')->get();
        $categories = \App\Models\Category::all();

        $cart = Session::get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        $riwayat = \App\Models\Transaksi::with('kasir')
            ->withSum('details', 'jumlah')
            ->orderBy('tanggal', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($transaksi) {
                $waktu = \Carbon\Carbon::parse($transaksi->tanggal)->format('H.i') . ' ' .
                        (\Carbon\Carbon::parse($transaksi->tanggal)->format('a') == 'am' ? 'am' : 'pm');
                $metode = ($transaksi->metode == 'Tunai') ? 'Tunai' : 'Non tunai';
                return (object) [
                    'id' => $transaksi->kode_transaksi,
                    'waktu' => $waktu,
                    'metode' => $metode,
                    'total' => $transaksi->total,
                    'item_count' => $transaksi->details_sum_jumlah ?? 0,
                ];
            });

        return view('dashboard', compact('menus', 'cart', 'total', 'riwayat', 'categories'));
    }

    public function addToCart(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->id;
        $nama = $request->nama;
        $harga = $request->harga;

        if (isset($cart[$id])) {
            $cart[$id]['jumlah']++;
        } else {
            $cart[$id] = [
                'id' => $id,
                'nama' => $nama,
                'harga' => $harga,
                'jumlah' => 1
            ];
        }
        Session::put('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $cart,
                'total' => $total
            ]);
        }
        return redirect()->back();
    }

    public function updateCart(Request $request)
    {
        $id = $request->id;
        $jumlah = (int)$request->jumlah;
        $cart = Session::get('cart', []);

        if ($jumlah <= 0) {
            unset($cart[$id]);
        } else {
            $cart[$id]['jumlah'] = $jumlah;
        }
        Session::put('cart', $cart);

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart' => $cart,
                'total' => $total
            ]);
        }
        return redirect()->back();
    }

    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            if ($request->ajax() || $request->expectsJson()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Keranjang kosong!'
                ]);
            }
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        $paymentMethod = $request->payment_method ?? 'Tunai';
        $uangCustomer = (int)($request->uang_customer ?? 0);

        // Hitung total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        // ========== VALIDASI UNTUK TUNAI ==========
        if ($paymentMethod == 'Tunai') {
            // 1. Uang customer harus diisi (lebih dari 0)
            if ($uangCustomer <= 0) {
                $msg = 'Masukkan jumlah uang customer!';
                if ($request->ajax() || $request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg]);
                }
                return redirect()->back()->with('error', $msg);
            }

            // 2. Uang customer harus cukup (>= total)
            if ($uangCustomer < $total) {
                $msg = 'Uang customer kurang! Total: Rp ' . number_format($total, 0, ',', '.') . 
                       ', Uang: Rp ' . number_format($uangCustomer, 0, ',', '.');
                if ($request->ajax() || $request->expectsJson()) {
                    return response()->json(['success' => false, 'message' => $msg]);
                }
                return redirect()->back()->with('error', $msg);
            }
        }

        // Generate kode transaksi
        $kode = $this->generateKodeTransaksi($paymentMethod);

        // Kasir ID dari session, fallback ke 1
        $kasirId = session('user.id') ?? 1;

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'kode_transaksi' => $kode,
            'tanggal' => now(),
            'total' => $total,
            'metode' => $paymentMethod,
            'kasir_id' => $kasirId,
        ]);

        // Simpan detail transaksi
        foreach ($cart as $item) {
            DetailTransaksi::create([
                'transaksi_id' => $transaksi->id,
                'menu_id' => $item['id'],
                'jumlah' => $item['jumlah'],
                'harga_satuan' => $item['harga'],
                'subtotal' => $item['harga'] * $item['jumlah'],
            ]);
        }

        // Kosongkan keranjang
        Session::forget('cart');

        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Transaksi berhasil!',
                'cart' => [],
                'total' => 0
            ]);
        }
        return redirect()->back()->with('success', 'Transaksi berhasil!');
    }

    public function clearCart(Request $request)
    {
        Session::forget('cart');
        if ($request->ajax() || $request->expectsJson()) {
            return response()->json([
                'success' => true,
                'cart' => [],
                'total' => 0
            ]);
        }
        return redirect()->back();
    }
}