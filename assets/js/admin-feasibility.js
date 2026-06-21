(() => {
  const fields = document.querySelectorAll('[data-media-field]');

  fields.forEach((field) => {
    const input = field.querySelector('[data-media-input]');
    const preview = field.querySelector('[data-media-preview]');
    const selectButton = field.querySelector('[data-media-select]');
    const removeButton = field.querySelector('[data-media-remove]');

    if (!input || !preview || !selectButton || !removeButton || !window.wp?.media) {
      return;
    }

    selectButton.addEventListener('click', () => {
      const frame = wp.media({
        title: istiqrarFeasibilityAdmin.title,
        button: { text: istiqrarFeasibilityAdmin.button },
        library: { type: 'image' },
        multiple: false,
      });

      frame.on('select', () => {
        const attachment = frame.state().get('selection').first().toJSON();
        const imageUrl = attachment.sizes?.medium?.url || attachment.url;

        input.value = attachment.id;
        preview.innerHTML = `<img src="${imageUrl}" alt="" style="display:block;max-width:260px;height:auto;border:1px solid #dcdcde;border-radius:6px;">`;
        selectButton.textContent = istiqrarFeasibilityAdmin.change;
        removeButton.hidden = false;
      });

      frame.open();
    });

    removeButton.addEventListener('click', () => {
      input.value = '';
      preview.innerHTML = '';
      selectButton.textContent = istiqrarFeasibilityAdmin.select;
      removeButton.hidden = true;
    });
  });
})();
