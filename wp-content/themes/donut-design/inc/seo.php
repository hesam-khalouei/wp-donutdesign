<?php
/**
 * Donut Design SEO layer: unique descriptions, social previews and truthful JSON-LD.
 * WordPress core handles title tags, canonical URLs and XML sitemaps.
 * Polylang handles language alternates. SEO plugins own output when installed.
 */
if (!defined('ABSPATH')) { exit; }

function donut_design_has_seo_plugin() {
    return defined('WPSEO_VERSION') || defined('RANK_MATH_VERSION') || defined('SEOPRESS_VERSION')
        || defined('AIOSEO_VERSION') || function_exists('aioseo') || function_exists('wpseo_init') || function_exists('rank_math');
}

/** Keep the theme's document title brand consistent with its public identity. */
function donut_design_seo_document_title_parts($parts) {
    if (donut_design_has_seo_plugin()) return $parts;

    $language = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    $is_english = $language === 'en';

    if (is_front_page()) {
        $parts['title'] = $is_english
            ? 'Design & Technology Studio'
            : 'استودیوی طراحی و فناوری';
    } elseif (is_singular('project') && !empty($parts['title'])) {
        $parts['title'] = $is_english
            ? $parts['title'] . ' — Project Case Study'
            : 'مطالعه موردی ' . $parts['title'];
    } elseif (is_tax('service_category')) {
        $term = get_queried_object();
        if ($term instanceof WP_Term) {
            $parts['title'] = $is_english
                ? $term->name . ' Services'
                : 'خدمات ' . $term->name;
        }
    } elseif (is_tax('project_category')) {
        $term = get_queried_object();
        if ($term instanceof WP_Term) {
            $parts['title'] = $is_english
                ? $term->name . ' Projects'
                : 'پروژه‌های ' . $term->name;
        }
    } elseif (is_author()) {
        $parts['title'] = $is_english ? 'Author archive' : 'بایگانی نویسنده';
    }

    $parts['site'] = 'Donut Design';
    return $parts;
}
add_filter('document_title_parts', 'donut_design_seo_document_title_parts', 20);

/** Apply the same language-aware, non-duplicated titles when an SEO plugin owns <title>. */
function donut_design_seo_plugin_title($title) {
    $language = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    $is_english = $language === 'en';

    if (is_front_page()) {
        return $is_english
            ? 'Design & Technology Studio | Donut Design'
            : 'استودیوی طراحی و فناوری | دونات دیزاین';
    }
    if (is_singular('project')) {
        return $is_english
            ? get_the_title(get_queried_object_id()) . ' — Project Case Study | Donut Design'
            : 'مطالعه موردی ' . get_the_title(get_queried_object_id()) . ' | دونات دیزاین';
    }
    if (is_tax('service_category') || is_tax('project_category')) {
        $term = get_queried_object();
        if ($term instanceof WP_Term) {
            if (is_tax('service_category')) {
                return $is_english
                    ? $term->name . ' Services | Donut Design'
                    : 'خدمات ' . $term->name . ' | دونات دیزاین';
            }
            return $is_english
                ? $term->name . ' Projects | Donut Design'
                : 'پروژه‌های ' . $term->name . ' | دونات دیزاین';
        }
    }
    if (is_author()) {
        return $is_english ? 'Author archive | Donut Design' : 'بایگانی نویسنده | دونات دیزاین';
    }
    return $title;
}
add_filter('wpseo_title', 'donut_design_seo_plugin_title', 20);
add_filter('rank_math/frontend/title', 'donut_design_seo_plugin_title', 20);
add_filter('seopress_titles_title', 'donut_design_seo_plugin_title', 20);
add_filter('aioseo_title', 'donut_design_seo_plugin_title', 20);

remove_action('wp_head', 'donut_design_document_description', 2);

function donut_design_seo_description_base() {
    if (is_front_page()) return donut_design_text(
        'دونات دیزاین؛ استودیوی طراحی و فناوری برای ساخت هویت برند، تجربه‌های دیجیتال و محصولات متمایز.',
        'Donut Design is a design and technology studio creating brand identities, digital products and distinctive digital experiences.'
    );
    if (is_page()) {
        $page_id = get_queried_object_id();
        $key = get_post_meta($page_id, '_donut_seed_page_key', true);
        if (!$key) $key = get_post_field('post_name', $page_id);
        $map = [
            'about' => donut_design_text('با دونات دیزاین آشنا شوید؛ استودیوی طراحی و فناوری در حوزه هویت برند، طراحی محصول و تجربه‌های دیجیتال.','Meet Donut Design, an independent studio working across brand identity, product design and digital experiences.'),
            'contact' => donut_design_text('برای همکاری، مشاوره یا مطرح‌کردن ایده‌تان با دونات دیزاین در تماس باشید.','Contact Donut Design to discuss a project, collaboration or consultation.'),
            'start-a-project' => donut_design_text('پروژه بعدی‌تان را با دونات دیزاین شروع کنید؛ نیاز و ایده‌تان را برای بررسی همکاری مطرح کنید.','Start your next project with Donut Design. Share your goals and project brief to explore working together.'),
            'insights' => donut_design_text('یادداشت‌ها و دیدگاه‌های دونات درباره طراحی، هویت برند، محصول دیجیتال و فناوری.','Read Donut Design insights on design, brand identity, digital products and technology.')
        ];
        if (isset($map[$key])) return $map[$key];
        $page = get_queried_object();
        if ($page instanceof WP_Post) {
            if (has_excerpt($page)) return trim(preg_replace('/\\s+/u', ' ', wp_strip_all_tags(get_the_excerpt($page))));
            $page_content = wp_strip_all_tags(strip_shortcodes($page->post_content));
            if (trim($page_content) !== '') return wp_trim_words(trim(preg_replace('/\\s+/u', ' ', $page_content)), 28, '…');
        }
        return donut_design_text('دونات دیزاین؛ استودیوی طراحی و فناوری برای هویت برند، تجربه‌های دیجیتال و محصولات متمایز.','Donut Design is an independent design and technology studio for brand identity, digital experiences and products.');
    }
    if (is_post_type_archive('project')) return donut_design_text('نمونه‌کارهای دونات دیزاین در هویت برند، طراحی وب‌سایت، محصول دیجیتال و تجربه کاربری را ببینید.','Explore Donut Design case studies in brand identity, website design, digital products and user experience.');
    if (is_post_type_archive('service')) return donut_design_text('خدمات دونات دیزاین در استراتژی، هویت برند، طراحی محصول دیجیتال، وب‌سایت و توسعه را بررسی کنید.','Explore Donut Design services across strategy, brand identity, digital product design, websites and development.');
    if (is_tax()) {
        $term = get_queried_object();
        if ($term instanceof WP_Term) return wp_strip_all_tags(term_description($term->term_id, $term->taxonomy)) ?: sprintf(donut_design_text('مطالب و نمونه‌کارهای مرتبط با %s در دونات دیزاین.','Explore Donut Design content and work related to %s.'), $term->name);
    }
    if (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            if (get_post_type($post) === 'service') {
                $service_description = get_post_meta($post->ID, '_service_short_description', true);
                if (!$service_description) $service_description = get_post_meta($post->ID, '_service_subtitle', true);
                if ($service_description) return trim(preg_replace('/\\s+/u', ' ', wp_strip_all_tags($service_description)));
            }
            if (has_excerpt($post)) {
                return trim(preg_replace('/\\s+/u', ' ', wp_strip_all_tags(get_the_excerpt($post))));
            }

            $description_source = wp_strip_all_tags(strip_shortcodes($post->post_content));

            // Project case-study content lives in structured post meta, not necessarily post_content.
            if (get_post_type($post) === 'project') {
                $case_sections = get_post_meta($post->ID, '_project_case_sections', true);
                if (is_array($case_sections)) {
                    $section_text = [];
                    foreach ($case_sections as $section) {
                        if (!is_array($section)) continue;
                        $section_title = isset($section['title']) ? sanitize_text_field($section['title']) : '';
                        $section_body = isset($section['body']) ? sanitize_textarea_field($section['body']) : '';
                        if ($section_title !== '') $section_text[] = $section_title;
                        if ($section_body !== '') $section_text[] = $section_body;
                    }
                    $description_source = trim(implode(' ', $section_text) . ' ' . $description_source);
                }

                $project_role = get_post_meta($post->ID, '_project_role', true);
                if ($project_role) $description_source = trim($project_role . ' ' . $description_source);
            }

            $description_source = trim(preg_replace('/\\s+/u', ' ', $description_source));
            if ($description_source !== '') {
                return wp_trim_words($description_source, 30, '…');
            }

            if (get_post_type($post) === 'project') {
                return sprintf(
                    donut_design_text('مطالعه موردی پروژه %s؛ نمونه‌ای از رویکرد دونات دیزاین در طراحی و فناوری.', 'Explore the %s case study and Donut Design’s approach to design and technology.'),
                    get_the_title($post)
                );
            }

            return donut_design_text(
                'جزئیات این مطلب را در وب‌سایت دونات دیزاین بخوانید.',
                'Read more about this content on the Donut Design website.'
            );
        }
    }
    if (is_search()) return donut_design_text('نتایج جست‌وجو در وب‌سایت دونات دیزاین.','Search results on the Donut Design website.');
    if (is_404()) return donut_design_text('صفحه موردنظر پیدا نشد. به وب‌سایت دونات دیزاین بازگردید.','The requested page could not be found on Donut Design.');
    if (is_home() || is_archive()) return wp_strip_all_tags(get_the_archive_description()) ?: donut_design_text('نوشته‌ها و دیدگاه‌های دونات دیزاین درباره طراحی، برند، محصول و فناوری.','Donut Design articles and perspectives on design, brands, products and technology.');
    return '';
}

/**
 * Return a useful description even when editorial metadata is incomplete.
 * The same value is shared by the theme and supported SEO-plugin integrations.
 */
function donut_design_seo_description() {
    $description = trim((string) donut_design_seo_description_base());
    $language = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    $is_english = $language === 'en';

    if ($description === '') {
        if (is_front_page()) {
            $description = $is_english
                ? 'Donut Design is an independent design and technology studio creating brand identities, digital products, websites and thoughtful user experiences.'
                : 'دونات دیزاین استودیوی مستقل طراحی و فناوری است؛ از ساخت هویت برند و طراحی محصول دیجیتال تا وب‌سایت و تجربه کاربری.';
        } elseif (is_page()) {
            $description = $is_english
                ? 'Discover Donut Design, our approach to strategy, design and technology, and how we help turn complex ideas into clear digital experiences.'
                : 'با دونات دیزاین و رویکرد ما به استراتژی، طراحی و فناوری آشنا شوید؛ از تبدیل مسئله‌های پیچیده به تجربه‌های دیجیتال روشن و کاربردی.';
        } elseif (is_singular('project')) {
            $description = sprintf(
                $is_english ? 'Explore the %s project case study, including the challenge, design approach and the experience created by Donut Design.' : 'در مطالعه موردی پروژه %s با مسئله، مسیر طراحی و تجربه‌ای که با رویکرد دونات دیزاین شکل گرفته آشنا شوید.',
                get_the_title(get_queried_object_id())
            );
        } elseif (is_singular('service')) {
            $description = sprintf(
                $is_english ? 'Explore %s by Donut Design, from understanding business needs to a considered strategy, design process and practical deliverables.' : 'خدمت %s در دونات دیزاین را بشناسید؛ از شناخت نیاز کسب‌وکار تا تدوین مسیر، فرایند طراحی و خروجی‌های کاربردی.',
                get_the_title(get_queried_object_id())
            );
        } elseif (is_tax()) {
            $term = get_queried_object();
            $name = $term instanceof WP_Term ? $term->name : '';
            $description = sprintf(
                $is_english ? 'Explore %s at Donut Design, with relevant services, selected projects and practical perspectives across design and technology.' : 'خدمات، پروژه‌های منتخب و دیدگاه‌های مرتبط با %s را در دونات دیزاین ببینید؛ از طراحی و هویت برند تا تجربه‌های دیجیتال.',
                $name
            );
        } else {
            $description = $is_english
                ? 'Explore Donut Design services, selected projects and perspectives on brand identity, digital products, design and technology.'
                : 'خدمات، پروژه‌های منتخب و دیدگاه‌های دونات دیزاین را در حوزه هویت برند، محصولات دیجیتال، طراحی و فناوری دنبال کنید.';
        }
    } else {
        $length = function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description);
        if ($length < 105) {
            $addition = '';
            if (is_singular('project')) {
                $addition = $is_english
                    ? ' Discover the challenge, design decisions and outcome in this Donut Design case study.'
                    : ' در این مطالعه موردی، مسئله، تصمیم‌های طراحی و نتیجه کار دونات دیزاین را ببینید.';
            } elseif (is_singular('service')) {
                $addition = $is_english
                    ? ' Explore the approach, scope and deliverables from Donut Design.'
                    : ' با رویکرد، محدوده کار و خروجی‌های این خدمت در دونات دیزاین آشنا شوید.';
            } elseif (is_tax()) {
                $addition = $is_english
                    ? ' Explore related work, services and insights from Donut Design.'
                    : ' نمونه‌کارها، خدمات و دیدگاه‌های مرتبط را در دونات دیزاین ببینید.';
            }
            if ($addition !== '') $description .= $addition;
        }
    }

    return $description;
}

/**
 * Keep metadata descriptions concise. Search engines may rewrite snippets from page content.
 */
function donut_design_seo_normalize_description($description) {
    $description = wp_strip_all_tags((string) $description);
    $normalized = preg_replace('/\s+/u', ' ', $description);

    if (!is_string($normalized)) return '';

    $description = trim($normalized);

    if ($description === '') return '';

    $ellipsis = "\xE2\x80\xA6";

    // Character-safe handling when mbstring is available.
    if (function_exists('mb_strlen') && function_exists('mb_substr')) {
        if (mb_strlen($description, 'UTF-8') <= 160) {
            return $description;
        }

        $description = mb_substr($description, 0, 157, 'UTF-8');

        if (function_exists('mb_strrpos')) {
            $last_space = mb_strrpos($description, ' ', 0, 'UTF-8');

            if ($last_space !== false && $last_space > 110) {
                $description = mb_substr($description, 0, $last_space, 'UTF-8');
            }
        }

        return rtrim($description) . $ellipsis;
    }

    // Unicode-safe fallback when mbstring is unavailable.
    $characters = preg_split('//u', $description, -1, PREG_SPLIT_NO_EMPTY);

    if (!is_array($characters)) return '';

    if (count($characters) <= 160) return $description;

    $characters = array_slice($characters, 0, 157);
    $reversed = array_reverse($characters);
    $last_space_from_end = array_search(' ', $reversed, true);

    if ($last_space_from_end !== false) {
        $space_position = count($characters) - 1 - $last_space_from_end;

        if ($space_position > 110) {
            $characters = array_slice($characters, 0, $space_position);
        }
    }

    return rtrim(implode('', $characters)) . $ellipsis;
}

function donut_design_seo_image() {
    if (is_singular()) {
        $post_id = get_queried_object_id();

        // Prefer an explicitly assigned featured image.
        if (has_post_thumbnail($post_id)) {
            $url = get_the_post_thumbnail_url($post_id, 'full');
            if ($url) return $url;
        }

        // Project case studies use the first item in their ordered media gallery.
        if (get_post_type($post_id) === 'project') {
            $gallery_ids = get_post_meta($post_id, '_project_gallery', true);
            if (is_array($gallery_ids)) {
                foreach ($gallery_ids as $image_id) {
                    $image_id = absint($image_id);
                    if (!$image_id || get_post_type($image_id) !== 'attachment' || !wp_attachment_is_image($image_id)) {
                        continue;
                    }

                    $url = wp_get_attachment_image_url($image_id, 'full');
                    if ($url) return $url;
                }
            }
        }
    }

    // Fall back to the site logo only when the page has no suitable image.
    $logo_id = get_theme_mod('custom_logo');
    if ($logo_id && ($url = wp_get_attachment_image_url($logo_id, 'full'))) return $url;

    return get_theme_file_uri('/assets/images/donut-design-logo.svg');
}
function donut_design_seo_url() {
    if (is_singular()) return get_permalink(get_queried_object_id());
    if (is_front_page()) return donut_design_home_url();
    if (is_post_type_archive('project')) {
        $archive_url = get_post_type_archive_link('project');
        $project_page = isset($_GET['project_page']) ? max(1, absint($_GET['project_page'])) : 1;
        return $project_page > 1 ? add_query_arg('project_page', $project_page, $archive_url) : $archive_url;
    }
    if (is_post_type_archive('service')) {
        $archive_url = get_post_type_archive_link('service');
        $paged = max(1, (int) get_query_var('paged'));
        return $paged > 1 ? get_pagenum_link($paged) : $archive_url;
    }
    if (is_tax()) {
        $term_url = get_term_link(get_queried_object());
        if (is_wp_error($term_url)) return home_url('/');
        $paged = max(1, (int) get_query_var('paged'));
        return $paged > 1 ? get_pagenum_link($paged) : $term_url;
    }
    if (is_search()) return get_search_link(get_search_query());
    if (is_archive() || is_home()) return get_pagenum_link(max(1, (int) get_query_var('paged')));
    if (is_page() && (int) get_query_var('page') > 1) return get_pagenum_link((int) get_query_var('page'));
    return home_url('/');
}

function donut_design_seo_canonical_output() {
    if (donut_design_has_seo_plugin() || is_admin() || is_feed() || is_singular() || is_search() || is_404()) return;
    $url = donut_design_seo_url();
    if (is_wp_error($url) || !$url) return;
    echo '<link rel="canonical" href="'.esc_url($url).'">'."\n";
}
add_action('wp_head','donut_design_seo_canonical_output',2);

function donut_design_seo_meta_output() {
    if (donut_design_has_seo_plugin() || is_admin() || is_feed()) return;
    $description = donut_design_seo_normalize_description(donut_design_seo_description());
    $url = donut_design_seo_url();
    $title = wp_get_document_title();
    $image = donut_design_seo_image();
    $locale = function_exists('pll_current_language') && pll_current_language('slug') === 'en' ? 'en_US' : 'fa_IR';
    if ($description !== '') echo '<meta name="description" content="'.esc_attr($description).'">'."\n";
    echo '<meta property="og:type" content="'.(is_singular('post')?'article':'website').'">'."\n";
    echo '<meta property="og:locale" content="'.esc_attr($locale).'">'."\n";
    echo '<meta property="og:site_name" content="Donut Design">'."\n";
    echo '<meta property="og:title" content="'.esc_attr($title).'">'."\n";
    if ($description !== '') echo '<meta property="og:description" content="'.esc_attr($description).'">'."\n";
    echo '<meta property="og:url" content="'.esc_url($url).'">'."\n";
    echo '<meta property="og:image" content="'.esc_url($image).'">'."\n";
    echo '<meta property="og:image:alt" content="'.esc_attr(is_singular() ? get_the_title(get_queried_object_id()) : 'Donut Design').'">'."\n";
    if (function_exists('pll_languages_list')) {
        $alternate_locales = pll_languages_list(['fields' => 'locale']);
        if (is_array($alternate_locales)) {
            foreach ($alternate_locales as $alternate_locale) {
                if ($alternate_locale && $alternate_locale !== $locale) echo '<meta property="og:locale:alternate" content="'.esc_attr($alternate_locale).'">'."\n";
            }
        }
    }
    echo '<meta name="twitter:card" content="summary_large_image">'."\n";
    echo '<meta name="twitter:title" content="'.esc_attr($title).'">'."\n";
    if ($description !== '') echo '<meta name="twitter:description" content="'.esc_attr($description).'">'."\n";
    echo '<meta name="twitter:image" content="'.esc_url($image).'">'."\n";
}
add_action('wp_head','donut_design_seo_meta_output',3);

/**
 * Guarantee non-empty description tags when an SEO plugin leaves translated
 * metadata blank. Existing non-empty plugin values are preserved.
 */
function donut_design_seo_ensure_head_description($html, $attribute, $key, $description) {
    if ($description === '') return $html;

    $found = false;
    $html = preg_replace_callback('/<meta\\b[^>]*>/i', function($match) use (&$found, $attribute, $key, $description) {
        $tag = $match[0];
        $selector = '/\\b' . preg_quote($attribute, '/') . '\\s*=\\s*(["\\\'])' . preg_quote($key, '/') . '\\1/i';
        if (!preg_match($selector, $tag)) return $tag;

        if (!$found) {
            $found = true;
            if (preg_match('/\\bcontent\\s*=\\s*(["\\\'])(.*?)\\1/is', $tag, $content)
                && trim(html_entity_decode($content[2], ENT_QUOTES | ENT_HTML5, 'UTF-8')) !== '') {
                return $tag;
            }
            return '<meta ' . $attribute . '="' . esc_attr($key) . '" content="' . esc_attr($description) . '">';
        }

        return $tag;
    }, $html);

    if (!$found) {
        $tag = '<meta ' . $attribute . '="' . esc_attr($key) . '" content="' . esc_attr($description) . '">' . "\\n";
        if (stripos($html, '</head>') !== false) {
            $html = preg_replace('/<\\/head>/i', $tag . '</head>', $html, 1);
        } else {
            $html .= $tag;
        }
    }

    return $html;
}

function donut_design_seo_begin_head_capture() {
    if (is_admin() || is_feed()) return;
    ob_start();
}
add_action('wp_head', 'donut_design_seo_begin_head_capture', -9999);

function donut_design_seo_finish_head_capture() {
    if (is_admin() || is_feed() || ob_get_level() < 1) return;

    $html = ob_get_clean();
    $description = donut_design_seo_normalize_description(donut_design_seo_description());
    if ($description !== '') {
        $html = donut_design_seo_ensure_head_description($html, 'name', 'description', $description);
        $html = donut_design_seo_ensure_head_description($html, 'property', 'og:description', $description);
        $html = donut_design_seo_ensure_head_description($html, 'name', 'twitter:description', $description);
    }
    echo $html;
}
add_action('wp_head', 'donut_design_seo_finish_head_capture', PHP_INT_MAX);

/** Supply missing descriptions to common SEO plugins without duplicating their tags. */
function donut_design_seo_plugin_description_fallback($description) {
    $description = is_string($description) ? trim(wp_strip_all_tags($description)) : '';

    if ($description === '') {
        return donut_design_seo_normalize_description(donut_design_seo_description());
    }

    $length = function_exists('mb_strlen') ? mb_strlen($description, 'UTF-8') : strlen($description);
    if ($length < 105) {
        $language = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
        $is_english = $language === 'en';
        $addition = '';

        if (is_singular('project')) {
            $addition = $is_english
                ? ' Discover the challenge, design decisions and outcome in this Donut Design case study.'
                : ' در این مطالعه موردی، مسئله، تصمیم‌های طراحی و نتیجه کار دونات دیزاین را ببینید.';
        } elseif (is_singular('service')) {
            $addition = $is_english
                ? ' Explore the approach, scope and deliverables from Donut Design.'
                : ' با رویکرد، محدوده کار و خروجی‌های این خدمت در دونات دیزاین آشنا شوید.';
        } elseif (is_tax()) {
            $addition = $is_english
                ? ' Explore related work, services and insights from Donut Design.'
                : ' نمونه‌کارها، خدمات و دیدگاه‌های مرتبط را در دونات دیزاین ببینید.';
        }

        if ($addition !== '') $description .= $addition;
    }

    return donut_design_seo_normalize_description($description);
}
add_filter('wpseo_metadesc', 'donut_design_seo_plugin_description_fallback', 20);
add_filter('rank_math/frontend/description', 'donut_design_seo_plugin_description_fallback', 20);
add_filter('aioseo_description', 'donut_design_seo_plugin_description_fallback', 20);
add_filter('seopress_titles_desc', 'donut_design_seo_plugin_description_fallback', 20);

/** Keep low-value default archives and the stock Hello World post out of search indexes. */
function donut_design_seo_robots_policy($robots) {
    if (is_author() || is_category('uncategorized') || is_tag('uncategorized')) {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    if (is_singular('post') && get_post_field('post_name', get_queried_object_id()) === 'hello-world') {
        $robots['noindex'] = true;
        $robots['follow'] = true;
    }

    return $robots;
}
add_filter('wp_robots', 'donut_design_seo_robots_policy', 20);

/** Preserve the same noindex policy when Yoast or Rank Math owns robots output. */
function donut_design_seo_plugin_robots($robots) {
    $should_noindex = is_author()
        || is_category('uncategorized')
        || is_tag('uncategorized')
        || (is_singular('post') && get_post_field('post_name', get_queried_object_id()) === 'hello-world');

    if (!$should_noindex) return $robots;

    if (is_array($robots)) {
        $robots['index'] = 'noindex';
        $robots['follow'] = 'follow';
        return $robots;
    }

    return 'noindex, follow';
}
add_filter('wpseo_robots', 'donut_design_seo_plugin_robots', 20);
add_filter('rank_math/frontend/robots', 'donut_design_seo_plugin_robots', 20);

/** Remove the stock Hello World post from the core post sitemap without deleting it. */
function donut_design_seo_sitemap_post_args($args, $post_type) {
    if ($post_type !== 'post') return $args;

    // WP_Query supports post__not_in by numeric post ID; post_name__not_in is not a valid query var.
    $hello_world = get_page_by_path('hello-world', OBJECT, 'post');
    if ($hello_world instanceof WP_Post) {
        $excluded = isset($args['post__not_in']) ? (array) $args['post__not_in'] : [];
        $args['post__not_in'] = array_values(array_unique(array_merge($excluded, [(int) $hello_world->ID])));
    }

    return $args;
}
add_filter('wp_sitemaps_posts_query_args', 'donut_design_seo_sitemap_post_args', 10, 2);

/** Keep the default Uncategorized term out of taxonomy sitemaps. */
function donut_design_seo_sitemap_taxonomy_args($args, $taxonomy) {
    if (!in_array($taxonomy, ['category', 'post_tag'], true)) return $args;
    $term = get_term_by('slug', 'uncategorized', $taxonomy);
    if ($term && !is_wp_error($term)) {
        $excluded = isset($args['exclude']) ? (array) $args['exclude'] : [];
        $args['exclude'] = array_values(array_unique(array_merge($excluded, [(int) $term->term_id])));
    }
    return $args;
}
add_filter('wp_sitemaps_taxonomies_query_args', 'donut_design_seo_sitemap_taxonomy_args', 10, 2);

/** Author archives are intentionally not part of this single-studio site's sitemap. */
function donut_design_seo_disable_author_sitemap_provider($provider, $name) {
    return $name === 'users' ? false : $provider;
}
add_filter('wp_sitemaps_add_provider', 'donut_design_seo_disable_author_sitemap_provider', 10, 2);

function donut_design_seo_schema_output() {
    if (donut_design_has_seo_plugin() || is_admin() || is_feed() || is_404() || is_search()) return;
    $site = trailingslashit(home_url('/'));
    $url = donut_design_seo_url();
    $lang = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
    $graph = [
        ['@type'=>'Organization','@id'=>$site.'#organization','name'=>'Donut Design','url'=>$site,
            'logo'=>['@type'=>'ImageObject','url'=>get_theme_file_uri('/assets/images/donut-design-logo.svg')],
            'description'=>donut_design_text('استودیوی مستقل طراحی و فناوری؛ از هویت برند تا تجربه و محصول دیجیتال.','Independent design and technology studio working from brand identity to digital experiences and products.')],
        ['@type'=>'WebSite','@id'=>$site.'#website','url'=>$site,'name'=>'Donut Design','publisher'=>['@id'=>$site.'#organization'],'inLanguage'=>$lang],
        ['@type'=>'WebPage','@id'=>$url.'#webpage','url'=>$url,'name'=>wp_get_document_title(),'description'=>donut_design_seo_description(),
            'isPartOf'=>['@id'=>$site.'#website'],'about'=>['@id'=>$site.'#organization'],'inLanguage'=>$lang,
            'primaryImageOfPage'=>['@type'=>'ImageObject','url'=>donut_design_seo_image()]]
    ];
    if (is_singular()) {
        $post = get_queried_object();
        if ($post instanceof WP_Post) {
            $type = get_post_type($post);
            if (in_array($type, ['post','project','service'], true)) {
            $schema_type = $type === 'project' ? 'CreativeWork' : ($type === 'service' ? 'Service' : 'Article');
            $item = [
                '@type' => $schema_type,
                '@id' => $url . '#content',
                'name' => get_the_title($post),
                'url' => $url,
                'description' => donut_design_seo_description(),
                'image' => donut_design_seo_image(),
            ];

            // Only add CreativeWork/Article properties to types that support them.
            if ($type !== 'service') {
                $item['headline'] = get_the_title($post);
                $item['mainEntityOfPage'] = ['@id' => $url . '#webpage'];
                $item['inLanguage'] = $lang;
                $item['publisher'] = ['@id' => $site . '#organization'];
            }

            if ($type === 'post') {
                $item['datePublished'] = get_the_date(DATE_W3C,$post);
                $item['dateModified'] = get_the_modified_date(DATE_W3C,$post);
                $item['author'] = ['@type'=>'Person','name'=>get_the_author_meta('display_name',$post->post_author)];
            }
            if ($type === 'service') {
                $item['serviceType'] = get_the_title($post);
                $item['provider'] = ['@id'=>$site.'#organization'];
            }
            if ($type === 'project') {
                $year = get_post_meta($post->ID,'_project_year',true);
                if ($year !== '') $item['dateCreated'] = sanitize_text_field($year);
            }

            // Connect the page node to its primary content entity in the graph.
            $graph[2]['mainEntity'] = ['@id' => $url . '#content'];
            $graph[] = $item;
            }
        }
    }
    echo '<script type="application/ld+json">'.wp_json_encode(['@context'=>'https://schema.org','@graph'=>$graph],JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES|JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT).'</script>'."\n";
}
add_action('wp_head','donut_design_seo_schema_output',4);
