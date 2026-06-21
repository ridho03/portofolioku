/**
 * PORTOFOLIOKU — interaksi UI ringan.
 * Tidak bergantung pada framework JavaScript tambahan.
 */

document.addEventListener('DOMContentLoaded', () => {
    const isAdmin = window.location.pathname.startsWith('/admin');

    if (!isAdmin) {
        document.body.classList.add('portfolio-page');
    }

    // Arahkan pengguna ke kesalahan validasi pertama.
    const firstInvalidField = document.querySelector('[aria-invalid="true"]');
    if (firstInvalidField) {
        firstInvalidField.scrollIntoView({ behavior: 'smooth', block: 'center' });
        window.setTimeout(() => firstInvalidField.focus({ preventScroll: true }), 350);
    }

    // Loading state agar tombol tidak ditekan berkali-kali.
    document.querySelectorAll('form[data-loading-form]').forEach((form) => {
        form.addEventListener('submit', () => {
            const submitButton = form.querySelector('[type="submit"]');
            if (!submitButton) return;

            submitButton.classList.add('is-submitting');
            submitButton.setAttribute('aria-busy', 'true');
            submitButton.disabled = true;
        });
    });

    // Preview gambar sebelum upload.
    document.querySelectorAll('input[type="file"][data-preview-target]').forEach((input) => {
        input.addEventListener('change', () => {
            const targetSelector = input.dataset.previewTarget;
            const preview = targetSelector ? document.querySelector(targetSelector) : null;
            const file = input.files?.[0];

            if (!preview || !file) return;

            if (!file.type.startsWith('image/')) {
                preview.hidden = true;
                preview.removeAttribute('src');
                return;
            }

            const reader = new FileReader();
            reader.addEventListener('load', () => {
                preview.src = String(reader.result);
                preview.hidden = false;
            });
            reader.readAsDataURL(file);
        });
    });

    // Konfirmasi penghapusan untuk tombol/form yang memiliki atribut ini.
    document.querySelectorAll('form[data-confirm-delete]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const message = form.dataset.confirmDelete || 'Hapus data ini? Tindakan ini tidak dapat dibatalkan.';
            if (!window.confirm(message)) {
                event.preventDefault();
            }
        });
    });

    // Tutup notifikasi manual.
    document.querySelectorAll('[data-alert-close]').forEach((button) => {
        button.addEventListener('click', () => {
            button.closest('[data-alert]')?.remove();
        });
    });
});
