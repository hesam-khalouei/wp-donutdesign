<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Service content fields. Keep existing meta keys for backward compatibility.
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

function donut_design_render_service_fields($post) {
    wp_nonce_field('donut_design_save_service', 'donut_design_service_nonce');

    $fields = [
        'service_subtitle' => [
            'label' => 'عنوان یا پیام تکمیلی (اختیاری)',
            'type' => 'text',
            'help' => 'در Hero فقط یکی از توضیح کوتاه، عنوان تکمیلی یا خلاصه وردپرس نمایش داده می‌شود؛ متن تکراری وارد نکنید.',
        ],
        'service_short_description' => [
            'label' => 'معرفی کوتاه و نتیجه‌محور خدمت',
            'type' => 'textarea',
            'help' => 'یک یا دو جمله درباره مسئله و نتیجه. این متن در Hero و کارت خدمت استفاده می‌شود.',
        ],
        'service_benefits' => [
            'label' => 'ارزش و مزایای واقعی برای مشتری',
            'type' => 'textarea',
            'help' => 'هر مورد را در یک خط بنویسید. روی نتیجه و ارزش تمرکز کنید، نه تکرار فهرست خدمات.',
        ],
        'service_scope' => [
            'label' => 'محدوده و حوزه‌های قابل پوشش',
            'type' => 'textarea',
            'help' => 'هر مورد در یک خط؛ مشخص کنید این خدمت چه بخش‌هایی از مسئله را پوشش می‌دهد.',
        ],
        'service_deliverables' => [
            'label' => 'خروجی‌های قابل تحویل',
            'type' => 'textarea',
            'help' => 'هر خروجی را در یک خط وارد کنید؛ موارد قابل ارائه و ملموس، نه مزایای کلی.',
        ],
        'service_audience' => [
            'label' => 'مخاطب مناسب / چه زمانی این خدمت را انتخاب کنیم؟',
            'type' => 'textarea',
            'help' => 'برای چه کسب‌وکارها، تیم‌ها یا موقعیت‌هایی مناسب است؟ از ادعاهای کلی مثل «مناسب همه» پرهیز کنید.',
        ],
        'service_process' => [
            'label' => 'مراحل همکاری',
            'type' => 'textarea',
            'help' => 'هر مرحله را در یک خط، به ترتیب انجام بنویسید. قالب فعلی هر خط را به‌عنوان یک مرحله نمایش می‌دهد.',
        ],
        'service_faq' => [
            'label' => 'سؤالات متداول (هر خط: سؤال | پاسخ)',
            'type' => 'textarea',
            'help' => 'هر خط یک سؤال و پاسخ؛ بین سؤال و پاسخ از | استفاده کنید. فقط سؤال‌های واقعی و تصمیم‌ساز مشتری را اضافه کنید.',
        ],
    ];

    echo '<div style="display:grid;gap:22px;padding:12px 0;">';
    foreach ($fields as $key => $field) {
        $value = get_post_meta($post->ID, '_' . $key, true);
        echo '<div>';
        echo '<label for="' . esc_attr($key) . '" style="display:block;font-weight:600;margin-bottom:8px;">' . esc_html($field['label']) . '</label>';
        if ($field['type'] === 'textarea') {
            echo '<textarea id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" rows="5" style="width:100%;max-width:900px;">' . esc_textarea($value) . '</textarea>';
        } else {
            echo '<input type="text" id="' . esc_attr($key) . '" name="' . esc_attr($key) . '" value="' . esc_attr($value) . '" style="width:100%;max-width:900px;">';
        }
        if (!empty($field['help'])) {
            echo '<p class="description" style="max-width:900px;margin-top:6px;">' . esc_html($field['help']) . '</p>';
        }
        echo '</div>';
    }
    echo '</div>';
}

/**
 * Related project selection.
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
    wp_nonce_field('donut_design_save_related_projects', 'donut_design_related_projects_nonce');
    $selected_projects = get_post_meta($post->ID, '_service_related_projects', true);
    if (!is_array($selected_projects)) {
        $selected_projects = [];
    }

    $projects = get_posts([
        'post_type' => 'project',
        'post_status' => ['publish', 'draft'],
        'numberposts' => -1,
        'orderby' => 'title',
        'order' => 'ASC',
    ]);

    if (empty($projects)) {
        echo '<p>هنوز پروژه‌ای ثبت نشده است.</p>';
        return;
    }

    echo '<p class="description">نمونه‌کارهایی را انتخاب کنید که واقعاً با این خدمت ارتباط دارند. این بخش برای اثبات تجربه نمایش داده می‌شود.</p>';
    echo '<div style="display:grid;gap:10px;">';
    foreach ($projects as $project) {
        $checked = in_array((int) $project->ID, array_map('intval', $selected_projects), true);
        echo '<label style="display:flex;gap:8px;align-items:center;">';
        echo '<input type="checkbox" name="service_related_projects[]" value="' . esc_attr($project->ID) . '" ' . checked($checked, true, false) . '>';
        echo esc_html($project->post_title);
        echo '</label>';
    }
    echo '</div>';
}

function donut_design_save_related_projects($post_id) {
    if (
        !isset($_POST['donut_design_related_projects_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['donut_design_related_projects_nonce'])), 'donut_design_save_related_projects')
    ) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $project_ids = isset($_POST['service_related_projects'])
        ? array_map('absint', wp_unslash($_POST['service_related_projects']))
        : [];
    $project_ids = array_values(array_unique(array_filter($project_ids, function ($id) {
        return get_post_type($id) === 'project';
    })));

    update_post_meta($post_id, '_service_related_projects', $project_ids);
}
add_action('save_post_service', 'donut_design_save_related_projects');

function donut_design_save_service_fields($post_id) {
    if (
        !isset($_POST['donut_design_service_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['donut_design_service_nonce'])), 'donut_design_save_service')
    ) {
        return;
    }
    if ((defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) || !current_user_can('edit_post', $post_id)) {
        return;
    }

    $fields = [
        'service_subtitle' => 'sanitize_text_field',
        'service_short_description' => 'sanitize_textarea_field',
        'service_benefits' => 'sanitize_textarea_field',
        'service_scope' => 'sanitize_textarea_field',
        'service_deliverables' => 'sanitize_textarea_field',
        'service_audience' => 'sanitize_textarea_field',
        'service_process' => 'sanitize_textarea_field',
        'service_faq' => 'sanitize_textarea_field',
    ];

    foreach ($fields as $key => $sanitize_callback) {
        if (!isset($_POST[$key])) {
            // Clear a removed/blank field when the editor submits the meta box.
            update_post_meta($post_id, '_' . $key, '');
            continue;
        }
        $value = call_user_func($sanitize_callback, wp_unslash($_POST[$key]));
        update_post_meta($post_id, '_' . $key, $value);
    }
}
add_action('save_post_service', 'donut_design_save_service_fields');
