<?php
if (!defined('ABSPATH')) { exit; }

function donut_design_setup() {
    load_theme_textdomain('donut-design', get_theme_file_path('/languages'));
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('responsive-embeds');
    add_theme_support('automatic-feed-links');
    add_theme_support('html5', ['search-form','comment-form','comment-list','gallery','caption','style','script']);
    add_theme_support('custom-logo', ['height' => 80, 'width' => 220, 'flex-height' => true, 'flex-width' => true]);
    register_nav_menus(['primary' => __('Primary Menu', 'donut-design'), 'footer' => __('Footer Menu', 'donut-design')]);
}
add_action('after_setup_theme', 'donut_design_setup');
function donut_design_primary_nav_link_attributes($atts, $item, $args, $depth) {
    if (($args->theme_location ?? '') !== 'primary') {
        return $atts;
    }

    $classes = isset($atts['class'])
        ? preg_split('/\\s+/', trim($atts['class']))
        : [];

    if (!in_array('dd-nav-link', $classes, true)) {
        $classes[] = 'dd-nav-link';
    }

    $atts['class'] = implode(' ', array_filter($classes));
    return $atts;
}
add_filter('nav_menu_link_attributes', 'donut_design_primary_nav_link_attributes', 10, 4);

add_filter('wp_nav_menu_items', 'donut_design_add_contact_to_primary_menu', 999, 2);
function donut_design_add_contact_to_primary_menu($items, $args) {
    $location = is_object($args)
        ? ($args->theme_location ?? '')
        : (is_array($args) ? ($args['theme_location'] ?? '') : '');

    $menu_class = is_object($args)
        ? ($args->menu_class ?? '')
        : (is_array($args) ? ($args['menu_class'] ?? '') : '');

    if ($location !== 'primary' && strpos((string) $menu_class, 'nav-list') === false) {
        return $items;
    }

    $contact_url = donut_design_page_url('contact');

    // Avoid duplicates when Contact is already part of the assigned WP menu.
    if (strpos((string) $items, esc_url($contact_url)) !== false) {
        return $items;
    }

    $plain_items = html_entity_decode(wp_strip_all_tags((string) $items), ENT_QUOTES, get_bloginfo('charset'));
    $plain_items = preg_replace('/\\s+/u', ' ', trim($plain_items));
    if (preg_match('/(?:^|\\s)(Contact|تماس با ما|تماس)(?:\\s|$)/u', $plain_items)) {
        return $items;
    }

    $current_class = is_page('contact') ? ' class="dd-nav-link current-menu-item"' : ' class="dd-nav-link"';
    $contact_item = '<li class="menu-item menu-item-contact"><a' . $current_class . ' href="' . esc_url($contact_url) . '">' .
        esc_html(donut_design_text('تماس با ما', 'Contact')) . '</a></li>';

    // wp_nav_menu_items filters the UL contents: insert before its closing tag.
    if (preg_match('/<\\/ul>\\s*$/i', trim((string) $items))) {
        return preg_replace('/<\\/ul>\\s*$/i', $contact_item . '</ul>', (string) $items, 1);
    }

    return (string) $items . $contact_item;
}


function donut_design_text($fa, $en) {
    $lang = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    return $lang === 'en' ? $en : $fa;
}

function donut_design_is_rtl() {
    return function_exists('pll_current_language') ? pll_current_language('slug') !== 'en' : true;
}

function donut_design_assets() {
    $manifest_path = get_theme_file_path('/dist/.vite/manifest.json');
    if (!file_exists($manifest_path)) { return; }
    $manifest = json_decode(file_get_contents($manifest_path), true);
    if (!is_array($manifest) || empty($manifest['assets/src/js/main.js']['file'])) { return; }
    $entry = $manifest['assets/src/js/main.js'];
    $dist_path = get_theme_file_path('/dist/');
    $dist_uri = get_theme_file_uri('/dist/');
    foreach (($entry['css'] ?? []) as $index => $css_file) {
        $file_path = $dist_path . $css_file;
        wp_enqueue_style('donut-design-' . $index, $dist_uri . $css_file, [], file_exists($file_path) ? filemtime($file_path) : null);
    }
    $js_file = $entry['file'];
    $js_path = $dist_path . $js_file;
    wp_enqueue_script_module('donut-design-app', $dist_uri . $js_file, [], file_exists($js_path) ? filemtime($js_path) : null);
}
add_action('wp_enqueue_scripts', 'donut_design_assets');

require_once get_theme_file_path('/inc/post-types.php');
require_once get_theme_file_path('/inc/project-fields.php');
require_once get_theme_file_path('/inc/service-fields.php');
require_once get_theme_file_path('/inc/project-media.php');
require_once get_theme_file_path('/inc/translations.php');
require_once get_theme_file_path('/inc/contact-handler.php');

function donut_design_excerpt_length($length) { return 24; }
add_filter('excerpt_length', 'donut_design_excerpt_length');

function donut_design_home_url() {
    return function_exists('pll_home_url') ? pll_home_url() : home_url('/');
}

function donut_design_page_url($slug) {
    $slug = sanitize_key($slug);
    $language = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    $page = null;

    // Prefer the theme's stable page key so translated pages do not depend on
    // their visible title or on a language-specific URL slug.
    $matches = get_posts([
        'post_type' => 'page',
        'post_status' => ['publish', 'draft', 'private'],
        'numberposts' => 1,
        'lang' => $language,
        'meta_query' => [
            ['key' => '_donut_seed_page_key', 'value' => $slug],
            ['key' => '_donut_seed_language', 'value' => $language],
        ],
    ]);

    if (!empty($matches)) {
        $page = $matches[0];
    } else {
        $page = get_page_by_path($slug, OBJECT, 'page');
        if ($page && function_exists('pll_get_post')) {
            $translated_id = pll_get_post($page->ID, $language);
            if ($translated_id) {
                $page = get_post($translated_id);
            }
        }
    }

    if ($page instanceof WP_Post) {
        $url = get_permalink($page);
        if ($url) return $url;
    }

    return home_url('/' . trim($slug, '/') . '/');
}

function donut_design_document_description() {
    if (defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || function_exists('aioseo')) { return; }
    if (is_front_page()) {
        echo '<meta name="description" content="' . esc_attr(donut_design_text('دونات دیزاین؛ استودیوی طراحی و فناوری برای ساخت هویت برند، تجربه‌های دیجیتال و محصولات متمایز.','Donut Design is a design and technology studio creating brand identities, digital experiences and distinctive products.')) . '">' . "\n";
    } elseif (is_page()) {
        $page_key = get_post_meta(get_queried_object_id(), '_donut_seed_page_key', true);
        $descriptions = [
            'about' => donut_design_text('با دونات دیزاین آشنا شوید؛ استودیوی طراحی و فناوری در حوزه هویت برند، طراحی محصول و تجربه‌های دیجیتال.','Meet Donut Design, a studio working across brand identity, product design and digital experiences.'),
            'contact' => donut_design_text('برای همکاری، مشاوره یا مطرح‌کردن ایده‌تان با دونات دیزاین در تماس باشید.','Contact Donut Design about a collaboration, consultation or a new idea.'),
            'start-a-project' => donut_design_text('پروژه بعدی‌تان را با دونات دیزاین شروع کنید. چند سؤال کوتاه برای شناخت بهتر نیازتان.','Start your next project with Donut Design. Share a few details to help us understand your needs.'),
            'insights' => donut_design_text('یادداشت‌ها و دیدگاه‌های دونات درباره طراحی، برند، محصول و فناوری.','Notes and perspectives from Donut on design, brands, products and technology.'),
        ];
        if (isset($descriptions[$page_key])) {
            echo '<meta name="description" content="' . esc_attr($descriptions[$page_key]) . '">' . "\n";
        }
    } elseif (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            $description = has_excerpt($post) ? get_the_excerpt($post) : wp_trim_words(wp_strip_all_tags($post->post_content), 28);
            if ($description) { echo '<meta name="description" content="' . esc_attr($description) . '">' . "\n"; }
        }
    } elseif (is_post_type_archive('project')) {
        echo '<meta name="description" content="' . esc_attr(donut_design_text('نمونه‌کارهای طراحی برند، وب‌سایت، محصول دیجیتال و تجربه کاربری دونات دیزاین.', 'Selected brand, website, digital product and user experience projects by Donut Design.')) . '">' . "\n";
    } elseif (is_post_type_archive('service')) {
        echo '<meta name="description" content="' . esc_attr(donut_design_text('خدمات استراتژی، هویت بصری، طراحی محصول دیجیتال، وب‌سایت و توسعه نرم‌افزار.', 'Explore Donut Design services: strategy, brand identity, digital product design, websites and software development.')) . '">' . "\n";
    }
}
add_action('wp_head', 'donut_design_document_description', 2);

function donut_design_body_data() {
    $theme = isset($_COOKIE['donut_theme']) && in_array($_COOKIE['donut_theme'], ['light','dark'], true) ? sanitize_key($_COOKIE['donut_theme']) : 'system';
    echo '<script>document.documentElement.dataset.theme = ' . wp_json_encode($theme) . ';</script>' . "\n";
}
add_action('wp_head', 'donut_design_body_data', 1);

function donut_design_browser_language_redirect() {
    if (!function_exists('pll_languages_list') || is_admin() || is_feed() || is_preview() || wp_doing_ajax() || (defined('REST_REQUEST') && REST_REQUEST)) { return; }
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'GET' || isset($_COOKIE['donut_lang_choice'])) { return; }
    $path = wp_parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
    if (!in_array($path, ['/', '/index.php'], true)) { return; }
    $agent = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (preg_match('/bot|crawl|spider|slurp|facebookexternalhit|whatsapp|telegram|preview/i', $agent)) { return; }
    $languages = pll_languages_list(['fields' => 'slug']);
    if (!$languages || count($languages) < 2) { return; }
    $accepted = strtolower($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? '');
    $preferred = (strpos($accepted, 'en') === 0 || strpos($accepted, ',en') !== false) ? 'en' : ((strpos($accepted, 'fa') === 0 || strpos($accepted, ',fa') !== false) ? 'fa' : pll_default_language('slug'));
    if (!in_array($preferred, $languages, true)) { $preferred = pll_default_language('slug'); }
    $target = function_exists('pll_home_url') ? pll_home_url($preferred) : home_url('/');
    if ($target && untrailingslashit($target) !== untrailingslashit(home_url('/'))) {
        wp_safe_redirect($target, 302, 'Donut Design language preference');
        exit;
    }
}
add_action('template_redirect', 'donut_design_browser_language_redirect', 1);

function donut_design_create_starter_pages() {
    if (get_option('donut_design_starter_pages_created')) { return; }
    $pages = [
        'home' => ['fa' => 'خانه', 'en' => 'Home'],
        'about' => ['fa' => 'درباره ما', 'en' => 'About'],
        'contact' => ['fa' => 'تماس با ما', 'en' => 'Contact'],
        'start-a-project' => ['fa' => 'شروع یک پروژه', 'en' => 'Start a Project'],
        'insights' => ['fa' => 'مجله', 'en' => 'Insights'],
    ];
    $languages = function_exists('pll_languages_list') ? pll_languages_list(['fields' => 'slug']) : ['fa'];
    if (empty($languages)) { $languages = ['fa']; }
    $default_language = function_exists('pll_default_language') ? pll_default_language('slug') : 'fa';
    if (!$default_language || !in_array($default_language, $languages, true)) { $default_language = $languages[0]; }
    $home_default_id = 0;

    foreach ($pages as $slug => $names) {
        $translations = [];
        foreach ($languages as $language) {
            $existing = get_posts([
                'post_type' => 'page', 'post_status' => ['publish','draft','private'],
                'numberposts' => 1, 'lang' => $language, 'meta_query' => [
                    ['key' => '_donut_seed_page_key', 'value' => $slug],
                    ['key' => '_donut_seed_language', 'value' => $language],
                ],
            ]);
            if (!$existing) {
                $existing = get_posts(['post_type' => 'page', 'post_status' => ['publish','draft','private'], 'numberposts' => 1, 'name' => $slug, 'lang' => $language]);
            }
            $page_id = $existing ? $existing[0]->ID : 0;
            if ($page_id) {
                update_post_meta($page_id, '_donut_seed_page_key', $slug);
                update_post_meta($page_id, '_donut_seed_language', $language);
                if (function_exists('pll_set_post_language')) { pll_set_post_language($page_id, $language); }
            }
            if (!$page_id) {
                $title = $language === 'en' ? $names['en'] : $names['fa'];
                $page_id = wp_insert_post([
                    'post_type' => 'page', 'post_status' => 'publish',
                    'post_title' => $title, 'post_name' => $slug,
                    'post_content' => '',
                ]);
                if (is_wp_error($page_id) || !$page_id) { continue; }
                update_post_meta($page_id, '_donut_seed_page_key', $slug);
                update_post_meta($page_id, '_donut_seed_language', $language);
                if (function_exists('pll_set_post_language')) { pll_set_post_language($page_id, $language); }
            }
            $translations[$language] = (int) $page_id;
            if ($slug === 'home' && $language === $default_language) { $home_default_id = (int) $page_id; }
        }
        if (count($translations) > 1 && function_exists('pll_save_post_translations')) {
            pll_save_post_translations($translations);
        }
    }

    if ($home_default_id) {
        update_option('show_on_front', 'page');
        update_option('page_on_front', $home_default_id);
    }
    if (!function_exists('pll_languages_list') || count($languages) > 1) {
        update_option('donut_design_starter_pages_created', 1);
    }
}
add_action('admin_init', 'donut_design_create_starter_pages');
 
/**
 * Repair only empty slugs on pages created/managed by the theme.
 * Existing editorial slugs are intentionally left untouched.
 */
function donut_design_repair_seed_page_slugs() {
    if (!current_user_can('manage_options') || get_option('donut_design_seed_page_slug_migration') === '1.0.0') {
        return;
    }

    $localized_slugs = [
        'en' => [
            'home' => 'home',
            'about' => 'about',
            'contact' => 'contact',
            'start-a-project' => 'start-a-project',
            'insights' => 'insights',
        ],
        'fa' => [
            'home' => 'خانه',
            'about' => 'درباره-ما',
            'contact' => 'تماس-با-ما',
            'start-a-project' => 'شروع-پروژه',
            'insights' => 'مجله',
        ],
    ];

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => ['publish', 'draft', 'private'],
        'numberposts' => -1,
        'meta_key' => '_donut_seed_page_key',
        'orderby' => 'ID',
        'order' => 'ASC',
    ]);

    foreach ($pages as $page) {
        if (!($page instanceof WP_Post) || trim((string) $page->post_name) !== '') {
            continue;
        }

        $page_key = get_post_meta($page->ID, '_donut_seed_page_key', true);
        $language = get_post_meta($page->ID, '_donut_seed_language', true);
        $slug = $localized_slugs[$language][$page_key] ?? $page_key;

        if ($slug !== '') {
            wp_update_post([
                'ID' => $page->ID,
                'post_name' => sanitize_title($slug),
            ]);
        }
    }

    update_option('donut_design_seed_page_slug_migration', '1.0.0');
}
add_action('admin_init', 'donut_design_repair_seed_page_slugs', 20);





/**
 * Normalize legacy theme page URLs and menu entries.
 * This migration is deliberately limited to the four theme-managed pages.
 */
function donut_design_legacy_page_identity($page) {
    if (!($page instanceof WP_Post) || $page->post_type !== 'page') {
        return null;
    }

    $key = get_post_meta($page->ID, '_donut_seed_page_key', true);
    $language = get_post_meta($page->ID, '_donut_seed_language', true);

    if (!$language && function_exists('pll_get_post_language')) {
        $language = pll_get_post_language($page->ID, 'slug');
    }

    if (!$key) {
        $title = strtolower(trim(wp_strip_all_tags(get_the_title($page))));
        $title = preg_replace('/\s+/u', ' ', $title);
        $known = [
            'about' => ['key' => 'about', 'language' => 'en'],
            'about us' => ['key' => 'about', 'language' => 'en'],
            'درباره ما' => ['key' => 'about', 'language' => 'fa'],
            'contact' => ['key' => 'contact', 'language' => 'en'],
            'تماس با ما' => ['key' => 'contact', 'language' => 'fa'],
            'تماس' => ['key' => 'contact', 'language' => 'fa'],
            'insights' => ['key' => 'insights', 'language' => 'en'],
            'مجله' => ['key' => 'insights', 'language' => 'fa'],
            'مطالب' => ['key' => 'insights', 'language' => 'fa'],
            'start a project' => ['key' => 'start-a-project', 'language' => 'en'],
            'شروع پروژه' => ['key' => 'start-a-project', 'language' => 'fa'],
            'شروع یک پروژه' => ['key' => 'start-a-project', 'language' => 'fa'],
        ];

        if (!isset($known[$title])) {
            return null;
        }

        $key = $known[$title]['key'];
        $language = $known[$title]['language'];
    }

    if (!in_array($key, ['about', 'contact', 'insights', 'start-a-project'], true)) {
        return null;
    }

    if (!in_array($language, ['fa', 'en'], true)) {
        $language = function_exists('pll_get_post_language')
            ? pll_get_post_language($page->ID, 'slug')
            : 'en';
    }

    if (!in_array($language, ['fa', 'en'], true)) {
        return null;
    }

    return ['key' => $key, 'language' => $language];
}

function donut_design_repair_legacy_page_urls() {
    $migration_version = '1.2.0';

    if (!current_user_can('manage_options') || get_option('donut_design_legacy_page_url_migration') === $migration_version) {
        return;
    }

    $slugs = [
        'en' => [
            'about' => 'about',
            'contact' => 'contact',
            'insights' => 'insights',
            'start-a-project' => 'start-a-project',
        ],
        'fa' => [
            'about' => 'درباره-ما',
            'contact' => 'تماس-با-ما',
            'insights' => 'مجله',
            'start-a-project' => 'شروع-پروژه',
        ],
    ];

    $pages = get_posts([
        'post_type' => 'page',
        'post_status' => ['publish', 'draft', 'private'],
        'numberposts' => -1,
        'orderby' => 'ID',
        'order' => 'ASC',
        'suppress_filters' => false,
    ]);

    $all_repaired = true;

    foreach ($pages as $page) {
        $identity = donut_design_legacy_page_identity($page);
        if (!$identity) {
            continue;
        }

        $key = $identity['key'];
        $language = $identity['language'];
        $target_slug = sanitize_title($slugs[$language][$key] ?? '');

        if ($target_slug === '') {
            $all_repaired = false;
            continue;
        }

        update_post_meta($page->ID, '_donut_seed_page_key', $key);
        update_post_meta($page->ID, '_donut_seed_language', $language);

        if (function_exists('pll_get_post_language') && function_exists('pll_set_post_language')) {
            $current_language = pll_get_post_language($page->ID, 'slug');
            if ($current_language !== $language) {
                pll_set_post_language($page->ID, $language);
            }
        }

        // Do not mark the migration complete until WordPress has persisted
        // a real page slug. The previous migration marked itself complete
        // even when an update failed, preventing subsequent repair attempts.
        if ($page->post_name !== $target_slug) {
            $updated = wp_update_post([
                'ID' => $page->ID,
                'post_name' => $target_slug,
            ], true);

            if (is_wp_error($updated) || !$updated) {
                $all_repaired = false;
                continue;
            }
        }

        clean_post_cache($page->ID);
        $saved_page = get_post($page->ID);

        if (!$saved_page || $saved_page->post_name === '') {
            $all_repaired = false;
        }
    }

    if ($all_repaired) {
        flush_rewrite_rules(false);
        update_option('donut_design_legacy_page_url_migration', $migration_version);
    }
}
add_action('admin_init', 'donut_design_repair_legacy_page_urls', 30);

/**
 * Rewrite legacy custom-menu URLs containing ?page_id=... to the page permalink.
 */
function donut_design_normalize_legacy_menu_page_urls($items, $args) {
    foreach ($items as $item) {
        $page_id = 0;

        if (($item->object ?? '') === 'page' && !empty($item->object_id)) {
            $page_id = absint($item->object_id);
        } elseif (!empty($item->url)) {
            $query = [];
            $url_parts = wp_parse_url(html_entity_decode($item->url));
            if (!empty($url_parts['query'])) {
                parse_str($url_parts['query'], $query);
                $page_id = isset($query['page_id']) ? absint($query['page_id']) : 0;
            }
        }

        if (!$page_id) {
            continue;
        }

        $page = get_post($page_id);
        if (!$page || $page->post_type !== 'page' || !donut_design_legacy_page_identity($page)) {
            continue;
        }

        $permalink = get_permalink($page);
        if ($permalink) {
            $item->url = $permalink;
        }
    }

    return $items;
}
add_filter('wp_nav_menu_objects', 'donut_design_normalize_legacy_menu_page_urls', 20, 2);


require_once get_template_directory() . '/inc/seo.php';
require_once get_template_directory() . '/inc/project-admin-columns.php';
require_once get_template_directory() . '/inc/page-bulk-actions.php';
