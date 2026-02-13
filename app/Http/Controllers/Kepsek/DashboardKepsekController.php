<?php

namespace App\Http\Controllers\Kepsek;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardKepsekController extends Controller
{
    public function index()
    {
        // Total aspirasi
        $totalAspirasi = DB::table('aspirasi')->count();

        // Status aspirasi
        $menunggu = DB::table('aspirasi')
            ->where('status', 'menunggu')
            ->count();

        $diproses = DB::table('aspirasi')
            ->where('status', 'diproses')
            ->count();

        $selesai = DB::table('aspirasi')
            ->where('status', 'selesai')
            ->count();

        // Persentase selesai
        $persentaseSelesai = $totalAspirasi > 0
            ? round(($selesai / $totalAspirasi) * 100, 1)
            : 0;

        // Aspirasi bulan ini & bulan lalu
        $bulanIni = DB::table('aspirasi')
            ->whereMonth('created_at', Carbon::now()->month)
            ->whereYear('created_at', Carbon::now()->year)
            ->count();

        $bulanLalu = DB::table('aspirasi')
            ->whereMonth('created_at', Carbon::now()->subMonth()->month)
            ->whereYear('created_at', Carbon::now()->subMonth()->year)
            ->count();

        $persentaseBulanIni = $bulanLalu > 0
            ? round((($bulanIni - $bulanLalu) / $bulanLalu) * 100, 1)
            : 100;

        // Rata-rata waktu proses (hari)
       $avgProcessTime = DB::table('aspirasi')
    ->whereIn('status', ['diproses', 'selesai'])
    ->selectRaw('AVG(DATEDIFF(updated_at, created_at)) as avg_days')
    ->value('avg_days');

$avgProcessTime = round($avgProcessTime ?? 0, 1);


        // Data grafik bulanan (12 bulan)
        $monthlyData = [];
        $monthlyLabels = [];

        for ($i = 11; $i >= 0; $i--) {
            $month = Carbon::now()->subMonths($i);

            $monthlyLabels[] = $month->translatedFormat('M Y');

            $monthlyData[] = DB::table('aspirasi')
                ->whereMonth('created_at', $month->month)
                ->whereYear('created_at', $month->year)
                ->count();
        }

        return view('kepsek.dashboard', compact(
            'totalAspirasi',
            'menunggu',
            'diproses',
            'selesai',
            'persentaseSelesai',
            'persentaseBulanIni',
            'avgProcessTime',
            'monthlyLabels',
            'monthlyData'
        ));
    }
}
