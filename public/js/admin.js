// Sur petit écran, la barre latérale s’ouvre avec le bouton « Menu ».
const sidebar = document.querySelector('[data-sidebar]');
const toggle = document.querySelector('[data-sidebar-toggle]');

if (sidebar && toggle) {
    sidebar.classList.add('is-collapsible');

    const setOpen = (open) => {
        sidebar.classList.toggle('is-open', open);
        toggle.setAttribute('aria-expanded', String(open));
    };

    toggle.addEventListener('click', () => setOpen(!sidebar.classList.contains('is-open')));
    document.addEventListener('keydown', (event) => event.key === 'Escape' && setOpen(false));
}

// Page de connexion : afficher ou masquer le mot de passe.
const passwordToggle = document.querySelector('[data-password-toggle]');

if (passwordToggle) {
    const input = document.getElementById(passwordToggle.getAttribute('aria-controls'));
    passwordToggle.hidden = false;

    passwordToggle.addEventListener('click', () => {
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        passwordToggle.textContent = show ? 'Masquer' : 'Afficher';
        passwordToggle.setAttribute('aria-pressed', String(show));
    });
}

