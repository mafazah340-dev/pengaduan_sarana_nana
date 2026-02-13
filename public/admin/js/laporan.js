
function formatDate(date) {
    const d = new Date(date);
    const month = String(d.getMonth() + 1).padStart(2, '0');
    const day = String(d.getDate()).padStart(2, '0');
    const year = d.getFullYear();
    return `${year}-${month}-${day}`;
}

// Quick date range functions
function setDateRange(days) {
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    
    const endDate = new Date();
    const startDate = new Date();
    startDate.setDate(startDate.getDate() - days + 1);
    
    tanggalDari.value = formatDate(startDate);
    tanggalSampai.value = formatDate(endDate);
    
    // Auto submit
    document.getElementById('filterForm').submit();
}

function setThisMonth() {
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    
    const now = new Date();
    const firstDay = new Date(now.getFullYear(), now.getMonth(), 1);
    const lastDay = new Date(now.getFullYear(), now.getMonth() + 1, 0);
    
    tanggalDari.value = formatDate(firstDay);
    tanggalSampai.value = formatDate(lastDay);
    
    // Auto submit
    document.getElementById('filterForm').submit();
}

// ================= AUTO SEARCH =================
let searchTimer;
const searchInput = document.getElementById('searchInput');
const searchIcon = document.getElementById('searchIcon');

function submitSearch() {
    const tanggalDari = document.getElementById('tanggalDari').value;
    const tanggalSampai = document.getElementById('tanggalSampai').value;
    const searchValue = searchInput.value;
    
    // Validasi tanggal
    if (!tanggalDari || !tanggalSampai) {
        alert('Harap pilih tanggal mulai dan tanggal sampai terlebih dahulu!');
        return;
    }
    
    const url = new URL(window.location.href);
    
    // Reset ke halaman 1 saat search/filter
    url.searchParams.set('page', '1');
    
    // Set parameter tanggal
    url.searchParams.set('tanggal_dari', tanggalDari);
    url.searchParams.set('tanggal_sampai', tanggalSampai);
    
    if (searchValue) {
        url.searchParams.set('search', searchValue);
    } else {
        url.searchParams.delete('search');
    }
    
    // Redirect
    window.location.href = url.toString();
}

// Auto search saat ketik (delay 500ms)
if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        
        // Validasi apakah tanggal sudah dipilih
        const tanggalDari = document.getElementById('tanggalDari').value;
        const tanggalSampai = document.getElementById('tanggalSampai').value;
        
        if (tanggalDari && tanggalSampai) {
            // Tampilkan loading icon
            if (searchIcon) {
                searchIcon.className = 'fas fa-spinner fa-spin';
            }
            
            searchTimer = setTimeout(submitSearch, 500);
        }
    });
}

// Clear search
const clearSearchBtn = document.getElementById('clearSearch');
if (clearSearchBtn) {
    clearSearchBtn.addEventListener('click', function() {
        searchInput.value = '';
        submitSearch();
    });
}

// Enter untuk instant search
if (searchInput) {
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            e.preventDefault();
            clearTimeout(searchTimer);
            submitSearch();
        }
    });
}

// Reset icon setelah search selesai
window.addEventListener('load', function() {
    if (searchIcon) {
        searchIcon.className = 'fas fa-search';
    }
});

// Initialize page
document.addEventListener('DOMContentLoaded', function() {
    const tanggalDari = document.getElementById('tanggalDari');
    const tanggalSampai = document.getElementById('tanggalSampai');
    const today = new Date().toISOString().split('T')[0];
    
    // Set max date to today
    if (tanggalDari) {
        tanggalDari.max = today;
        tanggalDari.addEventListener('change', function() {
            if (this.value) {
                tanggalSampai.min = this.value;
                if (tanggalSampai.value && new Date(tanggalSampai.value) < new Date(this.value)) {
                    tanggalSampai.value = this.value;
                }
            }
        });
    }
    
    if (tanggalSampai) {
        tanggalSampai.max = today;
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
