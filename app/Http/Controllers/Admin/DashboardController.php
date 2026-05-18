<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pesanan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // 4 Metric Cards
        $todayOrders  = Pesanan::whereDate('created_at', today())->count();
        $activeOrders = Pesanan::whereIn('status', [
            'dikonfirmasi', 'dalam_perjalanan', 'tiba'
        ])->count();
        $activeWorkers = User::where('role', 'karyawan')
            ->where('is_active', true)->count();
        $todayRevenue = Pesanan::whereDate('created_at', today())
            ->where('status', 'selesai')
            ->sum('total_harga');

        // Grafik Line — pesanan 7 hari terakhir
        $weeklyOrders = Pesanan::selectRaw('DATE(created_at) as date, COUNT(*) as total')
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Lengkapi 7 hari meski tidak ada pesanan
        $weeklyLabels = [];
        $weeklyData   = [];
        for ($i = 6; $i >= 0; $i--) {
            $date           = now()->subDays($i)->format('Y-m-d');
            $weeklyLabels[] = now()->subDays($i)->format('d M');
            $found          = $weeklyOrders->firstWhere('date', $date);
            $weeklyData[]   = $found ? $found->total : 0;
        }

        // Grafik Donut — distribusi paket
        $packageDist = Pesanan::selectRaw('paket_id, COUNT(*) as total')
            ->with('paket')
            ->groupBy('paket_id')
            ->get()
            ->map(fn($p) => [
                'label' => $p->paket->nama ?? 'Unknown',
                'total' => $p->total,
            ]);

        // Tabel pesanan terbaru
        $pesananTerbaru = Pesanan::with(['pelanggan', 'karyawan', 'paket'])
            ->latest()
            ->take(5)
            ->get();

        // Status summary
        $statusSummary = Pesanan::whereDate('created_at', today())
            ->select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        return view('admin.dashboard', compact(
            'todayOrders', 'activeOrders', 'activeWorkers', 'todayRevenue',
            'weeklyLabels', 'weeklyData', 'packageDist',
            'pesananTerbaru', 'statusSummary'
        ));
    }
}