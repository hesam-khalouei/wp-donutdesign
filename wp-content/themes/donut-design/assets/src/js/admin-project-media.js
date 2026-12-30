jQuery(function ($) {
  // End-of-case-study gallery: multi-select, append, remove individually and reorder.
  let galleryFrame = null;
  const galleryInput = $('#donut-project-gallery');
  const galleryPreview = $('#donut-project-gallery-preview');
  const galleryCount = $('#donut-project-gallery-count');

  function updateGalleryIds() {
    const ids = [];
    galleryPreview.children('[data-id]').each(function (index) {
      ids.push(String($(this).attr('data-id')));
      $(this).find('.donut-gallery-order').text(index + 1);
    });
    galleryInput.val(ids.join(','));
    galleryCount.text(ids.length + ' تصویر انتخاب شده');
  }

  function appendGalleryImage(image) {
    const id = String(image.id);
    if (!id || galleryPreview.find('[data-id="' + id + '"]').length) return;
    const thumbnail = image.sizes && image.sizes.thumbnail ? image.sizes.thumbnail.url : image.url;
    const item = $('<div class="donut-gallery-admin-item" data-id="' + id + '"></div>');
    $('<span class="donut-gallery-order"></span>').text(galleryPreview.children('[data-id]').length + 1).appendTo(item);
    $('<button type="button" class="donut-gallery-remove" aria-label="حذف این تصویر">×</button>').appendTo(item);
    $('<img alt="">').attr('src', thumbnail).appendTo(item);
    galleryPreview.append(item);
  }

  function openProjectGalleryFrame() {
    if (!window.wp || !wp.media) {
      window.alert('کتابخانه رسانه وردپرس بارگذاری نشده است. صفحه را تازه‌سازی کن و دوباره تلاش کن.');
      return;
    }
    if (!galleryFrame) {
      galleryFrame = wp.media({
        frame: 'select',
        title: 'انتخاب چند تصویر برای گالری پروژه',
        button: { text: 'افزودن تصاویر انتخاب‌شده' },
        library: { type: 'image' },
        multiple: true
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
    galleryPreview.children('[data-id]').each(function () {
      const attachment = wp.media.attachment($(this).attr('data-id'));
      selection.add(attachment);
      attachment.fetch();
    });
    galleryFrame.open();
  }

  if (galleryPreview.length) {
    galleryPreview.sortable({ items: '> [data-id]', cursor: 'move', update: updateGalleryIds });
    updateGalleryIds();
  }
  $(document).on('click', '#donut-select-gallery', function (event) {
    event.preventDefault();
    openProjectGalleryFrame();
  });
  galleryPreview.on('click', '.donut-gallery-remove', function (event) {
    event.preventDefault();
    $(this).closest('[data-id]').remove();
    updateGalleryIds();
  });
  $(document).on('click', '#donut-clear-gallery', function (event) {
    event.preventDefault();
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
