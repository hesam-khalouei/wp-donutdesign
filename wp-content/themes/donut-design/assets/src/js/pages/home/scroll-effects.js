export function initHomeScrollEffects(root) {
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const smooth = t => t * t * (3 - 2 * t);
    const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

    /*
     * SCROLL PROGRESS — PROJECTS AND SERVICES
     */

        const progressElements = [...root.querySelectorAll('[data-p]')];

        function updateScrollElements() {
            const vh = window.innerHeight;

            progressElements.forEach(el => {
                const rect = el.getBoundingClientRect();

                const progress = smooth(
                    clamp((vh - rect.top) / (vh * .75), 0, 1)
                );

                el.style.setProperty('--p', progress.toFixed(3));
            });
        }

        let scrollTicking = false;

        function requestScrollUpdate() {
            if (scrollTicking) return;

            scrollTicking = true;

            requestAnimationFrame(() => {
                updateScrollElements();
                scrollTicking = false;
            });
        }

        window.addEventListener('scroll', requestScrollUpdate, {
            passive: true
        });

        window.addEventListener('resize', requestScrollUpdate);
        updateScrollElements();

        /* =====================================================
           SERVICE TILT
        ===================================================== */

        if (fine) {
            root.querySelectorAll('[data-tilt]').forEach(card => {

                card.addEventListener('pointermove', event => {
                    const rect = card.getBoundingClientRect();

                    const x = (event.clientX - rect.left) / rect.width;
                    const y = (event.clientY - rect.top) / rect.height;

                    card.style.setProperty(
                        '--rx',
                        ((.5 - y) * 10).toFixed(2) + 'deg'
                    );

                    card.style.setProperty(
                        '--ry',
                        ((x - .5) * 12).toFixed(2) + 'deg'
                    );
                });

                card.addEventListener('pointerleave', () => {
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                });

            });
        }

}
