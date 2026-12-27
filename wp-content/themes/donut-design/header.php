
<?php
$donut_theme = isset($_COOKIE['donut_theme'])
    ? sanitize_key(wp_unslash($_COOKIE['donut_theme']))
    : 'system';

if (!in_array($donut_theme, ['light', 'dark'], true)) {
    $donut_theme = 'system';
}
?>
<!doctype html>
<html <?php language_attributes(); ?> data-theme="<?php echo esc_attr($donut_theme); ?>">
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <?php wp_head(); ?>
</head>

<body id="top" data-lightbox-close-label="<?php echo esc_attr(donut_design_text('بستن تصویر', 'Close image preview')); ?>" data-theme-switch-light-label="<?php echo esc_attr(donut_design_text('تغییر به پوسته روشن', 'Switch to light theme')); ?>" data-theme-switch-dark-label="<?php echo esc_attr(donut_design_text('تغییر به پوسته تیره', 'Switch to dark theme')); ?>" data-image-preview-label="<?php echo esc_attr(donut_design_text('پیش‌نمایش تصویر', 'Image preview')); ?>" <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link" href="<?php echo esc_attr((is_front_page()) ? '#v3' : '#main-content'); ?>">
    <?php echo esc_html(donut_design_text('رفتن به محتوای اصلی', 'Skip to content')); ?>
</a>

<header class="site-header" data-header>
    <div class="dd-container header-shell">
        <div class="header-inner">

            <!-- Brand -->
            <a class="brand" href="<?php echo esc_url(donut_design_home_url()); ?>" aria-label="<?php echo esc_attr(donut_design_text('خانه دونات دیزاین', 'Donut Design home')); ?>">
                <img
                    class="custom-logo"
                    src="<?php echo esc_url(get_template_directory_uri() . '/assets/images/donut-design-logo.svg'); ?>"
                    alt="Donut Design"
                    width="170"
                    height="68"
                    decoding="async"
                >
            </a>

            <!-- Mobile menu toggle -->
            <button
                class="dd-icon-button menu-toggle"
                type="button"
                data-menu-toggle
                aria-label="<?php echo esc_attr(donut_design_text('باز کردن منو', 'Open menu')); ?>"
                aria-controls="primary-navigation"
                aria-expanded="false"
                data-open-label="<?php echo esc_attr(donut_design_text('باز کردن منو', 'Open menu')); ?>"
                data-close-label="<?php echo esc_attr(donut_design_text('بستن منو', 'Close menu')); ?>"
            >
                <span></span>
                <span></span>
                <span class="sr-only">
                    <?php echo esc_html(donut_design_text('منوی اصلی', 'Main menu')); ?>
                </span>
            </button>

            <!-- Main navigation -->
            <nav
                class="primary-nav"
                id="primary-navigation"
                data-navigation
                aria-label="<?php echo esc_attr(donut_design_text('منوی اصلی', 'Main navigation')); ?>"
            >
                <?php
                wp_nav_menu([
                    'theme_location' => 'primary',
                    'container'      => false,
                    'menu_class'     => 'nav-list',
                    'menu_id'        => 'primary-menu',
                    'depth'          => 1,
                    'fallback_cb'    => function () {
                        ?>
                        <ul class="nav-list">
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(donut_design_home_url()); ?>">
                                    <?php echo esc_html(donut_design_text('خانه', 'Home')); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
                                    <?php echo esc_html(donut_design_text('پروژه‌ها', 'Work')); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                                    <?php echo esc_html(donut_design_text('خدمات', 'Services')); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(donut_design_page_url('about')); ?>">
                                    <?php echo esc_html(donut_design_text('درباره ما', 'About')); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(donut_design_page_url('insights')); ?>">
                                    <?php echo esc_html(donut_design_text('مطالب', 'Insights')); ?>
                                </a>
                            </li>
                            <li>
                                <a class="dd-nav-link" href="<?php echo esc_url(donut_design_page_url('contact')); ?>">
                                    <?php echo esc_html(donut_design_text('تماس با ما', 'Contact')); ?>
                                </a>
                            </li>
                        </ul>
                        <?php
                    },
                ]);
                ?>
                <div class="mobile-nav-cta">
                    <a class="dd-button dd-button--primary w-full" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                        <?php echo esc_html(donut_design_text('شروع همکاری', 'Start a project')); ?>
                        <span class="text-xl font-normal" aria-hidden="true">↗</span>
                    </a>
                </div>
            </nav>

            <!-- Header actions -->
            <div class="header-actions">

                <?php if (function_exists('pll_the_languages')) : ?>
                    <div class="dd-language-switcher" role="group" aria-label="<?php echo esc_attr(donut_design_text('زبان', 'Language')); ?>">
                        <?php
                        pll_the_languages([
                            'show_flags'       => 0,
                            'show_names'       => 1,
                            'display_names_as' => 'name',
                            'hide_if_empty'    => 0,
                        ]);
                        ?>
                    </div>
                <?php endif; ?>

                <!-- Theme toggle -->
                <button
                    class="dd-icon-button theme-toggle"
                    type="button"
                    data-theme-toggle
                    aria-pressed="false"
                    aria-label="<?php echo esc_attr(donut_design_text('تغییر پوسته', 'Toggle theme')); ?>"
                >
                    <svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true">
                        <circle cx="12" cy="12" r="4"></circle>
                        <path d="M12 2v2"></path>
                        <path d="M12 20v2"></path>
                        <path d="m4.93 4.93 1.42 1.42"></path>
                        <path d="m17.65 17.65 1.42 1.42"></path>
                        <path d="M2 12h2"></path>
                        <path d="M20 12h2"></path>
                        <path d="m4.93 19.07 1.42-1.42"></path>
                        <path d="m17.65 6.35 1.42-1.42"></path>
                    </svg>

                    <svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true">
                        <path d="M20.5 14.5A8.5 8.5 0 0 1 9.5 3.5 8.5 8.5 0 1 0 20.5 14.5Z"></path>
                    </svg>
                </button>

                <!-- Main CTA -->
                <a class="dd-button dd-button--primary dd-button--compact header-cta" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                    <span>
                        <?php echo esc_html(donut_design_text('شروع همکاری', 'Start a project')); ?>
                    </span>
                    <span class="text-xl font-normal" aria-hidden="true">↗</span>
                </a>

            </div>
        </div>
    </div>
</header>
