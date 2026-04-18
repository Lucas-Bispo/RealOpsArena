import './bootstrap';

window.opsArenaTheme = {
    apply(theme) {
        document.documentElement.classList.toggle('dark', theme === 'dark');
        document.documentElement.classList.toggle('light', theme === 'light');
        document.body.classList.toggle('light', theme === 'light');
        localStorage.setItem('opsarena-theme', theme);
    },
    toggle() {
        const nextTheme = document.documentElement.classList.contains('dark') ? 'light' : 'dark';

        this.apply(nextTheme);
    },
};

document.addEventListener('DOMContentLoaded', () => {
    const savedTheme = localStorage.getItem('opsarena-theme');
    const prefersLight = window.matchMedia('(prefers-color-scheme: light)').matches;

    window.opsArenaTheme.apply(savedTheme ?? (prefersLight ? 'light' : 'dark'));
});
