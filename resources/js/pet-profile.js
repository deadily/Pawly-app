document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.getElementById('photo-lightbox');
    const lightboxImg = document.getElementById('lightbox-img');
    const lightboxCloseBtn = document.getElementById('lightbox-close-btn');

    if (lightbox && lightboxImg) {
        document.querySelectorAll('.view-btn').forEach((btn) => {
            btn.addEventListener('click', () => {
                lightboxImg.src = btn.dataset.photoUrl;
                lightbox.style.display = 'flex';
            });
        });

        lightbox.addEventListener('click', () => {
            lightbox.style.display = 'none';
        });

        lightboxCloseBtn?.addEventListener('click', () => {
            lightbox.style.display = 'none';
        });

        lightboxImg.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }

    document.querySelectorAll('.delete-photo-form').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!confirm('Удалить эту фотографию?')) {
                e.preventDefault();
            }
        });
    });

    const galleryInput = document.getElementById('gallery-photo-input');
    const galleryForm = document.getElementById('gallery-upload-form');

    if (galleryInput && galleryForm) {
        galleryInput.addEventListener('change', () => {
            const file = galleryInput.files?.[0];
            if (!file) return;

            if (file.size > 5 * 1024 * 1024) {
                alert('Файл больше 5 МБ!');
                galleryInput.value = '';
                return;
            }

            galleryForm.submit();
        });
    }

    const memorialModal = document.getElementById('memorial-modal');
    const memorialCard = document.getElementById('memorial-card');
    const openMemorialBtn = document.getElementById('open-memorial-btn');
    const closeMemorialBtn = document.getElementById('close-memorial-btn');

    if (memorialModal) {
        openMemorialBtn?.addEventListener('click', () => {
            memorialModal.style.display = 'flex';
        });

        closeMemorialBtn?.addEventListener('click', () => {
            memorialModal.style.display = 'none';
        });

        memorialModal.addEventListener('click', () => {
            memorialModal.style.display = 'none';
        });

        memorialCard?.addEventListener('click', (e) => {
            e.stopPropagation();
        });
    }
});
