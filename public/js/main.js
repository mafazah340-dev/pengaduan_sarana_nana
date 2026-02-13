// dashboard.js
const sidebar = document.getElementById('sidebar');
const header = document.getElementById('header');
const contentWrapper = document.getElementById('contentWrapper');
const sidebarToggle = document.getElementById('sidebarToggle');
const mobileToggle = document.getElementById('mobileToggle');

function toggleSidebar() {
    if (window.innerWidth > 768) {
        sidebar.classList.toggle('collapsed');
        header.classList.toggle('expanded');
        contentWrapper.classList.toggle('expanded');
        const icon = sidebarToggle.querySelector('.toggle-icon');
        if (sidebar.classList.contains('collapsed')) {
            icon.classList.replace('fa-chevron-left','fa-chevron-right');
        } else {
            icon.classList.replace('fa-chevron-right','fa-chevron-left');
        }
    } else {
        sidebar.classList.toggle('active');
    }
}

// Event Listeners
sidebarToggle.addEventListener('click', toggleSidebar);
if (mobileToggle) mobileToggle.addEventListener('click', toggleSidebar);

document.addEventListener('click', function(event) {
    if (window.innerWidth <= 768) {
        const isClickInsideSidebar = sidebar.contains(event.target);
        const isClickOnMobileToggle = mobileToggle && mobileToggle.contains(event.target);
        if (!isClickInsideSidebar && !isClickOnMobileToggle && sidebar.classList.contains('active')) {
            sidebar.classList.remove('active');
        }
    }
});

// Active menu item
document.querySelectorAll('.menu-link').forEach(link => {
    link.addEventListener('click', function(e) {
        if (!this.querySelector('.menu-arrow')) {
            e.preventDefault();
            document.querySelectorAll('.menu-item').forEach(item => item.classList.remove('active'));
            this.parentElement.classList.add('active');
        }
    });
});

// Submenu toggle
document.querySelectorAll('.menu-item .menu-link .menu-arrow').forEach(arrow => {
    arrow.addEventListener('click', function(e) {
        e.preventDefault(); e.stopPropagation();
        const menuItem = this.closest('.menu-item');
        document.querySelectorAll('.menu-item').forEach(item => {
            if(item !== menuItem) item.classList.remove('active');
        });
        menuItem.classList.toggle('active');
    });
});

// Responsive resize
function handleResize() {
    if (window.innerWidth > 768) {
        sidebar.classList.remove('active');
        sidebar.style.transform = 'translateX(0)';
        if (sidebar.classList.contains('collapsed')) {
            header.classList.add('expanded');
            contentWrapper.classList.add('expanded');
        }
    } else {
        sidebar.classList.remove('collapsed');
        header.classList.remove('expanded');
        contentWrapper.classList.remove('expanded');
        sidebarToggle.querySelector('.toggle-icon').classList.replace('fa-chevron-right','fa-chevron-left');
    }
}
handleResize();
window.addEventListener('resize', handleResize);

// Search input
const searchInput = document.querySelector('.search-input');
searchInput.addEventListener('keypress', function(e){
    if(e.key==='Enter') {
        alert('Mencari: '+this.value);
        this.value='';
    }
});
