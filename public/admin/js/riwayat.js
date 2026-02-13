
    // ================= AUTO SEARCH =================
    let searchTimer;
    const searchInput = document.getElementById('searchInput');
    const searchIcon = document.getElementById('searchIcon');
    
    function submitSearch() {
        const searchValue = searchInput.value;
        const url = new URL(window.location.href);
        
        if (searchValue) {
            url.searchParams.set('search', searchValue);
        } else {
            url.searchParams.delete('search');
        }
        
        url.searchParams.set('page', '1');
        window.location.href = url.toString();
    }
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        
        // Tampilkan loading icon
        if (searchIcon) {
            searchIcon.className = 'fas fa-spinner fa-spin fa-sm';
        }
        
        searchTimer = setTimeout(submitSearch, 500);
    });
    
    const clearSearchBtn = document.getElementById('clearSearch');
    if (clearSearchBtn) {
        clearSearchBtn.addEventListener('click', function() {
            searchInput.value = '';
            submitSearch();
        });
    }
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            submitSearch();
        }
    });
    
    // Reset search icon saat halaman load
    window.addEventListener('load', function() {
        if (searchIcon) {
            searchIcon.className = 'fas fa-search fa-sm';
        }
    });
    
    // ================= MODAL GAMBAR FUNCTIONS =================
    let currentRotation = 0;
    let currentImageSrc = '';
    let currentImageName = '';
    
    function openImageModal(photoUrl, filename) {
        const modalImage = document.getElementById('modalImage');
        const modalTitle = document.getElementById('imageModalTitle');
        const imageInfo = document.getElementById('imageInfo');

        modalImage.src = photoUrl;
        modalTitle.textContent = 'Foto Aspirasi';
        imageInfo.textContent = filename || 'Foto';
        currentImageSrc = photoUrl;
        currentImageName = filename || 'aspirasi_foto';
        currentRotation = 0; // Reset rotation
        
        modalImage.style.transform = 'rotate(0deg)';
        modalImage.style.transition = 'transform 0.3s ease';

        const imageModal = new bootstrap.Modal(document.getElementById('imageModal'));
        imageModal.show();
    }
    
    function rotateImage(degrees) {
        currentRotation += degrees;
        const modalImage = document.getElementById('modalImage');
        modalImage.style.transform = `rotate(${currentRotation}deg)`;
        modalImage.style.transition = 'transform 0.3s ease';
    }
    
    function downloadImage() {
        if (!currentImageSrc) return;
        
        const link = document.createElement('a');
        link.href = currentImageSrc;
        link.download = currentImageName;
        document.body.appendChild(link);
        link.click();
        document.body.removeChild(link);
    }
    
    // Auto-hide alert
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
        
        // Inisialisasi tooltips
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        });
    });
    
    // Fix untuk modal scroll pada mobile
    function handleModalScroll() {
        const modals = document.querySelectorAll('.modal.show');
        modals.forEach(modal => {
            const modalBody = modal.querySelector('.modal-body');
            if (modalBody) {
                const isOverflowing = modalBody.scrollHeight > modalBody.clientHeight;
                if (isOverflowing) {
                    modalBody.classList.add('scrollable');
                } else {
                    modalBody.classList.remove('scrollable');
                }
            }
        });
    }
    
    // Panggil saat modal ditampilkan
    document.addEventListener('shown.bs.modal', handleModalScroll);
    window.addEventListener('resize', handleModalScroll);
