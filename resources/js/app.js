/*
|--------------------------------------------------------------------------
| Login Modal
|--------------------------------------------------------------------------
| Handles the login popup on the landing page:
| - Opens and closes the modal.
| - Closes when clicking outside or pressing Escape.
| - Automatically opens the modal after a failed login attempt.
*/
document.addEventListener('DOMContentLoaded', () => {

    const loginModal = document.getElementById('login-modal');
    const openLogin = document.getElementById('open-login');
    const closeLogin = document.getElementById('close-login');

    function showLoginModal() {
        loginModal.classList.add('active');
        loginModal.setAttribute('aria-hidden', 'false');
        document.body.style.overflow = 'hidden';
        document.getElementById('modal-email').focus();
    }

    function hideLoginModal() {
        loginModal.classList.remove('active');
        loginModal.setAttribute('aria-hidden', 'true');
        document.body.style.overflow = '';
        openLogin.focus();
    }

    if (openLogin && loginModal) {
        openLogin.addEventListener('click', showLoginModal);

        closeLogin.addEventListener('click', hideLoginModal);

        loginModal.addEventListener('click', function (event) {
            if (event.target === loginModal) {
                hideLoginModal();
            }
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape' && loginModal.classList.contains('active')) {
                hideLoginModal();
            }
        });
        if (loginModal && loginModal.classList.contains('active')) {
            document.body.style.overflow = 'hidden';
            document.getElementById('modal-email').focus();
        }
    }

});