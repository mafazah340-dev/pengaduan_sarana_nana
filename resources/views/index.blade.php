<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Sistem Aspirasi Sekolah - Sarana pengaduan dan aspirasi">
    <meta name="author" content="">
    
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
    <title>RUANGLAPOR - Sistem Aspirasi Sekolah</title>

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    
    <!-- Custom CSS -->
     <link rel="stylesheet" href="{{ asset('index.css') }}">
</head>

<body>
    <!-- Preloader -->
    <div class="preloader" style="position: fixed; width: 100%; height: 100%; background: var(--white); z-index: 9999; display: flex; align-items: center; justify-content: center;">
        <div class="spinner-border text-danger" style="width: 2rem; height: 2rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <!-- Scroll to top button -->
    <div class="scroll-to-top">
        <i class="bi bi-chevron-up"></i>
    </div>

    <!-- Header -->
<header class="header-area header-sticky">
    <div class="container">
        <nav class="navbar navbar-expand-lg navbar-light">
            <!-- Logo -->
            <a class="navbar-brand logo" href="#">
                <h4><img src="{{ asset('img/logo.png') }}" alt="LAPSAMASKDA" height="30" class="me-2">RUANGLAPOR</h4>
            </a>
            
            <!-- Mobile Toggle -->
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <!-- Navigation Menu -->
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="#hero">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#features">Panduan</a>
                    </li>
                    
                    <li class="nav-item">
                        <a class="nav-link" href="#aspirasi-terbaru">Aspirasi</a>
                    </li>
                    @auth
                    <!-- Tampilkan ini jika user sudah login -->
                    <li class="nav-item dropdown ms-lg-3">
                        <a class="nav-link dropdown-toggle main-red-button" href="#" role="button" 
                           data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="bi bi-person-circle me-2"></i>{{ Auth::user()->username ?? 'User' }}
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                                {{-- MENU KHUSUS SISWA --}}
                            @if(Auth::user()->role === 'siswa')
                            <li>
                                <a class="dropdown-item" href="{{ route('aspirasi.saya') }}">
                                    <i class="bi bi-chat-dots me-2"></i>Aspirasi Saya
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @endif
                            {{-- Tampilkan Dashboard hanya untuk Admin dan Kepsek --}}
                            @if(Auth::user()->role === 'admin' || Auth::user()->role === 'kepsek')
                            <li>
                                <a class="dropdown-item" href="{{ route('dashboard.redirect') }}">
                                    <i class="bi bi-speedometer2 me-2"></i>Dashboard
                                </a>
                            </li>
                            <li><hr class="dropdown-divider"></li>
                            @endif
                           
                            <li>
                                <form method="POST" action="{{ route('logout') }}" id="logout-form">
                                    @csrf
                                    <a class="dropdown-item text-danger" href="#" 
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="bi bi-box-arrow-right me-2"></i>Logout
                                    </a>
                                </form>
                            </li>
                        </ul>
                    </li>
                    @else
                    <!-- Tampilkan ini jika user belum login -->
                    <li class="nav-item ms-lg-3">
                        <a class="nav-link main-red-button" href="#" data-bs-toggle="modal" data-bs-target="#loginModal">
                            <i class="bi bi-box-arrow-in-right me-2"></i>Login
                        </a>
                    </li>
                    @endauth
                </ul>
            </div>
        </nav>
    </div>
</header>
    <!-- Hero Section -->
 <section id="hero" class="hero-section fade-in">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6 hero-content">
                <h1>Layanan <span>Pengaduan</span> dan Aspirasi SMK <span>Maskumambang 2</span></h1>
                <p class="text-justify" style="text-align: justify;">
                  
                </p>
                {{-- Tombol hanya muncul untuk user yang BUKAN admin/kepsek atau belum login --}}
                @auth
                    @if(Auth::user()->role !== 'admin' && Auth::user()->role !== 'kepsek')
                    <a href="#kirim-aspirasi" class="btn-hero scroll-to-form btn-danger" style="background-color: #dc3545; border-color: #dc3545;">
                        <i class="bi bi-pencil-square"></i> Tulis Aspirasi Sekarang
                    </a>
                    @endif
                @else
                <a href="#kirim-aspirasi" class="btn-hero scroll-to-form btn-danger" style="background-color: #dc3545; border-color: #dc3545;">
                    <i class="bi bi-pencil-square"></i> Tulis Aspirasi Sekarang
                </a>
                @endauth
            </div>
            <div class="col-lg-6 hero-image">
                <img src="{{ asset('img/gedung.png') }}" 
                     alt="Aspirasi Sekolah" class="img-fluid">
            </div>
        </div>
    </div>
</section>

<!-- Features Section - PANDUAN 4 SEJAJAR -->
<section id="features" class="features-section">
    <div class="container">
        <div class="section-title">
            <h2>Panduan</h2>
            <p>Ikuti 4 langkah mudah untuk menyampaikan aspirasi Anda</p>
        </div>
        
        <div class="row g-2 justify-content-center">
            <!-- Feature 1 -->
            <div class="col-lg-3 col-md-6 slide-up" style="animation-delay: 0.1s">
                <div class="feature-card position-relative">
                    <div class="feature-number">01</div>
                    <div class="feature-icon">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h4>Tulis Aspirasi</h4>
                    <p>Sampaikan aspirasi, kritik, atau saran Anda dengan jelas dan lengkap melalui formulir yang tersedia.</p>
                </div>
            </div>
            
            <!-- Feature 2 -->
            <div class="col-lg-3 col-md-6 slide-up" style="animation-delay: 0.2s">
                <div class="feature-card position-relative">
                    <div class="feature-number">02</div>
                    <div class="feature-icon">
                        <i class="bi bi-tags"></i>
                    </div>
                    <h4>Pilih Kategori</h4>
                    <p>Pilih kategori aspirasi agar laporan Anda dapat diproses oleh pihak yang tepat.</p>
                </div>
            </div>
            
            <!-- Feature 3 -->
            <div class="col-lg-3 col-md-6 slide-up" style="animation-delay: 0.3s">
                <div class="feature-card position-relative">
                    <div class="feature-number">03</div>
                    <div class="feature-icon">
                        <i class="bi bi-send-check"></i>
                    </div>
                    <h4>Kirim Aspirasi</h4>
                    <p>Periksa kembali data yang Anda isi, lalu klik tombol Kirim Aspirasi.</p>
                </div>
            </div>
            
            <!-- Feature 4 -->
            <div class="col-lg-3 col-md-6 slide-up" style="animation-delay: 0.4s">
                <div class="feature-card position-relative">
                    <div class="feature-number">04</div>
                    <div class="feature-icon">
                        <i class="bi bi-eye"></i>
                    </div>
                    <h4>Pantau Status</h4>
                    <p>Pantau status aspirasi Anda secara berkala hingga mendapatkan tanggapan atau tindak lanjut.</p>
                </div>
            </div>
        </div>
    </div>
</section>
    @php use Illuminate\Support\Str; @endphp
    
    {{-- Hanya tampilkan section Kirim Aspirasi jika user BUKAN admin/kepsek --}}
    @auth
        @if(Auth::user()->role !== 'admin' && Auth::user()->role !== 'kepsek')
        <!-- Kirim Aspirasi Section -->
        <section id="kirim-aspirasi" class="aspirasi-form-section">
            <div class="container">
                <div class="section-title">
                    <h2>Kirim <span>Aspirasi</span> Anda</h2>
                    <p>Sampaikan aspirasi, kritik, atau saran untuk perbaikan sekolah kita</p>
                </div>
                
                <div class="row justify-content-center">
                    <div class="col-lg-10">
                        <div class="aspirasi-form-container">
                            
                          <!-- Success Message -->
                            <div id="successMessage" class="success-message d-none">
                                <div class="success-icon">
                                    <i class="bi bi-check-lg"></i>
                                </div>
                                <h3 class="text-success mb-3">Aspirasi Berhasil Dikirim!</h3>
                                <p class="mb-4">Terima kasih telah menyampaikan aspirasi Anda. Tim kami akan segera meninjau dan menindaklanjuti aspirasi tersebut.</p>
                                <div class="mt-4 d-flex flex-wrap justify-content-center gap-2">
                                    <button class="btn btn-success btn-sm px-3" onclick="resetForm()">
                                        <i class="bi bi-plus-circle me-1"></i>Kirim Aspirasi Lain
                                    </button>
                                  <a href="{{ route('aspirasi.saya') }}" class="btn btn-outline-success btn-sm px-3">
                                        <i class="bi bi-list-check me-1"></i>Lihat Aspirasi Saya
                                    </a>
                                </div>
                            </div>
                            <!-- Form Aspirasi -->
                            <form id="aspirasiForm" method="POST" action="{{ route('aspirasi.store') }}" novalidate>
                                @csrf
                                
                                @auth
                                <input type="hidden" name="id_user" value="{{ Auth::id() }}">
                                @endauth
                                
                                <input type="hidden" id="temp_form_data" name="temp_form_data" value="">
                                
                                <!-- ROW 1: Kategori dan Lokasi -->
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="kategori" class="form-label fw-semibold">Kategori Aspirasi <span class="text-danger">*</span></label>
                                        <select class="form-select form-control-custom" id="kategori" name="id_kategori" required>
                                            <option value="" selected disabled>Pilih Kategori</option>
                                            @foreach($kategories as $kategori)
                                                <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                                            @endforeach
                                        </select>
                                        <div class="invalid-feedback">
                                            Silakan pilih kategori aspirasi.
                                        </div>
                                    </div>
                                    
                                    <div class="col-md-6 mb-3">
                                        <label for="lokasi" class="form-label fw-semibold">Lokasi Kejadian <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control form-control-custom" id="lokasi" name="lokasi" 
                                               placeholder="Contoh: Laboratorium Komputer, Lapangan Basket, Ruang Kelas 12A" required>
                                        <div class="invalid-feedback">
                                            Silakan isi lokasi kejadian.
                                        </div>
                                        <div class="form-text">
                                            Masukkan lokasi spesifik terkait aspirasi Anda.
                                        </div>
                                    </div>
                                </div>
                                
                                <!-- ROW 2: Keterangan -->
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="keterangan" class="form-label fw-semibold">Deskripsi Aspirasi <span class="text-danger">*</span></label>
                                        <textarea class="form-control form-control-custom" id="keterangan" name="keterangan" 
                                                  rows="3" placeholder="Jelaskan aspirasi, kritik, atau saran Anda secara lengkap dan jelas..." required></textarea>
                                        <div class="invalid-feedback">
                                            Silakan isi deskripsi aspirasi.
                                        </div>
                                        <div class="form-text">
                                            Jelaskan dengan detail, termasuk tanggal kejadian (jika ada) dan pihak yang terlibat.
                                        </div>
                                    </div>
                                </div>
                                <!-- ROW 3: Upload Foto -->
                                <div class="row">
                                    <div class="col-12 mb-3">
                                        <label for="photo" class="form-label fw-semibold">
                                            Foto Pendukung (Opsional)
                                        </label>
                                        <input 
                                            type="file" 
                                            class="form-control form-control-custom"
                                            id="photo" 
                                            name="photo"
                                            accept="image/png, image/jpeg, image/jpg"
                                        >
                                        <div class="form-text">
                                            Upload foto pendukung (JPG / PNG, maksimal 2MB)
                                        </div>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                @auth
                                <button type="submit" class="btn-submit" id="submitBtn">
                                    <i class="bi bi-send-check me-2"></i>Kirim Aspirasi
                                </button>
                                @else
                                <button type="button" class="btn-submit" id="submitBtn" onclick="checkLoginBeforeSubmit()">
                                    <i class="bi bi-send-check me-2"></i>Kirim Aspirasi
                                </button>
                                @endauth
                                
                                <div class="mt-3 text-center">
                                    <p class="text-muted mb-0">
                                        <i class="bi bi-info-circle me-2"></i>
                                        Aspirasi Anda akan diproses dalam waktu 1-3 hari kerja. Anda dapat memantau status aspirasi di dashboard.
                                    </p>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        @endif
    @else
    <!-- Kirim Aspirasi Section (untuk user belum login) -->
    <section id="kirim-aspirasi" class="aspirasi-form-section">
        <div class="container">
            <div class="section-title">
                <h2>Kirim <span>Aspirasi</span> Anda</h2>
                <p>Sampaikan aspirasi, kritik, atau saran untuk perbaikan sekolah kita</p>
            </div>
            
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="aspirasi-form-container">
                        
                        <!-- Success Message -->
                        <div id="successMessage" class="success-message d-none">
                            <div class="success-icon">
                                <i class="bi bi-check-lg"></i>
                            </div>
                            <h3 class="text-success mb-3">Aspirasi Berhasil Dikirim!</h3>
                            <p class="mb-4">Terima kasih telah menyampaikan aspirasi Anda. Tim kami akan segera meninjau dan menindaklanjuti aspirasi tersebut.</p>
                            <div class="mt-4">
                                <button class="btn btn-success btn-lg me-3 px-4" onclick="resetForm()">
                                    <i class="bi bi-plus-circle me-2"></i>Kirim Aspirasi Lain
                                </button>
                                <a href="#aspirasi-terbaru" class="btn btn-outline-success btn-lg px-4 scroll-to-aspirasi">
                                    <i class="bi bi-eye me-2"></i>Lihat Aspirasi
                                </a>
                            </div>
                        </div>
                        
                        <!-- Form Aspirasi -->
                        <form id="aspirasiForm" method="POST" action="{{ route('aspirasi.store') }}" novalidate>
                            @csrf
                            
                            @auth
                            <input type="hidden" name="id_user" value="{{ Auth::id() }}">
                            @endauth
                            
                            <input type="hidden" id="temp_form_data" name="temp_form_data" value="">
                            
                            <!-- ROW 1: Kategori dan Lokasi -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label for="kategori" class="form-label fw-semibold">Kategori Aspirasi <span class="text-danger">*</span></label>
                                    <select class="form-select form-control-custom" id="kategori" name="id_kategori" required>
                                        <option value="" selected disabled>Pilih Kategori</option>
                                        @foreach($kategories as $kategori)
                                            <option value="{{ $kategori->id_kategori }}">{{ $kategori->nama_kategori }}</option>
                                        @endforeach
                                    </select>
                                    <div class="invalid-feedback">
                                        Silakan pilih kategori aspirasi.
                                    </div>
                                </div>
                                
                                <div class="col-md-6 mb-3">
                                    <label for="lokasi" class="form-label fw-semibold">Lokasi Kejadian <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-custom" id="lokasi" name="lokasi" 
                                           placeholder="Contoh: Laboratorium Komputer, Lapangan Basket, Ruang Kelas 12A" required>
                                    <div class="invalid-feedback">
                                        Silakan isi lokasi kejadian.
                                    </div>
                                    <div class="form-text">
                                        Masukkan lokasi spesifik terkait aspirasi Anda.
                                    </div>
                                </div>
                            </div>
                            
                            <!-- ROW 2: Keterangan -->
                            <div class="row">
                                <div class="col-12 mb-3">
                                    <label for="keterangan" class="form-label fw-semibold">Deskripsi Aspirasi <span class="text-danger">*</span></label>
                                    <textarea class="form-control form-control-custom" id="keterangan" name="keterangan" 
                                              rows="3" placeholder="Jelaskan aspirasi, kritik, atau saran Anda secara lengkap dan jelas..." required></textarea>
                                    <div class="invalid-feedback">
                                        Silakan isi deskripsi aspirasi.
                                    </div>
                                    <div class="form-text">
                                        Jelaskan dengan detail, termasuk tanggal kejadian (jika ada) dan pihak yang terlibat.
                                    </div>
                                </div>
                            </div>
                            <!-- ROW 3: Upload Foto -->
<div class="row">
    <div class="col-12 mb-3">
        <label for="photo" class="form-label fw-semibold">
            Foto Pendukung (Opsional)
        </label>
        <input 
            type="file" 
            class="form-control form-control-custom"
            id="photo" 
            name="photo"
            accept="image/png, image/jpeg, image/jpg"
        >
        <div class="form-text">
            Upload foto pendukung (JPG / PNG, maksimal 2MB)
        </div>
    </div>
</div>

                            
                            <!-- ROW 3: Anonim Checkbox -->
                           

                            
                            <!-- Submit Button -->
                            @auth
                            <button type="submit" class="btn-submit" id="submitBtn">
                                <i class="bi bi-send-check me-2"></i>Kirim Aspirasi
                            </button>
                            @else
                            <button type="button" class="btn-submit" id="submitBtn" onclick="checkLoginBeforeSubmit()">
                                <i class="bi bi-send-check me-2"></i>Kirim Aspirasi
                            </button>
                            @endauth
                            
                            <div class="mt-3 text-center">
                                <p class="text-muted mb-0">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Aspirasi Anda akan diproses dalam waktu 1-3 hari kerja. Anda dapat memantau status aspirasi di dashboard.
                                </p>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    @endauth

    <!-- Aspirasi Terbaru Section - SEMUA ASPIRASI, 2 PER BARIS -->
    <section id="aspirasi-terbaru" class="features-section" style="background: var(--light-bg);">
        <div class="container">
            <div class="section-title">
                <h2>Semua <span>Aspirasi</span></h2>
                <p>Seluruh aspirasi yang telah dikirimkan</p>
            </div>

            <div class="row g-2 justify-content-center">
                @forelse($aspirasi as $a)
                <div class="col-lg-6">
                    <div class="aspiration-card">
                        <!-- Header dengan User dan Status -->
                       <div class="aspiration-header">
    <div class="aspiration-user">
        <div class="user-avatar">
            {{ strtoupper(substr($a->inputAspirasi->user->username ?? 'A', 0, 1)) }}
        </div>
        <div class="user-info">
            <h6>{{ $a->inputAspirasi->user->username ?? 'Anonim' }}</h6>
            <small>
                <i class="bi bi-calendar me-1"></i>
                {{ \Carbon\Carbon::parse($a->tgl_aspirasi)->translatedFormat('d M Y') }}
            </small>
        </div>
    </div>
    @php
        $statusClass = [
            'menunggu' => 'status-menunggu',
            'diproses' => 'status-diproses',
            'selesai' => 'status-selesai',
            'ditolak' => 'status-ditolak'
        ][$a->status] ?? 'bg-secondary';
    @endphp
    <span class="status-badge {{ $statusClass }}">
        {{ ucfirst($a->status) }}
    </span>
</div>

<!-- KATEGORI & LOKASI -->
<div class="mb-2">
    <span class="aspiration-category">
        <i class="bi bi-tag-fill"></i>
        {{ $a->kategori->nama_kategori }}
    </span>
    <span class="ms-2 text-muted">
        <i class="bi bi-geo-alt-fill"></i>
        {{ $a->inputAspirasi->lokasi }}
    </span>
</div>

                        <!-- DETAIL SECTION BARU DENGAN FONT LEBIH KECIL -->
                        <div class="detail-accordion">
                            <div class="detail-toggle" data-bs-toggle="collapse" 
                                 data-bs-target="#detail{{ $a->id_aspirasi }}" 
                                 aria-expanded="false" 
                                 aria-controls="detail{{ $a->id_aspirasi }}">
                                <span>
                                  
                                    Selengkapnya
                                </span>
                                <i class="bi bi-chevron-down"></i>
                            </div>
                            
                            <div id="detail{{ $a->id_aspirasi }}" class="collapse detail-content">
                                <!-- KETERANGAN ASPIRASI -->
                                <div class="detail-section">
                                    <h6 class="detail-section-title">
                                        <i class="bi bi-file-text"></i>
                                        Keterangan Aspirasi
                                    </h6>
                                    <div class="detail-section-content">
                                        {{ $a->inputAspirasi->keterangan }}
                                    </div>
                                </div>
                                
                                <!-- BALASAN ADMIN -->
                                <div class="detail-section">
                                    <h6 class="detail-section-title">
                                        <i class="bi bi-chat-left-text"></i>
                                        Balasan Admin
                                        @if($a->feedback->count())
                                        <span class="badge bg-success ms-2">{{ $a->feedback->count() }} balasan</span>
                                        @endif
                                    </h6>
                                    
                                    @if($a->feedback->count())
                                        @auth
                                            @if(
                                                Auth::user()->role === 'admin' ||
                                                Auth::user()->role === 'kepsek' ||
                                                Auth::id() === $a->inputAspirasi->id_user
                                            )
                                                @foreach($a->feedback as $i => $fb)
                                                    <div class="feedback-item">
                                                        <div class="feedback-header">
                                                            <div class="feedback-admin">
                                                                <div class="admin-avatar-small">
                                                                    <i class="bi bi-person-check"></i>
                                                                </div>
                                                                <span>{{ optional($fb->user)->username ?? 'Admin' }}</span>
                                                            </div>
                                                            <div class="feedback-date">
                                                                <i class="bi bi-clock me-1"></i>
                                                                {{ $fb->created_at->translatedFormat('d M Y H:i') }}
                                                            </div>
                                                        </div>
                                                        <p class="feedback-text mb-0">
                                                            {{ $fb->isi }}
                                                        </p>
                                                    </div>
                                                @endforeach
                                            @else
                                                <div class="access-message">
                                                    <i class="bi bi-lock me-1"></i>
                                                    Balasan hanya dapat dilihat oleh pembuat aspirasi dan admin.
                                                </div>
                                            @endif
                                        @else
                                            <div class="access-message">
                                                <i class="bi bi-info-circle me-1"></i>
                                                Login untuk melihat balasan admin.
                                            </div>
                                        @endauth
                                    @else
                                        <div class="access-message">
                                            <i class="bi bi-clock-history me-1"></i>
                                            Belum ada balasan dari admin.
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @empty
                <div class="col-12">
                    <div class="empty-state">
                        <div class="empty-state-icon">
                            <i class="bi bi-chat-text"></i>
                        </div>
                        <h3 class="text-muted mb-3">Belum ada aspirasi</h3>
                        <p class="text-muted mb-4">Jadilah yang pertama menyampaikan aspirasi untuk sekolah yang lebih baik!</p>
                        <a href="#kirim-aspirasi" class="view-more-btn scroll-to-form">
                            <i class="bi bi-pencil-square me-2"></i>Tulis Aspirasi Pertama
                        </a>
                    </div>
                </div>
                @endforelse
            </div>

            <!-- Info jumlah data -->
            @if($aspirasi->count() > 0)
            <div class="text-center mt-3 pt-2">
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan {{ $aspirasi->count() }} aspirasi
                </p>
            </div>
          <!-- PAGINATION -->
<!-- PAGINATION -->
@if($aspirasi->hasPages())
<div class="d-flex justify-content-center mt-4">
    <nav aria-label="Page navigation">
        <ul class="pagination">
            {{-- Previous Page Link --}}
            @if($aspirasi->onFirstPage())
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-left"></i>
                    </span>
                </li>
            @else
                <li class="page-item">
                    <a class="page-link" href="{{ $aspirasi->previousPageUrl() }}#aspirasi-terbaru" aria-label="Previous">
                        <i class="bi bi-chevron-left"></i>
                    </a>
                </li>
            @endif

            {{-- Pagination Elements --}}
            @php
                $currentPage = $aspirasi->currentPage();
                $lastPage = $aspirasi->lastPage();
                $start = max($currentPage - 2, 1);
                $end = min($currentPage + 2, $lastPage);
            @endphp

            {{-- First Page Link --}}
            @if($start > 1)
                <li class="page-item">
                    <a class="page-link" href="{{ $aspirasi->url(1) }}#aspirasi-terbaru">1</a>
                </li>
                @if($start > 2)
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                @endif
            @endif

            {{-- Page Number Links --}}
            @for($i = $start; $i <= $end; $i++)
                <li class="page-item {{ $i == $currentPage ? 'active' : '' }}">
                    <a class="page-link" href="{{ $aspirasi->url($i) }}#aspirasi-terbaru">{{ $i }}</a>
                </li>
            @endfor

            {{-- Last Page Link --}}
            @if($end < $lastPage)
                @if($end < $lastPage - 1)
                    <li class="page-item disabled">
                        <span class="page-link">...</span>
                    </li>
                @endif
                <li class="page-item">
                    <a class="page-link" href="{{ $aspirasi->url($lastPage) }}#aspirasi-terbaru">{{ $lastPage }}</a>
                </li>
            @endif

            {{-- Next Page Link --}}
            @if($aspirasi->hasMorePages())
                <li class="page-item">
                    <a class="page-link" href="{{ $aspirasi->nextPageUrl() }}#aspirasi-terbaru" aria-label="Next">
                        <i class="bi bi-chevron-right"></i>
                    </a>
                </li>
            @else
                <li class="page-item disabled">
                    <span class="page-link">
                        <i class="bi bi-chevron-right"></i>
                    </span>
                </li>
            @endif
        </ul>
    </nav>
</div>
@endif
@endif
        </div>
    </section>

<footer>
    <div class="container">
        <div class="row justify-content-center">
            <!-- Kolom 1: Tentang & Layanan -->
            <div class="col-lg-6 mb-4 mb-lg-0 text-center text-lg-start">
                <!-- Logo -->
                <div class="footer-logo mb-3">
                    <h4 class="text-white d-flex align-items-center justify-content-center justify-content-lg-start">
                    <img src="{{ asset('img/logo.png') }}" alt="LAPSAMASKDA" height="35" class="me-2">RUANGLAPOR
                    </h4>
                </div>
                
                <!-- Deskripsi -->
                <div class="text-center text-lg-start">
                    <p class="footer-mission mb-4">
                        <i class="bi bi-quote me-1"></i>
                        Membangun komunikasi yang lebih baik untuk pendidikan yang lebih berkualitas
                         <i class="bi bi-quote me-1"></i>
                    </p>
                    
                    <!-- Layanan -->
                    <div class="footer-services">
                        <h5 class="footer-section-title text-center text-lg-start">Layanan Kami</h5>
                        <div class="row justify-content-center justify-content-lg-start">
                            <div class="col-md-6 col-lg-6">
                                <ul class="footer-service-list text-center text-lg-start">
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Pengaduan Online</li>
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Kritik & Saran</li>
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Aspirasi Siswa</li>
                                </ul>
                            </div>
                            <div class="col-md-6 col-lg-6">
                                <ul class="footer-service-list text-center text-lg-start">
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Respon Cepat</li>
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Monitoring Status</li>
                                    <li><i class="bi bi-check-circle-fill me-2"></i>Transparansi</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Kolom 2: Kontak -->
            <div class="col-lg-6 text-center text-lg-start">
                <!-- Kontak Info -->
                <div class="footer-contact mb-4">
                    <h5 class="footer-section-title text-center text-lg-start">Hubungi Kami</h5>
                    <ul class="footer-contact-list">
                        <li class="mb-3">
                            <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
                                <i class="bi bi-geo-alt-fill me-3"></i>
                                <div>
                                    <strong>Alamat</strong>
                                    <p class="mb-0 small footer-contact-text">Jl. Raya Sembungan Kidul, Kecamatan Dukun, Kabupaten Gresik.</p>
                                </div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
                                <i class="bi bi-envelope-fill me-3"></i>
                                <div>
                                    <strong>Email</strong>
                                    <p class="mb-0 small footer-contact-text">smkmaskumambang2dukun@gmail.com</p>
                                </div>
                            </div>
                        </li>
                        <li class="mb-3">
                            <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
                                <i class="bi bi-telephone-fill me-3"></i>
                                <div>
                                    <strong>Telepon</strong>
                                    <p class="mb-0 small footer-contact-text">(031) 3941757</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div class="d-flex align-items-start justify-content-center justify-content-lg-start">
                                <i class="bi bi-clock-fill me-3"></i>
                                <div>
                                    <strong>Jam Operasional</strong>
                                    <p class="mb-0 small footer-contact-text">Sabtu - Kamis: 08:00 - 15:00 WIB</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
        
        
        
        <!-- Garis Pembatas -->
        <div class="footer-divider my-4"></div>
        
        <!-- Copyright - DITENGAHKAN -->
        <div class="footer-copyright">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <p class="mb-2">&copy; 2025 RUANGLAPOR - Sistem Aspirasi Sekolah SMK Maskumambang 2. All rights reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
<!-- LOGIN MODAL -->
<div class="modal login-modal" id="loginModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header modal-header-red">
                <h4 class="modal-title w-100">Login Pengguna</h4>
                <p class="mb-0">Silakan login untuk mengirim aspirasi</p>
                <!-- Tombol Close (X) -->
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <!-- NOTIFIKASI ERROR LOGIN - DESAIN BARU -->
                @if (session('error'))
                    <div class="login-error-alert">
                        <div class="login-error-icon">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                        </div>
                        <div class="login-error-content">
                            <h6>Login Gagal</h6>
                            <p>{{ session('error') }}</p>
                        </div>
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" id="loginForm">
                    @csrf
                    <input type="hidden" name="redirect_to" value="{{ url()->current() }}?login_redirect=true#kirim-aspirasi">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text input-group-text-custom">
                                <i class="bi bi-person"></i>
                            </span>
                            <input type="text" name="username" class="form-control border-0" placeholder="Masukkan username" value="{{ old('username') }}" required>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold">Password</label>
                        <div class="input-group input-group-custom">
                            <span class="input-group-text input-group-text-custom">
                                <i class="bi bi-key"></i>
                            </span>
                            <input type="password" name="password" class="form-control border-0" placeholder="Masukkan password" required autocomplete="new-password">
                        </div>
                    </div>

                    <button type="submit" class="btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>

                    <div class="text-center mt-3">
                        <p class="small text-muted mb-0">
                            Belum punya akun? Hubungi admin sekolah untuk mendapatkan akun.
                        </p>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
<script>
document.addEventListener("DOMContentLoaded", function() {
    @if(session('error'))
    setTimeout(() => {
        const loginModalEl = document.getElementById('loginModal');
        const loginModal = new bootstrap.Modal(loginModalEl);
        loginModal.show();
    }, 50); // delay 50ms cukup
    @endif
});


    // ===================================================
    // 1. FUNGSI UTAMA
    // ===================================================
    
    // Fungsi untuk cek login sebelum submit
    function checkLoginBeforeSubmit() {
        const aspirasiForm = document.getElementById('aspirasiForm');
        if (!aspirasiForm.checkValidity()) {
            aspirasiForm.classList.add('was-validated');
            return;
        }
        
        saveFormData();
        const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
        loginModal.show();
    }

    // Fungsi untuk menyimpan data form
    function saveFormData() {
        try {
            const formData = {
                kategori: document.getElementById('kategori')?.value || '',
                lokasi: document.getElementById('lokasi')?.value || '',
                keterangan: document.getElementById('keterangan')?.value || '',
                anonim: document.getElementById('anonim')?.checked || false
            };
            
            localStorage.setItem('aspirasi_form_data', JSON.stringify(formData));
            console.log('Data saved to localStorage:', formData);
        } catch (e) {
            console.error('Error saving form data:', e);
        }
    }

    // Fungsi untuk memuat data form
    function loadFormData() {
        try {
            const savedData = localStorage.getItem('aspirasi_form_data');
            if (savedData) {
                const formData = JSON.parse(savedData);
                
                if (document.getElementById('kategori')) 
                    document.getElementById('kategori').value = formData.kategori || '';
                if (document.getElementById('lokasi')) 
                    document.getElementById('lokasi').value = formData.lokasi || '';
                if (document.getElementById('keterangan')) 
                    document.getElementById('keterangan').value = formData.keterangan || '';
                if (document.getElementById('anonim')) 
                    document.getElementById('anonim').checked = formData.anonim || false;
                
                console.log('Data loaded from localStorage:', formData);
                localStorage.removeItem('aspirasi_form_data');
            }
        } catch (e) {
            console.error('Error loading form data:', e);
        }
    }

    // ===================================================
    // 2. FUNGSI UNTUK USER SUDAH LOGIN (AJAX SUBMIT)
    // ===================================================
    
    // Setup form untuk user sudah login
    function setupFormForLoggedInUser() {
        const aspirasiForm = document.getElementById('aspirasiForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (!aspirasiForm || !submitBtn) return;
        
        @auth
        if (submitBtn.type === 'button') {
            submitBtn.type = 'submit';
            submitBtn.onclick = null;
        }
        @endauth
        
        // Event listener untuk form submission (AJAX)
        aspirasiForm.addEventListener('submit', async function(e) {
            e.preventDefault();
            
            // Validasi form
            if (!this.checkValidity()) {
                e.stopPropagation();
                this.classList.add('was-validated');
                return;
            }
            
            // Tampilkan loading
            const originalBtnText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="bi bi-hourglass-split me-2"></i>Mengirim...';
            submitBtn.disabled = true;
            
            // Kumpulkan data form
            const formData = new FormData(this);
            
            try {
                // Dapatkan CSRF token
                const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content;
                
                if (!csrfToken) {
                    throw new Error('CSRF token tidak ditemukan');
                }
                
                // Kirim via AJAX
                const response = await fetch(this.action, {
                    method: 'POST',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-Token': csrfToken,
                        'Accept': 'application/json'
                    },
                    body: formData
                });
                
                const result = await response.json();
                
                if (response.ok && result.success) {
                    // Reset form
                    aspirasiForm.reset();
                    aspirasiForm.classList.remove('was-validated');
                    
                    // Tampilkan success message
                    const successMessage = document.getElementById('successMessage');
                    const formContainer = document.querySelector('.aspirasi-form-container form');
                    
                    if (successMessage && formContainer) {
                        successMessage.classList.remove('d-none');
                        formContainer.classList.add('d-none');
                        
                        // Scroll ke success message
                        successMessage.scrollIntoView({ 
                            behavior: 'smooth', 
                            block: 'center' 
                        });
                    }
                    
                    // Otomatis reload halaman setelah 3 detik untuk update daftar aspirasi
                    setTimeout(() => {
                        window.location.reload();
                    }, 3000);
                    
                } else if (response.status === 401 && result.requires_login) {
                    // PERLU LOGIN
                    saveFormData();
                    const loginModal = new bootstrap.Modal(document.getElementById('loginModal'));
                    loginModal.show();
                    
                } else {
                    throw new Error(result.message || `Gagal mengirim aspirasi (${response.status})`);
                }
                
            } catch (error) {
                console.error('Submit error:', error);
                
                // Tampilkan error
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Mengirim',
                    text: error.message || 'Terjadi kesalahan saat mengirim aspirasi',
                    confirmButtonColor: '#dc3545'
                });
                
            } finally {
                // Reset tombol
                submitBtn.innerHTML = originalBtnText;
                submitBtn.disabled = false;
            }
        });
    }

    // ===================================================
    // 3. FUNGSI UMUM
    // ===================================================
    
    // Fungsi reset form
    function resetForm() {
        const successMessage = document.getElementById('successMessage');
        const aspirasiForm = document.getElementById('aspirasiForm');
        const formContainer = document.querySelector('.aspirasi-form-container form');
        
        if (successMessage && formContainer) {
            successMessage.classList.add('d-none');
            formContainer.classList.remove('d-none');
            aspirasiForm.reset();
            aspirasiForm.classList.remove('was-validated');
            
            const submitBtn = document.getElementById('submitBtn');
            if (submitBtn) {
                submitBtn.innerHTML = '<i class="bi bi-send-check me-2"></i>Kirim Aspirasi';
                submitBtn.disabled = false;
            }
            
            // Scroll ke form
            const formSection = document.getElementById('kirim-aspirasi');
            if (formSection) {
                formSection.scrollIntoView({ 
                    behavior: 'smooth', 
                    block: 'start' 
                });
            }
        }
    }

    // Scroll to top functionality
    const scrollToTopBtn = document.querySelector('.scroll-to-top');
    
    window.addEventListener('scroll', function() {
        if (window.pageYOffset > 300) {
            scrollToTopBtn.classList.add('show');
        } else {
            scrollToTopBtn.classList.remove('show');
        }
    });
    
    scrollToTopBtn.addEventListener('click', function() {
        window.scrollTo({
            top: 0,
            behavior: 'smooth'
        });
    });

    // ===================================================
    // 4. INITIALIZE PAGE
    // ===================================================
    
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DOM loaded, initializing...');
        
        // Setup form berdasarkan login status
        setupFormForLoggedInUser();
        
        // CEK: Apakah ini redirect setelah login?
        const urlParams = new URLSearchParams(window.location.search);
        const loginRedirect = urlParams.get('login_redirect');
        
        if (loginRedirect === 'true' && {{ Auth::check() ? 'true' : 'false' }}) {
            console.log('Processing login redirect...');
            
            // Hapus parameter dari URL
            if (window.history.replaceState) {
                const newUrl = window.location.pathname + window.location.hash;
                window.history.replaceState({}, document.title, newUrl);
            }
            
            // Scroll ke form
            setTimeout(() => {
                const formSection = document.getElementById('kirim-aspirasi');
                if (formSection) {
                    formSection.scrollIntoView({
                        behavior: 'smooth',
                        block: 'start'
                    });
                    
                    // Load saved form data
                    loadFormData();
                    
                    // Update submit button
                    const submitBtn = document.getElementById('submitBtn');
                    if (submitBtn && submitBtn.type === 'button') {
                        submitBtn.innerHTML = '<i class="bi bi-send-check me-2"></i>Kirim Aspirasi';
                        submitBtn.type = 'submit';
                        submitBtn.onclick = null;
                    }
                    
                    // Tampilkan welcome message
                    Swal.fire({
                        icon: 'success',
                        title: 'Login Berhasil!',
                        text: 'Data form Anda telah tersimpan. Silakan klik "Kirim Aspirasi".',
                        confirmButtonColor: '#dc3545',
                        timer: 3000
                    });
                }
            }, 500);
        }
        
        // Auto-save form data untuk user belum login
        @guest
        console.log('Setting up auto-save for guest user');
        const formInputs = document.querySelectorAll('#aspirasiForm input, #aspirasiForm textarea, #aspirasiForm select');
        let saveTimeout;
        
        formInputs.forEach(input => {
            input.addEventListener('input', function() {
                clearTimeout(saveTimeout);
                saveTimeout = setTimeout(saveFormData, 1000);
            });
        });
        @endguest
        
        // Preloader
        window.addEventListener('load', function() {
            setTimeout(() => {
                document.querySelector('.preloader').style.opacity = '0';
                setTimeout(() => {
                    document.querySelector('.preloader').style.display = 'none';
                }, 300);
            }, 500);
        });

        // Sticky Header
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.header-area');
            if (header) {
                header.classList.toggle('header-sticky', window.scrollY > 100);
            }
        });

        // Smooth Scroll untuk semua anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function(e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    target.scrollIntoView({ 
                        behavior: 'smooth', 
                        block: 'start' 
                    });
                }
            });
        });

        // Animasi saat scroll
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('animated');
                }
            });
        }, observerOptions);

        // Observe semua card
        document.querySelectorAll('.feature-card, .aspiration-card').forEach(card => {
            observer.observe(card);
        });
        
        // Auto-hide success message jika ada
        const successMessage = document.getElementById('successMessage');
        if (successMessage && !successMessage.classList.contains('d-none')) {
            setTimeout(() => {
                successMessage.classList.add('d-none');
            }, 8000);
        }
        
        // Initialize tooltips
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));
    });
  
    // Script untuk handle smooth scroll ke section aspirasi setelah page load
    document.addEventListener('DOMContentLoaded', function() {
        // Cek jika URL mengandung hash #aspirasi-terbaru
        if(window.location.hash === '#aspirasi-terbaru') {
            setTimeout(function() {
                const section = document.getElementById('aspirasi-terbaru');
                if(section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                }
            }, 100);
        }
        
        // Tambahkan event listener untuk pagination links
        document.querySelectorAll('.pagination .page-link[href*="#aspirasi-terbaru"]').forEach(link => {
            link.addEventListener('click', function(e) {
                // Simpan posisi scroll yang diinginkan
                localStorage.setItem('scrollToAspirasi', 'true');
            });
        });
        
        // Cek jika perlu scroll ke aspirasi setelah reload
        if(localStorage.getItem('scrollToAspirasi') === 'true') {
            setTimeout(function() {
                const section = document.getElementById('aspirasi-terbaru');
                if(section) {
                    section.scrollIntoView({ behavior: 'smooth' });
                }
                localStorage.removeItem('scrollToAspirasi');
            }, 500); // Delay sedikit untuk menunggu konten load
        }
    });

</script>
</body>
</html>