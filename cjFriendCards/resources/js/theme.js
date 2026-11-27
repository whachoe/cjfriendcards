const key = 'cjfriendcards-theme';

function initializeThemeControl() {
    const button = document.getElementById('theme-toggle');
    if (!button || button.dataset.themeBound) return;
    button.dataset.themeBound = 'true';

    function updateControl() {
        const isLight = document.documentElement.dataset.theme === 'light';
        button.setAttribute('aria-pressed', String(isLight));
        button.setAttribute('aria-label', isLight ? 'Use dark theme' : 'Use light theme');
        button.querySelector('.theme-label').textContent = isLight ? 'light' : 'dark';
    }

    updateControl();
    button.addEventListener('click', () => {
        const theme = document.documentElement.dataset.theme === 'light' ? 'dark' : 'light';
        document.documentElement.dataset.theme = theme;
        try { localStorage.setItem(key, theme); } catch (error) { /* Theme still works for this page. */ }
        updateControl();
        document.dispatchEvent(new CustomEvent('cjfriendcards:themechange', { detail: { theme } }));
    });
}

if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', initializeThemeControl);
else initializeThemeControl();
document.addEventListener('htmx:afterSwap', initializeThemeControl);
