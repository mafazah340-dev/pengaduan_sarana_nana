<?php

namespace App\Http\Controllers\Kepsek;

use App\Models\Aspirasi;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class LaporanExportKepsekController implements FromCollection, WithHeadings
{
    protected $request;

    public function __construct(Request $request)
    {
        $this->request = $request;
    }

    public function collection()
    {
        return Aspirasi::with(['inputAspirasi.kategori', 'user'])->get()->map(function ($item) {
            return [
                $item->user->username ?? '-',
                $item->inputAspirasi->nisn ?? '-',
                $item->inputAspirasi->kategori->nama_kategori ?? '-',
                $item->inputAspirasi->lokasi ?? '-',
                $item->inputAspirasi->keterangan ?? '-',
                $item->tgl_aspirasi,
                $item->status,
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Username',
            'NISN',
            'Kategori',
            'Lokasi',
            'Keterangan',
            'Tanggal',
            'Status',
        ];
    }
}
