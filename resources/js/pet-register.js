const fileInput = document.getElementById('pet-avatar-input');

if (fileInput) {
    const fileNameDisplay = document.getElementById('file-name');
    const previewImg = document.getElementById('pet-preview');
    const uploadText = document.getElementById('upload-text');

    fileInput.addEventListener('change', (e) => {
        const file = e.target.files;
        if (!file) return;

        if (file.size > 5 * 1024 * 1024) {
            alert('Размер файла превышает 5 МБ! Выберите фото поменьше.');
            fileInput.value = '';
            return;
        }

        if (fileNameDisplay) {
            fileNameDisplay.textContent = file.name;
        }
        if (uploadText) {
            uploadText.textContent = 'Изменить фото';
        }

        const reader = new FileReader();
        reader.onload = (event) => {
            if (previewImg) {
                previewImg.src = event.target.result;
                previewImg.classList.remove('is-hidden');
            }
        };
        reader.readAsDataURL(file);
    });
}
