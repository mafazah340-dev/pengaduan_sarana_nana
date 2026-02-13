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
</button>
    </div>
    <nav class="sidebar-menu">
        <ul class="nav flex-column">
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="{{ route('kepsek.dashboard') }}" class="nav-link {{ request()->routeIs('kepsek.dashboard') ? 'active' : '' }}">
                    <i class="fas fa-home"></i>
                    <span>Dashboard</span>
                </a>
            </li>
            
             <li class="nav-item">
                <a href="{{ route('kepsek.laporan') }}" class="nav-link {{ request()->routeIs('kepsek.laporan*') ? 'active' : '' }}">
                    <i class="fas fa-users-cog"></i>
                    <span>Laporan</span>
                </a>
            </li>
            
          
        </ul>
        
       
    </nav>
</aside>
