<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Aspirasi;
use App\Models\Kategori;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index()
    {
        $aspirasi = Aspirasi::with([
                'kategori',
                'inputAspirasi.user',
                'feedback'
            ])
            ->where(function($query) {
                // Tampilkan:
                // 1. Status diproses atau selesai
                // 2. Status menunggu tapi sudah disetujui admin (setuju = true)
                $query->whereIn('status', ['diproses', 'selesai'])
                      ->orWhere(function($q) {
                          $q->where('status', 'menunggu')
                            ->where('setuju', true);
                      });
            })
            ->latest('created_at')
            ->paginate(6);

        $kategories = Kategori::all();

        return view('index', compact('aspirasi', 'kategories'));
    }
}
