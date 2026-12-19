jQuery(function ($) {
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

  // Enable drag and drop sorting.
  galleryPreview.sortable({
    items: '[data-id]',
    cursor: 'move',
    update: updateGalleryIds,
  });

  // Open WordPress Media Library.
  $('#donut-select-gallery').on('click', function (event) {
    event.preventDefault();

    if (galleryFrame) {
      galleryFrame.open();
      return;
    }

    galleryFrame = wp.media({
      title: 'انتخاب تصاویر پروژه',
      button: {
        text: 'افزودن به گالری',
      },
      multiple: true,
      library: {
        type: 'image',
      },
    });

    galleryFrame.on('select', function () {
      const selection = galleryFrame.state().get('selection');

      galleryPreview.empty();

      selection.each(function (attachment) {
        const image = attachment.toJSON();
        const thumbnail = image.sizes?.thumbnail?.url || image.url;

        galleryPreview.append(`
                    <div data-id="${image.id}" style="cursor:move;">
                        <img
                            src="${thumbnail}"
                            style="width:110px;height:110px;object-fit:cover;border-radius:6px;"
                        >
                    </div>
                `);
      });

      updateGalleryIds();
    });

    galleryFrame.open();
  });

  // Clear gallery.
  $('#donut-clear-gallery').on('click', function (event) {
    event.preventDefault();

    galleryInput.val('');
    galleryPreview.empty();
  });
});
