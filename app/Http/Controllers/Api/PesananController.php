<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\PaketLayanan;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PesananController extends Controller
{
    // Daftar pesanan pelanggan
    public function index(Request $request)
    {
        $pesanan = Pesanan::with(['paket', 'karyawan'])
            ->where('pelanggan_id', $request->user()->id)
            ->latest()
            ->get()
            ->map(function ($p) {
                return [
                    'id'           => $p->id,
                    'order_code'   => $p->order_code,
                    'status'       => $p->status,
                    'label_status' => $p->label_status,
                    'total_harga'  => $p->total_harga,
                    'tipe'         => $p->tipe,
                    'alamat'       => $p->alamat,
                    'paket'        => $p->paket,
                    'karyawan'     => $p->karyawan ? [
                        'name'  => $p->karyawan->name,
                        'phone' => $p->karyawan->phone,
                    ] : null,
                    'scheduled_at' => $p->scheduled_at,
                    'created_at'   => $p->created_at,
                ];
            });

        return response()->json(['data' => $pesanan]);
    }

    // Buat pesanan baru
    public function store(Request $request)
    {
        $request->validate([
            'paket_id'     => 'required|exists:paket_layanans,id',
            'latitude'     => 'required|numeric',
            'longitude'    => 'required|numeric',
            'alamat'       => 'required|string',
            'tipe'         => 'required|in:on_demand,terjadwal',
            'scheduled_at' => 'nullable|required_if:tipe,terjadwal|date',
            'catatan'      => 'nullable|string',
        ]);

        $paket = PaketLayanan::findOrFail($request->paket_id);

        $pesanan = Pesanan::create([
            'order_code'   => 'WG-' . strtoupper(Str::random(8)),
            'pelanggan_id' => $request->user()->id,
            'paket_id'     => $request->paket_id,
            'status'       => 'pending',
            'latitude'     => $request->latitude,
            'longitude'    => $request->longitude,
            'alamat'       => $request->alamat,
            'tipe'         => $request->tipe,
            'total_harga'  => $paket->harga,
            'scheduled_at' => $request->scheduled_at,
            'catatan'      => $request->catatan,
        ]);

        $usersToNotify = \App\Models\User::whereIn('role', ['admin', 'karyawan'])->get();
        \Illuminate\Support\Facades\Notification::send($usersToNotify, new \App\Notifications\NewOrderNotification($pesanan));

        return response()->json([
            'message' => 'Pesanan berhasil dibuat.',
            'data'    => $pesanan->load('paket'),
        ], 201);
    }

    // Detail pesanan
    public function show($id, Request $request)
    {
        $pesanan = Pesanan::with(['paket', 'karyawan'])
            ->where('pelanggan_id', $request->user()->id)
            ->findOrFail($id);

        return response()->json(['data' => $pesanan]);
    }
}