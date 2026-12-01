document.addEventListener('DOMContentLoaded', () => {
    const deleteForm = document.getElementById('delete-profile-form');

    if (deleteForm) {
        deleteForm.addEventListener('submit', (e) => {
            if (!confirm('Вы уверены, что хотите удалить аккаунт? Это действие нельзя отменить.')) {
                e.preventDefault();
            }
        });
    }
});