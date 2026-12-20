'use strict';

document.addEventListener('DOMContentLoaded', () => {
    const toggle = document.querySelector('[data-nav-toggle]');
    const nav = document.querySelector('[data-main-nav]');

    if (toggle && nav) {
        toggle.addEventListener('click', () => {
            const isOpen = nav.classList.toggle('is-open');
            toggle.setAttribute('aria-expanded', String(isOpen));
        });
    }

    // Client-side checks improve usability. The same values are checked again in PHP.
    document.querySelectorAll('[data-validate-form]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            const username = form.querySelector('[name="username"]');
            const email = form.querySelector('[name="email"]');
            const password = form.querySelector('[name="password"]');
            const confirmPassword = form.querySelector('[name="confirm_password"]');
            const role = form.querySelector('[name="role"]');
            const registrationCode = form.querySelector('[name="registration_code"]');

            if (username) {
                const validUsername = /^[A-Za-z0-9_]{3,50}$/.test(username.value.trim());
                username.setCustomValidity(validUsername ? '' : 'Το username πρέπει να έχει 3–50 λατινικούς χαρακτήρες, αριθμούς ή κάτω παύλα.');
            }
            if (email) {
                email.setCustomValidity(email.validity.typeMismatch || !email.value.trim()
                    ? 'Πληκτρολογήστε μια έγκυρη διεύθυνση email.' : '');
            }
            if (password) {
                password.setCustomValidity(password.value.length >= 8
                    ? '' : 'Ο κωδικός πρέπει να έχει τουλάχιστον 8 χαρακτήρες.');
            }
            if (password && confirmPassword) {
                confirmPassword.setCustomValidity(password.value === confirmPassword.value
                    ? '' : 'Οι κωδικοί δεν ταιριάζουν.');
            }
            if (role) {
                role.setCustomValidity(['member', 'librarian'].includes(role.value)
                    ? '' : 'Επιλέξτε έναν έγκυρο ρόλο.');
            }
            if (registrationCode && role) {
                // Ο πραγματικός έλεγχος του κωδικού γίνεται μόνο στον server (register.php)
                registrationCode.setCustomValidity(registrationCode.value.trim() !== ''
                    ? '' : 'Συμπληρώστε τον ειδικό κωδικό εγγραφής.');
            }

            if (!form.checkValidity()) {
                event.preventDefault();
                form.reportValidity();
            }
        });
    });

    document.querySelectorAll('[data-password-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.passwordToggle);
            if (!input) return;
            input.type = input.type === 'password' ? 'text' : 'password';
            button.textContent = input.type === 'password' ? 'Εμφάνιση' : 'Απόκρυψη';
        });
    });
});
