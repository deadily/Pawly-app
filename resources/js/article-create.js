document.addEventListener('DOMContentLoaded', () => {
    const bannerInput = document.getElementById('banner_photo');
    if (!bannerInput) return;

    const preview = document.getElementById('image-preview');
    const placeholder = document.getElementById('upload-placeholder');

    bannerInput.addEventListener('change', (event) => {
        const file = event.target.files[0];

        if (file) {
            const reader = new FileReader();
            reader.onload = (e) => {
                preview.src = e.target.result;
                preview.style.display = 'block';
                placeholder.style.display = 'none';
            };
            reader.readAsDataURL(file);
        } else {
            preview.style.display = 'none';
            placeholder.style.display = 'flex';
        }
    });
});
