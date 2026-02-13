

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
    
    // ================= EDIT =================
  function editKategori(id, nama) {
    document.getElementById('formEdit').action = `/admin/kategori/${id}`;
    document.getElementById('edit_nama_kategori').value = nama;
}

function showDeleteModal(id, nama) {
    document.getElementById('deleteItemName').textContent = `"${nama}"`;
    document.getElementById('deleteForm').action = `/admin/kategori/${id}`;
    
    const deleteModal = new bootstrap.Modal(document.getElementById('modalDelete'));
    deleteModal.show();
}

    
    // ================= FORM VALIDATION =================
    document.getElementById('formTambah')?.addEventListener('submit', function(e) {
        const nama = this.querySelector('input[name="nama_kategori"]').value.trim();
        
        if (!nama) {
            e.preventDefault();
            alert('Nama kategori harus diisi!');
            return;
        }
    });
    
    document.getElementById('formEdit')?.addEventListener('submit', function(e) {
        const nama = document.getElementById('edit_nama_kategori').value.trim();
        
        if (!nama) {
            e.preventDefault();
            alert('Nama kategori harus diisi!');
            return;
        }
    });
    
    // Reset form saat modal ditutup
    document.getElementById('modalTambah')?.addEventListener('hidden.bs.modal', function () {
        this.querySelector('form').reset();
    });
    
    document.getElementById('modalEdit')?.addEventListener('hidden.bs.modal', function () {
        this.querySelector('form').reset();
    });
    
    document.getElementById('modalDelete')?.addEventListener('hidden.bs.modal', function () {
        document.getElementById('deleteForm').action = '';
    });
    
    // Auto-hide alert
    document.addEventListener('DOMContentLoaded', function() {
        const alert = document.querySelector('.alert');
        if (alert) {
            setTimeout(() => {
                alert.classList.add('fade');
                setTimeout(() => alert.remove(), 500);
            }, 3000);
        }
    });
