<?php
if (!defined('ABSPATH')) {
    exit;
}

/**
 * Add a native Publish action to the Pages list bulk-actions menu.
 */
function donut_design_register_page_bulk_publish_action($actions) {
    $actions['donut_publish_pages'] = __('Publish', 'donut-design');
    return $actions;
}
add_filter('bulk_actions-edit-page', 'donut_design_register_page_bulk_publish_action');

/**
 * Publish selected draft/pending pages from the Pages list.
 * Private and scheduled pages are intentionally excluded.
 */
function donut_design_handle_page_bulk_publish_action($redirect_to, $action, $post_ids) {
    if ($action !== 'donut_publish_pages') {
        return $redirect_to;
    }

    $published = 0;
    $skipped = 0;

    foreach (array_unique(array_map('absint', (array) $post_ids)) as $post_id) {
        if (!$post_id || !current_user_can('edit_post', $post_id)) {
            $skipped++;
            continue;
        }

        $page = get_post($post_id);
        if (!$page || $page->post_type !== 'page' || !in_array($page->post_status, ['draft', 'pending'], true)) {
            $skipped++;
            continue;
        }

        $result = wp_update_post([
            'ID' => $post_id,
            'post_status' => 'publish',
        ], true);

        if (is_wp_error($result) || !$result) {
            $skipped++;
            continue;
        }

        $published++;
    }

    return add_query_arg([
        'donut_bulk_published' => $published,
        'donut_bulk_skipped' => $skipped,
    ], $redirect_to);
}
add_filter('handle_bulk_actions-edit-page', 'donut_design_handle_page_bulk_publish_action', 10, 3);

/**
 * Show a result notice after the bulk Publish action.
 */
function donut_design_page_bulk_publish_admin_notice() {
    if (!is_admin() || !current_user_can('edit_pages') || !isset($_GET['donut_bulk_published'])) {
        return;
    }

    $published = absint(wp_unslash($_GET['donut_bulk_published']));
    $skipped = isset($_GET['donut_bulk_skipped']) ? absint(wp_unslash($_GET['donut_bulk_skipped'])) : 0;

    if ($published > 0) {
        printf(
            '<div class="notice notice-success is-dismissible"><p>%s</p></div>',
            esc_html(sprintf(
                _n('%d page was published.', '%d pages were published.', $published, 'donut-design'),
                $published
            ))
        );
    }

    if ($skipped > 0) {
        printf(
            '<div class="notice notice-warning is-dismissible"><p>%s</p></div>',
            esc_html(sprintf(
                _n('%d page was skipped because it could not be published by this action.', '%d pages were skipped because they could not be published by this action.', $skipped, 'donut-design'),
                $skipped
            ))
        );
    }
}
add_action('admin_notices', 'donut_design_page_bulk_publish_admin_notice');
