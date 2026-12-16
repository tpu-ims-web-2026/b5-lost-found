document.addEventListener('DOMContentLoaded', () => {
    // 1. DOM Etkileşimi: İlan açıklama alanında canlı karakter sayacı
    const descInput = document.getElementById('description');
    const charCount = document.getElementById('charCount');
    if (descInput && charCount) {
        charCount.textContent = descInput.value.length;
        descInput.addEventListener('input', () => {
            charCount.textContent = descInput.value.length;
        });
    }

    // 2. Client-side Form Doğrulama: Kayıt formunda şifre uzunluğu ve ad soyad kontrolü
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', (e) => {
            const name = document.getElementById('name').value.trim();
            const password = document.getElementById('password').value;
            if (name.length < 2) {
                alert('Ad soyad en az 2 karakter olmalıdır.');
                e.preventDefault();
            } else if (password.length < 6) {
                alert('Şifre en az 6 karakter olmalıdır.');
                e.preventDefault();
            }
        });
    }
});