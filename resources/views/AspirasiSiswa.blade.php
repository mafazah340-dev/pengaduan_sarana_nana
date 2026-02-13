<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="Aspirasi Saya - Lihat semua aspirasi yang pernah Anda kirim">
    <meta name="author" content="">
    
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
   
    <title>RUANGLAPOR - Aspirasi Saya</title>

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
                <a class="navbar-brand logo" href="{{ url('/') }}">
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
                            <a class="nav-link" href="{{ url('/') }}">
                             Beranda
                            </a>
                        </li>
                        
                        <li class="nav-item">
                            <a class="nav-link active" href="{{ route('aspirasi.saya') }}">
                            Aspirasi Saya
                            </a>
                        </li>
                        
                        @auth
                        <!-- Tampilkan ini jika user sudah login -->
                        <li class="nav-item dropdown ms-lg-3">
                            <a class="nav-link dropdown-toggle main-red-button" href="#" role="button" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="bi bi-person-circle me-2"></i>{{ Auth::user()->username ?? 'User' }}
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end">
                                @if(Auth::user()->role === 'siswa')
                                <li>
                                    <a class="dropdown-item" href="{{ route('aspirasi.saya') }}">
                                        <i class="bi bi-chat-dots me-2"></i>Aspirasi Saya
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider"></li>
                                @endif
                                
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

    <!-- Main Content -->
    <section class="features-section py-5">
        <div class="container py-4">
            <!-- JUDUL -->
            <div class="section-title text-center mb-5">
                <h2>Aspirasi <span>Saya</span></h2>
                <p>Daftar aspirasi yang pernah Anda kirim</p>
            </div>

            <!-- JIKA DATA ADA -->
            @if($aspirasi->count())
            <div class="row g-4 justify-content-center">
                @foreach($aspirasi as $a)
                <div class="col-lg-6">
                    <div class="aspiration-card">
                        <!-- HEADER -->
                        <div class="aspiration-header">
                            <div class="aspiration-user">
                                <div class="user-avatar">
                                    {{ strtoupper(substr(auth()->user()->username, 0, 1)) }}
                                </div>
                                <div class="user-info">
                                    <h6>{{ auth()->user()->username }}</h6>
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
                                    'selesai'  => 'status-selesai',
                                    'ditolak'  => 'status-ditolak'
                                ][$a->status] ?? 'bg-secondary';
                            @endphp

                            <span class="status-badge {{ $statusClass }}">
                                {{ ucfirst($a->status) }}
                            </span>
                        </div>

                        <!-- KATEGORI & LOKASI -->
                        <div class="mb-3">
                            <span class="aspiration-category">
                                <i class="bi bi-tag-fill me-1"></i>
                                {{ $a->kategori->nama_kategori }}
                            </span>
                            <span class="ms-2 text-muted">
                                <i class="bi bi-geo-alt-fill me-1"></i>
                                {{ $a->inputAspirasi->lokasi }}
                            </span>
                        </div>

                        <!-- ACCORDION DETAIL -->
                        <div class="detail-accordion">
                            <div class="detail-toggle" data-bs-toggle="collapse"
                                 data-bs-target="#detail{{ $a->id_aspirasi }}"
                                 aria-expanded="false"
                                 aria-controls="detail{{ $a->id_aspirasi }}">
                                <span>Selengkapnya</span>
                                <i class="bi bi-chevron-down"></i>
                            </div>

                            <div id="detail{{ $a->id_aspirasi }}" class="collapse detail-content">
                                <!-- KETERANGAN -->
                                <div class="detail-section">
                                    <h6 class="detail-section-title">
                                        <i class="bi bi-file-text"></i>
                                        Keterangan Aspirasi
                                    </h6>
                                    <div class="detail-section-content">
                                        {{ $a->inputAspirasi->keterangan }}
                                    </div>
                                </div>

                                <!-- FOTO (jika ada) -->
                                @if($a->inputAspirasi->photo)
                                <div class="detail-section">
                                    <h6 class="detail-section-title">
                                        <i class="bi bi-image"></i>
                                        Foto Pendukung
                                    </h6>
                                    <div class="detail-section-content">
                                        <img src="{{ asset('storage/' . $a->inputAspirasi->photo) }}" 
                                             alt="Foto Pendukung" 
                                             class="img-fluid rounded"
                                             style="max-height: 300px;">
                                        <p class="text-muted mt-2 mb-0">
                                            <small><i class="bi bi-info-circle me-1"></i>Foto yang Anda unggah</small>
                                        </p>
                                    </div>
                                </div>
                                @endif

                                <!-- BALASAN ADMIN -->
                                <div class="detail-section">
                                    <h6 class="detail-section-title">
                                        <i class="bi bi-chat-left-text"></i>
                                        Balasan Admin
                                        @if($a->feedback->count())
                                        <span class="badge bg-success ms-2">{{ $a->feedback->count() }}</span>
                                        @endif
                                    </h6>

                                    @if($a->feedback->count())
                                        @foreach($a->feedback as $fb)
                                            <div class="feedback-item">
                                                <div class="feedback-header">
                                                    <strong>
                                                        <i class="bi bi-person-check me-1"></i>
                                                        {{ optional($fb->user)->username ?? 'Admin' }}
                                                    </strong>
                                                    <small class="text-muted">
                                                        {{ $fb->created_at->translatedFormat('d M Y H:i') }}
                                                    </small>
                                                </div>
                                                <p class="feedback-text mb-0">
                                                    {{ $fb->isi }}
                                                </p>
                                            </div>
                                        @endforeach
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
                @endforeach
            </div>

            <!-- PAGINATION -->
            @if($aspirasi->hasPages())
            <div class="d-flex justify-content-center mt-5">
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
                                <a class="page-link" href="{{ $aspirasi->previousPageUrl() }}" aria-label="Previous">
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
                                <a class="page-link" href="{{ $aspirasi->url(1) }}">1</a>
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
                                <a class="page-link" href="{{ $aspirasi->url($i) }}">{{ $i }}</a>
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
                                <a class="page-link" href="{{ $aspirasi->url($lastPage) }}">{{ $lastPage }}</a>
                            </li>
                        @endif

                        {{-- Next Page Link --}}
                        @if($aspirasi->hasMorePages())
                            <li class="page-item">
                                <a class="page-link" href="{{ $aspirasi->nextPageUrl() }}" aria-label="Next">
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
            
            <!-- Info Pagination -->
            <div class="text-center mt-3">
                <p class="text-muted mb-0">
                    <i class="bi bi-info-circle me-1"></i>
                    Menampilkan {{ $aspirasi->count() }} dari {{ $aspirasi->total() }} aspirasi
                </p>
            </div>
            @endif

            @else
            <!-- EMPTY STATE -->
            <div class="empty-state">
                <i class="bi bi-chat-square-text"></i>
                <h4 class="mt-3 text-muted">Belum Ada Aspirasi</h4>
                <p class="text-muted mb-4">
                    Anda belum pernah mengirim aspirasi. Ayo sampaikan aspirasi pertama Anda!
                </p>
                <a href="{{ url('/#kirim-aspirasi') }}" class="btn btn-danger">
                    <i class="bi bi-pencil-square me-2"></i>Kirim Aspirasi
                </a>
            </div>
            @endif
        </div>
    </section>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <script>
        document.addEventListener("DOMContentLoaded", function() {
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

            // Scroll to top button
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

            // Animasi untuk accordion
            document.querySelectorAll('.detail-toggle').forEach(toggle => {
                toggle.addEventListener('click', function() {
                    const icon = this.querySelector('.bi-chevron-down');
                    
                    // Hanya tutup accordion lain jika di mobile
                    if (window.innerWidth < 768) {
                        document.querySelectorAll('.detail-toggle').forEach(otherToggle => {
                            if (otherToggle !== this && otherToggle.getAttribute('aria-expanded') === 'true') {
                                otherToggle.click();
                            }
                        });
                    }
                });
            });
            
            // Efek hover untuk kartu
            document.querySelectorAll('.aspiration-card').forEach(card => {
                card.addEventListener('mouseenter', function() {
                    if (window.innerWidth > 768) {
                        this.style.transform = 'translateY(-5px)';
                    }
                });
                
                card.addEventListener('mouseleave', function() {
                    if (window.innerWidth > 768) {
                        this.style.transform = 'translateY(0)';
                    }
                });
            });

            // Animation saat scroll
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
            document.querySelectorAll('.aspiration-card').forEach(card => {
                observer.observe(card);
            });

            // Handle login modal jika ada error
            @if(session('error'))
            setTimeout(() => {
                const loginModalEl = document.getElementById('loginModal');
                if (loginModalEl) {
                    const loginModal = new bootstrap.Modal(loginModalEl);
                    loginModal.show();
                }
            }, 50);
            @endif

            // Tampilkan welcome message jika baru login
            @if(session('login_success'))
            setTimeout(() => {
                Swal.fire({
                    icon: 'success',
                    title: 'Login Berhasil!',
                    text: 'Selamat datang di halaman Aspirasi Saya',
                    confirmButtonColor: '#dc3545',
                    timer: 3000,
                    showConfirmButton: false
                });
            }, 500);
            @endif
        });

        // Handle logout
        document.addEventListener('submit', function(e) {
            if (e.target.id === 'logout-form') {
                e.preventDefault();
                
                Swal.fire({
                    title: 'Konfirmasi Logout',
                    text: 'Apakah Anda yakin ingin logout?',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#dc3545',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Logout',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        e.target.submit();
                    }
                });
            }
        });
    </script>
</body>
</html>