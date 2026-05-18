<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // Daftar pesanan masuk untuk karyawan
    public function pesananMasuk(Request $request)
    {
        $pesanan = Pesanan::with(['pelanggan', 'paket'])
            ->where(function ($q) use ($request) {
                $q->where('karyawan_id', $request->user()->id)
                  ->orWhere(function ($q2) {
                      $q2->whereNull('karyawan_id')
                         ->where('status', 'pending');
                  });
            })
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->latest()
            ->get()
            ->map(function ($p) {
                return [
                    'id'           => $p->id,
                    'order_code'   => $p->order_code,
                    'status'       => $p->status,
                    'label_status' => $p->label_status,
                    'total_harga'  => $p->total_harga,
                    'alamat'       => $p->alamat,
                    'latitude'     => $p->latitude,
                    'longitude'    => $p->longitude,
                    'catatan'      => $p->catatan,
                    'pelanggan'    => [
                        'name'  => $p->pelanggan->name,
                        'phone' => $p->pelanggan->phone,
                    ],
                    'paket'      => $p->paket,
                    'created_at' => $p->created_at,
                ];
            });

        return response()->json(['data' => $pesanan]);
    }

    // Terima pesanan
    public function terima($id, Request $request)
    {
        $pesanan = Pesanan::where('status', 'pending')
            ->findOrFail($id);

        $pesanan->update([
            'karyawan_id' => $request->user()->id,
            'status'      => 'dikonfirmasi',
            'accepted_at' => now(),
        ]);

        return response()->json([
            'message' => 'Pesanan berhasil diterima.',
            'data'    => $pesanan,
        ]);
    }

    // Update status pesanan oleh karyawan
    public function updateStatus($id, Request $request)
    {
        $request->validate([
            'status' => 'required|in:dalam_perjalanan,tiba,selesai',
        ]);

        $pesanan = Pesanan::where('karyawan_id', $request->user()->id)
            ->findOrFail($id);

        $data = ['status' => $request->status];

        if ($request->status === 'selesai') {
            $data['selesai_at'] = now();
        }

        $pesanan->update($data);

        return response()->json([
            'message' => 'Status berhasil diperbarui.',
            'data'    => $pesanan,
        ]);
    }
}