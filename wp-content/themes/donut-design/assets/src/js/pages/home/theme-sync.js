export function initHomeThemeSync(root) {
    /*
     * GLOBAL THEME SYNC
     * Theme is controlled by the site's header.
     * No local toggle or localStorage override here.
     */

        let isDark = false;
        const systemPreference = window.matchMedia('(prefers-color-scheme: dark)');

        function detectGlobalTheme() {
            const html = document.documentElement;
            const body = document.body;
            const theme = (html.dataset.theme || 'system').toLowerCase();

            const lightClasses = [
                'light-theme',
                'theme-light',
                'is-light',
                'light',
                'light-mode',
                'mode-light'
            ];

            const darkClasses = [
                'dark-theme',
                'theme-dark',
                'is-dark',
                'dark',
                'dark-mode',
                'mode-dark'
            ];

            const hasLightClass = lightClasses.some(name =>
                html.classList.contains(name) || body.classList.contains(name)
            );

            const hasDarkClass = darkClasses.some(name =>
                html.classList.contains(name) || body.classList.contains(name)
            );

            if (theme === 'light' || hasLightClass) {
                isDark = false;
            } else if (theme === 'dark' || hasDarkClass) {
                isDark = true;
            } else {
                isDark = systemPreference.matches;
            }

            root.dataset.theme = isDark ? 'dark' : 'light';
        }
        detectGlobalTheme();

        const themeObserver = new MutationObserver(() => {
            detectGlobalTheme();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class', 'data-theme', 'style']
        });

        themeObserver.observe(document.body, {
            attributes: true,
            attributeFilter: ['class', 'data-theme']
        });

        /* Optional event hook for themes toggled through a header script. */

        window.addEventListener('donut-theme-change', detectGlobalTheme);
        window.addEventListener('theme-change', detectGlobalTheme);

        systemPreference.addEventListener('change', () => {
            if (document.documentElement.dataset.theme === 'system') {
                detectGlobalTheme();
            }
        });


    return () => isDark;
}
