<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Aspirasi;

class AspirasiSiswaController extends Controller
{
    public function index()
    {
        // Ambil aspirasi milik siswa yang login
        $aspirasi = Aspirasi::with(['kategori', 'feedback', 'inputAspirasi'])
            ->whereHas('inputAspirasi', function ($q) {
                $q->where('id_user', auth()->id());
            })
            ->latest()
            ->paginate(10);

        return view('AspirasiSiswa', compact('aspirasi'));
    }
}
