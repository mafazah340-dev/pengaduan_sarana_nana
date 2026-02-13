
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.querySelector('.sidebar');
    const mobileToggle = document.querySelector('.mobile-sidebar-toggle');
    const sidebarOverlay = document.createElement('div');
    sidebarOverlay.className = 'sidebar-overlay';
    document.body.appendChild(sidebarOverlay);
    
    // Toggle sidebar di mobile
    if (mobileToggle) {
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.toggle('show');
            sidebarOverlay.classList.toggle('show');
        });
    }
    
    // Close sidebar ketika klik overlay
    sidebarOverlay.addEventListener('click', function() {
        sidebar.classList.remove('show');
        this.classList.remove('show');
    });
    
    // Close sidebar ketika klik link di dalamnya (untuk mobile)
    if (window.innerWidth <= 992) {
        const sidebarLinks = sidebar.querySelectorAll('.nav-link');
        sidebarLinks.forEach(link => {
            link.addEventListener('click', function() {
                sidebar.classList.remove('show');
                sidebarOverlay.classList.remove('show');
            });
        });
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
    
    // Auto-close sidebar pada device kecil
    function checkScreenSize() {
        if (window.innerWidth <= 992) {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    }
    
    // Panggil saat halaman load
    checkScreenSize();
    
    // Tambahkan event listener untuk ESC key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape') {
            sidebar.classList.remove('show');
            sidebarOverlay.classList.remove('show');
        }
    });
    
    // Sidebar dropdown untuk mobile
    const hasDropdowns = sidebar.querySelectorAll('.has-dropdown');
    hasDropdowns.forEach(dropdown => {
        const link = dropdown.querySelector('.nav-link');
        const arrow = dropdown.querySelector('.dropdown-arrow');
        
        if (link && arrow) {
            link.addEventListener('click', function(e) {
                if (window.innerWidth <= 768) {
                    e.preventDefault();
                    dropdown.classList.toggle('active');
                    
                    // Close other dropdowns
                    hasDropdowns.forEach(other => {
                        if (other !== dropdown) {
                            other.classList.remove('active');
                        }
                    });
                }
            });
        }
    });
});
