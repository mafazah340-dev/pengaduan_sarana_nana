@extends('admin.Layouts.LayoutUtama')

@section('title', 'Data Siswa')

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


@if (session('warning'))
    <div class="alert alert-warning">
        {{ session('warning') }}
    </div>
@endif


    <!-- Data Table -->
    <div class="card shadow mb-4">
        <!-- Card Header -->
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <!-- JUDUL DI KIRI -->
            <div>
                <h6 class="m-0 font-weight-bold text-danger">Data Siswa</h6>
                @if($siswas->total() > 0)
                <small class="text-muted" style="font-size: 0.8rem;">
                    <i class="fas fa-users me-1"></i>
                    {{ $siswas->total() }} Siswa Terdaftar
                </small>
                @endif
            </div>
            
            <!-- SEARCH & TOMBOL DI KANAN -->
            <div class="d-flex align-items-center gap-3">
                <!-- Search Input -->
                <div class="search-container" style="width: 200px;">
                    <div class="input-group input-group-sm">
                        <span class="input-group-text bg-danger text-white border-danger" style="padding: 0.35rem 0.5rem;">
                            <i class="fas fa-search fa-sm"></i>
                        </span>
                        <input type="text" 
                               class="form-control form-control-sm border-danger" 
                               id="searchInput" 
                               name="search"
                               placeholder="Cari siswa..."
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
                <div class="d-flex gap-2">
    <!-- Tombol Import -->
    <button class="btn btn-success btn-sm px-3 py-1"
        data-bs-toggle="modal"
        data-bs-target="#modalImport">
        <i class="fas fa-file-excel me-1"></i>
        Import
    </button>
                    <button class="btn btn-danger btn-sm px-3 py-1" data-bs-toggle="modal" data-bs-target="#modalTambah" title="Tambah Siswa">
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
                            <th width="100">NISN</th>
                            <th>Nama</th>
                            <th width="120">Kelas</th>
                            <th width="90">Jurusan</th>
                            <th width="90" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($siswas as $i => $siswa)
                        <tr>
                            <td class="text-center" style="font-size: 0.85rem;">{{ $siswas->firstItem() + $i }}</td>
                            <td style="font-size: 0.85rem;">
                                <strong class="text-danger">{{ $siswa->nisn }}</strong>
                            </td>
                            <td style="font-size: 0.85rem;">{{ $siswa->nama }}</td>
                            <td style="font-size: 0.85rem;">
                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.75rem;">{{ $siswa->kelas }}</span>
                            </td>
                            <td style="font-size: 0.85rem;">
                                <span class="badge bg-info px-2 py-1" style="font-size: 0.75rem;">{{ $siswa->jurusan }}</span>
                            </td>
                           <td class="text-center">
    <div class="btn-group btn-group-sm" role="group">
        <button type="button" class="btn btn-warning btn-sm" 
            onclick="editSiswa('{{ $siswa->nisn }}', '{{ $siswa->nama }}', '{{ $siswa->kelas }}', '{{ $siswa->jurusan }}')"
            data-bs-toggle="modal" data-bs-target="#modalEdit"
            title="Edit" style="padding: 0.2rem 0.5rem;">
            <i class="fas fa-edit fa-sm"></i>
        </button>
        
        <button type="button" class="btn btn-danger btn-sm delete-btn" 
            onclick="showDeleteModal('{{ $siswa->nisn }}', '{{ $siswa->nama }}')"
            title="Hapus" style="padding: 0.2rem 0.5rem;">
            <i class="fas fa-trash fa-sm"></i>
        </button>
    </div>
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <p class="mb-1" style="font-size: 0.95rem;">Tidak ada data siswa</p>
                                    @if(request('search'))
                                    <small class="mt-1" style="font-size: 0.8rem;">
                                        <a href="{{ route('admin.datapengguna.index') }}" class="text-danger">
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
            @if($siswas->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm pagination-red mb-0">
                        {{-- Previous Page Link --}}
                        @if($siswas->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $siswas->previousPageUrl() }}" aria-label="Previous" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </a>
                        </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $current = $siswas->currentPage();
                            $last = $siswas->lastPage();
                            $start = max(1, $current - 1);
                            $end = min($last, $current + 1);
                        @endphp
                        
                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $siswas->url(1) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">1</a>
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
                                <a class="page-link" href="{{ $siswas->url($page) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $page }}</a>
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
                                <a class="page-link" href="{{ $siswas->url($last) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $last }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if($siswas->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $siswas->nextPageUrl() }}" aria-label="Next" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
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
            @if($siswas->total() > 0)
            <div class="text-center text-muted small mt-2" style="font-size: 0.8rem;">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $siswas->firstItem() }} - {{ $siswas->lastItem() }} dari {{ $siswas->total() }} data
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>Tambah Siswa Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.datapengguna.store') }}" method="POST">
                @csrf
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">NISN <span class="text-danger"></span></label>
                        <input type="text" class="form-control form-control-sm" name="nisn" required maxlength="10" style="font-size: 0.9rem;">
                        <small class="text-muted" style="font-size: 0.8rem;">NISN juga digunakan sebagai password login</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">Nama Lengkap <span class="text-danger"></span></label>
                        <input type="text" class="form-control form-control-sm" name="nama" required style="font-size: 0.9rem;">
                    </div>
                   <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">Kelas <span class="text-danger">*</span></label>
                        <select name="kelas" class="form-select form-select-sm" required>
                            <option value="">-- Pilih Kelas --</option>
                            <option value="10">10</option>
                            <option value="11">11</option>
                            <option value="12">12</option>
                        </select>
                    </div>

                   <div class="mb-3">
                    <label class="form-label" style="font-size: 0.9rem;">Jurusan <span class="text-danger">*</span></label>
                    <select name="jurusan" class="form-select form-select-sm" required>
                        <option value="">-- Pilih Jurusan --</option>
                        <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
                        <option value="Farmasi Klinis dan Komunitas">Farmasi Klinis dan Komunitas</option>
                        <option value="Bisnis Daring dan Pemasaran">Bisnis Daring dan Pemasaran</option>
                    </select>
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
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-edit me-2"></i>Edit Data Siswa
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">NISN</label>
                        <input type="text" class="form-control form-control-sm" id="edit_nisn" name="nisn" readonly style="font-size: 0.9rem;">
                    </div>
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="edit_nama" name="nama" required style="font-size: 0.9rem;">
                    </div>
                   <div class="mb-3">
    <label class="form-label" style="font-size: 0.9rem;">Kelas <span class="text-danger">*</span></label>
    <select id="edit_kelas" name="kelas" class="form-select form-select-sm" required>
        <option value="10">10</option>
        <option value="11">11</option>
        <option value="12">12</option>
    </select>
</div>
<div class="mb-3">
    <label class="form-label" style="font-size: 0.9rem;">Jurusan <span class="text-danger">*</span></label>
    <select id="edit_jurusan" name="jurusan" class="form-select form-select-sm" required>
        <option value="Rekayasa Perangkat Lunak">Rekayasa Perangkat Lunak</option>
        <option value="Farmasi Klinis dan Komunitas">Farmasi Klinis dan Komunitas</option>
        <option value="Bisnis Daring dan Pemasaran">Bisnis Daring dan Pemasaran</option>
    </select>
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

<!-- ================= MODAL IMPORT EXCEL ================= -->
<div class="modal fade" id="modalImport" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-success text-white py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-file-excel me-2"></i>Import Data Siswa
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>

      <form action="{{ route('admin.datapengguna.import') }}" method="POST" enctype="multipart/form-data">
    @csrf
    

                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label class="form-label" style="font-size: 0.9rem;">
                            File Excel
                        </label>
                        <input type="file"
                            name="file"
                            class="form-control form-control-sm"
                            accept=".xls,.xlsx,.csv"
                            required>

                        <small class="text-muted">
                            Format kolom: <b>nisn | nama | kelas | jurusan</b>
                        </small>
                    </div>
                </div>

                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success btn-sm">
                        <i class="fas fa-upload me-1"></i> Import
                    </button>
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
                <h6 class="mb-2 text-dark fw-bold">Hapus Siswa</h6>
                <p class="mb-2 text-muted" style="font-size: 0.85rem;">
                    Apakah Anda yakin ingin menghapus siswa:
                </p>
                <div class="mb-3 p-2 border rounded" style="background-color: #f8f9fa;">
                    <p class="mb-1">
                        <strong>Nama:</strong> 
                        <span id="deleteSiswaName" class="text-danger"></span>
                    </p>
                    <p class="mb-0">
                        <strong>NISN:</strong> 
                        <span id="deleteSiswaNisn" class="text-danger"></span>
                    </p>
                </div>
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



<script src="{{ asset('admin/js/DataPengguna.js') }}"></script>
@endsection