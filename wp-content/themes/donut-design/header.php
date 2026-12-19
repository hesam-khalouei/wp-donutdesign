<!doctype html>
<html <?php language_attributes(); ?> data-theme="system">
<head>
<meta charset="<?php bloginfo('charset'); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link" href="#main-content"><?php echo esc_html(donut_design_text('رفتن به محتوای اصلی', 'Skip to content')); ?></a>
<header class="site-header" data-header>
  <div class="container header-inner">
    <?php if (has_custom_logo()) : ?>
      <?php the_custom_logo(); ?>
    <?php else : ?>
      <a class="brand" href="<?php echo esc_url(donut_design_home_url()); ?>" aria-label="Donut Design home">
        <img class="brand-logo" src="<?php echo esc_url(get_theme_file_uri('/assets/images/donut-design-logo.svg')); ?>" alt="Donut Design" width="145" height="58" fetchpriority="high">
      </a>
    <?php endif; ?>
    <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-navigation" data-menu-toggle><span></span><span></span><span></span><span class="sr-only"><?php echo esc_html(donut_design_text('باز کردن منو', 'Open menu')); ?></span></button>
    <nav class="primary-nav" id="primary-navigation" aria-label="<?php echo esc_attr(donut_design_text('ناوبری اصلی', 'Primary navigation')); ?>" data-navigation>
      <?php
      if (has_nav_menu('primary')) {
          wp_nav_menu(['theme_location' => 'primary', 'container' => false, 'menu_class' => 'nav-list', 'fallback_cb' => false]);
      } else { ?>
        <ul class="nav-list">
          <li><a href="<?php echo esc_url(donut_design_home_url()); ?>"><?php echo esc_html(donut_design_text('خانه','Home')); ?></a></li>
          <li><a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>"><?php echo esc_html(donut_design_text('پروژه‌ها','Work')); ?></a></li>
          <li><a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>"><?php echo esc_html(donut_design_text('خدمات','Services')); ?></a></li>
          <li><a href="<?php echo esc_url(donut_design_page_url('about')); ?>"><?php echo esc_html(donut_design_text('درباره ما','About')); ?></a></li>
          <li><a href="<?php echo esc_url(donut_design_page_url('insights')); ?>"><?php echo esc_html(donut_design_text('مجله','Insights')); ?></a></li>
        </ul>
      <?php } ?>
    </nav>
    <div class="header-actions">
      <button class="icon-button theme-toggle" type="button" data-theme-toggle aria-label="<?php echo esc_attr(donut_design_text('تغییر پوسته روشن و تاریک','Toggle light and dark theme')); ?>"><svg class="icon-sun" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.42 1.42m11.3 11.3 1.42 1.42M2 12h2m16 0h2M4.93 19.07l1.42-1.42m11.3-11.3 1.42-1.42"/></svg><svg class="icon-moon" viewBox="0 0 24 24" aria-hidden="true"><path d="M20.5 14.2A8.5 8.5 0 0 1 9.8 3.5 8.6 8.6 0 1 0 20.5 14.2Z"/></svg></button>
      <?php if (function_exists('pll_the_languages')) : ?>
        <div class="language-switcher" aria-label="Language"><?php pll_the_languages(['show_flags' => 0, 'show_names' => 0, 'display_names_as' => 'slug', 'hide_current' => 0, 'hide_if_empty' => 0, 'force_home' => 0]); ?></div>
      <?php endif; ?>
      <a class="button button-small button-dark header-cta" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>"><?php echo esc_html(donut_design_text('شروع همکاری','Start a project')); ?><span aria-hidden="true">↗</span></a>
    </div>
  </div>
</header>
