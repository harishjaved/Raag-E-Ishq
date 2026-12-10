(() => {
  const cardSelector = [
    '.impact-card',
    '.soft-card',
    '.gallery-card',
    '.project-panel',
    '.project-facts > div',
    '.project-details summary + div > div',
    '.vertical-card',
    '[data-card-feedback]',
    '[data-lightbox-caption]',
    '[data-lightbox-index]',
    '.filter-pill',
    '.gallery-filter-btn',
  ].join(', ');
  const animations = new WeakMap();
  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
  let pendingNavigation;

  function highlight(card) {
    animations.get(card)?.cancel();
    const outline = { outlineStyle: 'solid', outlineWidth: '2px', outlineOffset: '-2px' };
    const animation = card.animate(
      [
        { ...outline, outlineColor: '#2D7A25' },
        { ...outline, outlineColor: reducedMotion.matches ? '#2D7A25' : 'transparent' },
      ],
      { duration: reducedMotion.matches ? 160 : 320, easing: 'ease-out' },
    );
    animations.set(card, animation);
  }

  document.addEventListener('click', (event) => {
    const target = event.target;
    if (!(target instanceof Element)) return;

    const card = target.closest(cardSelector);
    if (!card || typeof card.animate !== 'function') return;

    const lightbox = target.closest('[data-lightbox-caption], [data-lightbox-index]')
      && document.querySelector('dialog[id$="lightbox"][open]');
    highlight(card);
    if (lightbox) highlight(lightbox);

    const link = target.closest('a[data-impact-link]');
    if (!link || event.defaultPrevented || event.button !== 0
      || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

    event.preventDefault();
    clearTimeout(pendingNavigation);
    pendingNavigation = setTimeout(() => window.location.assign(link.href), 140);
  });
})();
