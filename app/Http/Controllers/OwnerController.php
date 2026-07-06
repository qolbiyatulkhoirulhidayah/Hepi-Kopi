<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Menu;

class OwnerController extends Controller
{
    public function index()
    {
        // Ambil semua menu dari database
        $menus = Menu::all();

        // Keranjang dari session
        $cart = Session::get('cart', []);

        // Hitung total
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['harga'] * $item['jumlah'];
        }

        // Riwayat transaksi (sementara statis, nanti diambil dari database)
        $riwayat = [
            (object) ['id' => 'TT01', 'waktu' => '10.00 am', 'metode' => 'Tunai', 'total' => 25000],
            (object) ['id' => 'TQ01', 'waktu' => '10.42 am', 'metode' => 'Non tunai', 'total' => 32000],
            (object) ['id' => 'TT02', 'waktu' => '10.00 am', 'metode' => 'Tunai', 'total' => 18000],
            (object) ['id' => 'TT03', 'waktu' => '10.00 am', 'metode' => 'Tunai', 'total' => 22000],
            (object) ['id' => 'TTQ02', 'waktu' => '11.00 am', 'metode' => 'Non tunai', 'total' => 28000],
        ];

        return view('owner.dashboard', compact('menus', 'cart', 'total', 'riwayat'));
    }

    public function addToCart(Request $request)
    {
        $menu = Menu::find($request->id);
        if (!$menu) return redirect()->back();

        $cart = Session::get('cart', []);
        if (isset($cart[$menu->id])) {
            $cart[$menu->id]['jumlah']++;
        } else {
            $cart[$menu->id] = [
                'id' => $menu->id,
                'nama' => $menu->nama,
                'harga' => $menu->harga,
                'jumlah' => 1
            ];
        }
        Session::put('cart', $cart);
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
        return redirect()->back();
    }

    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        if (empty($cart)) {
            return redirect()->back()->with('error', 'Keranjang kosong!');
        }

        // Simulasi simpan transaksi (nanti dihubungkan ke database)
        // ...

        // Kosongkan keranjang
        Session::forget('cart');

        return redirect()->back()->with('success', 'Transaksi berhasil!');
    }
}
