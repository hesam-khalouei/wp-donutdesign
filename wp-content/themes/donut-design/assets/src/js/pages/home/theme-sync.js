export function initHomeThemeSync(root) {
    /*
     * GLOBAL THEME SYNC
     * Theme is controlled by the site's header.
     * No local toggle or localStorage override here.
     */

        let isDark = true;

        function detectGlobalTheme() {
            const html = document.documentElement;
            const body = document.body;

            const themeValues = [
                html.dataset.theme,
                body.dataset.theme,
                html.dataset.colorScheme,
                body.dataset.colorScheme,
                html.dataset.mode,
                body.dataset.mode
            ].filter(Boolean).map(value => value.toLowerCase());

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
                html.classList.contains(name) ||
                body.classList.contains(name)
            );

            const hasDarkClass = darkClasses.some(name =>
                html.classList.contains(name) ||
                body.classList.contains(name)
            );

            const explicitlyLight = [
                'light',
                'bright'
            ].includes(themeValues.find(value => ['light', 'bright'].includes(value)));

            const explicitlyDark = [
                'dark'
            ].includes(themeValues.find(value =>
                value === 'dark'
            ));

            if (explicitlyLight || hasLightClass) {
                isDark = false;
            } else if (explicitlyDark || hasDarkClass) {
                isDark = true;
            } else {
                const colorScheme = getComputedStyle(html).colorScheme;

                if (colorScheme === 'light') {
                    isDark = false;
                } else if (colorScheme === 'dark') {
                    isDark = true;
                }
            }

            root.dataset.theme = isDark ? 'dark' : 'light';
        }

        detectGlobalTheme();

        const themeObserver = new MutationObserver(() => {
            detectGlobalTheme();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class', 'data-theme']
        });

        themeObserver.observe(document.body, {
            attributes: true,
            attributeFilter: ['class', 'data-theme']
        });

        /* Optional event hook for themes toggled through a header script. */

        window.addEventListener('donut-theme-change', detectGlobalTheme);
        window.addEventListener('theme-change', detectGlobalTheme);


    return () => isDark;
}
