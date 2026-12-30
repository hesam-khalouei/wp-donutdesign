
<?php

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Register Projects and Services.
 */
function donut_design_register_post_types() {

    // Projects
    register_post_type('project', [
        'labels' => [
            'name'          => 'پروژه‌ها',
            'singular_name' => 'پروژه',
            'add_new'       => 'افزودن پروژه',
            'add_new_item'  => 'افزودن پروژه جدید',
            'edit_item'     => 'ویرایش پروژه',
            'all_items'     => 'همه پروژه‌ها',
        ],

        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => true,

        'rewrite' => [
            'slug' => 'projects',
        ],

        'menu_icon' => 'dashicons-portfolio',

        'supports' => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ],
    ]);

    // Services
    register_post_type('service', [
        'labels' => [
            'name'          => 'خدمات',
            'singular_name' => 'خدمت',
            'add_new'       => 'افزودن خدمت',
            'add_new_item'  => 'افزودن خدمت جدید',
            'edit_item'     => 'ویرایش خدمت',
            'all_items'     => 'همه خدمات',
        ],

        'public'       => true,
        'show_in_rest' => true,
        'has_archive'  => true,

        'rewrite' => [
            'slug' => 'services',
        ],

        'menu_icon' => 'dashicons-screenoptions',

        'supports' => [
            'title',
            'editor',
            'thumbnail',
            'excerpt',
            'revisions',
        ],
    ]);
}

add_action('init', 'donut_design_register_post_types');


/**
 * Register custom taxonomies.
 */
function donut_design_register_taxonomies() {

    // Project Categories
    register_taxonomy('project_category', ['project'], [
        'labels' => [
            'name'          => 'دسته‌بندی پروژه‌ها',
            'singular_name' => 'دسته پروژه',
        ],

        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => true,

        'rewrite' => [
            'slug' => 'project-category',
        ],
    ]);

    // Service Categories
    register_taxonomy('service_category', ['service'], [
        'labels' => [
            'name'          => 'دسته‌بندی خدمات',
            'singular_name' => 'دسته خدمت',
        ],

        'public'       => true,
        'show_in_rest' => true,
        'hierarchical' => true,

        'rewrite' => [
            'slug' => 'service-category',
        ],
    ]);
}

add_action('init', 'donut_design_register_taxonomies');

/** Flush rewrite rules once after the custom content types are registered. */
function donut_design_maybe_flush_rewrites() {
    if (get_option('donut_design_rewrite_version') !== '1.1.0') {
        flush_rewrite_rules(false);
        update_option('donut_design_rewrite_version', '1.1.0');
    }
}
add_action('init', 'donut_design_maybe_flush_rewrites', 99);
