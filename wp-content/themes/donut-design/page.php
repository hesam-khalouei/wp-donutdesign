<?php
$key = get_post_meta(get_the_ID(), '_donut_seed_page_key', true);
$template_map = [
    'about' => 'page-about.php',
    'contact' => 'page-contact.php',
    'start-a-project' => 'page-start-a-project.php',
    'insights' => 'page-insights.php',
];
if ($key && isset($template_map[$key])) {
    include get_theme_file_path('/' . $template_map[$key]);
    return;
}
get_header(); while(have_posts()): the_post(); ?>
<main id="main-content" class="inner-page"><header class="page-hero section-pad"><div class="container"><span class="eyebrow">DONUT DESIGN</span><h1><?php the_title(); ?></h1><?php if(has_excerpt()): ?><p><?php the_excerpt(); ?></p><?php endif; ?></div></header><section class="section-pad"><div class="container article-body entry-content"><?php the_content(); ?></div></section></main>
<?php endwhile; get_footer(); ?>
