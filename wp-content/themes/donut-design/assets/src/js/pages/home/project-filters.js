export function initHomeProjectFilters(root) {
    /*
     * PROJECT FILTER
     */

        const filterButtons = [...root.querySelectorAll('[data-f]')];
        const projectCards = [...root.querySelectorAll('.v3-card')];

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(item => {
                    item.setAttribute(
                        'aria-pressed',
                        item === button ? 'true' : 'false'
                    );
                });

                projectCards.forEach(card => {
                    const selected = button.dataset.f;
                    const categories = (card.dataset.cats || '').split(' ');

                    card.hidden = !(
                        selected === '*' ||
                        categories.includes(selected)
                    );
                });
            });
        });

}
