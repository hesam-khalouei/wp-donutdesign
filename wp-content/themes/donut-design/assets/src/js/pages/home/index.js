import { initHomeThemeSync } from './theme-sync.js';
import { initHomeReveal } from './reveal.js';
import { initHomeProjectFilters } from './project-filters.js';
import { initHomeScrollEffects } from './scroll-effects.js';
import { initHomeParticleEngine } from './particle-engine.js';

export function initHomePage() {
    const root = document.getElementById('v3');
    if (!root) return;

    const getIsDark = initHomeThemeSync(root);
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

    // Filtering is a functional control, not an animation; keep it active
    // even when the visitor requests reduced motion.
    initHomeProjectFilters(root);

    if (reduce) {
        root.querySelectorAll('[data-r]').forEach(el => {
            el.classList.add('on');
        });

        root.querySelectorAll('[data-process-card]').forEach(el => {
            el.classList.add('active');
        });

        return;
    }

    initHomeReveal(root);
    initHomeScrollEffects(root);
    initHomeParticleEngine(root, getIsDark);
}

initHomePage();
