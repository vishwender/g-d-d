/** Arrow buttons for the homepage member row. Swiping and keyboard scrolling are native. */
export function initializeProfileSlider() {
    const section = document.querySelector('[data-profile-slider]');
    const row = section?.querySelector('[data-members-row]');
    if (!row) return;

    const previous = section.querySelector('[data-members-prev]');
    const next = section.querySelector('[data-members-next]');
    const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const end = () => row.scrollWidth - row.clientWidth;

    const update = () => {
        previous.hidden = next.hidden = end() <= 1;
    };

    const move = (direction) => {
        const card = row.firstElementChild;
        const gap = parseFloat(getComputedStyle(row).columnGap) || 0;
        const step = card.offsetWidth + gap;
        const visible = Math.max(1, Math.floor((row.clientWidth + gap) / step));
        const atStart = row.scrollLeft <= 1;
        const atEnd = row.scrollLeft >= end() - 1;

        // Past the last card comes the first again, and the other way round.
        // Jump there with a short fade instead of rewinding past every card.
        if (direction > 0 ? atEnd : atStart) {
            row.scrollTo({ left: direction > 0 ? 0 : end(), behavior: 'instant' });
            if (!reducedMotion.matches) row.animate([{ opacity: 0 }, { opacity: 1 }], { duration: 350, easing: 'ease-out' });
            return;
        }

        row.scrollBy({ left: direction * visible * step, behavior: reducedMotion.matches ? 'instant' : 'smooth' });
    };

    previous.addEventListener('click', () => move(-1));
    next.addEventListener('click', () => move(1));
    new ResizeObserver(update).observe(row);
    update();
}
