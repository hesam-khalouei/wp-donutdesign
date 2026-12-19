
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
