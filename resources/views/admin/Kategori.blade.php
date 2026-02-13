@extends('admin.Layouts.LayoutUtama')

@section('title', 'Data Kategori')

@section('content')
<div class="container-fluid">
    <!-- Alert Success -->
    @if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show py-3" role="alert" style="background-color: #dc3545; color: white; border: none;">
        <div class="d-flex align-items-center">
           <div style="flex: 1;">
                <div class="d-flex align-items-center mb-1">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>
                   
                </div>
                <div class="small opacity-90">
                    @foreach ($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
            <button type="button" class="btn-close btn-close-white ms-3" data-bs-dismiss="alert" aria-label="Tutup"></button>
        </div>
    </div>
@endif

    <!-- Data Table -->
    <div class="card shadow mb-4">
        <!-- Card Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <!-- JUDUL DI KIRI -->
            <div>
                <h6 class="m-0 font-weight-bold text-danger">Data Kategori</h6>
                @if($kategori->total() > 0)
                <small class="text-muted" style="font-size: 0.8rem;">
                    <i class="fas fa-tags me-1"></i>
                    {{ $kategori->total() }} Kategori Terdaftar
                </small>
                @endif
            </div>
            
            <!-- SEARCH & TOMBOL DI KANAN -->
            <div class="d-flex align-items-center gap-3">
                <!-- Search Input -->
                <div class="search-container" style="width: 200px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-danger text-white border-danger" style="padding: 0.35rem 0.5rem;">
                            <i class="fas fa-search fa-sm" id="searchIcon"></i>
                        </span>
                        <input type="text" 
                               class="form-control form-control-sm border-danger" 
                               id="searchInput" 
                               name="search"
                               placeholder="Cari kategori..."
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
                
                <!-- Tombol Tambah -->
                <div>
                    <button class="btn btn-danger btn-sm px-3 py-1" data-bs-toggle="modal" data-bs-target="#modalTambah" title="Tambah Kategori">
                        <i class="fas fa-plus me-1"></i>
                        Tambah
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Table -->
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="40" class="text-center">No</th>
                            <th Width="90">Nama Kategori</th>
                            <th width="90" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($kategori as $i => $k)
                        <tr>
                            <td class="text-center" style="font-size: 0.85rem;">{{ $kategori->firstItem() + $i }}</td>
                            <td style="font-size: 0.85rem;">
                                <strong class="text-danger">{{ $k->nama_kategori }}</strong>
                            </td>
                            <td class="text-center">
                                <div class="btn-group btn-group-sm" role="group">
                                    <button type="button" class="btn btn-warning btn-sm" 
                                        onclick="editKategori('{{ $k->id_kategori }}', '{{ $k->nama_kategori }}')"
                                        data-bs-toggle="modal" data-bs-target="#modalEdit"
                                        title="Edit" style="padding: 0.2rem 0.5rem;">
                                        <i class="fas fa-edit fa-sm"></i>
                                    </button>
                                    
                                    <button type="button" class="btn btn-danger btn-sm" 
                                        onclick="showDeleteModal('{{ $k->id_kategori }}', '{{ $k->nama_kategori }}')"
                                        title="Hapus" style="padding: 0.2rem 0.5rem;">
                                        <i class="fas fa-trash fa-sm"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-tags fa-2x mb-2"></i>
                                    <p class="mb-1" style="font-size: 0.95rem;">Tidak ada data kategori</p>
                                    @if(request('search'))
                                    <small class="mt-1" style="font-size: 0.8rem;">
                                        <a href="{{ route('admin.kategori.index') }}" class="text-danger">
                                            <i class="fas fa-redo me-1"></i>Tampilkan semua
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
            @if($kategori->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm pagination-red mb-0">
                        {{-- Previous Page Link --}}
                        @if($kategori->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $kategori->previousPageUrl() }}" aria-label="Previous" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </a>
                        </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $current = $kategori->currentPage();
                            $last = $kategori->lastPage();
                            $start = max(1, $current - 1);
                            $end = min($last, $current + 1);
                        @endphp
                        
                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $kategori->url(1) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">1</a>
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
                                <a class="page-link" href="{{ $kategori->url($page) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $page }}</a>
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
                                <a class="page-link" href="{{ $kategori->url($last) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $last }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if($kategori->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $kategori->nextPageUrl() }}" aria-label="Next" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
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
            @if($kategori->total() > 0)
            <div class="text-center text-muted small mt-2" style="font-size: 0.8rem;">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $kategori->firstItem() }} - {{ $kategori->lastItem() }} dari {{ $kategori->total() }} data
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-plus me-2"></i>Tambah Kategori
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.kategori.store') }}" method="POST" id="formTambah">
                @csrf
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" name="nama_kategori" required style="font-size: 0.9rem;">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="font-size: 0.85rem;">Batal</button>
                    <button type="submit" class="btn btn-danger btn-sm" style="font-size: 0.85rem;">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Kategori
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">Nama Kategori <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="edit_nama_kategori" name="nama_kategori" required style="font-size: 0.9rem;">
                    </div>
                </div>
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="font-size: 0.85rem;">Batal</button>
                    <button type="submit" class="btn btn-warning btn-sm" style="font-size: 0.85rem;">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL DELETE ================= -->
<div class="modal fade" id="modalDelete" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <div class="modal-content border-0 shadow">
            <div class="modal-body p-4 text-center">
                <!-- Icon Warning -->
                <div class="mb-3">
                    <div class="mx-auto rounded-circle bg-danger d-flex align-items-center justify-content-center" style="width: 64px; height: 64px;">
                        <i class="fas fa-exclamation fa-2x text-white"></i>
                    </div>
                </div>
                
                <!-- Pesan Konfirmasi -->
                <h6 class="mb-2 text-dark fw-bold">Hapus Kategori</h6>
                <p class="mb-3 text-muted" style="font-size: 0.85rem;">
                    Apakah Anda yakin ingin menghapus kategori 
                    <span id="deleteItemName" class="fw-bold text-danger"></span>?
                </p>
                <p class="small text-muted mb-3" style="font-size: 0.8rem;">
                    <i class="fas fa-info-circle me-1"></i>
                    Data yang dihapus tidak dapat dikembalikan
                </p>
                
                <!-- Tombol Aksi -->
                <div class="d-flex justify-content-center gap-2">
                    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">
                        Batal
                    </button>
                    <form id="deleteForm" method="POST" style="display: inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm px-3">
                            Hapus
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="{{ asset('admin/js/kategori.js') }}"></script>

@endsection