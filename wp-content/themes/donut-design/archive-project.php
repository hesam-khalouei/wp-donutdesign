<?php
/**
 * Donut Design — Projects archive.
 * Project content, categories and pagination are queried from WordPress.
 */
get_header();

$lang = function_exists('pll_current_language') ? pll_current_language('slug') : 'fa';
$is_rtl = $lang !== 'en';
$current_page = isset($_GET['project_page']) ? max(1, absint($_GET['project_page'])) : 1;
$archive_url = get_post_type_archive_link('project');
$active_category = isset($_GET['project_category_filter'])
    ? sanitize_title(wp_unslash($_GET['project_category_filter']))
    : '';

$terms_args = [
    'taxonomy'   => 'project_category',
    'hide_empty' => true,
];

// Only apply a language constraint when this taxonomy is configured as translatable in Polylang.
if (function_exists('pll_is_translated_taxonomy') && pll_is_translated_taxonomy('project_category')) {
    $terms_args['lang'] = $lang;
}

$project_terms = get_terms($terms_args);

$project_query_args = [
    'post_type'           => 'project',
    'post_status'         => 'publish',
    'posts_per_page'      => 9,
    'paged'               => $current_page,
    'ignore_sticky_posts' => true,
];

// Apply Polylang filtering only when Projects is enabled for translation.
// If the CPT is not configured in Polylang, querying with a language slug can hide every project.
if (function_exists('pll_is_translated_post_type') && pll_is_translated_post_type('project')) {
    $project_query_args['lang'] = $lang;
}

if ($active_category) {
    $project_query_args['tax_query'] = [[
        'taxonomy' => 'project_category',
        'field'    => 'slug',
        'terms'    => $active_category,
    ]];
}

$projects_query = new WP_Query($project_query_args);

// Legacy projects may exist before the Project post type was enabled in Polylang.
// If the language-filtered query is empty, fall back to all published Projects
// so the archive never appears broken while language assignments are incomplete.
if (!$projects_query->have_posts() && isset($project_query_args['lang'])) {
    unset($project_query_args['lang']);
    $projects_query = new WP_Query($project_query_args);
}

$project_count = (int) $projects_query->found_posts;
$pagination_args = [
    // Use a query-string page parameter: Polylang/CPT rewrite rules may not
    // register /projects/page/2/ consistently on localized archive URLs.
    'base'      => esc_url_raw(add_query_arg('project_page', '%#%', $archive_url)),
    'format'    => '',
    'total'     => max(1, (int) $projects_query->max_num_pages),
    'current'   => $current_page,
    'mid_size'  => 1,
    'end_size'  => 1,
    'prev_text' => $is_rtl ? '→' : '←',
    'next_text' => $is_rtl ? '←' : '→',
    'type'      => 'list',
];
if ($active_category) {
    $pagination_args['add_args'] = ['project_category_filter' => $active_category];
}
?>
<main id="main-content" class="inner-page projects-page">
    <section class="projects-hero dd-page-intro" aria-labelledby="projects-title">
        <div class="dd-container projects-hero__inner">
            <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('نمونه‌کارهای منتخب', 'SELECTED WORK')); ?></span>
            <h1 id="projects-title" class="dd-display projects-hero__title">
                <?php echo wp_kses_post(donut_design_text('ایده‌ها،<br><em>در حال شکل‌گرفتن.</em>', 'Ideas, <br><em>made tangible.</em>')); ?>
            </h1>
            <div class="projects-hero__bottom">
                <p class="dd-copy projects-hero__description">
                    <?php echo esc_html(donut_design_text('نگاهی به پروژه‌هایی که با ترکیب تفکر طراحی، استراتژی و فناوری به تجربه‌هایی واقعی تبدیل شده‌اند.', 'A closer look at projects where design thinking, strategy and technology come together to create meaningful experiences.')); ?>
                </p>
                <div class="projects-total" aria-label="<?php echo esc_attr(donut_design_text('تعداد پروژه‌ها', 'Number of projects')); ?>">
                    <strong><?php echo esc_html(sprintf('%02d', $project_count)); ?></strong>
                    <span><?php echo esc_html(donut_design_text('پروژه', 'PROJECTS')); ?></span>
                </div>
            </div>
            <div class="projects-hero__rule" aria-hidden="true"></div>
        </div>
    </section>

    <section class="projects-feed dd-section" aria-labelledby="projects-feed-title">
        <div class="dd-container">
            <div class="projects-feed__heading">
                <div>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('از نگاه نزدیک‌تر', 'A CLOSER LOOK')); ?></span>
                    <h2 id="projects-feed-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('کارهایی که ساخته‌ایم.', 'What we have made.')); ?></h2>
                </div>
            </div>

            <?php if (!is_wp_error($project_terms) && !empty($project_terms)) : ?>
                <nav class="projects-filters" aria-label="<?php echo esc_attr(donut_design_text('فیلتر دسته‌بندی پروژه‌ها', 'Filter projects by category')); ?>">
                    <a class="dd-filter <?php echo $active_category === '' ? 'is-active' : ''; ?>"
                       href="<?php echo esc_url($archive_url); ?>"
                       <?php echo $active_category === '' ? 'aria-current="true"' : ''; ?>>
                        <?php echo esc_html(donut_design_text('همه پروژه‌ها', 'All projects')); ?>
                    </a>
                    <?php foreach ($project_terms as $term) : ?>
                        <a class="dd-filter <?php echo $active_category === $term->slug ? 'is-active' : ''; ?>"
                           href="<?php echo esc_url(add_query_arg('project_category_filter', $term->slug, $archive_url)); ?>"
                           <?php echo $active_category === $term->slug ? 'aria-current="true"' : ''; ?>>
                            <?php echo esc_html($term->name); ?>
                        </a>
                    <?php endforeach; ?>
                </nav>
            <?php endif; ?>

            <?php if ($projects_query->have_posts()) : ?>
                <div class="projects-grid">
                    <?php while ($projects_query->have_posts()) : $projects_query->the_post(); ?>
                        <?php get_template_part('template-parts/cards/project'); ?>
                    <?php endwhile; ?>
                </div>

                <?php if ($projects_query->max_num_pages > 1) : ?>
                    <nav class="projects-pagination" aria-label="<?php echo esc_attr(donut_design_text('صفحه‌بندی پروژه‌ها', 'Projects pagination')); ?>">
                        <?php echo wp_kses_post(paginate_links($pagination_args)); ?>
                    </nav>
                <?php endif; ?>
            <?php else : ?>
                <div class="projects-empty dd-card">
                    <span class="projects-empty__mark" aria-hidden="true">d.</span>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('به‌زودی', 'COMING SOON')); ?></span>
                    <h2 class="dd-heading-3"><?php echo esc_html($active_category ? donut_design_text('در این دسته هنوز پروژه‌ای منتشر نشده است.', 'No projects have been published in this category yet.') : donut_design_text('هنوز پروژه‌ای منتشر نشده است.', 'No projects have been published yet.')); ?></h2>
                    <p class="dd-copy"><?php echo esc_html(donut_design_text('به‌زودی نمونه‌کارهای دونات را در این بخش می‌بینید.', 'Our selected work will appear here soon.')); ?></p>
                    <?php if ($active_category) : ?>
                        <a class="dd-button dd-button--secondary" href="<?php echo esc_url($archive_url); ?>"><?php echo esc_html(donut_design_text('مشاهده همه پروژه‌ها', 'View all projects')); ?></a>
                    <?php endif; ?>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php
wp_reset_postdata();
get_footer();
