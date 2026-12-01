document.addEventListener('DOMContentLoaded', () => {
    const loginBtn = document.getElementById('open-login-modal');
    const overlay = document.getElementById('modal-overlay');
    const modalLogin = document.getElementById('modal-login');
    const modalRegister = document.getElementById('modal-register');

    if (!overlay || !modalLogin || !modalRegister) return;

    function clearErrors() {
        document.querySelectorAll('.error-msg').forEach((el) => el.remove());
    }

    function openModal(type) {
        overlay.style.display = 'block';
        modalRegister.classList.remove('is-hidden');

        if (type === 'login') {
            modalLogin.style.display = 'flex';
            modalRegister.style.display = 'none';
        } else {
            modalLogin.style.display = 'none';
            modalRegister.style.display = 'flex';
        }
    }

    function closeModals() {
        clearErrors();
        overlay.style.display = 'none';
        modalLogin.style.display = 'none';
        modalRegister.style.display = 'none';
    }

    if (loginBtn) {
        loginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            clearErrors();
            openModal('login');
        });
    }

    document.querySelectorAll('[data-switch-modal]').forEach((link) => {
        link.addEventListener('click', (e) => {
            e.preventDefault();
            clearErrors();
            openModal(link.dataset.switchModal);
        });
    });

    document.querySelectorAll('[data-close-modals]').forEach((btn) => {
        btn.addEventListener('click', closeModals);
    });

    overlay.addEventListener('click', closeModals);

    if (document.body.dataset.openModal) {
        openModal(document.body.dataset.openModal);
    }
});
