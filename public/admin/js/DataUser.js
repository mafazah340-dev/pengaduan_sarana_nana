// DataUser.js
document.addEventListener('DOMContentLoaded', function() {
    
    // ================= EDIT FUNCTION =================
    window.editUser = function(id, username, name, role) {
        document.getElementById('edit_id_user').value = id;
        document.getElementById('edit_username').value = username;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_role').value = role;
        
        const form = document.getElementById('formEdit');
        form.action = `/admin/datauser/${id}`;
        
        document.getElementById('edit_password').value = '';
        
        const modalElement = document.getElementById('modalEdit');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        return false;
    };
    
    // ================= DELETE MODAL FUNCTION =================
    window.showDeleteModal = function(id, username) {
        document.getElementById('deleteUserName').textContent = username;
        
        const deleteForm = document.getElementById('deleteFormModal');
        deleteForm.action = `/admin/datauser/${id}`;
        
        const modalElement = document.getElementById('modalDelete');
        const modal = new bootstrap.Modal(modalElement);
        modal.show();
        
        return false;
    };
    
    // ================= TOGGLE PASSWORD =================
    const togglePasswordBtn = document.getElementById('togglePassword');
    const passwordInput = document.getElementById('password');
    
    if (togglePasswordBtn && passwordInput) {
        togglePasswordBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (passwordInput.type === 'password') {
                passwordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                passwordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    }
    
    const toggleEditPasswordBtn = document.getElementById('toggleEditPassword');
    const editPasswordInput = document.getElementById('edit_password');
    
    if (toggleEditPasswordBtn && editPasswordInput) {
        toggleEditPasswordBtn.addEventListener('click', function() {
            const icon = this.querySelector('i');
            if (editPasswordInput.type === 'password') {
                editPasswordInput.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                editPasswordInput.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    }
    
    // ================= SEARCH FUNCTIONALITY =================
    let searchTimer;
    const searchInput = document.getElementById('searchInput');
    const searchIcon = document.querySelector('.input-group-text i');
    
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
    
    window.addEventListener('load', function() {
        if (searchIcon) {
            searchIcon.className = 'fas fa-search fa-sm';
        }
    });
});