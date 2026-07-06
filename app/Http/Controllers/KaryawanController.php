<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Transaksi;

class KaryawanController extends Controller
{
    public function index()
    {
        $karyawan = User::all();
        return view('kelola-karyawan', compact('karyawan'));
    }

    public function create()
    {
        return view('create-karyawan');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255|unique:users,nama',
            'pin' => 'required|string|min:4|max:10',
            'role' => 'required|in:owner,kasir',
            'status' => 'required|in:aktif,tidak aktif',
            'avatar' => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        $karyawan = new User();
        $karyawan->nama = $request->nama;
        $karyawan->pin = $request->pin;
        $karyawan->role = $request->role;
        $karyawan->status = $request->status;

        if ($request->hasFile('avatar')) {
            $extension = $request->file('avatar')->extension();
            $filename = 'karyawan_' . time() . '_' . uniqid() . '.' . $extension;
            $request->file('avatar')->move(public_path('images'), $filename);
            $karyawan->avatar = $filename;
        } else {
            $karyawan->avatar = 'default-avatar.png';
        }

        $karyawan->save();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil ditambahkan');
    }

    public function edit($id)
    {
        $karyawan = User::findOrFail($id);
        return view('edit-karyawan', compact('karyawan'));
    }

    public function update(Request $request, $id)
    {
        $karyawan = User::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'pin' => 'nullable|string|min:4|max:10',
            'role' => 'required|in:owner,kasir',
            'status' => 'required|in:aktif,tidak aktif',
        ]);

        $karyawan->nama = $request->nama;
        $karyawan->role = $request->role;
        $karyawan->status = $request->status;

        // Hanya update PIN jika diisi
        if ($request->filled('pin')) {
            $karyawan->pin = $request->pin;
        }

        $karyawan->save();

        return redirect()->route('karyawan.index')->with('success', 'Karyawan berhasil diperbarui');
    }

    public function aktivitas($id)
    {
        try {
            $karyawan = User::findOrFail($id);

            $transaksis = Transaksi::where('kasir_id', $id)
                ->orderBy('tanggal', 'desc')
                ->limit(50)
                ->get();

            \Log::info('Aktivitas karyawan ID: ' . $id . ', total transaksi: ' . $transaksis->count());

            $totalTransaksi = $transaksis->count();
            $totalPendapatan = $transaksis->sum('total');

            // Tanggal terakhir: parse dulu karena mungkin string
            $tanggalTerakhir = $transaksis->first()
                ? \Carbon\Carbon::parse($transaksis->first()->tanggal)->format('d/m/Y H:i')
                : '-';

            return response()->json([
                'stats' => [
                    'total_transaksi' => $totalTransaksi,
                    'total_pendapatan' => (int) $totalPendapatan,
                    'tanggal_terakhir' => $tanggalTerakhir,
                ],
                'transactions' => $transaksis->map(function($t) {
                    // Parse tanggal agar bisa di-format
                    $tanggal = \Carbon\Carbon::parse($t->tanggal)->format('d/m/Y H:i');
                    return [
                        'kode_transaksi' => $t->kode_transaksi,
                        'tanggal' => $tanggal,
                        'metode' => $t->metode,
                        'total' => (int) $t->total,
                    ];
                })
            ]);

        } catch (\Exception $e) {
            \Log::error('Error aktivitas karyawan: ' . $e->getMessage());
            return response()->json([
                'error' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }
}
