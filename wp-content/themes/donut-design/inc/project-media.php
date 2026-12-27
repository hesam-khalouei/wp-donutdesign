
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
