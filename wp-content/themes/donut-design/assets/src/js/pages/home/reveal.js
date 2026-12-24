export function initHomeReveal(root) {
    /*
     * REVEAL OBSERVER
     */

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('on');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: .15
        });

        root.querySelectorAll('[data-r]').forEach(el => {
            revealObserver.observe(el);
        });

}
