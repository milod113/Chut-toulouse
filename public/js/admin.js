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

// Plan d’accès : un clic sur le plan place le repère et remplit sa position en %.
const planPicker = document.querySelector('[data-plan-picker]');

if (planPicker) {
    const canvas = planPicker.querySelector('.site-plan__canvas');
    const pin = planPicker.querySelector('[data-plan-pin]');
    const inputX = document.querySelector('[data-plan-x]');
    const inputY = document.querySelector('[data-plan-y]');

    const show = (x, y) => {
        pin.hidden = false;
        pin.style.left = `${x}%`;
        pin.style.top = `${y}%`;
    };

    canvas.addEventListener('click', (event) => {
        const box = canvas.getBoundingClientRect();
        const x = Math.min(100, Math.max(0, ((event.clientX - box.left) / box.width) * 100)).toFixed(2);
        const y = Math.min(100, Math.max(0, ((event.clientY - box.top) / box.height) * 100)).toFixed(2);
        inputX.value = x;
        inputY.value = y;
        show(x, y);
    });

    [inputX, inputY].forEach((input) => input.addEventListener('input', () => {
        if (inputX.value !== '' && inputY.value !== '') {
            show(inputX.value, inputY.value);
        }
    }));
}
