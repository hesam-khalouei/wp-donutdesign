
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Service information meta box.
 */
function donut_design_add_service_fields() {

    add_meta_box(
        'donut_service_information',
        'اطلاعات اختصاصی خدمت',
        'donut_design_render_service_fields',
        'service',
        'normal',
        'high'
    );
}

add_action('add_meta_boxes', 'donut_design_add_service_fields');


/**
 * Render service fields.
 */
function donut_design_render_service_fields($post) {

    wp_nonce_field(
        'donut_design_save_service',
        'donut_design_service_nonce'
    );

    $fields = [
        'service_subtitle' => [
            'label' => 'عنوان تکمیلی',
            'type'  => 'text',
        ],
        'service_short_description' => [
            'label' => 'توضیح کوتاه خدمت',
            'type'  => 'textarea',
        ],
        'service_benefits' => [
            'label' => 'مزایای خدمت',
            'type'  => 'textarea',
        ],
        'service_process' => [
            'label' => 'مراحل انجام خدمت',
            'type'  => 'textarea',
        ],
        'service_deliverables' => [
            'label' => 'خروجی‌های قابل تحویل',
            'type'  => 'textarea',
        ],
        'service_faq' => [
            'label' => 'سؤالات متداول',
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
                type="text"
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
 * Related projects field.
 */
function donut_design_add_related_projects_field() {

    add_meta_box(
        'donut_service_related_projects',
        'پروژه‌های مرتبط با این خدمت',
        'donut_design_render_related_projects',
        'service',
        'side',
        'default'
    );
}

add_action('add_meta_boxes', 'donut_design_add_related_projects_field');


function donut_design_render_related_projects($post) {

    wp_nonce_field(
        'donut_design_save_related_projects',
        'donut_design_related_projects_nonce'
    );

    $selected_projects = get_post_meta(
        $post->ID,
        '_service_related_projects',
        true
    );

    if (!is_array($selected_projects)) {
        $selected_projects = [];
    }

    $projects = get_posts([
        'post_type'   => 'project',
        'post_status' => ['publish', 'draft'],
        'numberposts' => -1,
        'orderby'     => 'title',
        'order'       => 'ASC',
    ]);

    if (empty($projects)) {
        echo '<p>هنوز پروژه‌ای ثبت نشده است.</p>';
        return;
    }

    echo '<div style="display:grid;gap:10px;">';

    foreach ($projects as $project) {

        $checked = in_array(
            $project->ID,
            $selected_projects
        );

        echo '<label style="display:flex;gap:8px;align-items:center;">';

        echo '<input
            type="checkbox"
            name="service_related_projects[]"
            value="' . esc_attr($project->ID) . '"
            ' . checked($checked, true, false) . '
        >';

        echo esc_html($project->post_title);

        echo '</label>';
    }

    echo '</div>';
}


/**
 * Save related projects.
 */
function donut_design_save_related_projects($post_id) {

    if (
        !isset($_POST['donut_design_related_projects_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(
                wp_unslash($_POST['donut_design_related_projects_nonce'])
            ),
            'donut_design_save_related_projects'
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

    $project_ids = isset($_POST['service_related_projects'])
        ? array_map('absint', wp_unslash($_POST['service_related_projects']))
        : [];

    $project_ids = array_values(array_filter(
        $project_ids,
        function ($id) {
            return get_post_type($id) === 'project';
        }
    ));

    update_post_meta(
        $post_id,
        '_service_related_projects',
        $project_ids
    );
}

add_action(
    'save_post_service',
    'donut_design_save_related_projects'
);

/**
 * Save service information.
 */
function donut_design_save_service_fields($post_id) {

    if (
        !isset($_POST['donut_design_service_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field(wp_unslash($_POST['donut_design_service_nonce'])),
            'donut_design_save_service'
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
        'service_subtitle'           => 'sanitize_text_field',
        'service_short_description'  => 'sanitize_textarea_field',
        'service_benefits'           => 'sanitize_textarea_field',
        'service_process'            => 'sanitize_textarea_field',
        'service_deliverables'       => 'sanitize_textarea_field',
        'service_faq'                => 'sanitize_textarea_field',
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
    'save_post_service',
    'donut_design_save_service_fields'
);
