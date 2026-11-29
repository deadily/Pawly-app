document.addEventListener('DOMContentLoaded', () => {
    const loginBtn = document.getElementById('open-login-modal');
    const overlay = document.getElementById('modal-overlay');
    const modalLogin = document.getElementById('modal-login');
    const modalRegister = document.getElementById('modal-register');

    if (!overlay || !modalLogin || !modalRegister) return;

    // Функция очистки всех сообщений об ошибках
    function clearErrors() {
        document.querySelectorAll('.error-msg').forEach(el => el.remove());
    }

    // Открытие модалки Входа по клику
    if (loginBtn) {
        loginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clearErrors();
            openModal('login');
        });
    }

    // Функции управления
    window.openModal = function(type) {
        overlay.style.display = 'block';
        if (type === 'login') {
            modalLogin.style.display = 'flex';
            modalRegister.style.display = 'none';
        } else {
            modalLogin.style.display = 'none';
            modalRegister.style.display = 'flex';
        }
    };

    window.closeModals = function() {
        clearErrors(); // Очищаем ошибки при закрытии окна
        overlay.style.display = 'none';
        modalLogin.style.display = 'none';
        modalRegister.style.display = 'none';
    };

    window.switchModal = function(type) {
        clearErrors(); // Очищаем ошибки при переходе между входом и регистрацией
        openModal(type);
    };

    // Закрытие по клику на фон
    overlay.addEventListener('click', closeModals);

    // Автоматическое открытие нужной модалки, если Laravel вернул ошибку
    if (document.body.dataset.openModal) {
        openModal(document.body.dataset.openModal);
    }
});
