
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add project media meta box.
 */
function donut_design_add_project_media_box() {

    add_meta_box(
        'donut_project_media',
        'گالری تصاویر و ویدئوی پروژه',
        'donut_design_render_project_media',
        'project',
        'normal',
        'default'
    );
}

add_action('add_meta_boxes', 'donut_design_add_project_media_box');


/**
 * Render project media fields.
 */
function donut_design_render_project_media($post) {

    wp_nonce_field(
        'donut_design_save_project_media',
        'donut_design_project_media_nonce'
    );

    $gallery_ids = get_post_meta(
        $post->ID,
        '_project_gallery',
        true
    );

    if (!is_array($gallery_ids)) {
        $gallery_ids = [];
    }

    $video_url = get_post_meta(
        $post->ID,
        '_project_video_url',
        true
    );
    ?>

    <div class="donut-project-media">

        <p><strong>گالری تصاویر پروژه</strong></p>
        <p class="description">می‌توانی چندین تصویر را هم‌زمان انتخاب کنی. برای افزودن تصاویر بیشتر، دوباره «افزودن تصویر» را بزن. ترتیب نمایش سایت دقیقاً مطابق ترتیب این فهرست است؛ تصاویر را با کشیدن جابه‌جا کن.</p>
        <input type="hidden" id="donut-project-gallery" name="project_gallery" value="<?php echo esc_attr(implode(',', array_map('absint', $gallery_ids))); ?>">
        <p id="donut-project-gallery-count" class="description" aria-live="polite" style="font-weight:600;margin:12px 0;"><?php echo esc_html(sprintf('%d تصویر انتخاب شده', count($gallery_ids))); ?></p>
        <div id="donut-project-gallery-preview" style="display:flex;flex-wrap:wrap;gap:14px;margin:15px 0;">
            <?php $gallery_order = 0; foreach ($gallery_ids as $image_id) :
                $image_url = wp_get_attachment_image_url($image_id, 'thumbnail');
                if (!$image_url) continue;
                $gallery_order++;
            ?>
                <div data-id="<?php echo esc_attr($image_id); ?>" style="position:relative;width:116px;cursor:move;">
                    <span class="donut-gallery-order" style="display:grid;place-items:center;position:absolute;z-index:1;top:5px;left:5px;width:24px;height:24px;border-radius:50%;background:#1d2327;color:#fff;font-size:12px;font-weight:700;"><?php echo esc_html($gallery_order); ?></span>
                    <button type="button" class="donut-gallery-remove" aria-label="حذف این تصویر" style="position:absolute;z-index:2;top:4px;right:4px;width:24px;height:24px;padding:0;border:0;border-radius:50%;background:#fff;color:#b32d2e;font-size:18px;line-height:1;cursor:pointer;">×</button>
                    <img src="<?php echo esc_url($image_url); ?>" alt="" style="display:block;width:116px;height:116px;object-fit:cover;border:1px solid #dcdcde;border-radius:10px;">
                </div>
            <?php endforeach; ?>
        </div>
        <button type="button" class="button button-primary" id="donut-select-gallery">افزودن تصویر / انتخاب چند تصویر</button>
        <button type="button" class="button" id="donut-clear-gallery">حذف همه تصاویر</button>

        <hr style="margin:25px 0;">

        <p>
            <label for="donut-project-video">
                <strong>لینک ویدئوی پروژه</strong>
            </label>
        </p>

        <input
            type="url"
            id="donut-project-video"
            name="project_video_url"
            value="<?php echo esc_attr($video_url); ?>"
            placeholder="https://..."
            style="width:100%;max-width:600px;"
        >

        <p class="description">
            لینک ویدئوی YouTube، Vimeo یا سایر سرویس‌های پشتیبانی‌شده وردپرس را وارد کن.
        </p>

    </div>

    <?php
}


/**
 * Enqueue media library and admin script.
 */
function donut_design_project_media_scripts($hook) {

    if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
        return;
    }

    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'project') {
        return;
    }

    wp_enqueue_media();

    $script_path = get_theme_file_path('/assets/src/js/admin-project-media.js');

    wp_enqueue_script(
        'donut-project-media',
        get_theme_file_uri('/assets/src/js/admin-project-media.js'),
        ['jquery', 'jquery-ui-sortable', 'media-views'],
        file_exists($script_path) ? filemtime($script_path) : '1.2.0',
        true
    );
}

add_action(
    'admin_enqueue_scripts',
    'donut_design_project_media_scripts'
);


/**
 * Save project media.
 */
function donut_design_save_project_media($post_id) {

    if (
        !isset($_POST['donut_design_project_media_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['donut_design_project_media_nonce'])
            ),
            'donut_design_save_project_media'
        )
    ) {
        return;
    }

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) {
        return;
    }

    if (!current_user_can('edit_post', $post_id)) {
        return;
    }

    $gallery_ids = isset($_POST['project_gallery'])
        ? explode(',', sanitize_text_field(wp_unslash($_POST['project_gallery'])))
        : [];

    $gallery_ids = array_values(array_unique(array_filter(
        array_map('absint', $gallery_ids),
        function ($id) {
            return get_post_type($id) === 'attachment'
                && wp_attachment_is_image($id);
        }
    )));

    update_post_meta(
        $post_id,
        '_project_gallery',
        $gallery_ids
    );

    $video_url = isset($_POST['project_video_url'])
        ? esc_url_raw(wp_unslash($_POST['project_video_url']))
        : '';

    update_post_meta(
        $post_id,
        '_project_video_url',
        $video_url
    );
}

add_action(
    'save_post_project',
    'donut_design_save_project_media'
);


/**
 * Reliable gallery picker fallback.
 * Keep the picker available even if the theme's external admin script fails to load.
 */
function donut_design_project_gallery_picker_fallback() {
    $screen = get_current_screen();

    if (!$screen || $screen->post_type !== 'project' || !in_array($screen->base, ['post', 'post-new'], true)) {
        return;
    }
    ?>
    <script>
    (function () {
        if (window.donutProjectGalleryFallbackBound) return;
        window.donutProjectGalleryFallbackBound = true;

        document.addEventListener('click', function (event) {
            var button = event.target.closest('#donut-select-gallery');
            if (!button) return;

            event.preventDefault();
            event.stopPropagation();
            if (event.stopImmediatePropagation) event.stopImmediatePropagation();

            if (!window.wp || !wp.media) {
                window.alert('کتابخانه رسانه وردپرس بارگذاری نشده است. صفحه را تازه‌سازی کن و دوباره تلاش کن.');
                return;
            }

            var input = document.getElementById('donut-project-gallery');
            var preview = document.getElementById('donut-project-gallery-preview');
            var count = document.getElementById('donut-project-gallery-count');
            if (!input || !preview || !count) return;

            var frame = wp.media({
                frame: 'select',
                title: 'انتخاب چند تصویر برای گالری پروژه',
                button: { text: 'افزودن تصاویر انتخاب‌شده' },
                library: { type: 'image' },
                multiple: true
            });

            var update = function () {
                var ids = [];
                preview.querySelectorAll('[data-id]').forEach(function (item, index) {
                    ids.push(item.getAttribute('data-id'));
                    var order = item.querySelector('.donut-gallery-order');
                    if (order) order.textContent = String(index + 1);
                });
                input.value = ids.join(',');
                count.textContent = ids.length + ' تصویر انتخاب شده';
            };

            frame.on('open', function () {
                var selection = frame.state().get('selection');
                selection.reset();
                preview.querySelectorAll('[data-id]').forEach(function (item) {
                    var attachment = wp.media.attachment(item.getAttribute('data-id'));
                    selection.add(attachment);
                    attachment.fetch();
                });
            });

            frame.on('select', function () {
                frame.state().get('selection').each(function (attachment) {
                    var image = attachment.toJSON();
                    var id = String(image.id);
                    if (!id || preview.querySelector('[data-id="' + id + '"]')) return;

                    var thumbnail = image.sizes && image.sizes.thumbnail ? image.sizes.thumbnail.url : image.url;
                    var item = document.createElement('div');
                    item.setAttribute('data-id', id);
                    item.style.cssText = 'position:relative;width:116px;cursor:move;';

                    var order = document.createElement('span');
                    order.className = 'donut-gallery-order';
                    order.textContent = String(preview.querySelectorAll('[data-id]').length + 1);
                    order.style.cssText = 'display:grid;place-items:center;position:absolute;z-index:1;top:5px;left:5px;width:24px;height:24px;border-radius:50%;background:#1d2327;color:#fff;font-size:12px;font-weight:700;';

                    var remove = document.createElement('button');
                    remove.type = 'button';
                    remove.className = 'donut-gallery-remove';
                    remove.setAttribute('aria-label', 'حذف این تصویر');
                    remove.textContent = '×';
                    remove.style.cssText = 'position:absolute;z-index:2;top:4px;right:4px;width:24px;height:24px;padding:0;border:0;border-radius:50%;background:#fff;color:#b32d2e;font-size:18px;line-height:1;cursor:pointer;';

                    var img = document.createElement('img');
                    img.alt = '';
                    img.src = thumbnail;
                    img.style.cssText = 'display:block;width:116px;height:116px;object-fit:cover;border:1px solid #dcdcde;border-radius:10px;';

                    item.appendChild(order);
                    item.appendChild(remove);
                    item.appendChild(img);
                    preview.appendChild(item);
                });
                update();
            });

            frame.open();
        }, true);
    })();
    </script>
    <?php
}
add_action('admin_footer', 'donut_design_project_gallery_picker_fallback', 99);
