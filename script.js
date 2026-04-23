// script.js - Pojok Membaca

document.addEventListener('DOMContentLoaded', function() {

    // ==================== 1. Form Validation ====================
    const reviewForm = document.querySelector('.review-form');
    
    if (reviewForm) {

        function handleFormSubmit(e) {
            e.preventDefault();

            const namaInput   = document.getElementById('nama');
            const emailInput  = document.getElementById('email');
            const ulasanInput = document.getElementById('ulasan');

            const nama   = namaInput.value.trim();
            const email  = emailInput.value.trim();
            const ulasan = ulasanInput.value.trim();

            [namaInput, emailInput, ulasanInput].forEach(input => {
                input.parentElement.classList.remove('error');
            });

            let isValid = true;

            if (nama === '') {
                namaInput.parentElement.classList.add('error');
                isValid = false;
            }

            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (email === '' || !emailRegex.test(email)) {
                emailInput.parentElement.classList.add('error');
                isValid = false;
            }

            if (ulasan === '') {
                ulasanInput.parentElement.classList.add('error');
                isValid = false;
            }

            if (!isValid) {
                alert('❌ Mohon perbaiki isian yang ditandai merah!');
                return;
            }

            alert(`✅ Terima kasih, ${nama}!\n\nUlasan kamu telah berhasil dikirim.\nKami sangat menghargai pendapatmu tentang novel! 📖`);

            reviewForm.reset();
        }

        reviewForm.addEventListener("submit", handleFormSubmit);
    }

    // ==================== 2. Event Navigasi (Menu di Header) ====================
    const navLinks = document.querySelectorAll('.nav-link');

    navLinks.forEach(link => {

        // Hover Effect - Mouse Masuk
        link.addEventListener('mouseenter', function() {
            this.style.transition = 'all 0.3s ease';
            this.style.backgroundColor = '#3498db';
            this.style.color = 'white';
            this.style.transform = 'scale(1.12)';
            this.style.padding = '0.6rem 1rem';
            this.style.borderRadius = '8px';
        });

        // Hover Effect - Mouse Keluar
        link.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '';
            this.style.color = '';
            this.style.transform = 'scale(1)';
            this.style.padding = '0.4rem 0.8rem';
        });

        // Click Effect
        link.addEventListener('click', function() {
            this.style.transition = 'transform 0.1s';
            this.style.transform = 'scale(0.9)';

            setTimeout(() => {
                this.style.transform = 'scale(1.15)';
            }, 100);

            setTimeout(() => {
                this.style.transform = 'scale(1)';
            }, 300);

            // Alert hanya untuk link internal (bukan yang ke page2.html)
            if (!this.getAttribute('href').includes('page2.html')) {
                setTimeout(() => {
                    alert(`🔗 Kamu mengklik menu: "${this.textContent}"`);
                }, 400);
            }
        });
    });

});