jQuery(function ($) {
  // Existing end-of-case-study gallery.
  let galleryFrame;
  const galleryInput = $('#donut-project-gallery');
  const galleryPreview = $('#donut-project-gallery-preview');

  function updateGalleryIds() {
    const ids = [];
    galleryPreview.find('[data-id]').each(function () {
      ids.push($(this).attr('data-id'));
    });
    galleryInput.val(ids.join(','));
  }

  if (galleryPreview.length) {
    galleryPreview.sortable({ items: '[data-id]', cursor: 'move', update: updateGalleryIds });
  }

  $('#donut-select-gallery').on('click', function (event) {
    event.preventDefault();
    if (galleryFrame) {
      galleryFrame.open();
      return;
    }
    galleryFrame = wp.media({
      title: 'انتخاب تصاویر پروژه',
      button: { text: 'افزودن به گالری' },
      multiple: true,
      library: { type: 'image' },
    });
    galleryFrame.on('select', function () {
      const selection = galleryFrame.state().get('selection');
      galleryPreview.empty();
      selection.each(function (attachment) {
        const image = attachment.toJSON();
        const thumbnail = image.sizes?.thumbnail?.url || image.url;
        galleryPreview.append('<div data-id="' + image.id + '" style="cursor:move;"><img src="' + thumbnail + '" style="width:110px;height:110px;object-fit:cover;border-radius:8px;"></div>');
      });
      updateGalleryIds();
    });
    galleryFrame.open();
  });

  $('#donut-clear-gallery').on('click', function (event) {
    event.preventDefault();
    galleryInput.val('');
    galleryPreview.empty();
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
