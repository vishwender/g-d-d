/* "Load more" on the profile lists. Without this script the button is a plain link to the next page. */
(() => {
  const grid = document.getElementById('rpGrid');
  const count = document.getElementById('rpCount');
  const more = document.getElementById('rpLoadMore');
  if (!grid || !count || !more) return;

  const cards = root => root.querySelectorAll(':scope > [data-profile-card-id]');
  const number = value => Number(value).toLocaleString('en-IN');
  let busy = false;

  more.addEventListener('click', async event => {
    if (event.ctrlKey || event.metaKey || event.shiftKey) return;
    event.preventDefault();
    if (busy) return;
    busy = true;
    more.textContent = 'Loading…';
    more.setAttribute('aria-disabled', 'true');

    try {
      const response = await fetch(more.href, { credentials: 'same-origin' });
      const page = new DOMParser().parseFromString(await response.text(), 'text/html');
      const nextGrid = page.getElementById('rpGrid');
      if (!response.ok || !nextGrid) throw new Error('No list in the response');

      // The list can shift while the page is open, so skip anyone already shown.
      const shown = new Set([...cards(grid)].map(card => card.dataset.profileCardId));
      const added = [...cards(nextGrid)].filter(card => !shown.has(card.dataset.profileCardId));
      added.forEach(card => {
        grid.append(document.adoptNode(card));
        window.mountProfileCardActions?.(card, card.dataset.profileCardId);
      });
      window.lucide?.createIcons();

      const next = page.getElementById('rpLoadMore');
      const first = Number(count.dataset.first);
      const total = Number(page.getElementById('rpCount').dataset.total);
      const last = next ? first + cards(grid).length - 1 : total;
      count.textContent = first === 1 && !next
        ? `${number(total)} profiles`
        : `Showing ${first > 1 ? number(first) + '–' : ''}${number(last)} of ${number(total)} profiles`;

      added[0]?.querySelector('a')?.focus({ preventScroll: true });
      if (next) more.href = next.getAttribute('href');
      else more.parentElement.remove();
    } catch {
      window.HimRishteyToast?.error('Could not load more profiles. Please try again.');
    } finally {
      busy = false;
      more.textContent = 'Load more';
      more.removeAttribute('aria-disabled');
    }
  });
})();
