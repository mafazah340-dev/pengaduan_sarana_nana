@extends('admin.Layouts.LayoutUtama')

@section('title', 'Data User')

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

    <!-- Alert Error -->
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
                <h6 class="m-0 font-weight-bold text-danger">Data Pengguna</h6>
                @if($users->total() > 0)
                <small class="text-muted" style="font-size: 0.8rem;">
                    <i class="fas fa-users me-1"></i>
                    {{ $users->total() }} Pengguna Terdaftar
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
                               placeholder="Cari user..."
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
                    <button class="btn btn-danger btn-sm px-3 py-1" data-bs-toggle="modal" data-bs-target="#modalTambah" title="Tambah User">
                        <i class="fas fa-plus me-1"></i>
                        Tambah
                    </button>
                </div>
            </div>
        </div>
        
        <!-- Table -->
        <div class="card-body p-0">
            <!-- Loading Overlay -->
            <div id="loadingOverlay" style="display: none; position: absolute; top: 0; left: 0; width: 100%; height: 100%; background: rgba(255,255,255,0.8); z-index: 1000;">
                <div class="d-flex justify-content-center align-items-center" style="height: 100%;">
                    <div class="text-center">
                        <div class="spinner-border text-danger" role="status">
                            <span class="visually-hidden">Loading...</span>
                        </div>
                        <p class="mt-2 text-muted" style="font-size: 0.9rem;">Mencari data...</p>
                    </div>
                </div>
            </div>
            
            <div class="table-responsive">
                <table class="table table-sm table-hover mb-0">
                    <thead>
                        <tr>
                            <th width="40" class="text-center">No</th>
                            <th width="120" >Username</th>
                            <th width="120">Nama Panggilan</th>
                            <th width="100">Role</th>
                            <th width="90" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @forelse($users as $i => $user)
                        <tr>
                            <td class="text-center" style="font-size: 0.85rem;">{{ ($users->currentPage() - 1) * $users->perPage() + $i + 1 }}</td>
                            <td style="font-size: 0.85rem;">
                                <strong class="text-danger">{{ $user->username }}</strong>
                            </td>
                            <td style="font-size: 0.85rem;">{{ $user->name }}</td>
                            <td style="font-size: 0.85rem;">
                                @if($user->role == 'admin')
                                <span class="badge bg-primary px-2 py-1" style="font-size: 0.75rem;">Admin</span>
                                @elseif($user->role == 'kepsek')
                                <span class="badge bg-warning text-dark px-2 py-1" style="font-size: 0.75rem;">Kepsek</span>
                                @elseif($user->role == 'siswa')
                                <span class="badge bg-success px-2 py-1" style="font-size: 0.75rem;">Siswa</span>
                                @else
                                <span class="badge bg-secondary px-2 py-1" style="font-size: 0.75rem;">{{ ucfirst($user->role) }}</span>
                                @endif
                            </td>
                        <td class="text-center">
    <div class="btn-group btn-group-sm" role="group">
        <button type="button" class="btn btn-warning btn-sm" 
            onclick="editUser('{{ $user->id_user }}', '{{ $user->username }}', '{{ $user->name }}', '{{ $user->role }}')"
            title="Edit" style="padding: 0.2rem 0.5rem;">
            <i class="fas fa-edit fa-sm"></i>
        </button>
        
        <button type="button" class="btn btn-danger btn-sm" 
            onclick="showDeleteModal('{{ $user->id_user }}', '{{ $user->username }}')"
            title="Hapus" style="padding: 0.2rem 0.5rem;">
            <i class="fas fa-trash fa-sm"></i>
        </button>
    </div>
</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="text-muted">
                                    <i class="fas fa-users fa-2x mb-2"></i>
                                    <p class="mb-1" style="font-size: 0.95rem;">Tidak ada data user</p>
                                    @if(request('search'))
                                    <small class="mt-1" style="font-size: 0.8rem;">
                                        <a href="{{ route('admin.datauser.index') }}" class="text-danger">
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
            @if($users->hasPages())
            <div class="d-flex justify-content-center mt-3 pb-3">
                <nav aria-label="Page navigation">
                    <ul class="pagination pagination-sm pagination-red mb-0">
                        {{-- Previous Page Link --}}
                        @if($users->onFirstPage())
                        <li class="page-item disabled">
                            <span class="page-link" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </span>
                        </li>
                        @else
                        <li class="page-item">
                            <a class="page-link" href="{{ $users->previousPageUrl() }}" aria-label="Previous" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
                                <i class="fas fa-chevron-left fa-sm"></i>
                            </a>
                        </li>
                        @endif

                        {{-- Pagination Elements --}}
                        @php
                            $current = $users->currentPage();
                            $last = $users->lastPage();
                            $start = max(1, $current - 1);
                            $end = min($last, $current + 1);
                        @endphp
                        
                        @if($start > 1)
                            <li class="page-item">
                                <a class="page-link" href="{{ $users->url(1) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">1</a>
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
                                <a class="page-link" href="{{ $users->url($page) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $page }}</a>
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
                                <a class="page-link" href="{{ $users->url($last) }}" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">{{ $last }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if($users->hasMorePages())
                        <li class="page-item">
                            <a class="page-link" href="{{ $users->nextPageUrl() }}" aria-label="Next" style="padding: 0.3rem 0.6rem; font-size: 0.8rem;">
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
            @if($users->total() > 0)
            <div class="text-center text-muted small mt-2" style="font-size: 0.8rem;">
                <i class="fas fa-info-circle me-1"></i>
                Menampilkan {{ $users->firstItem() }} - {{ $users->lastItem() }} dari {{ $users->total() }} data
            </div>
            @endif
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH ================= -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-user-plus me-2"></i>
                    Tambah User Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('admin.datauser.store') }}" method="POST" id="formTambah">
                @csrf
                <div class="modal-body p-3">
                    <div class="mb-3">
                        <label for="username" class="form-label" style="font-size: 0.9rem;">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="username" name="username" 
                               placeholder="Masukkan username" required style="font-size: 0.9rem;">
                        <small class="text-muted" style="font-size: 0.8rem;">Username harus unik dan tidak boleh mengandung spasi</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="password" class="form-label" style="font-size: 0.9rem;">Password <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <input type="password" class="form-control form-control-sm" id="password" name="password" 
                                   placeholder="Masukkan password" required style="font-size: 0.9rem;">
                            <button class="btn btn-outline-secondary btn-sm" type="button" id="togglePassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted" style="font-size: 0.8rem;">Minimal 6 karakter</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label" style="font-size: 0.9rem;">Nama Panggilan <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="name" name="name" 
                               placeholder="Masukkan nama lengkap" required style="font-size: 0.9rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="role" class="form-label" style="font-size: 0.9rem;">Role <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" id="role" name="role" required style="font-size: 0.9rem;">
                            <option value="">Pilih Role</option>
                            <option value="admin">Admin</option>
                            <option value="kepsek">Kepala Sekolah</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="font-size: 0.85rem;">
                        <i class="fas fa-times me-1"></i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-danger btn-sm" style="font-size: 0.85rem;">
                        <i class="fas fa-save me-1"></i>
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- ================= MODAL EDIT ================= -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-labelledby="modalEditLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-warning text-dark py-2">
                <h6 class="modal-title mb-0">
                    <i class="fas fa-edit me-2"></i>
                    Edit Data User
                </h6>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formEdit" method="POST">
                @csrf
                @method('PUT')
                <div class="modal-body p-3">
                    <input type="hidden" id="edit_id_user" name="id_user">
                    <div class="mb-3">
                        <label for="edit_username" class="form-label" style="font-size: 0.9rem;">Username <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="edit_username" name="username" 
                               required style="font-size: 0.9rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_password" class="form-label" style="font-size: 0.9rem;">Password Baru</label>
                        <div class="input-group">
                            <input type="password" class="form-control form-control-sm" id="edit_password" name="password" 
                                   placeholder="Kosongkan jika tidak diubah" style="font-size: 0.9rem;">
                            <button class="btn btn-outline-secondary btn-sm" type="button" id="toggleEditPassword">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <small class="text-muted" style="font-size: 0.8rem;">Biarkan kosong jika tidak ingin mengubah password</small>
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_name" class="form-label" style="font-size: 0.9rem;">Nama Panggilan<span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-sm" id="edit_name" name="name" 
                               placeholder="Masukkan nama lengkap" required style="font-size: 0.9rem;">
                    </div>
                    
                    <div class="mb-3">
                        <label for="edit_role" class="form-label" style="font-size: 0.9rem;">Role <span class="text-danger">*</span></label>
                        <select class="form-select form-select-sm" id="edit_role" name="role" required style="font-size: 0.9rem;">
                             <option value="siswa">Siswa</option>
                            <option value="admin">Admin</option>
                            <option value="kepsek">Kepala Sekolah</option>
                        </select>
                    </div>
                </div>
                
                <div class="modal-footer py-2">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal" style="font-size: 0.85rem;">
                        <i class="fas fa-times me-1"></i>
                        Batal
                    </button>
                    <button type="submit" class="btn btn-warning btn-sm" style="font-size: 0.85rem;">
                        <i class="fas fa-save me-1"></i>
                        Update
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
                <h6 class="mb-2 text-dark fw-bold">Hapus User</h6>
                <p class="mb-2 text-muted" style="font-size: 0.85rem;">
                    Apakah Anda yakin ingin menghapus user:
                </p>
                <div class="mb-3 p-2 border rounded" style="background-color: #f8f9fa;">
                    <p class="mb-0">
                        <strong>Username:</strong> 
                        <span id="deleteUserName" class="text-danger fw-bold"></span>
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
                    <form id="deleteFormModal" method="POST" style="display: inline;">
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
<script src="{{ asset('admin/js/DataUser.js') }}"></script>

@endsection