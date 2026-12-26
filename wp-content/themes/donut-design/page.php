
<?php
$page_id = get_queried_object_id();

$key = get_post_meta($page_id, '_donut_seed_page_key', true);

// Try to retrieve the page key from connected translations.
if (!$key && function_exists('pll_get_post_translations')) {
    $translations = pll_get_post_translations($page_id);

    if (is_array($translations)) {
        foreach ($translations as $translation_id) {
            $key = get_post_meta(
                (int) $translation_id,
                '_donut_seed_page_key',
                true
            );

            if ($key) {
                break;
            }
        }
    }
}

// Fallback to the current page slug.
if (!$key) {
    $key = get_post_field('post_name', $page_id);
}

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

get_header();

while (have_posts()) :
    the_post();
?>
<main id="main-content" class="inner-page">
    <header class="page-hero py-section-y">
        <div class="dd-container">
            <span class="dd-section-eyebrow">DONUT DESIGN</span>
            <h1 class="dd-display max-w-[16ch]"><?php the_title(); ?></h1>

            <?php if (has_excerpt()) : ?>
                <p class="dd-copy mt-6 max-w-2xl"><?php the_excerpt(); ?></p>
            <?php endif; ?>
        </div>
    </header>

    <section class="py-section-y">
        <div class="dd-container article-body dd-prose">
            <?php the_content(); ?>
        </div>
    </section>
</main>
<?php
endwhile;

get_footer();
