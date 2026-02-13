<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        // Total aspirasi
        $totalAspirasi = Aspirasi::count();

        // Status counts
        $menunggu = Aspirasi::where('status', 'menunggu')->count();
        $diproses = Aspirasi::where('status', 'diproses')->count();
        $selesai = Aspirasi::where('status', 'selesai')->count();

        // Persentase selesai
        $persentaseSelesai = $totalAspirasi > 0 ? round(($selesai / $totalAspirasi) * 100, 1) : 0;

        // Persentase bulan ini vs bulan lalu
        $bulanIni = Aspirasi::whereMonth('tgl_aspirasi', date('m'))
            ->whereYear('tgl_aspirasi', date('Y'))
            ->count();

        $bulanLalu = Aspirasi::whereMonth('tgl_aspirasi', date('m', strtotime('-1 month')))
            ->whereYear('tgl_aspirasi', date('Y'))
            ->count();

        $persentaseBulanIni = $bulanLalu > 0 ? round((($bulanIni - $bulanLalu) / $bulanLalu) * 100, 1) : 100;

        // Rata-rata waktu proses (hari)
        $avgProcessTime = Aspirasi::where('status', 'selesai')
            ->selectRaw('AVG(DATEDIFF(updated_at, tgl_aspirasi)) as avg_days')
            ->first()->avg_days ?? 0;

        // Recent aspirasi untuk tabel aktivitas
        $recentActivities = Aspirasi::with('kategori')
            ->orderBy('tgl_aspirasi', 'desc')
            ->limit(5)
            ->get();

        // Data bulanan untuk chart (6 bulan terakhir)
        $monthlyData = [];
        $monthlyLabels = [];

        for ($i = 5; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $count = Aspirasi::whereBetween('tgl_aspirasi', [$monthStart, $monthEnd])->count();

            $monthlyData[] = $count;
            $monthlyLabels[] = $date->format('M Y');
        }

        return view('admin.index', compact(
            'totalAspirasi',
            'menunggu',
            'diproses',
            'selesai',
            'persentaseSelesai',
            'persentaseBulanIni',
            'avgProcessTime',
            'recentActivities',
            'monthlyData',
            'monthlyLabels'
        ));
    }

    /**
     * Endpoint untuk AJAX chart update berdasarkan periode
     */
    public function chartData($period)
    {
        $monthlyData = [];
        $monthlyLabels = [];

        switch ($period) {
            case '3months':
                $months = 3;
                break;
            case '6months':
                $months = 6;
                break;
            case '1year':
                $months = 12;
                break;
            default:
                $months = 6;
        }

        for ($i = $months - 1; $i >= 0; $i--) {
            $date = Carbon::now()->subMonths($i);
            $monthStart = $date->copy()->startOfMonth();
            $monthEnd = $date->copy()->endOfMonth();

            $monthlyData[] = Aspirasi::whereBetween('tgl_aspirasi', [$monthStart, $monthEnd])->count();
            $monthlyLabels[] = $date->format('M Y');
        }

        return response()->json([
            'labels' => $monthlyLabels,
            'data' => $monthlyData
        ]);
    }
}
