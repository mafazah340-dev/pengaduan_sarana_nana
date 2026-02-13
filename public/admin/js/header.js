
function previewImage(input) {
    const preview = document.getElementById('previewPhoto');
    const headerImg = document.querySelector('.dropdown img');
    
    if (input.files && input.files[0]) {
        // Validasi file
        const maxSize = 2 * 1024 * 1024; // 2MB
        const validTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
        
        if (input.files[0].size > maxSize) {
            alert('Ukuran file terlalu besar. Maksimal 2MB.');
            input.value = '';
            return;
        }
        
        if (!validTypes.includes(input.files[0].type)) {
            alert('Format file tidak valid. Gunakan JPG, PNG, atau GIF.');
            input.value = '';
            return;
        }
        
        const reader = new FileReader();
        
        reader.onload = function(e) {
            preview.src = e.target.result;
            if (headerImg) {
                headerImg.src = e.target.result;
            }
        }
        
        reader.readAsDataURL(input.files[0]);
    }
}

function togglePassword(inputId, button) {
    const input = document.getElementById(inputId);
    const icon = button.querySelector('i');
    
    if (input.type === 'password') {
        input.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        input.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
}

// Form validation
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('profileForm');
    const submitBtn = document.getElementById('submitBtn');
    
    if (form) {
        form.addEventListener('submit', function(e) {
            const password = document.getElementById('newPassword').value;
            const confirmPassword = document.getElementById('confirmPassword').value;
            
            if (password && password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter');
                return;
            }
            
            if (password && password !== confirmPassword) {
                e.preventDefault();
                alert('Password tidak cocok');
                return;
            }
            
            // Show loading
            const originalText = submitBtn.innerHTML;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...';
            submitBtn.disabled = true;
            
            // Reset if failed
            setTimeout(() => {
                submitBtn.innerHTML = originalText;
                submitBtn.disabled = false;
            }, 3000);
        });
    }
});


