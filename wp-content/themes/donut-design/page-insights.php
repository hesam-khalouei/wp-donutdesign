<?php
/**
 * Template Name: Donut Insights
 * Editorial journal listing for Donut Design.
 */
get_header();

$lang = function_exists('pll_current_language')
    ? pll_current_language('slug')
    : substr(determine_locale(), 0, 2);

if (!in_array($lang, ['fa', 'ar', 'en'], true)) {
    $lang = 'en';
}

$is_rtl = $lang !== 'en';
$current_page = max(1, (int) get_query_var('paged'), (int) get_query_var('page'));

$article_query_args = [
    'post_type'           => 'post',
    'post_status'         => 'publish',
    'posts_per_page'      => 7,
    'paged'               => $current_page,
    'ignore_sticky_posts' => true,
];

if (function_exists('pll_current_language')) {
    $article_query_args['lang'] = $lang;
}

$articles = new WP_Query($article_query_args);
$read_label = donut_design_text('ادامه مطلب', 'Read article');
?>

<main id="main-content" class="dd-page insights-page <?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($lang); ?>">

    <header class="insights-hero">
        <div class="dd-container insights-hero__inner">
            <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('مجله دونات', 'THE DONUT JOURNAL')); ?></p>
            <h1 class="dd-display insights-hero__title">
                <?php
                echo wp_kses_post(
                    donut_design_text(
                        'ایده‌ها،<br><span>نگاه‌ها و تجربه‌ها.</span>',
                        'Ideas, <br><span>perspectives & practice.</span>'
                    )
                );
                ?>
            </h1>
            <p class="dd-copy insights-hero__description">
                <?php echo esc_html(donut_design_text(
                    'یادداشت‌هایی درباره طراحی، برند، محصول و فناوری؛ چیزهایی که می‌آموزیم و با شما به اشتراک می‌گذاریم.',
                    'Notes on design, brands, products and technology — what we learn, question and share along the way.'
                )); ?>
            </p>
            <div class="insights-hero__foot">
                <span class="insights-hero__rule" aria-hidden="true"></span>
                <span class="dd-meta"><?php echo esc_html(donut_design_text('فکر کردن. ساختن. بهتر کردن.', 'THINK · MAKE · MAKE BETTER')); ?></span>
            </div>
        </div>
    </header>

    <section class="dd-container insights-feed" aria-label="<?php echo esc_attr(donut_design_text('آخرین یادداشت‌ها', 'Latest articles')); ?>">
        <?php if ($articles->have_posts()) : ?>
            <?php
            $articles->the_post();
            $featured_categories = get_the_category();
            ?>
            <article class="insights-featured dd-card">
                <a class="insights-featured__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(sprintf(donut_design_text('خواندن: %s', 'Read: %s'), get_the_title())); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['loading' => 'eager', 'fetchpriority' => 'high', 'class' => 'insights-image', 'alt' => esc_attr(get_the_title())]); ?>
                    <?php else : ?>
                        <span class="insights-image-placeholder" aria-hidden="true"><span>✳</span></span>
                    <?php endif; ?>
                    <span class="insights-featured__index" aria-hidden="true">01</span>
                </a>
                <div class="insights-featured__body">
                    <div class="insights-article-meta">
                        <time class="dd-meta" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                        <?php if (!empty($featured_categories)) : ?>
                            <span class="insights-article-meta__separator" aria-hidden="true"></span>
                            <span class="dd-meta"><?php echo esc_html($featured_categories[0]->name); ?></span>
                        <?php endif; ?>
                    </div>
                    <p class="dd-meta dd-meta--brand"><?php echo esc_html(donut_design_text('یادداشت منتخب', 'FEATURED ARTICLE')); ?></p>
                    <h2 class="dd-heading-2 insights-featured__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                    <p class="dd-copy insights-featured__excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 34)); ?></p>
                    <a class="dd-text-link insights-read-link" href="<?php the_permalink(); ?>"><?php echo esc_html($read_label); ?><span aria-hidden="true">↗</span></a>
                </div>
            </article>

            <?php if ($articles->have_posts()) : ?>
                <div class="insights-list-heading">
                    <div>
                        <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('از تازه‌ترین نوشته‌ها', 'MORE TO EXPLORE')); ?></p>
                        <h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('بیشتر بخوانید.', 'Keep exploring.')); ?></h2>
                    </div>
                    <span class="dd-meta"><?php echo esc_html(donut_design_text('یادداشت‌ها و دیدگاه‌ها', 'NOTES & PERSPECTIVES')); ?></span>
                </div>

                <div class="insights-grid">
                    <?php $index = 2; while ($articles->have_posts()) : $articles->the_post(); ?>
                        <?php $categories = get_the_category(); ?>
                        <article class="insights-card dd-card dd-card--interactive">
                            <a class="insights-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(sprintf(donut_design_text('خواندن: %s', 'Read: %s'), get_the_title())); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', ['loading' => 'lazy', 'class' => 'insights-image', 'alt' => esc_attr(get_the_title())]); ?>
                                <?php else : ?>
                                    <span class="insights-image-placeholder" aria-hidden="true"><span>✳</span></span>
                                <?php endif; ?>
                                <span class="insights-card__index" aria-hidden="true"><?php echo esc_html(sprintf('%02d', $index)); ?></span>
                            </a>
                            <div class="insights-card__body">
                                <div class="insights-article-meta">
                                    <time class="dd-meta" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                    <?php if (!empty($categories)) : ?>
                                        <span class="insights-article-meta__separator" aria-hidden="true"></span>
                                        <span class="dd-meta"><?php echo esc_html($categories[0]->name); ?></span>
                                    <?php endif; ?>
                                </div>
                                <h3 class="dd-heading-3 insights-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <p class="dd-copy insights-card__excerpt"><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(wp_strip_all_tags(get_the_content()), 22)); ?></p>
                                <a class="dd-text-link insights-read-link" href="<?php the_permalink(); ?>"><?php echo esc_html($read_label); ?><span aria-hidden="true">↗</span></a>
                            </div>
                        </article>
                    <?php $index++; endwhile; ?>
                </div>
                <?php
                $pagination = paginate_links([
                    'total'     => $articles->max_num_pages,
                    'current'   => $current_page,
                    'type'      => 'list',
                    'mid_size'  => 1,
                    'prev_text' => '<span aria-hidden="true">←</span><span class="screen-reader-text">' . esc_html(donut_design_text('صفحه قبلی', 'Previous page')) . '</span>',
                    'next_text' => '<span aria-hidden="true">→</span><span class="screen-reader-text">' . esc_html(donut_design_text('صفحه بعدی', 'Next page')) . '</span>',
                ]);
                if ($pagination) :
                ?>
                    <nav class="insights-pagination" aria-label="<?php echo esc_attr(donut_design_text('صفحه‌بندی نوشته‌ها', 'Article pages')); ?>">
                        <?php echo wp_kses_post($pagination); ?>
                    </nav>
                <?php endif; ?>
            <?php endif; wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="insights-empty dd-card">
                <span class="insights-empty__mark" aria-hidden="true">✳</span>
                <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('به‌زودی در مجله دونات', 'COMING SOON')); ?></p>
                <h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('یادداشت‌های تازه در راه‌اند.', 'Fresh perspectives are on the way.')); ?></h2>
                <p class="dd-copy"><?php echo esc_html(donut_design_text('به‌زودی نوشته‌ها و تجربه‌هایمان را اینجا با شما به اشتراک می‌گذاریم.', 'We’ll be sharing our ideas, learnings and perspectives here soon.')); ?></p>
            </div>
        <?php endif; ?>
    </section>



</main>

<?php get_footer(); ?>
