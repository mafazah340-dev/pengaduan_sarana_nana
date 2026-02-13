<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Aspirasi</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        .header { text-align: center; margin-bottom: 20px; }
        .header h1 { margin: 0; color: #333; }
        .header .subtitle { color: #666; margin: 5px 0 15px 0; }
        .info-box { 
            background-color: #f8f9fa; 
            padding: 10px; 
            border-radius: 5px; 
            margin-bottom: 20px;
            border-left: 4px solid #0d6efd;
        }
        .info-row { margin-bottom: 5px; }
        .info-label { font-weight: bold; color: #555; }
        .info-value { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th { 
            background-color: #f8f9fa; 
            color: #333;
            font-weight: bold;
            text-align: left;
            padding: 8px;
            border-bottom: 2px solid #dee2e6;
        }
        td { 
            padding: 8px; 
            border-bottom: 1px solid #dee2e6;
            vertical-align: top;
        }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .badge { 
            display: inline-block;
            padding: 3px 8px;
            border-radius: 10px;
            font-size: 11px;
            font-weight: bold;
        }
        .badge-pending { background-color: #ffc107; color: #212529; }
        .badge-diproses { background-color: #0dcaf0; color: #fff; }
        .badge-selesai { background-color: #198754; color: #fff; }
        .badge-ditolak { background-color: #dc3545; color: #fff; }
        .footer { 
            margin-top: 30px; 
            text-align: center; 
            color: #666; 
            font-size: 11px;
            border-top: 1px solid #dee2e6;
            padding-top: 10px;
        }
        .summary { 
            background-color: #e8f4fd; 
            padding: 10px; 
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .summary-title { 
            font-weight: bold; 
            color: #0d6efd; 
            margin-bottom: 5px; 
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN ASPIRASI SEKOLAH</h1>
        <div class="subtitle">Sistem Pengaduan Sarana dan Prasarana</div>
    </div>

    <div class="info-box">
        <div class="info-row">
            <span class="info-label">Periode:</span>
            <span class="info-value">
                @if($tanggalDari && $tanggalSampai)
                    {{ date('d/m/Y', strtotime($tanggalDari)) }} - {{ date('d/m/Y', strtotime($tanggalSampai)) }}
                @else
                    Semua Periode
                @endif
            </span>
        </div>
        
        @if($search)
        <div class="info-row">
            <span class="info-label">Filter Pencarian:</span>
            <span class="info-value">"{{ $search }}"</span>
        </div>
        @endif
        
        <div class="info-row">
            <span class="info-label">Total Data:</span>
            <span class="info-value">{{ $totalData }}</span>
        </div>
        
        <div class="info-row">
            <span class="info-label">Tanggal Export:</span>
            <span class="info-value">{{ date('d/m/Y H:i:s') }}</span>
        </div>
    </div>

    @if($laporan->count() > 0)
    <div class="summary">
        <div class="summary-title">STATISTIK STATUS</div>
        <div>
            <strong>Pending:</strong> {{ $laporan->where('status', 'pending')->count() }} | 
            <strong>Diproses:</strong> {{ $laporan->where('status', 'diproses')->count() }} | 
            <strong>Selesai:</strong> {{ $laporan->where('status', 'selesai')->count() }} | 
            <strong>Ditolak:</strong> {{ $laporan->where('status', 'ditolak')->count() }}
        </div>
    </div>
    @endif

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Username</th>
                <th width="10%">NISN</th>
                <th width="12%">Kategori</th>
                <th width="15%">Lokasi</th>
                <th width="23%">Keterangan</th>
                <th width="10%">Tanggal</th>
                <th width="10%">Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($laporan as $index => $item)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $item->user->username ?? '-' }}</td>
                <td>{{ $item->inputAspirasi->nisn ?? '-' }}</td>
                <td>{{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}</td>
                <td>{{ $item->inputAspirasi->lokasi ?? '-' }}</td>
                <td>{{ Str::limit($item->inputAspirasi->keterangan ?? '-', 100) }}</td>
                <td>{{ date('d/m/Y', strtotime($item->tgl_aspirasi)) }}</td>
                <td>
                    @php
                        $badgeClass = match(strtolower($item->status)) {
                            'pending' => 'badge-pending',
                            'diproses' => 'badge-diproses',
                            'selesai' => 'badge-selesai',
                            'ditolak' => 'badge-ditolak',
                            default => ''
                        };
                    @endphp
                    <span class="badge {{ $badgeClass }}">
                        {{ ucfirst($item->status) }}
                    </span>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align: center; padding: 20px; color: #666;">
                    Tidak ada data yang ditemukan
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Laporan ini dihasilkan secara otomatis oleh Sistem Aspirasi Sekolah<br>
        Hak Cipta © {{ date('Y') }} - Semua Hak Dilindungi
    </div>
</body>
</html>