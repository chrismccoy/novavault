(function () {
  'use strict';

  const fileInput = document.getElementById('novavault_file_id');
  const fileName = document.getElementById('novavault-file-name');
  const selectButton = document.getElementById('novavault-file-select');
  const removeButton = document.getElementById('novavault-file-remove');
  const iconInput = document.getElementById('novavault_icon');
  const colorSelect = document.getElementById('novavault_icon_color');
  const preview = document.getElementById('novavault-icon-preview');
  const labelInput = document.getElementById('novavault_label');
  const labelColorSelect = document.getElementById('novavault_label_color');
  const labelPreview = document.getElementById('novavault-label-preview');
  const iconPattern = /^fa-(solid|regular|brands) fa-[a-z0-9-]+$/;

  let frame = null;

  if (fileInput && selectButton && window.wp && window.wp.media) {
    selectButton.addEventListener('click', (event) => {
      event.preventDefault();

      if (!frame) {
        frame = window.wp.media({
          title: selectButton.dataset.title,
          button: { text: selectButton.dataset.button },
          multiple: false,
        });

        frame.on('select', () => {
          const attachment = frame.state().get('selection').first().toJSON();

          fileInput.value = String(attachment.id);
          fileName.textContent = attachment.filename + (attachment.filesizeHumanReadable ? ' (' + attachment.filesizeHumanReadable + ')' : '');
          removeButton.hidden = false;
        });

        frame.on('open', () => {
          const selection = frame.state().get('selection');
          const id = parseInt(fileInput.value, 10);

          selection.reset(id ? [window.wp.media.attachment(id)] : []);
          frame.content.mode('browse');
        });
      }

      frame.open();
    });
  }

  if (fileInput && removeButton) {
    removeButton.addEventListener('click', (event) => {
      event.preventDefault();
      fileInput.value = '';
      fileName.textContent = fileName.dataset.empty || '';
      removeButton.hidden = true;
      selectButton.focus();
    });
  }

  function updatePreview() {
    if (!preview) {
      return;
    }

    const icon = preview.querySelector('i');
    let value = iconInput ? iconInput.value.trim().toLowerCase().replace(/\s+/g, ' ') : '';

    if (/^fa-[a-z0-9-]+$/.test(value) && !/^fa-(solid|regular|brands)$/.test(value)) {
      value = 'fa-solid ' + value;
    }

    if (icon) {
      icon.className = iconPattern.test(value) ? value : 'fa-solid fa-file';
    }

    if (colorSelect) {
      const option = colorSelect.options[colorSelect.selectedIndex];

      if (option) {
        preview.style.backgroundImage = 'linear-gradient(to bottom right, ' + option.dataset.from + ', ' + option.dataset.to + ')';
      }
    }
  }

  function updateLabelPreview() {
    if (!labelPreview) {
      return;
    }

    const text = labelInput ? labelInput.value.trim() : '';

    labelPreview.textContent = text || labelPreview.dataset.empty || '';

    if (labelColorSelect) {
      const option = labelColorSelect.options[labelColorSelect.selectedIndex];

      if (option) {
        labelPreview.style.backgroundImage = 'linear-gradient(to right, ' + option.dataset.from + ', ' + option.dataset.to + ')';
      }
    }
  }

  if (iconInput) {
    iconInput.addEventListener('input', updatePreview);
  }

  if (colorSelect) {
    colorSelect.addEventListener('change', updatePreview);
  }

  if (labelInput) {
    labelInput.addEventListener('input', updateLabelPreview);
  }

  if (labelColorSelect) {
    labelColorSelect.addEventListener('change', updateLabelPreview);
  }
})();
