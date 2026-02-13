// DataPengguna.js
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

if (searchInput) {
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimer);
        
        // Tampilkan loading icon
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

// Reset search icon saat halaman load
window.addEventListener('load', function() {
    if (searchIcon) {
        searchIcon.className = 'fas fa-search fa-sm';
    }
});

// ================= EDIT SISWA =================
function editSiswa(nisn, nama, kelas, jurusan) {
    const form = document.getElementById('formEdit');
    form.action = `/admin/datapengguna/${nisn}`;
    
    document.getElementById('edit_nisn').value = nisn;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_kelas').value = kelas;
    document.getElementById('edit_jurusan').value = jurusan;
}

// ================= DELETE SISWA MODAL =================
function showDeleteModal(nisn, nama) {
    // Update informasi di modal
    document.getElementById('deleteSiswaName').textContent = nama;
    document.getElementById('deleteSiswaNisn').textContent = nisn;
    
    // Update form action
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = `/admin/datapengguna/${nisn}`;
    
    // Tampilkan modal
    const deleteModal = new bootstrap.Modal(document.getElementById('modalDelete'));
    deleteModal.show();
}

// ================= FORM VALIDATION =================
// Validasi form tambah
const formTambah = document.querySelector('#modalTambah form');
if (formTambah) {
    formTambah.addEventListener('submit', function(e) {
        const nisn = this.querySelector('input[name="nisn"]').value.trim();
        const nama = this.querySelector('input[name="nama"]').value.trim();
        const kelas = this.querySelector('select[name="kelas"]').value;
        const jurusan = this.querySelector('select[name="jurusan"]').value;
        
        let errors = [];
        
        if (!nisn) {
            errors.push('NISN harus diisi');
        }
        if (!nama) {
            errors.push('Nama harus diisi');
        }
        if (!kelas) {
            errors.push('Kelas harus dipilih');
        }
        if (!jurusan) {
            errors.push('Jurusan harus dipilih');
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join('\n'));
            return;
        }
    });
}

// Validasi form edit
const formEdit = document.querySelector('#formEdit');
if (formEdit) {
    formEdit.addEventListener('submit', function(e) {
        const nama = document.getElementById('edit_nama').value.trim();
        const kelas = document.getElementById('edit_kelas').value;
        const jurusan = document.getElementById('edit_jurusan').value;
        
        let errors = [];
        
        if (!nama) {
            errors.push('Nama harus diisi');
        }
        if (!kelas) {
            errors.push('Kelas harus dipilih');
        }
        if (!jurusan) {
            errors.push('Jurusan harus dipilih');
        }
        
        if (errors.length > 0) {
            e.preventDefault();
            alert(errors.join('\n'));
            return;
        }
    });
}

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
            setTimeout(() => {
                const bsAlert = bootstrap.Alert.getInstance(alert);
                if (bsAlert) {
                    bsAlert.close();
                }
            }, 500);
        }, 3000);
    }
});