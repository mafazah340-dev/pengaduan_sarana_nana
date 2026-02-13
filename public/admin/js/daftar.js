// daftar.js
let searchTimer;
let currentRotation = 0;

// ================= AUTO SEARCH =================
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

if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        
        if (searchIcon) {
            searchIcon.className = 'fas fa-spinner fa-spin fa-sm';
        }
        
        searchTimer = setTimeout(submitSearch, 500);
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            submitSearch();
        }
    });
}

const clearSearchBtn = document.getElementById('clearSearch');
if (clearSearchBtn) {
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        submitSearch();
    });
}

// ================= MODAL GAMBAR FUNCTIONS =================
function openImageModal(photoUrl, fileName) {
    const modalImage = document.getElementById('modalImage');
    const modalTitle = document.getElementById('imageModalTitle');
    const imageInfo = document.getElementById('imageInfo');
    
    // Reset rotation
    currentRotation = 0;
    modalImage.style.transform = 'rotate(0deg)';
    
    // Set gambar dan data untuk download
    modalImage.src = photoUrl;
    modalTitle.textContent = 'Foto Aspirasi';
    imageInfo.textContent = fileName || 'Foto Aspirasi';
    
    // Simpan data untuk download
    modalImage.dataset.downloadUrl = photoUrl;
    modalImage.dataset.fileName = fileName || 'aspirasi.jpg';
    
    // Handle external images (placeholder)
    if (photoUrl.includes('placeholder.com')) {
        modalImage.crossOrigin = 'anonymous';
    }
    
    // Tampilkan modal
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
    const modalImage = document.getElementById('modalImage');
    const imageUrl = modalImage.dataset.downloadUrl || modalImage.src;
    const fileName = modalImage.dataset.fileName || `aspirasi_${Date.now()}.jpg`;
    
    // Cek apakah URL valid
    if (!imageUrl || imageUrl.includes('placeholder.com')) {
        alert('Tidak dapat mendownload gambar placeholder');
        return;
    }
    
    // Buat link download
    const link = document.createElement('a');
    link.href = imageUrl;
    link.download = fileName;
    
    // Tambahkan cache buster untuk local files
    if (imageUrl.startsWith(window.location.origin)) {
        link.href += (imageUrl.includes('?') ? '&' : '?') + 'download=' + Date.now();
    }
    
    // Trigger download
    document.body.appendChild(link);
    link.click();
    document.body.removeChild(link);
}

// Reset search icon saat halaman load
window.addEventListener('load', function() {
    if (searchIcon) {
        searchIcon.className = 'fas fa-search fa-sm';
    }
});