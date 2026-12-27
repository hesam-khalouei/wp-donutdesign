jQuery(function ($) {
  // End-of-case-study gallery: multi-select, append, remove individually and reorder.
  let galleryFrame;
  const galleryInput = $('#donut-project-gallery');
  const galleryPreview = $('#donut-project-gallery-preview');
  const galleryCount = $('#donut-project-gallery-count');

  function updateGalleryIds() {
    const ids = [];
    galleryPreview.find('[data-id]').each(function (index) {
      ids.push(String($(this).attr('data-id')));
      $(this).find('.donut-gallery-order').text(index + 1);
    });
    galleryInput.val(ids.join(','));
    galleryCount.text(ids.length + ' تصویر انتخاب شده');
  }

  function appendGalleryImage(image) {
    const id = String(image.id);
    if (galleryPreview.find('[data-id="' + id + '"]').length) return;
    const thumbnail = image.sizes?.thumbnail?.url || image.url;
    const item = $('<div>', { 'data-id': id, css: { position: 'relative', width: '116px', cursor: 'move' } });
    $('<span>', {
      class: 'donut-gallery-order',
      text: galleryPreview.find('[data-id]').length + 1,
      css: { display: 'grid', placeItems: 'center', position: 'absolute', zIndex: 1, top: '5px', left: '5px', width: '24px', height: '24px', borderRadius: '50%', background: '#1d2327', color: '#fff', fontSize: '12px', fontWeight: 700 }
    }).appendTo(item);
    $('<button>', {
      type: 'button', class: 'donut-gallery-remove', 'aria-label': 'حذف این تصویر', text: '×',
      css: { position: 'absolute', zIndex: 2, top: '4px', right: '4px', width: '24px', height: '24px', padding: 0, border: 0, borderRadius: '50%', background: '#fff', color: '#b32d2e', fontSize: '18px', lineHeight: 1, cursor: 'pointer' }
    }).appendTo(item);
    $('<img>', {
      src: thumbnail, alt: '',
      css: { display: 'block', width: '116px', height: '116px', objectFit: 'cover', border: '1px solid #dcdcde', borderRadius: '10px' }
    }).appendTo(item);
    galleryPreview.append(item);
  }

  if (galleryPreview.length) {
    galleryPreview.sortable({ items: '[data-id]', cursor: 'move', update: updateGalleryIds });
    updateGalleryIds();
  }

  $('#donut-select-gallery').on('click', function (event) {
    event.preventDefault();
    if (!galleryFrame) {
      galleryFrame = wp.media({
        title: 'انتخاب چند تصویر برای گالری پروژه',
        button: { text: 'افزودن تصاویر انتخاب‌شده' },
        multiple: true,
        library: { type: 'image' }
      });
      galleryFrame.on('select', function () {
        galleryFrame.state().get('selection').each(function (attachment) {
          appendGalleryImage(attachment.toJSON());
        });
        updateGalleryIds();
      });
    }
    const selection = galleryFrame.state().get('selection');
    selection.reset();
    galleryPreview.find('[data-id]').each(function () {
      const attachment = wp.media.attachment($(this).attr('data-id'));
      attachment.fetch();
      selection.add(attachment);
    });
    galleryFrame.open();
  });

  galleryPreview.on('click', '.donut-gallery-remove', function (event) {
    event.preventDefault();
    $(this).closest('[data-id]').remove();
    updateGalleryIds();
  });

  $('#donut-clear-gallery').on('click', function (event) {
    event.preventDefault();
    galleryInput.val('');
    galleryPreview.empty();
    updateGalleryIds();
  });

  // Flexible case-study section builder.
  const sections = $('#donut-case-sections');
  const template = $('#tmpl-donut-case-section').html();

  function renumberSections() {
    sections.find('.donut-case-section-row').each(function (index) {
      const row = $(this);
      row.find('.donut-case-section-number').text('بخش ' + (index + 1));
      row.find('[data-field="title"]').attr('name', 'project_case_sections[' + index + '][title]');
      row.find('[data-field="body"]').attr('name', 'project_case_sections[' + index + '][body]');
      row.find('[data-field="image"]').attr('name', 'project_case_sections[' + index + '][image]');
      row.find('input[name^="project_case_sections"]').each(function () {
        const field = $(this).attr('name').match(/\]\[(title|body|image)\]$/);
        if (field) $(this).attr('name', 'project_case_sections[' + index + '][' + field[1] + ']');
      });
      row.find('textarea[name^="project_case_sections"]').attr('name', 'project_case_sections[' + index + '][body]');
    });
  }

  if (sections.length) {
    sections.sortable({
      handle: '.donut-case-section-handle',
      items: '.donut-case-section-row',
      cursor: 'move',
      update: renumberSections,
    });
  }

  $('#donut-add-case-section').on('click', function () {
    const row = $(template);
    const index = sections.find('.donut-case-section-row').length;
    row.find('[data-field="title"]').attr('name', 'project_case_sections[' + index + '][title]');
    row.find('[data-field="body"]').attr('name', 'project_case_sections[' + index + '][body]');
    row.find('[data-field="image"]').attr('name', 'project_case_sections[' + index + '][image]');
    sections.append(row);
    renumberSections();
    row.find('input[type="text"]').trigger('focus');
  });

  sections.on('click', '.donut-remove-case-section', function () {
    $(this).closest('.donut-case-section-row').remove();
    renumberSections();
  });

  sections.on('click', '.donut-choose-case-section-image', function () {
    const row = $(this).closest('.donut-case-section-row');
    const frame = wp.media({
      title: 'انتخاب تصویر این بخش',
      button: { text: 'استفاده از تصویر' },
      multiple: false,
      library: { type: 'image' },
    });
    frame.on('select', function () {
      const image = frame.state().get('selection').first().toJSON();
      const preview = image.sizes?.medium?.url || image.sizes?.thumbnail?.url || image.url;
      row.find('.donut-case-section-image-id').val(image.id);
      row.find('.donut-case-section-image-preview').html('<img src="' + preview + '" alt="" style="display:block;max-width:220px;max-height:140px;border-radius:8px;object-fit:cover;">');
      row.find('.donut-remove-case-section-image').prop('disabled', false);
    });
    frame.open();
  });

  sections.on('click', '.donut-remove-case-section-image', function () {
    const row = $(this).closest('.donut-case-section-row');
    row.find('.donut-case-section-image-id').val('');
    row.find('.donut-case-section-image-preview').empty();
    $(this).prop('disabled', true);
  });
});
