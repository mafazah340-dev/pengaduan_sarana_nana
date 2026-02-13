@extends('admin.Layouts.LayoutUtama')

@section('title', 'Feedback Aspirasi')

@section('content')
<div class="container-fluid">
    <!-- Alert Success -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Alert Error -->
    @if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show mb-3" role="alert">
        <i class="fas fa-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <!-- Card Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <!-- JUDUL DI KIRI -->
            <div>
                <h6 class="m-0 font-weight-bold text-danger">
                    Umpan Balik
                </h6>
                @if($aspirasi->total() > 0)
                <small class="text-muted" style="font-size: 0.8rem;">
                    <i class="fas fa-clock me-1"></i>
                    {{ $aspirasi->total() }} aspirasi perlu feedback
                </small>
                @endif
            </div>
            
            <!-- SEARCH DI KANAN -->
            <div class="d-flex align-items-center gap-3">
                <!-- Search Input -->
                <div class="search-container" style="width: 250px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-danger text-white border-danger" style="padding: 0.35rem 0.5rem;">
                            <i class="fas fa-search fa-sm" id="searchIcon"></i>
                        </span>
                        <input type="text" 
                               class="form-control form-control-sm border-danger" 
                               id="searchInput" 
                               name="search"
                               placeholder="Cari NISN, nama, kategori..."
                               value="{{ request('search') }}"
                               autocomplete="off"
                               style="height: 32px; font-size: 0.85rem;">
                        @if(request('search'))
                        <button type="button" class="btn btn-outline-danger btn-sm" id="clearSearch" style="height: 32px; padding: 0 0.5rem;">
                            <i class="fas fa-times fa-sm"></i>
                        </button>
                        @endif
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="40" class="text-center py-2">No</th>
                            <th class="py-2">NISN & Nama</th>
                            <th class="py-2">Kategori</th>
                            <th class="py-2">Lokasi</th>
                            <th class="py-2">Tanggal</th>
                            <th width="80" class="text-center py-2">Status</th>
                            <th width="90" class="text-center py-2">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($aspirasi as $item)
                        <tr>
                            <td class="text-center align-middle" style="font-size: 0.85rem;">
                                {{ $aspirasi->firstItem() + $loop->iteration - 1 }}
                                <br>
                                @if($item->setuju === 1)
                                    <i class="fas fa-check-circle text-success" style="font-size: 0.7rem;" title="Disetujui"></i>
                                @elseif($item->setuju === 0)
                                    <i class="fas fa-folder text-secondary" style="font-size: 0.7rem;" title="Diarsipkan"></i>
                                @endif
                            </td>
                            
                            <!-- Kolom Siswa -->
                            <td class="align-middle" style="font-size: 0.85rem;">
                                <strong class="text-danger">{{ $item->inputAspirasi->nisn ?? 'Tidak ada NISN' }}</strong><br>
                                <small class="text-muted">{{ Str::limit($item->inputAspirasi->siswa->nama ?? '-', 20) }}</small>
                            </td>
                            
                            <!-- Kolom Kategori -->
                            <td class="align-middle" style="font-size: 0.85rem;">
                                <span class="badge bg-info px-2 py-1" style="font-size: 0.75rem;">
                                    {{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}
                                </span>
                            </td>
                            
                            <!-- Kolom Lokasi -->
                            <td class="align-middle" style="font-size: 0.85rem;">
                                {{ Str::limit($item->inputAspirasi->lokasi ?? '-', 20) }}
                            </td>
                            
                            <!-- Kolom Tanggal -->
                            <td class="align-middle" style="font-size: 0.85rem;">
                                {{ date('d M Y', strtotime($item->tgl_aspirasi ?? $item->created_at)) }}
                            </td>
                            
                            <!-- Kolom Status -->
                            <td class="text-center align-middle">
                                <span class="badge bg-info px-2 py-1" style="font-size: 0.75rem;">
                                    <i class="fas fa-cogs me-1"></i>
                                    Diproses
                                </span>
                            </td>
                            
                            <!-- Kolom Aksi -->
                            <td class="text-center align-middle">
                                <div class="d-flex justify-content-center gap-1">
                                    <!-- TOMBOL DETAIL -->
                                    <button type="button"  class="btn btn-primary btn-sm"
                                            data-bs-toggle="modal" 
                                            data-bs-target="#detailModal{{ $item->id_aspirasi }}"
                                            title="Lihat Detail" style="padding: 0.2rem 0.4rem; width: 28px; height: 28px;">
                                        <i class="fas fa-eye fa-xs"></i>
                                    </button>
                                    
                                    <!-- TOMBOL FEEDBACK -->
                                    <button type="button" class="btn btn-danger btn-sm"
                                            data-bs-toggle="modal"
                                            data-bs-target="#feedbackModal{{ $item->id_aspirasi }}"
                                            title="Berikan Feedback" style="padding: 0.2rem 0.4rem; width: 28px; height: 28px;">
                                        <i class="fas fa-reply fa-xs"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-inbox fa-2x mb-2"></i>
                                    <p class="mb-1" style="font-size: 0.95rem;">Tidak ada aspirasi yang perlu feedback</p>
                                    @if(request()->has('search'))
                                    <small class="mt-1" style="font-size: 0.8rem;">
                                        <a href="{{ route('admin.aspirasi.feedback.index') }}" class="text-danger">
                                            <i class="fas fa-redo me-1"></i>Tampilkan semua data
                                        </a>
                                    </small>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            
            <!-- 🔥 PAGINATION MERAH -->
            @if($aspirasi->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm pagination-red mb-0">
                        {{-- Previous Page Link --}}
                        @if($aspirasi->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $aspirasi->previousPageUrl() }}" aria-label="Previous" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </a>
                        </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $current = $aspirasi->currentPage();
                            $last = $aspirasi->lastPage();
                            $start = max(1, $current - 1);
                            $end = min($last, $current + 1);
                        @endphp
                        
                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $aspirasi->url(1) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">1</a>
                            </li>
                            @if($start > 2)
                            <li class="page-item disabled">
                                <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">...</span>
                            </li>
                            @endif
                        @endif
                        
                        @for($page = $start; $page <= $end; $page++)
                            @if($page == $current)
                            <li class="page-item active">
                                <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $page }}</span>
                            </li>
                            @else
                            <li class="page-item">
                                <a class="page-link" href="{{ $aspirasi->url($page) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $page }}</a>
                            </li>
                            @endif
                        @endfor
                        
                        @if($end < $last)
                            @if($end < $last - 1)
                            <li class="page-item disabled">
                                <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">...</span>
                            </li>
                            @endif
                            <li class="page-item">
                                <a class="page-link" href="{{ $aspirasi->url($last) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $last }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if($aspirasi->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $aspirasi->nextPageUrl() }}" aria-label="Next" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-right fa-sm"></i>
                            </a>
                        </li>
                        @else
                        <li class="page-item disabled">
                            <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-right fa-sm"></i>
                            </span>
                        </li>
                        @endif
                    </ul>
                </nav>
            </div>
            @endif
            
            <!-- Info jumlah data -->
            @if($aspirasi->total() > 0)
            <div class="text-center text-muted small mt-2" style="font-size: 0.8rem;">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $aspirasi->firstItem() }} - {{ $aspirasi->lastItem() }} dari {{ $aspirasi->total() }} data
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ================= MODAL DETAIL ================= -->
@foreach ($aspirasi as $item)
<div class="modal fade" id="detailModal{{ $item->id_aspirasi }}" tabindex="-1" aria-labelledby="detailModalLabel{{ $item->id_aspirasi }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow-lg">
            <!-- Header -->
            <div class="modal-header bg-gradient-primary text-black py-3 px-4 border-0">
                <div class="d-flex align-items-center w-100">
                    <div class="bg-white rounded-circle d-flex align-items-center justify-content-center me-2" 
                         style="width: 32px; height: 32px;">
                        <i class="fas fa-history text-primary" style="font-size: 0.9rem;"></i>
                    </div>
                    <div class="flex-fill">
                        <h6 class="modal-title mb-0 fw-bold" style="font-size: 1rem;">Detail Aspirasi</h6>
                        <small class="opacity-90 d-block" style="font-size: 0.8rem;">
                            <i class="far fa-calendar me-1"></i>{{ date('d M Y', strtotime($item->tgl_aspirasi ?? $item->created_at)) }}
                            • Status: <span class="badge bg-warning ms-1">Diproses</span>
                        </small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            
            <!-- Body -->
            <div class="modal-body p-4" style="max-height: 65vh; overflow-y: auto;">
                <div class="row">
                    <!-- Kolom Kiri - Informasi Aspirasi -->
                    <div class="{{ $item->inputAspirasi->photo ? 'col-md-7' : 'col-12' }}">
                        <!-- Identitas Siswa -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-body p-3">
                                <div class="d-flex align-items-start">
                                    <div class="bg-primary rounded-circle d-flex align-items-center justify-content-center me-3" 
                                         style="width: 40px; height: 40px;">
                                        <i class="fas fa-user-graduate text-white"></i>
                                    </div>
                                    <div class="flex-fill">
                                        <h6 class="mb-2 fw-bold text-dark">
                                            {{ $item->inputAspirasi->siswa->nama ?? $item->inputAspirasi->nisn }}
                                        </h6>
                                        <div class="d-flex flex-wrap gap-2 mb-2">
                                            <span class="badge bg-dark">
                                                <i class="fas fa-id-card me-1"></i>{{ $item->inputAspirasi->nisn }}
                                            </span>
                                            @if($item->inputAspirasi->siswa->kelas ?? false)
                                            <span class="badge bg-primary">
                                                <i class="fas fa-door-open me-1"></i>{{ $item->inputAspirasi->siswa->kelas }}
                                            </span>
                                            @endif
                                            @if($item->inputAspirasi->siswa->jurusan ?? false)
                                            <span class="badge bg-secondary" title="{{ $item->inputAspirasi->siswa->jurusan }}">
                                                <i class="fas fa-graduation-cap me-1"></i>{{ Str::limit($item->inputAspirasi->siswa->jurusan, 15) }}
                                            </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Informasi Aspirasi -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-bold text-primary">
                                    <i class="fas fa-info-circle me-2"></i>Informasi Aspirasi
                                </h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-light rounded p-2 me-2">
                                                <i class="fas fa-tag text-primary" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.8rem;">Kategori</small>
                                                <span class="fw-bold d-block">
                                                    {{ $item->inputAspirasi->kategori->nama_kategori ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-light rounded p-2 me-2">
                                                <i class="fas fa-map-marker-alt text-primary" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.8rem;">Lokasi</small>
                                                <span class="fw-bold d-block">
                                                    {{ $item->inputAspirasi->lokasi ?? '-' }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-light rounded p-2 me-2">
                                                <i class="fas fa-calendar-day text-primary" style="font-size: 0.9rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.8rem;">Tanggal</small>
                                                <span class="fw-bold d-block">
                                                    {{ date('d M Y', strtotime($item->tgl_aspirasi ?? $item->created_at)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                   <div class="col-md-6">
                                        <div class="d-flex align-items-center mb-2">
                                            <div class="bg-light rounded p-2 me-2">
                                                <i class="fas fa-clock text-primary" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block" style="font-size: 0.75rem;">Waktu</small>
                                                <span class="fw-bold d-block" >
                                                    {{ optional($item->inputAspirasi)->created_at?->translatedFormat('H:i') ?? date('H:i', strtotime($item->created_at)) }}
                                                </span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Isi Aspirasi -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-bold text-primary">
                                    <i class="fas fa-align-left me-2"></i>Isi Aspirasi
                                </h6>
                            </div>
                            <div class="card-body p-3">
                                <div class="bg-light rounded p-3" style="min-height: 80px; max-height: 200px; overflow-y: auto;">
                                    <p class="mb-0" style="line-height: 1.6;">
                                        {{ $item->inputAspirasi->keterangan ?? 'Tidak ada keterangan' }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Umpan Balik Sebelumnya -->
                        <div class="card border-0 shadow-sm mb-3">
                            <div class="card-header bg-light py-2">
                                <h6 class="mb-0 fw-bold text-primary">
                                    <i class="fas fa-reply me-2"></i>Umpan Balik Sebelumnya
                                </h6>
                            </div>
                            <div class="card-body p-3">
                                @if($item->feedback->count())
                                    @foreach($item->feedback as $index => $fb)
                                        <div class="card border-0 shadow-sm mb-2">
                                            <div class="card-header bg-light py-2">
                                                <strong>Balasan {{ $index + 1 }}</strong>
                                                <small class="text-muted ms-2">
                                                    oleh {{ $fb->user->username ?? 'Admin' }}
                                                </small>
                                            </div>
                                            <div class="card-body">
                                                {!! nl2br(e($fb->isi)) !!}
                                            </div>
                                            <div class="px-3 pb-2 text-end">
                                                <small class="text-muted">
                                                    <i class="far fa-clock me-1"></i>
                                                    {{ $fb->created_at->format('d M Y H:i') }}
                                                </small>
                                            </div>
                                        </div>
                                    @endforeach
                                @else
                                    <div class="text-center py-4 border rounded bg-light">
                                        <i class="fas fa-comment-slash text-muted fa-2x mb-3"></i>
                                        <p class="text-muted mb-0">
                                            Belum ada balasan
                                        </p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    <!-- END Kolom Kiri -->

                    <!-- Kolom Kanan - Foto -->
                    @if($item->inputAspirasi->photo)
                    <div class="col-md-5">
                        <div class="sticky-top" style="top: 1rem;">
                            <div class="card border-0 shadow-sm">
                                <div class="card-header bg-light py-2">
                                    <h6 class="mb-0 fw-bold text-primary">
                                        <i class="fas fa-camera me-2"></i>Foto Pendukung
                                    </h6>
                                </div>
                                <div class="card-body p-3">
                                    @php
                                        $photoPath = 'aspirasi/' . ($item->inputAspirasi->photo ?? '');
                                        $photoUrl = $photoPath && file_exists(storage_path('app/public/' . $photoPath))
                                                    ? asset('storage/' . $photoPath)
                                                    : 'https://via.placeholder.com/400x300/e9ecef/6c757d?text=Foto+Tidak+Tersedia';
                                    @endphp
                                    
                                    <div class="position-relative mb-3">
                                        <img src="{{ $photoUrl }}"
                                             class="img-fluid rounded shadow-sm w-100 cursor-zoom"
                                             alt="Foto Aspirasi"
                                             style="height: 200px; object-fit: cover; cursor: pointer;"
                                             onclick="openImageModal('{{ $photoUrl }}', '{{ $item->inputAspirasi->photo }}')">
                                        
                                        <div class="position-absolute top-0 end-0 m-2">
                                            <button type="button" 
                                                    class="btn btn-primary btn-sm rounded-circle shadow"
                                                    style="width: 28px; height: 28px;"
                                                    onclick="openImageModal('{{ $photoUrl }}', '{{ $item->inputAspirasi->photo }}')"
                                                    title="Perbesar">
                                                <i class="fas fa-search-plus" style="font-size: 0.8rem;"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <div class="text-center">
                                        <small class="text-muted d-block mb-2">
                                            <i class="fas fa-file-image me-1"></i>
                                            {{ $item->inputAspirasi->photo }}
                                        </small>
                                        <button type="button" 
                                                class="btn btn-outline-primary btn-sm"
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
            <div class="modal-footer py-3 px-4 border-top">
               
            </div>
        </div>
    </div>
</div>
<!-- ================= MODAL FEEDBACK ================= -->
<div class="modal fade" id="feedbackModal{{ $item->id_aspirasi }}" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <!-- FORM HARUS MULAI DI SINI -->
            <form method="POST" action="{{ route('admin.aspirasi.feedback.balas', $item->id_aspirasi) }}">
                @csrf

                <div class="modal-header bg-danger text-white py-2">
                    <h6 class="modal-title mb-0">
                        <i class="fas fa-reply me-2"></i>
                        Berikan Feedback
                    </h6>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body p-3">
                    <!-- Info Aspirasi -->
                   
                    <!-- FORM FEEDBACK -->
                    <div class="mb-3">
                        <label class="form-label fw-medium">
                            Isi Feedback <span class="text-danger">*</span>
                        </label>
                        <textarea name="isi"
                                  class="form-control"
                                  rows="6"
                                  required
                                  placeholder="Tulis feedback atau respons untuk aspirasi ini..."></textarea>
                    </div>

                    <div class="mb-3">
                      <label class="form-label fw-medium">
    Status Aspirasi <span class="text-danger">*</span>
</label>

<input type="text" class="form-control" value="Selesai" readonly>

<input type="hidden" name="status" value="selesai">

                        <small class="text-muted mt-1 d-block">
                            <i class="fas fa-info-circle me-1"></i>
                            Jika memilih "Selesai", aspirasi akan pindah ke riwayat
                        </small>
                    </div>
                </div>

                <!-- FOOTER HARUS MASIH DI DALAM FORM -->
                <div class="modal-footer py-2">
                    <button type="button"
                            class="btn btn-secondary btn-sm"
                            data-bs-dismiss="modal">
                        Batal
                    </button>

                    <button type="submit"
                            class="btn btn-danger btn-sm">
                        <i class="fas fa-paper-plane me-1"></i>
                        Kirim Feedback
                    </button>
                </div>
            </form>
            <!-- FORM SELESAI DI SINI -->
        </div>
    </div>
</div>
@endforeach

<!-- Modal untuk Gambar Full Size -->
<div class="modal fade" id="imageModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered modal-xl">
        <div class="modal-content border-0">
            <!-- Header dengan tombol X -->
            <div class="modal-header bg-dark text-white py-2 px-3">
                <h6 class="modal-title mb-0" id="imageModalTitle">Foto Aspirasi</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            
            <div class="modal-body p-0 bg-dark" style="min-height: 70vh;">
                <div class="d-flex align-items-center justify-content-center h-100">
                    <img id="modalImage" src="" alt="" class="img-fluid" style="max-height: 70vh; object-fit: contain;">
                </div>
            </div>
            
            <!-- Footer dengan tombol aksi -->
            <div class="modal-footer bg-dark py-2 px-3">
                <div class="d-flex justify-content-between w-100">
                    <small class="text-white-50" id="imageInfo"></small>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="rotateImage(-90)">
                            <i class="fas fa-undo"></i>
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="rotateImage(90)">
                            <i class="fas fa-redo"></i>
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" onclick="downloadImage()">
                            <i class="fas fa-download me-1"></i>Download
                        </button>
                        <button type="button" class="btn btn-outline-light btn-sm" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i>Tutup
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('admin/js/feedback.js') }}"></script>
@endsection