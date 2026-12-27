
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Project information meta box.
 */
function donut_design_add_project_fields() {

    add_meta_box(
        'donut_project_information',
        'اطلاعات اختصاصی پروژه',
        'donut_design_render_project_fields',
        'project',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'donut_design_add_project_fields');


/**
 * Render project fields.
 */
function donut_design_render_project_fields($post) {

    wp_nonce_field(
        'donut_design_save_project',
        'donut_design_project_nonce'
    );

    $fields = [
        'project_client' => [
            'label' => 'نام مشتری',
            'type'  => 'text',
        ],
        'project_year' => [
            'label' => 'سال انجام پروژه',
            'type'  => 'text',
        ],
        'project_role' => [
            'label' => 'نقش و خدمات ارائه‌شده',
            'type'  => 'textarea',
        ],
        'project_live_url' => [
            'label' => 'لینک پروژه',
            'type'  => 'url',
        ],
        'project_challenge' => [
            'label' => 'چالش پروژه',
            'type'  => 'textarea',
        ],
        'project_solution' => [
            'label' => 'راهکار ما',
            'type'  => 'textarea',
        ],
        'project_result' => [
            'label' => 'نتایج پروژه',
            'type'  => 'textarea',
        ],
    ];

    echo '<div style="display:grid;gap:20px;padding:12px 0;">';

    foreach ($fields as $key => $field) {

        $value = get_post_meta(
            $post->ID,
            '_' . $key,
            true
        );

        echo '<div>';
        echo '<label for="' . esc_attr($key) . '" style="display:block;font-weight:600;margin-bottom:8px;">';
        echo esc_html($field['label']);
        echo '</label>';

        if ($field['type'] === 'textarea') {

            echo '<textarea
                id="' . esc_attr($key) . '"
                name="' . esc_attr($key) . '"
                rows="4"
                style="width:100%;max-width:800px;"
            >' . esc_textarea($value) . '</textarea>';

        } else {

            echo '<input
                type="' . esc_attr($field['type']) . '"
                id="' . esc_attr($key) . '"
                name="' . esc_attr($key) . '"
                value="' . esc_attr($value) . '"
                style="width:100%;max-width:800px;"
            >';
        }

        echo '</div>';
    }

    echo '</div>';
}

/**
 * Related services field.
 */
function donut_design_add_related_services_field() {

    add_meta_box(
        'donut_project_related_services',
        'خدمات مرتبط با این پروژه',
        'donut_design_render_related_services',
        'project',
        'side',
        'default'
    );
}

add_action('add_meta_boxes', 'donut_design_add_related_services_field');


function donut_design_render_related_services($post) {

    wp_nonce_field(
        'donut_design_save_related_services',
        'donut_design_related_services_nonce'
    );

    $selected_services = get_post_meta(
        $post->ID,
        '_project_related_services',
        true
    );

    if (!is_array($selected_services)) {
        $selected_services = [];
    }

    $services = get_posts([
        'post_type'      => 'service',
        'post_status'    => ['publish', 'draft'],
        'numberposts'    => -1,
        'orderby'        => 'title',
        'order'          => 'ASC',
    ]);

    if (empty($services)) {
        echo '<p>هنوز خدمتی ثبت نشده است.</p>';
        return;
    }

    echo '<div style="display:grid;gap:10px;">';

    foreach ($services as $service) {

        $checked = in_array(
            $service->ID,
            $selected_services
        );

        echo '<label style="display:flex;gap:8px;align-items:center;">';

        echo '<input
            type="checkbox"
            name="project_related_services[]"
            value="' . esc_attr($service->ID) . '"
            ' . checked($checked, true, false) . '
        >';

        echo esc_html($service->post_title);

        echo '</label>';
    }

    echo '</div>';
}


/**
 * Save related services.
 */
function donut_design_save_related_services($post_id) {

    if (
        !isset($_POST['donut_design_related_services_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['donut_design_related_services_nonce'])
            ),
            'donut_design_save_related_services'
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

    $service_ids = isset($_POST['project_related_services'])
        ? array_map('absint', wp_unslash($_POST['project_related_services']))
        : [];

    $service_ids = array_values(array_filter(
        $service_ids,
        function ($id) {
            return get_post_type($id) === 'service';
        }
    ));

    update_post_meta(
        $post_id,
        '_project_related_services',
        $service_ids
    );
}

add_action(
    'save_post_project',
    'donut_design_save_related_services'
);


/**
 * Save project information.
 */
function donut_design_save_project_fields($post_id) {

    if (
        !isset($_POST['donut_design_project_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['donut_design_project_nonce'])),
            'donut_design_save_project'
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

    $fields = [
        'project_client'    => 'sanitize_text_field',
        'project_year'      => 'sanitize_text_field',
        'project_role'      => 'sanitize_textarea_field',
        'project_live_url'  => 'esc_url_raw',
        'project_challenge' => 'sanitize_textarea_field',
        'project_solution'  => 'sanitize_textarea_field',
        'project_result'    => 'sanitize_textarea_field',
    ];

    foreach ($fields as $key => $sanitize_callback) {

        if (!isset($_POST[$key])) {
            continue;
        }

        $value = call_user_func(
            $sanitize_callback,
            wp_unslash($_POST[$key])
        );

        update_post_meta(
            $post_id,
            '_' . $key,
            $value
        );
    }
}

add_action(
    'save_post_project',
    'donut_design_save_project_fields'
);


/**
 * Flexible, ordered case-study sections.
 * Each section has a title, description and an optional image.
 */
function donut_design_add_case_study_sections_box() {
    add_meta_box(
        'donut_project_case_study_sections',
        'بخش‌های مطالعه موردی (Case Study)',
        'donut_design_render_case_study_sections',
        'project',
        'normal',
        'high'
    );
}
add_action('add_meta_boxes', 'donut_design_add_case_study_sections_box');

function donut_design_render_case_study_sections($post) {
    wp_nonce_field('donut_design_save_case_study_sections', 'donut_design_case_study_sections_nonce');
    $sections = get_post_meta($post->ID, '_project_case_sections', true);
    if (!is_array($sections)) $sections = [];

    echo '<p class="description" style="margin:0 0 16px;">برای هر پروژه هر تعداد بخش لازم است اضافه کن. عنوان و توضیحات هر بخش ضروری‌اند؛ تصویر اختیاری است. ترتیب کارت‌ها را با کشیدن آن‌ها تغییر بده.</p>';
    echo '<div id="donut-case-sections" class="donut-case-sections">';

    foreach ($sections as $index => $section) {
        $title = isset($section['title']) ? $section['title'] : '';
        $body = isset($section['body']) ? $section['body'] : '';
        $image_id = isset($section['image']) ? absint($section['image']) : 0;
        $thumb = $image_id ? wp_get_attachment_image_url($image_id, 'medium') : '';
        ?>
        <div class="donut-case-section-row" style="display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;padding:18px;margin:0 0 14px;border:1px solid #dcdcde;border-radius:10px;background:#fff;">
            <div class="donut-case-section-handle" title="برای تغییر ترتیب بکش" style="cursor:move;font-size:20px;color:#777;padding-top:5px;">↕</div>
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
                    <strong class="donut-case-section-number">بخش <?php echo esc_html($index + 1); ?></strong>
                    <button type="button" class="button-link-delete donut-remove-case-section">حذف این بخش</button>
                </div>
                <p style="margin:0 0 12px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;">عنوان بخش</label>
                    <input type="text" class="widefat" name="project_case_sections[<?php echo esc_attr($index); ?>][title]" value="<?php echo esc_attr($title); ?>" placeholder="مثلاً: استراتژی و رویکرد">
                </p>
                <p style="margin:0 0 12px;">
                    <label style="display:block;font-weight:600;margin-bottom:6px;">توضیحات</label>
                    <textarea class="widefat" rows="5" name="project_case_sections[<?php echo esc_attr($index); ?>][body]" placeholder="شرح این مرحله از پروژه..."><?php echo esc_textarea($body); ?></textarea>
                </p>
                <input type="hidden" class="donut-case-section-image-id" name="project_case_sections[<?php echo esc_attr($index); ?>][image]" value="<?php echo esc_attr($image_id); ?>">
                <div class="donut-case-section-image-preview" style="margin:0 0 10px;">
                    <?php if ($thumb) : ?>
                        <img src="<?php echo esc_url($thumb); ?>" alt="" style="display:block;max-width:220px;max-height:140px;border-radius:8px;object-fit:cover;">
                    <?php endif; ?>
                </div>
                <button type="button" class="button donut-choose-case-section-image">انتخاب تصویر برای این بخش</button>
                <button type="button" class="button donut-remove-case-section-image" <?php disabled(!$image_id); ?>>حذف تصویر</button>
                <p class="description" style="margin-top:7px;">تصویر اختیاری است و در صفحه‌ی پروژه همراه همین بخش نمایش داده می‌شود.</p>
            </div>
        </div>
        <?php
    }

    echo '</div>';
    echo '<button type="button" class="button button-secondary" id="donut-add-case-section">+ افزودن بخش جدید</button>';
    ?>
    <script type="text/html" id="tmpl-donut-case-section">
        <div class="donut-case-section-row" style="display:grid;grid-template-columns:28px minmax(0,1fr);gap:12px;padding:18px;margin:0 0 14px;border:1px solid #dcdcde;border-radius:10px;background:#fff;">
            <div class="donut-case-section-handle" title="برای تغییر ترتیب بکش" style="cursor:move;font-size:20px;color:#777;padding-top:5px;">↕</div>
            <div>
                <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;margin-bottom:12px;">
                    <strong class="donut-case-section-number">بخش</strong>
                    <button type="button" class="button-link-delete donut-remove-case-section">حذف این بخش</button>
                </div>
                <p style="margin:0 0 12px;"><label style="display:block;font-weight:600;margin-bottom:6px;">عنوان بخش</label><input type="text" class="widefat" data-field="title" placeholder="مثلاً: استراتژی و رویکرد"></p>
                <p style="margin:0 0 12px;"><label style="display:block;font-weight:600;margin-bottom:6px;">توضیحات</label><textarea class="widefat" rows="5" data-field="body" placeholder="شرح این مرحله از پروژه..."></textarea></p>
                <input type="hidden" class="donut-case-section-image-id" data-field="image" value="">
                <div class="donut-case-section-image-preview" style="margin:0 0 10px;"></div>
                <button type="button" class="button donut-choose-case-section-image">انتخاب تصویر برای این بخش</button>
                <button type="button" class="button donut-remove-case-section-image" disabled>حذف تصویر</button>
                <p class="description" style="margin-top:7px;">تصویر اختیاری است و در صفحه‌ی پروژه همراه همین بخش نمایش داده می‌شود.</p>
            </div>
        </div>
    </script>
    <?php
}

function donut_design_save_case_study_sections($post_id) {
    if (
        !isset($_POST['donut_design_case_study_sections_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['donut_design_case_study_sections_nonce'])),
            'donut_design_save_case_study_sections'
        )
    ) return;

    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || wp_is_post_revision($post_id) || !current_user_can('edit_post', $post_id)) return;

    $raw_sections = isset($_POST['project_case_sections']) && is_array($_POST['project_case_sections'])
        ? wp_unslash($_POST['project_case_sections'])
        : [];

    $clean_sections = [];
    foreach ($raw_sections as $section) {
        if (!is_array($section)) continue;
        $title = isset($section['title']) ? sanitize_text_field($section['title']) : '';
        $body = isset($section['body']) ? sanitize_textarea_field($section['body']) : '';
        $image_id = isset($section['image']) ? absint($section['image']) : 0;
        if ($image_id && (get_post_type($image_id) !== 'attachment' || !wp_attachment_is_image($image_id))) $image_id = 0;
        if ($title === '' && $body === '' && !$image_id) continue;
        $clean_sections[] = ['title' => $title, 'body' => $body, 'image' => $image_id];
    }

    if ($clean_sections) {
        update_post_meta($post_id, '_project_case_sections', $clean_sections);
    } else {
        delete_post_meta($post_id, '_project_case_sections');
    }
}
add_action('save_post_project', 'donut_design_save_case_study_sections');
