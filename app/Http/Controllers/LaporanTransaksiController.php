<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\DetailTransaksi;

class LaporanTransaksiController extends Controller
{
    public function index() {
        $transaksis = Transaksi::with(['kasir', 'details.menu'])
            ->orderBy('tanggal', 'desc')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->kode_transaksi,
                    'tanggal' => $item->tanggal,
                    'total' => $item->total,
                    'metode' => $item->metode,
                    'kasir' => $item->kasir->nama,
                    'jumlah_order' => $item->details->sum('jumlah'),
                    'details' => $item->details->map(function ($detail) {
                        $gambar = $detail->menu->gambar;
                        return [
                            'menu' => $detail->menu->nama,
                            'jumlah' => $detail->jumlah,
                            'harga_satuan' => $detail->harga_satuan,
                            'subtotal' => $detail->subtotal,
                            'gambar' => $gambar,
                            'gambar_url' => $gambar 
                                ? asset('images/menu/' . $gambar) 
                                : asset('images/default-product.png'),
                        ];
                    }),
                ];
            });

        return view('laporan-transaksi', compact('transaksis'));
    }

    /**
     * Export transaksi ke CSV
     */
    public function exportCSV()
    {
        $transaksis = Transaksi::with(['kasir', 'details.menu'])
            ->orderBy('tanggal', 'desc')
            ->get();

        $filename = 'laporan_penjualan_' . date('Y-m-d') . '.csv';

        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($transaksis) {
            $handle = fopen('php://output', 'w');
            // BOM untuk UTF-8 agar Excel bisa membaca
            fprintf($handle, "\xEF\xBB\xBF");

            // Header CSV
            fputcsv($handle, [
                'Kode Transaksi',
                'Tanggal',
                'Total',
                'Metode',
                'Kasir',
                'Jumlah Order',
                'Menu Item',
                'Jumlah Item',
                'Harga Satuan',
                'Subtotal'
            ]);

            foreach ($transaksis as $t) {
                $totalQty = $t->details->sum('jumlah');
                if ($t->details->count() > 0) {
                    foreach ($t->details as $detail) {
                        fputcsv($handle, [
                            $t->kode_transaksi,
                            $t->tanggal,
                            $t->total,
                            $t->metode,
                            $t->kasir->nama ?? '-',
                            $totalQty,
                            $detail->menu->nama ?? '-',
                            $detail->jumlah,
                            $detail->harga_satuan,
                            $detail->subtotal
                        ]);
                    }
                } else {
                    // Jika tidak ada detail (seharusnya tidak mungkin)
                    fputcsv($handle, [
                        $t->kode_transaksi,
                        $t->tanggal,
                        $t->total,
                        $t->metode,
                        $t->kasir->nama ?? '-',
                        0,
                        '-',
                        0,
                        0,
                        0
                    ]);
                }
            }

            fclose($handle);
        };

        return response()->stream($callback, 200, $headers);
    }
}