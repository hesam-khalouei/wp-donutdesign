<?php
/**
 * Admin columns for Projects and Services.
 */

/**
 * Project list columns.
 */
add_filter('manage_project_posts_columns', function ($columns) {
    $new_columns = [];

    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;

        if ($key === 'title') {
            $new_columns['project_category'] = 'دسته‌بندی';
            $new_columns['related_service'] = 'خدمت مرتبط';
        }
    }

    return $new_columns;
});

add_action('manage_project_posts_custom_column', function ($column, $post_id) {

    if ($column === 'project_category') {
        $terms = get_the_terms($post_id, 'project_category');

        if (is_wp_error($terms) || empty($terms)) {
            echo '—';
            return;
        }

        echo esc_html(implode('، ', wp_list_pluck($terms, 'name')));
    }

    if ($column === 'related_service') {
        $services = maybe_unserialize(
            get_post_meta($post_id, '_project_related_services', true)
        );

        if (!is_array($services)) {
            $services = $services ? explode(',', (string) $services) : [];
        }

        $names = [];

        foreach ($services as $service_id) {
            $service_id = absint($service_id);

            if ($service_id && get_post_type($service_id) === 'service') {
                $names[] = get_the_title($service_id);
            }
        }

        echo $names ? esc_html(implode('، ', $names)) : '—';
    }

}, 10, 2);


/**
 * Service list columns.
 */
add_filter('manage_service_posts_columns', function ($columns) {
    $new_columns = [];

    foreach ($columns as $key => $label) {
        $new_columns[$key] = $label;

        if ($key === 'title') {
            $new_columns['service_category'] = 'دسته‌بندی';
            $new_columns['related_projects'] = 'پروژه‌های مرتبط';
        }
    }

    return $new_columns;
});

add_action('manage_service_posts_custom_column', function ($column, $service_id) {

    if ($column === 'service_category') {
        $terms = get_the_terms($service_id, 'service_category');

        if (is_wp_error($terms) || empty($terms)) {
            echo '—';
            return;
        }

        echo esc_html(implode('، ', wp_list_pluck($terms, 'name')));
    }

    if ($column === 'related_projects') {
        $projects = get_posts([
            'post_type'      => 'project',
            'post_status'    => 'any',
            'posts_per_page' => -1,
            'fields'         => 'ids',
            'suppress_filters' => true,
        ]);

        $related_names = [];

        foreach ($projects as $project_id) {
            $services = maybe_unserialize(
                get_post_meta($project_id, '_project_related_services', true)
            );

            if (!is_array($services)) {
                $services = $services ? explode(',', (string) $services) : [];
            }

            $service_ids = array_map('absint', $services);

            if (in_array((int) $service_id, $service_ids, true)) {
                $related_names[] = get_the_title($project_id);
            }
        }

        echo $related_names
            ? esc_html(implode('، ', $related_names))
            : '—';
    }

}, 10, 2);