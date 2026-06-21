(() => {
  'use strict';

  const reindex = (repeater) => {
    const type = repeater.dataset.type;
    repeater.querySelectorAll('[data-repeater-row]').forEach((row, index) => {
      row.querySelectorAll('[name]').forEach((field) => {
        field.name = field.name.replace(new RegExp(`_service_${type}\\[[^\\]]+\\]`), `_service_${type}[${index}]`);
      });
    });
  };

  document.querySelectorAll('[data-service-repeater]').forEach((repeater) => {
    const list = repeater.querySelector('[data-repeater-list]');
    const template = repeater.querySelector('[data-row-template]');
    const addButton = repeater.querySelector('[data-add-row]');
    let dragged = null;

    addButton?.addEventListener('click', () => {
      const index = list.querySelectorAll('[data-repeater-row]').length;
      const wrapper = document.createElement('div');
      wrapper.innerHTML = template.innerHTML.replaceAll('__INDEX__', String(index)).trim();
      const row = wrapper.firstElementChild;
      if (!row) return;
      list.appendChild(row);
      row.querySelector('input, textarea')?.focus();
    });

    list.addEventListener('click', (event) => {
      const target = event.target;

      // حذف الصف
      const removeButton = target.closest('[data-remove-row]');
      if (removeButton) {
        removeButton.closest('[data-repeater-row]')?.remove();
        reindex(repeater);
        return;
      }

      // تحريك الصف (أعلى/أسفل)
      const moveBtn = target.closest('.service-move-btn');
      if (moveBtn) {
        const row = moveBtn.closest('[data-repeater-row]');
        if (moveBtn.classList.contains('up')) {
          const prev = row.previousElementSibling;
          if (prev) row.parentNode.insertBefore(row, prev);
        } else if (moveBtn.classList.contains('down')) {
          const next = row.nextElementSibling;
          if (next) row.parentNode.insertBefore(next, row);
        }
        reindex(repeater);
      }
    });

    list.addEventListener('dragstart', (event) => {
      dragged = event.target.closest('[data-repeater-row]');
      if (!dragged) return;
      dragged.classList.add('is-dragging');
      event.dataTransfer.effectAllowed = 'move';
    });

    list.addEventListener('dragover', (event) => {
      event.preventDefault();
      const target = event.target.closest('[data-repeater-row]');
      if (!dragged || !target || target === dragged) return;
      const rect = target.getBoundingClientRect();
      list.insertBefore(dragged, event.clientY < rect.top + rect.height / 2 ? target : target.nextSibling);
    });

    list.addEventListener('dragend', () => {
      dragged?.classList.remove('is-dragging');
      if (dragged) dragged.draggable = false;
      dragged = null;
      reindex(repeater);
    });

    list.addEventListener('pointerdown', (event) => {
      const handle = event.target.closest('[data-drag-handle]');
      const row = handle?.closest('[data-repeater-row]');
      if (row) row.draggable = true;
    });

    list.addEventListener('pointerup', (event) => {
      const row = event.target.closest('[data-repeater-row]');
      if (row && !row.classList.contains('is-dragging')) row.draggable = false;
    });
  });
})();
