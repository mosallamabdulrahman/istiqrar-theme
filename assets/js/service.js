(() => {
  'use strict';

  const reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  document.querySelectorAll('[data-service-accordion]').forEach((accordion) => {
    const items = [...accordion.querySelectorAll('[data-service-accordion-item]')];

    const setOpen = (item, open) => {
      const button = item.querySelector('[data-service-accordion-button]');
      const panel = item.querySelector('[data-service-accordion-panel]');
      if (!button || !panel) return;

      button.setAttribute('aria-expanded', String(open));
      item.classList.toggle('is-open', open);
      window.clearTimeout(Number(panel.dataset.timer || 0));

      if (reducedMotion) {
        panel.hidden = !open;
        panel.style.height = '';
        return;
      }

      if (open) {
        panel.hidden = false;
        panel.style.height = '0px';
        requestAnimationFrame(() => {
          panel.style.height = `${panel.scrollHeight}px`;
        });
        panel.dataset.timer = String(window.setTimeout(() => {
          if (item.classList.contains('is-open')) panel.style.height = 'auto';
        }, 320));
        return;
      }

      panel.style.height = `${panel.scrollHeight}px`;
      requestAnimationFrame(() => {
        panel.style.height = '0px';
      });
      panel.dataset.timer = String(window.setTimeout(() => {
        if (!item.classList.contains('is-open')) panel.hidden = true;
      }, 300));
    };

    items.forEach((item) => {
      const button = item.querySelector('[data-service-accordion-button]');
      if (!button) return;
      button.addEventListener('click', () => {
        const open = button.getAttribute('aria-expanded') === 'true';
        items.forEach((other) => {
          if (other !== item && other.classList.contains('is-open')) {
            setOpen(other, false);
          }
        });
        setOpen(item, !open);
      });
    });

    if (items[0]) setOpen(items[0], true);
  });
})();
