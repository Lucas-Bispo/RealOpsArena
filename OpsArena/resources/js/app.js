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

document.addEventListener('click', (event) => {
    const target = event.target instanceof Element
        ? event.target.closest('a, button, [role="button"], input[type="submit"], input[type="button"]')
        : null;

    if (!target) {
        return;
    }

    const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

    if (!csrfToken) {
        return;
    }

    fetch('/activity/click', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
        },
        keepalive: true,
        body: JSON.stringify({
            event_type: 'click',
            tag: target.tagName,
            text: (target.textContent || '').trim().slice(0, 300),
            href: target instanceof HTMLAnchorElement ? target.href : null,
            id: target.id || null,
            classes: Array.from(target.classList).slice(0, 10),
            path: window.location.pathname,
        }),
    }).catch(() => {
        // Tracing must never block the user flow.
    });
});
