import './bootstrap';

const themeRoot = document.documentElement;
const themeButtons = document.querySelectorAll('[data-theme-toggle]');

function applyTheme(theme) {
    themeRoot.dataset.theme = theme;
    themeRoot.dataset.bsTheme = theme;
    themeRoot.style.colorScheme = theme;

    themeButtons.forEach((button) => {
        const nextTheme = theme === 'dark' ? 'light' : 'dark';
        const label = `Activer le mode ${nextTheme === 'dark' ? 'sombre' : 'clair'}`;

        button.setAttribute('aria-label', label);
        button.setAttribute('title', label);
        button.querySelector('[data-theme-label]').textContent = label;
        button.querySelector('[data-theme-icon="dark"]').classList.toggle('hidden', theme === 'dark');
        button.querySelector('[data-theme-icon="light"]').classList.toggle('hidden', theme !== 'dark');
    });
}

applyTheme(themeRoot.dataset.theme || 'light');

themeButtons.forEach((button) => {
    button.addEventListener('click', () => {
        const nextTheme = themeRoot.dataset.theme === 'dark' ? 'light' : 'dark';
        applyTheme(nextTheme);

        try {
            localStorage.setItem('memo-biblio-theme', nextTheme);
        } catch (error) {
            console.warn('La préférence de thème ne peut pas être enregistrée.', error);
        }
    });
});

if (document.querySelector('[data-pdf-reader]')) {
    import('./pdf-reader').catch(() => {
        const status = document.querySelector('[data-reader-status]');
        if (status) {
            status.textContent = 'Le lecteur PDF n’a pas pu être chargé. Actualisez la page ou téléchargez le document.';
            status.classList.remove('hidden');
        }
    });
}
