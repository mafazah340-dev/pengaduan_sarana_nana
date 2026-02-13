@extends('kepsek.Layouts.LayoutUtama')

@section('title', 'Laporan Aspirasi')

@section('content')
<div class="container-fluid">
    <!-- Alert Success -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert" style="font-size: 0.8rem;">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert" style="font-size: 0.8rem;">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Main Card -->
    <div class="card shadow mb-4 border-danger">
        <!-- Card Header -->
        <div class="card-header py-2 d-flex justify-content-between align-items-center border-bottom border-danger">
            <!-- JUDUL DI KIRI -->
            <div>
                <h6 class="m-0 font-weight-bold text-danger" style="font-size: 0.85rem;">LAPORAN DATA ASPIRASI</h6>
               
            </div>
            
            <!-- EXPORT BUTTON DI KANAN -->
            <div id="exportButtons">
                @if(request()->has('tanggal_dari') && request()->has('tanggal_sampai'))
                @php
                    $exportParams = request()->query();
                @endphp
                <a href="{{ route('admin.laporan.pdf', $exportParams) }}"
                    target="_blank"
                    class="btn btn-danger btn-sm px-2 py-1"
                    style="font-size: 0.75rem;">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </a>
                @else
                <button class="btn btn-outline-secondary btn-sm px-2 py-1 disabled" style="font-size: 0.75rem;">
                    <i class="fas fa-file-pdf me-1"></i> Export PDF
                </button>
                @endif
            </div>
        </div>
        
        <div class="card-body py-2">
            <!-- Filter Form -->
            <div class="mb-2">
                <form method="GET" id="filterForm" action="{{ route('admin.laporan') }}">
                    <div class="row g-2">
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label" style="font-size: 0.75rem;">Tanggal Mulai</label>
                            <input type="date" 
                                   name="tanggal_dari" 
                                   class="form-control form-control-sm border-danger"
                                   value="{{ request('tanggal_dari') }}"
                                   id="tanggalDari"
                                   style="font-size: 0.75rem; padding: 0.2rem 0.4rem; height: 32px;"
                                   required>
                        </div>
                        
                        <div class="col-md-3 col-sm-6">
                            <label class="form-label" style="font-size: 0.75rem;">Tanggal Sampai</label>
                            <input type="date" 
                                   name="tanggal_sampai" 
                                   class="form-control form-control-sm border-danger"
                                   value="{{ request('tanggal_sampai') }}"
                                   id="tanggalSampai"
                                   style="font-size: 0.75rem; padding: 0.2rem 0.4rem; height: 32px;"
                                   required>
                        </div>
                        
                        <div class="col-md-6 col-sm-12">
                            <label class="form-label" style="font-size: 0.75rem;">Pencarian</label>
                            <div class="search-container">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-danger text-white border-danger" style="padding: 0.2rem 0.4rem;">
                                        <i class="fas fa-search" id="searchIcon" style="font-size: 0.7rem;"></i>
                                    </span>
                                    <input type="text" 
                                           name="search"
                                           class="form-control form-control-sm border-danger"
                                           placeholder="Cari username, NISN, lokasi..."
                                           value="{{ request('search') }}"
                                           id="searchInput"
                                           autocomplete="off"
                                           style="font-size: 0.75rem; padding: 0.2rem 0.4rem; height: 32px;">
                                    @if(request('search'))
                                    <button type="button" class="btn btn-outline-danger btn-sm" id="clearSearch" style="padding: 0.2rem 0.4rem; height: 32px;">
                                        <i class="fas fa-times" style="font-size: 0.7rem;"></i>
                                    </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <!-- Data Table -->
            <div id="tableContainer">
                @if(request()->has('tanggal_dari') && request()->has('tanggal_sampai'))
                    @if($laporan->count() > 0)
                    <!-- Summary Info -->
                   
                    
                    <div class="table-responsive">
                        <table class="table table-sm table-hover mb-1">
                            <thead>
                                <tr class="bg-danger text-white">
                                    <th width="30" class="text-center" style="font-size: 0.75rem; padding: 0.3rem;">No</th>
                                    <th style="font-size: 0.75rem; padding: 0.3rem;">Nama</th>
                                    <th style="font-size: 0.75rem; padding: 0.3rem;">Kategori</th>
                                    <th style="font-size: 0.75rem; padding: 0.3rem;">Lokasi</th>
                                    <th style="font-size: 0.75rem; padding: 0.3rem;">Status</th>
                                    <th width="85" style="font-size: 0.75rem; padding: 0.3rem;">Tanggal</th>
                                    <th width="60" class="text-center" style="font-size: 0.75rem; padding: 0.3rem;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($laporan as $index => $item)
                                <tr>
                                    <td class="text-center align-middle" style="font-size: 0.75rem; padding: 0.3rem;">
                                        {{ $laporan->firstItem() + $index }}
                                    </td>
                                    <td class="align-middle" style="font-size: 0.75rem; padding: 0.3rem;">
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-center mb-1">
                                                <span style="font-size: 0.75rem; font-weight: 500;">{{ $item->user->username ?? '-' }}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <span style="font-size: 0.75rem;">
                                                    {{ $item->inputAspirasi->nisn ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="align-middle" style="font-size: 0.75rem; padding: 0.3rem;">
                                        <span class="badge bg-info px-2 py-1 d-inline-flex align-items-center" 
                                              style="font-size: 0.75rem;"
                                              title="{{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}">
                                            <i class="fas fa-tag me-1" style="font-size: 0.7rem;"></i>
                                            <span class="text-truncate">{{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}</span>
                                        </span>
                                    </td>
                                    <td class="align-middle text-truncate" style="max-width: 150px; font-size: 0.75rem; padding: 0.3rem;" 
                                        title="{{ $item->inputAspirasi->lokasi ?? '-' }}">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-map-marker-alt text-danger me-1" style="font-size: 0.7rem;"></i>
                                            <span>{{ $item->inputAspirasi->lokasi ?? '-' }}</span>
                                        </div>
                                    </td>
                                    <td class="align-middle" style="font-size: 0.75rem; padding: 0.3rem;">
                                        @php
                                            $statusClass = match(strtolower($item->status)) {
                                                'pending', 'menunggu' => 'bg-warning text-dark',
                                                'diproses' => 'bg-info text-white',
                                                'selesai' => 'bg-success text-white',
                                                'ditolak' => 'bg-danger text-white',
                                                default => 'bg-secondary text-white'
                                            };
                                            $statusIcon = match(strtolower($item->status)) {
                                                'pending', 'menunggu' => 'fas fa-clock',
                                                'diproses' => 'fas fa-cogs',
                                                'selesai' => 'fas fa-check-circle',
                                                'ditolak' => 'fas fa-times-circle',
                                                default => 'fas fa-question-circle'
                                            };
                                        @endphp
                                        <span class="badge px-2 py-1 {{ $statusClass }} d-inline-flex align-items-center" style="font-size: 0.75rem;">
                                            <i class="{{ $statusIcon }} me-1" style="font-size: 0.7rem;"></i>
                                            <span>{{ ucfirst($item->status) }}</span>
                                        </span>
                                    </td>
                                    <td class="align-middle" style="font-size: 0.75rem; padding: 0.3rem;">
                                        <div class="d-flex flex-column align-items-center">
                                            <span class="badge bg-light text-dark px-1 py-1" style="font-size: 0.75rem;">
                                                <i class="fas fa-calendar-day me-1" style="font-size: 0.7rem;"></i>
                                                <span>{{ \Carbon\Carbon::parse($item->tgl_aspirasi)->format('d/m/Y') }}</span>
                                            </span>
                                            <small class="text-muted" style="font-size: 0.7rem;">
                                                {{ optional($item->inputAspirasi)->created_at?->translatedFormat('H:i') ?? 'Tanggal tidak tersedia' }}
                                            </small>
                                        </div>
                                    </td>
                                    <td class="text-center align-middle" style="padding: 0.3rem;">
                                        <button class="btn btn-primary btn-sm"
                                                data-bs-toggle="modal"
                                                data-bs-target="#detailModal{{ $item->id_aspirasi }}"
                                                title="Lihat Detail" style="padding: 0.1rem 0.3rem; font-size: 0.75rem;">
                                            <i class="fas fa-eye" style="font-size: 0.7rem;"></i>
                                        </button>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                        
                        <!-- Pagination Tengah -->
                        @if($laporan->hasPages())
                        <div class="d-flex justify-content-center align-items-center mt-3">
                            <div class="text-muted me-3" style="font-size: 0.75rem;">
                              
                            </div>
                            
                            <nav aria-label="Page navigation">
                                <ul class="pagination pagination-sm pagination-red mb-0">
                                    {{-- Previous Page Link --}}
                                    @if($laporan->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link px-2 py-1" style="font-size: 0.75rem;">
                                            <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
                                        </span>
                                    </li>
                                    @else
                                    <li class="page-item">
                                        <a class="page-link px-2 py-1" href="{{ $laporan->withQueryString()->previousPageUrl() }}" 
                                           aria-label="Previous" style="font-size: 0.75rem;">
                                            <i class="fas fa-chevron-left" style="font-size: 0.7rem;"></i>
                                        </a>
                                    </li>
                                    @endif

                                    {{-- Pagination Elements --}}
                                    @php
                                        $current = $laporan->currentPage();
                                        $last = $laporan->lastPage();
                                        $start = max(1, $current - 1);
                                        $end = min($last, $current + 1);
                                    @endphp
                                    
                                    @if($start > 1)
                                        <li class="page-item">
                                            <a class="page-link px-2 py-1" href="{{ $laporan->withQueryString()->url(1) }}" 
                                               style="font-size: 0.75rem;">1</a>
                                        </li>
                                        @if($start > 2)
                                        <li class="page-item disabled">
                                            <span class="page-link px-2 py-1" style="font-size: 0.75rem;">...</span>
                                        </li>
                                        @endif
                                    @endif
                                    
                                    @for($page = $start; $page <= $end; $page++)
                                        @if($page == $current)
                                        <li class="page-item active">
                                            <span class="page-link px-2 py-1" style="font-size: 0.75rem;">{{ $page }}</span>
                                        </li>
                                        @else
                                        <li class="page-item">
                                            <a class="page-link px-2 py-1" href="{{ $laporan->withQueryString()->url($page) }}" 
                                               style="font-size: 0.75rem;">{{ $page }}</a>
                                        </li>
                                        @endif
                                    @endfor
                                    
                                    @if($end < $last)
                                        @if($end < $last - 1)
                                        <li class="page-item disabled">
                                            <span class="page-link px-2 py-1" style="font-size: 0.75rem;">...</span>
                                        </li>
                                        @endif
                                        <li class="page-item">
                                            <a class="page-link px-2 py-1" href="{{ $laporan->withQueryString()->url($last) }}" 
                                               style="font-size: 0.75rem;">{{ $last }}</a>
                                        </li>
                                    @endif

                                    {{-- Next Page Link --}}
                                    @if($laporan->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link px-2 py-1" href="{{ $laporan->withQueryString()->nextPageUrl() }}" 
                                           aria-label="Next" style="font-size: 0.75rem;">
                                            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                                        </a>
                                    </li>
                                    @else
                                    <li class="page-item disabled">
                                        <span class="page-link px-2 py-1" style="font-size: 0.75rem;">
                                            <i class="fas fa-chevron-right" style="font-size: 0.7rem;"></i>
                                        </span>
                                    </li>
                                    @endif
                                </ul>
                            </nav>
                        </div>
                        @endif
                    </div>
                    @else
                    <div class="text-center py-4">
                        <div class="text-muted">
                            <i class="fas fa-inbox fa-2x mb-2"></i>
                            <h6 class="text-muted mb-1" style="font-size: 0.85rem;">Data tidak ditemukan</h6>
                            <p class="mb-2" style="font-size: 0.75rem;">
                                @if(request()->has('search'))
                                    Tidak ada data untuk "{{ request('search') }}" dalam periode ini
                                @else
                                    Tidak ada data dalam periode {{ \Carbon\Carbon::parse(request('tanggal_dari'))->format('d M Y') }} - {{ \Carbon\Carbon::parse(request('tanggal_sampai'))->format('d M Y') }}
                                @endif
                            </p>
                            <a href="{{ route('admin.laporan') }}" class="btn btn-outline-danger btn-sm" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                                <i class="fas fa-redo me-1"></i>Ubah Periode
                            </a>
                        </div>
                    </div>
                    @endif
                @else
                <!-- Default State -->
                <div class="text-center py-4">
                    <div class="mb-3">
                        <i class="fas fa-chart-bar fa-3x text-muted"></i>
                    </div>
                    <h5 class="text-muted mb-2" style="font-size: 0.85rem;">Mulai Analisis Data</h5>
                    <p class="text-muted mb-3" style="font-size: 0.75rem;">
                        Pilih rentang tanggal untuk melihat laporan data aspirasi
                    </p>
                    <div class="d-flex justify-content-center gap-2">
                        <button type="button" class="btn btn-danger btn-sm" onclick="setThisMonth()" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                            <i class="fas fa-calendar-check me-1"></i> Bulan Ini
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm" onclick="setDateRange(30)" style="font-size: 0.75rem; padding: 0.2rem 0.5rem;">
                            <i class="fas fa-calendar-week me-1"></i> 30 Hari
                        </button>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ================= -->
@foreach ($laporan as $item)
<div class="modal fade" id="detailModal{{ $item->id_aspirasi }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id_aspirasi }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-gradient-primary text-black py-2 px-3 border-0">
                <div class="d-flex align-items-center w-100">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                         style="width: 28px; height: 28px;">
                        <i class="fas fa-file-alt text-primary" style="font-size: 0.8rem;"></i>
                    </div>
                    <div class="flex-fill">
                        <h6 class="modal-title mb-0 fw-bold" style="font-size: 0.85rem;">Detail Laporan Aspirasi</h6>
                        <small class="opacity-90 d-block" style="font-size: 0.75rem;">
                            <i class="far fa-calendar me-1"></i>{{ date('d M Y', strtotime($item->tgl_aspirasi ?? $item->created_at)) }}
                            @php
                                $statusClass = match(strtolower($item->status)) {
                                    'pending', 'menunggu' => 'bg-warning',
                                    'diproses' => 'bg-info',
                                    'selesai' => 'bg-success',
                                    'ditolak' => 'bg-danger',
                                    default => 'bg-secondary'
                                };
                            @endphp
                            • Status: <span class="badge {{ $statusClass }} ms-1" style="font-size: 0.75rem;">{{ ucfirst($item->status) }}</span>
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close" style="font-size: 0.7rem;"></button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="modal-body p-3" style="max-height: 65vh; overflow-y: auto;">
                <div class="row">
                    <!-- Kolom Kiri - Informasi Aspirasi -->
                    <div class="{{ $item->inputAspirasi->photo ?? false ? 'col-md-7' : 'col-12' }}">
                        <!-- Identitas Siswa -->
                        <div class="card border-0 shadow-sm mb-2">
                            <div class="card-body p-2">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 36px; height: 36px;">
                                        <i class="fas fa-user-graduate text-white" style="font-size: 0.8rem;"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <h6 class="mb-1 fw-bold text-dark" style="font-size: 0.85rem;">
                                            {{ $item->user->username ?? 'Anonim' }}
                                        </h6>
                                        <div class="d-flex flex-wrap gap-1 mb-1">
                                            <span class="badge bg-dark" style="font-size: 0.75rem;">
                                                <i class="fas fa-id-card me-1"></i>{{ $item->inputAspirasi->nisn ?? 'N/A' }}
                                            </span>
                                            @if($item->inputAspirasi->siswa->kelas ?? false)
                                            <span class="badge bg-primary" style="font-size: 0.75rem;">
                                                <i class="fas fa-door-open me-1"></i>{{ $item->inputAspirasi->siswa->kelas }}
                                            </span>
                                            @endif
                                            @if($item->inputAspirasi->siswa->jurusan ?? false)
                                            <span class="badge bg-secondary" title="{{ $item->inputAspirasi->siswa->jurusan }}" style="font-size: 0.75rem;">
                                                <i class="fas fa-graduation-cap me-1"></i>{{ Str::limit($item->inputAspirasi->siswa->jurusan, 15) }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Aspirasi -->
                        <div class="card border-0 shadow-sm mb-2">
                            <div class="card-header bg-light py-1">
                                <h6 class="mb-0 fw-bold text-primary" style="font-size: 0.85rem;">
                                    <i class="fas fa-info-circle me-2"></i>Informasi Aspirasi
                                </h6>
                            </div>
                            <div class="card-body p-2">
                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-1">
                                            <div class="bg-light rounded p-1 me-2">
                                                <i class="fas fa-tag text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Kategori</small>
                                                <span class="fw-bold d-block" style="font-size: 0.8rem;">
                                                    {{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-1">
                                            <div class="bg-light rounded p-1 me-2">
                                                <i class="fas fa-map-marker-alt text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Lokasi</small>
                                                <span class="fw-bold d-block" style="font-size: 0.8rem;">
                                                    {{ $item->inputAspirasi->lokasi ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-1">
                                            <div class="bg-light rounded p-1 me-2">
                                                <i class="fas fa-calendar-day text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Tanggal</small>
                                                <span class="fw-bold d-block" style="font-size: 0.8rem;">
                                                    {{ date('d M Y', strtotime($item->tgl_aspirasi ?? $item->created_at)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                   <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-1">
                                            <div class="bg-light rounded p-1 me-2">
                                                <i class="fas fa-clock text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Waktu</small>
                                                <span class="fw-bold d-block" style="font-size: 0.8rem;">
                                                    {{ optional($item->inputAspirasi)->created_at?->translatedFormat('H:i') ?? date('H:i', strtotime($item->created_at)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Isi Aspirasi -->
                        <div class="card border-0 shadow-sm mb-2">
                            <div class="card-header bg-light py-1">
                                <h6 class="mb-0 fw-bold text-primary" style="font-size: 0.85rem;">
                                    <i class="fas fa-align-left me-2"></i>Isi Aspirasi
                                </h6>
                            </div>
                            <div class="card-body p-2">
                                <div class="bg-light rounded p-2" style="min-height: 60px; max-height: 150px; overflow-y: auto;">
                                    <p class="mb-0" style="line-height: 1.5; font-size: 0.8rem;">
                                        {{ $item->inputAspirasi->keterangan ?? 'Tidak ada keterangan' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Umpan Balik -->
                        <div class="card border-0 shadow-sm mb-2">
                            <div class="card-header bg-light py-1">
                                <h6 class="mb-0 fw-bold text-primary" style="font-size: 0.85rem;">
                                    <i class="fas fa-reply me-2"></i>Umpan Balik
                                </h6>
                            </div>
                            <div class="card-body p-2">
                                @if($item->feedback->count())
                                    @foreach($item->feedback as $index => $fb)
                                        <div class="card border-0 shadow-sm mb-1">
                                            <div class="card-header bg-light py-1">
                                                <strong style="font-size: 0.8rem;">Balasan {{ $index + 1 }}</strong>
                                                <small class="text-muted ms-2" style="font-size: 0.75rem;">
                                                    oleh {{ optional($fb->user)->username ?? 'Admin' }}
                                                </small>
                                            </div>
                                            <div class="card-body" style="font-size: 0.8rem;">
                                                {!! nl2br(e($fb->isi)) !!}
                                            </div>
                                            <div class="px-2 pb-1 text-end">
                                                <small class="text-muted" style="font-size: 0.75rem;">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $fb->created_at->format('d M Y H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-3 border rounded bg-light">
                                        <i class="fas fa-comment-slash text-muted fa-lg mb-2"></i>
                                        <p class="text-muted mb-0" style="font-size: 0.8rem;">
                                            Tidak ada umpan balik
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- END Kolom Kiri -->

                    <!-- Kolom Kanan - Foto -->
                    @if($item->inputAspirasi->photo ?? false)
                    <div class="col-md-5">
                        <div class="sticky-top" style="top: 0.5rem;">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light py-1">
                                    <h6 class="mb-0 fw-bold text-primary" style="font-size: 0.85rem;">
                                        <i class="fas fa-camera me-2"></i>Foto Pendukung
                                    </h6>
                                </div>
                                <div class="card-body p-2">
                                    @php
                                        $photoPath = 'aspirasi/' . ($item->inputAspirasi->photo ?? '');
                                        $photoUrl = $photoPath && file_exists(storage_path('app/public/' . $photoPath))
                                                    ? asset('storage/' . $photoPath)
                                                    : 'https://via.placeholder.com/400x300/e9ecef/6c757d?text=Foto+Tidak+Tersedia';
                                    @endphp
                                    
                                    <div class="position-relative mb-2">
                                        <img src="{{ $photoUrl }}"
                                             class="img-fluid rounded shadow-sm w-100 cursor-zoom"
                                             alt="Foto Aspirasi"
                                             style="height: 180px; object-fit: cover; cursor: pointer;"
                                             onclick="openImageModal('{{ $photoUrl }}', '{{ $item->inputAspirasi->photo }}')">
                                        
                                        <div class="position-absolute top-0 end-0 m-1">
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm rounded-circle shadow"
                                                    style="width: 24px; height: 24px;"
                                                    onclick="openImageModal('{{ $photoUrl }}', '{{ $item->inputAspirasi->photo }}')"
                                                    title="Perbesar">
                                                <i class="fas fa-search-plus" style="font-size: 0.75rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <small class="text-muted d-block mb-1" style="font-size: 0.75rem;">
                                            <i class="fas fa-file-image me-1"></i>
                                            {{ $item->inputAspirasi->photo }}
                                        </small>
                                        <button type="button" 
                                                class="btn btn-outline-primary btn-sm"
                                                style="font-size: 0.75rem; padding: 0.1rem 0.3rem;"
                                                onclick="openImageModal('{{ $photoUrl }}', '{{ $item->inputAspirasi->photo }}')">
                                            <i class="fas fa-expand-alt me-1"></i>Lihat Full Size
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif
                    <!-- END Kolom Kanan -->
                </div>
            </div>
            <!-- END Modal Body -->

            <!-- Footer -->
            <div class="modal-footer py-2 px-3 border-top">
                <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="font-size: 0.75rem; padding: 0.1rem 0.3rem;">
                    <i class="fas fa-times me-1"></i>Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<!-- Modal untuk Gambar Full Size -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0 bg-dark">
            <!-- Header dengan tombol X -->
            <div class="modal-header py-1 px-2 border-bottom border-secondary">
                <h6 class="modal-title mb-0 text-white" id="imageModalTitle" style="font-size: 0.8rem;">Foto Aspirasi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <!-- Body dengan gambar -->
            <div class="modal-body p-0 d-flex align-items-center justify-content-center" style="min-height: 70vh; background: #000;">
                <img id="modalImage" src="" alt="" class="img-fluid" style="max-height: 70vh; object-fit: contain;">
            </div>
            
            <!-- Footer dengan tombol aksi -->
            <div class="modal-footer py-1 px-2 border-top border-secondary">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <small class="text-white-50" id="imageInfo" style="font-size: 0.75rem;"></small>
                    <div class="d-flex gap-1">
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="rotateImage(-90)" style="font-size: 0.75rem; padding: 0.1rem 0.3rem;">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="rotateImage(90)" style="font-size: 0.75rem; padding: 0.1rem 0.3rem;">
                            <i class="fas fa-redo"></i>
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="downloadImage()" style="font-size: 0.75rem; padding: 0.1rem 0.3rem;">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal" style="font-size: 0.75rem; padding: 0.1rem 0.3rem;">
                            <i class="fas fa-times me-1"></i>Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('admin/js/laporan.js') }}"></script>
@endsection