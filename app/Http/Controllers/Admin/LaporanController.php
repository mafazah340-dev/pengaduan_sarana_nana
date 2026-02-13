<?php

namespace App\Http\Controllers\Admin;
use Carbon\Carbon;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;
use PDF;

class LaporanController extends Controller
{
public function index(Request $request)
{
    $query = Aspirasi::with(['inputAspirasi.siswa', 'inputAspirasi.kategori', 'user'])
                    ->orderBy('tgl_aspirasi', 'desc');
    
    // Filter tanggal wajib - DIPERBAIKI
    if ($request->has('tanggal_dari') && $request->has('tanggal_sampai')) {
        // Pastikan tanggal dalam format Y-m-d
        $tanggalDari = Carbon::parse($request->tanggal_dari)->format('Y-m-d');
        $tanggalSampai = Carbon::parse($request->tanggal_sampai)->format('Y-m-d');
        
        // Filter dengan between - INI YANG DIPERBAIKI
        $query->whereDate('tgl_aspirasi', '>=', $tanggalDari)
              ->whereDate('tgl_aspirasi', '<=', $tanggalSampai);
        
        // Debugging - uncomment untuk cek query
        // \Log::info("Filter tanggal: $tanggalDari - $tanggalSampai");
        // \Log::info("SQL: " . $query->toSql());
        // \Log::info("Bindings: " . json_encode($query->getBindings()));
    } else {
        // Default to this month if no dates selected
        $firstDay = date('Y-m-01');
        $lastDay = date('Y-m-t');
        
        $query->whereDate('tgl_aspirasi', '>=', $firstDay)
              ->whereDate('tgl_aspirasi', '<=', $lastDay);
        
        // Set default dates in request for view
        $request->merge([
            'tanggal_dari' => $firstDay,
            'tanggal_sampai' => $lastDay
        ]);
    }
    
if ($request->has('search') && $request->search != '') {
    $search = $request->search;
    $query->where(function($q) use ($search) {
        $q->whereHas('inputAspirasi', function($q2) use ($search) {
            $q2->where('nisn', 'like', '%' . $search . '%')
               ->orWhere('lokasi', 'like', '%' . $search . '%')
               ->orWhere('keterangan', 'like', '%' . $search . '%')
               ->orWhereHas('siswa', function($q3) use ($search) {
                   $q3->where('nama', 'like', '%' . $search . '%');
               })
               ->orWhereHas('kategori', function($q4) use ($search) {
                   $q4->where('nama_kategori', 'like', '%' . $search . '%');
               });
        })
        ->orWhereHas('user', function($q2) use ($search) {
            $q2->where('username', 'like', '%' . $search . '%');
        })
        ->orWhere('status', 'like', '%' . $search . '%'); // 🔥 Tambah filter status
    });
}

$laporan = $query->paginate(5)->withQueryString();

    
    // Debugging - uncomment untuk cek data
    // \Log::info("Total data: " . $laporan->total());
    // foreach($laporan as $item) {
    //     \Log::info("Tanggal: " . $item->tgl_aspirasi);
    // }
    
    return view('admin.laporan', compact('laporan'));
}

    // =====================
    // EXPORT PDF
    // =====================
  public function exportPdf(Request $request)
{
    // Panggil fungsi filterData untuk mendapatkan query dasar
    $laporan = $this->filterData($request);

    // Jika ada selected_ids, filter data hanya yang dipilih
    if ($request->has('selected_ids') && !empty($request->selected_ids)) {
        $selectedIds = explode(',', $request->selected_ids);
        $laporan = $laporan->whereIn('id', $selectedIds);
    }

    // Dapatkan data final (tidak pagination, langsung semua data)
    $data = $laporan->get(); // get() bukan paginate()

    $tanggalDari = $request->tanggal_dari;
    $tanggalSampai = $request->tanggal_sampai;
    $search = $request->search;

    $filename = 'laporan-aspirasi';
    if ($tanggalDari && $tanggalSampai) {
        $filename .= '-' . date('d-m-Y', strtotime($tanggalDari)) 
                   . '-sd-' . date('d-m-Y', strtotime($tanggalSampai));
    }
    if ($search) {
        $filename .= '-filter-' . substr($search, 0, 20);
    }
    
    // Tambahkan info jika ada data terpilih
    if ($request->has('selected_ids') && !empty($request->selected_ids)) {
        $selectedCount = count(explode(',', $request->selected_ids));
        $filename .= '-selected-' . $selectedCount . '-data';
    }
    
    $filename .= '.pdf';

    $data = [
        'laporan' => $data, // Data sudah berupa Collection, bukan Paginator
        'tanggalDari' => $tanggalDari,
        'tanggalSampai' => $tanggalSampai,
        'search' => $search,
        'totalData' => $data->count(),
        'isSelectedOnly' => $request->has('selected_ids') && !empty($request->selected_ids),
        'selectedCount' => $request->has('selected_ids') ? count(explode(',', $request->selected_ids)) : 0
    ];

    $pdf = PDF::loadView('admin.export', $data)
        ->setPaper('a4', 'landscape')
        ->setOptions([
            'defaultFont' => 'sans-serif',
            'isHtml5ParserEnabled' => true,
            'isRemoteEnabled' => true
        ]);

    // 🔥 PREVIEW DULU
    return $pdf->stream($filename);
}

    // =====================
    // EXPORT EXCEL (CSV)
    // =====================
    public function exportExcel(Request $request)
    {
        $laporan = $this->filterData($request);

        $filename = 'laporan-aspirasi.csv';

        $headers = [
            "Content-Type" => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
        ];

        $callback = function () use ($laporan) {
            $file = fopen('php://output', 'w');

            // HEADER CSV
            fputcsv($file, [
                'Username',
                'NISN',
                'Kategori',
                'Lokasi',
                'Keterangan',
                'Tanggal',
                'Status'
            ]);

            foreach ($laporan as $item) {
                fputcsv($file, [
                    $item->user->username ?? '-',
                    $item->inputAspirasi->nisn ?? '-',
                    $item->inputAspirasi->kategori->nama_kategori ?? '-',
                    $item->inputAspirasi->lokasi ?? '-',
                    $item->inputAspirasi->keterangan ?? '-',
                    $item->tgl_aspirasi,
                    ucfirst($item->status),
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // =====================
    // FILTER DATA
    // =====================
   private function filterData(Request $request)
{
    $query = Aspirasi::with([
        'user',
        'inputAspirasi.kategori'
    ]);

    if ($request->filled('tanggal_dari') && $request->filled('tanggal_sampai')) {
        $query->whereBetween('tgl_aspirasi', [
            $request->tanggal_dari,
            $request->tanggal_sampai
        ]);
    }

    if ($request->filled('search')) {
        $search = $request->search;
        $query->where(function ($q) use ($search) {
            $q->whereHas('user', function ($u) use ($search) {
                $u->where('username', 'like', "%$search%");
            })
            ->orWhereHas('inputAspirasi', function ($a) use ($search) {
                $a->where('nisn', 'like', "%$search%")
                  ->orWhere('lokasi', 'like', "%$search%")
                  ->orWhere('keterangan', 'like', "%$search%");
            })
            ->orWhereHas('inputAspirasi.kategori', function ($k) use ($search) {
                $k->where('nama_kategori', 'like', "%$search%");
            })
            ->orWhere('status', 'like', "%$search%");
        });
    }

    // Jangan get() di sini
    return $query->orderBy('tgl_aspirasi', 'desc');
}

}
