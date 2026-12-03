// Mega-menu (desktop) : ouverture au survol et au clic
document.querySelectorAll('[data-dropdown]').forEach((item) => {
    const trigger = item.querySelector('.main-nav__trigger');
    const open = () => { closeAllDropdowns(item); item.classList.add('is-open'); trigger.setAttribute('aria-expanded', 'true'); };
    const close = () => { item.classList.remove('is-open'); trigger.setAttribute('aria-expanded', 'false'); };
    let timer;
    item.addEventListener('mouseenter', () => { clearTimeout(timer); open(); });
    item.addEventListener('mouseleave', () => { timer = setTimeout(close, 150); });
    trigger.addEventListener('click', () => (item.classList.contains('is-open') ? close() : open()));
});

function closeAllDropdowns(except) {
    document.querySelectorAll('[data-dropdown].is-open').forEach((el) => {
        if (el !== except) {
            el.classList.remove('is-open');
            el.querySelector('.main-nav__trigger').setAttribute('aria-expanded', 'false');
        }
    });
}

// Panneaux superposés : recherche, menu mobile, "En 1 clic"
function closePanels() {
    document.querySelectorAll('.overlay-panel').forEach((p) => (p.hidden = true));
    document.body.classList.remove('no-scroll');
}

document.querySelectorAll('[data-open]').forEach((btn) => {
    btn.addEventListener('click', () => {
        const panel = document.getElementById(btn.dataset.open);
        const wasOpen = !panel.hidden;
        closePanels();
        if (wasOpen) return;
        panel.hidden = false;
        document.body.classList.add('no-scroll');
        panel.querySelector('input')?.focus();
    });
});

document.querySelectorAll('.overlay-panel').forEach((panel) => {
    panel.addEventListener('click', (e) => {
        if (e.target === panel || e.target.closest('[data-close]')) closePanels();
    });
});

document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') { closePanels(); closeAllDropdowns(); }
});

// Contraste élevé : le choix est mémorisé sur cet appareil.
const contrastButtons = document.querySelectorAll('[data-contrast]');

const showContrast = (on) => {
    document.documentElement.classList.toggle('contrast', on);
    contrastButtons.forEach((button) => button.setAttribute('aria-pressed', String(on)));
};

showContrast(document.documentElement.classList.contains('contrast'));

contrastButtons.forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => {
        const on = !document.documentElement.classList.contains('contrast');
        showContrast(on);

        try {
            localStorage.setItem('contraste', on ? 'eleve' : 'normal');
        } catch (error) {
            // Stockage refusé par le navigateur : le choix vaut pour cette page.
        }
    });
});

// Bouton « Imprimer cette page ».
document.querySelectorAll('[data-print]').forEach((button) => {
    button.hidden = false;
    button.addEventListener('click', () => window.print());
});
