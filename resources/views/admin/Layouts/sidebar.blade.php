<aside class="sidebar">
    <div class="sidebar-header">
            <div class="logo d-flex align-items-center gap-2">
        <img src="{{ asset('img/logo.png') }}"
                alt="Logo RuangLapor"
                style="height: 30px; width: auto;">
            <span class="logo-text">
                Ruang<span class="text-danger">Lapor</span>
            </span>
        </div>
       <button class="mobile-sidebar-toggle d-lg-none">
    <i class="fas fa-bars"></i>
    </div>
    <nav class="sidebar-menu">
        <ul class="nav flex-column">
            <!-- Dashbsoard -->
            <li class="nav-item">
                <a href="{{ route('admin.index') }}" class="nav-link {{ request()->routeIs('admin.index') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
            <!-- Data Siswa -->
            <li class="nav-item">
                <a href="{{ route('admin.datapengguna.index') }}" class="nav-link {{ request()->routeIs('admin.datapengguna.*') ? 'active' : '' }}">
                    <i class="fas fa-user-graduate"></i>
                    <span>Data Siswa</span>
                </a>
            </li>
            
            <!-- Data Pengguna -->
            <li class="nav-item">
                <a href="{{ route('admin.datauser.index') }}" class="nav-link {{ request()->routeIs('admin.datauser.*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Data Pengguna</span>
                </a>
            </li>
            
            <!-- Data Kategori -->
            <li class="nav-item">
                <a href="{{ route('admin.kategori.index') }}" class="nav-link {{ request()->routeIs('admin.kategori.*') ? 'active' : '' }}">
                    <i class="fas fa-tags"></i>
                    <span>Data Kategori</span>
                </a>
            </li>
            
            <!-- Dropdown Aspirasi -->
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" id="aspirasiDropdown" role="button" 
                   data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="fas fa-comments"></i>
                    <span>Aspirasi</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-dark" aria-labelledby="aspirasiDropdown">
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.aspirasi.daftar') ? 'active' : '' }}" 
                           href="{{ route('admin.aspirasi.daftar') }}">
                            <i class="fas fa-list me-2"></i>
                            Daftar Aspirasi
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.aspirasi.feedback') ? 'active' : '' }}" 
                           href="{{ route('admin.aspirasi.feedback.index') }}">
                            <i class="fas fa-comment-dots me-2"></i>
                            Umpan Balik
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item {{ request()->routeIs('admin.aspirasi.riwayat') ? 'active' : '' }}" 
                           href="{{ route('admin.aspirasi.riwayat') }}">
                            <i class="fas fa-history me-2"></i>
                            Riwayat
                        </a>
                    </li>
                </ul>
            </li>
             <li class="nav-item">
                <a href="{{ route('admin.laporan') }}" class="nav-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Laporan</span>
                </a>
            </li>
            
          
        </ul>
        
       
    </nav>
</aside>
<script src="{{ asset('admin/js/sidebar.js') }}"></script>