<?php
/**
 * Single editorial article template.
 *
 * The SEO layer owns document metadata and Article JSON-LD. This template
 * focuses on an accessible, language-aware reading experience.
 */
get_header();

while (have_posts()) :
    the_post();

    $article_id = get_the_ID();
    $language = function_exists('pll_current_language')
        ? pll_current_language('slug')
        : (determine_locale() === 'en_US' ? 'en' : 'fa');
    $is_rtl = $language !== 'en';
    $article_url = get_permalink($article_id);
    $article_title = get_the_title($article_id);
    $article_excerpt = get_the_excerpt($article_id);
    $article_categories = get_the_category($article_id);
    if (is_wp_error($article_categories) || !is_array($article_categories)) {
        $article_categories = [];
    }

    $author_name = get_the_author_meta('display_name', (int) get_post_field('post_author', $article_id));
    if (!$author_name) {
        $author_name = 'Donut Design';
    }

    $plain_content = wp_strip_all_tags(strip_shortcodes((string) get_post_field('post_content', $article_id)));
    $word_count = 0;
    if ($plain_content !== '') {
        preg_match_all('/[\p{L}\p{N}]+(?:[\x{27}\x{2019}\-][\p{L}\p{N}]+)*/u', $plain_content, $word_matches);
        $word_count = count($word_matches[0] ?? []);
    }
    $reading_speed = $language === 'en' ? 220 : 180;
    $reading_minutes = max(1, (int) ceil($word_count / $reading_speed));

    $thumbnail_id = get_post_thumbnail_id($article_id);
    $thumbnail_alt = $thumbnail_id ? get_post_meta($thumbnail_id, '_wp_attachment_image_alt', true) : '';
    if (!$thumbnail_alt) {
        $thumbnail_alt = $article_title;
    }

    $article_tags = get_the_tags($article_id);
    if (is_wp_error($article_tags) || !is_array($article_tags)) {
        $article_tags = [];
    }

    $related_args = [
        'post_type'              => 'post',
        'post_status'            => 'publish',
        'posts_per_page'         => 3,
        'post__not_in'           => [$article_id],
        'ignore_sticky_posts'    => true,
        'no_found_rows'          => true,
        'update_post_meta_cache' => true,
        'update_post_term_cache' => true,
    ];
    if (function_exists('pll_current_language')) {
        $related_args['lang'] = $language;
    }
    if (!empty($article_categories)) {
        $related_args['category__in'] = wp_list_pluck($article_categories, 'term_id');
    }
    $related_articles = new WP_Query($related_args);

    // If there are no posts in the same categories, keep the reading journey
    // useful by falling back to the latest posts in the current language.
    if (!$related_articles->have_posts() && !empty($article_categories)) {
        unset($related_args['category__in']);
        $related_articles = new WP_Query($related_args);
    }

    $previous_article = get_previous_post();
    $next_article = get_next_post();
    ?>

    <main id="main-content" class="dd-page article-page" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($language); ?>">
        <article <?php post_class('article-single'); ?>>
            <header class="article-hero">
                <div class="dd-container article-hero__inner">
                    <nav class="article-breadcrumb" aria-label="<?php echo esc_attr(donut_design_text('مسیر صفحه', 'Breadcrumb')); ?>">
                        <a class="dd-text-link" href="<?php echo esc_url(donut_design_page_url('insights')); ?>">
                            <span aria-hidden="true"><?php echo $is_rtl ? '→' : '←'; ?></span>
                            <?php echo esc_html(donut_design_text('بازگشت به مقالات', 'Back to insights')); ?>
                        </a>
                    </nav>

                    <?php if (!empty($article_categories)) :
                        $primary_category = $article_categories[0];
                        $category_url = get_category_link($primary_category->term_id);
                        if (!is_wp_error($category_url)) :
                    ?>
                        <a class="article-category" href="<?php echo esc_url($category_url); ?>">
                            <?php echo esc_html($primary_category->name); ?>
                        </a>
                    <?php endif; endif; ?>

                    <h1 class="dd-display article-title"><?php echo esc_html($article_title); ?></h1>

                    <?php if ($article_excerpt) : ?>
                        <p class="dd-copy article-excerpt"><?php echo esc_html($article_excerpt); ?></p>
                    <?php endif; ?>

                    <div class="article-meta" aria-label="<?php echo esc_attr(donut_design_text('اطلاعات مقاله', 'Article details')); ?>">
                        <span class="article-meta__item article-author">
                            <span class="article-meta__label"><?php echo esc_html(donut_design_text('نویسنده', 'Written by')); ?></span>
                            <span class="article-meta__value"><?php echo esc_html($author_name); ?></span>
                        </span>
                        <span class="article-meta__divider" aria-hidden="true"></span>
                        <span class="article-meta__item">
                            <span class="article-meta__label"><?php echo esc_html(donut_design_text('تاریخ انتشار', 'Published')); ?></span>
                            <time class="article-meta__value" datetime="<?php echo esc_attr(get_the_date(DATE_W3C, $article_id)); ?>"><?php echo esc_html(get_the_date('', $article_id)); ?></time>
                        </span>
                        <span class="article-meta__divider" aria-hidden="true"></span>
                        <span class="article-meta__item">
                            <span class="article-meta__label"><?php echo esc_html(donut_design_text('زمان مطالعه', 'Reading time')); ?></span>
                            <span class="article-meta__value"><?php
                                echo esc_html(sprintf(
                                    donut_design_text('%s دقیقه', '%s min'),
                                    number_format_i18n($reading_minutes)
                                ));
                            ?></span>
                        </span>
                    </div>
                </div>
            </header>

            <?php if ($thumbnail_id) : ?>
                <figure class="dd-container article-cover">
                    <?php
                    echo wp_get_attachment_image(
                        $thumbnail_id,
                        'full',
                        false,
                        [
                            'class'         => 'article-cover__image',
                            'alt'           => $thumbnail_alt,
                            'loading'       => 'eager',
                            'fetchpriority' => 'high',
                            'decoding'      => 'async',
                        ]
                    );
                    ?>
                    <?php if (wp_get_attachment_caption($thumbnail_id)) : ?>
                        <figcaption class="article-cover__caption"><?php echo esc_html(wp_get_attachment_caption($thumbnail_id)); ?></figcaption>
                    <?php endif; ?>
                </figure>
            <?php endif; ?>

            <div class="dd-container article-content-layout">
                <aside class="article-side-note" aria-label="<?php echo esc_attr(donut_design_text('مشخصات مقاله', 'Article information')); ?>">
                    <span class="article-side-note__eyebrow">DONUT / JOURNAL</span>
                    <span class="article-side-note__rule" aria-hidden="true"></span>
                    <span class="article-side-note__date"><?php echo esc_html(get_the_date('Y.m.d', $article_id)); ?></span>
                    <span class="article-side-note__reading"><?php
                        echo esc_html(sprintf(
                            donut_design_text('%s دقیقه مطالعه', '%s minute read'),
                            number_format_i18n($reading_minutes)
                        ));
                    ?></span>
                </aside>

                <div class="article-body dd-prose">
                    <?php
                    the_content();
                    wp_link_pages([
                        'before' => '<nav class="article-page-links" aria-label="' . esc_attr(donut_design_text('صفحه‌های مقاله', 'Article pages')) . '"><span>' . esc_html(donut_design_text('صفحه‌ها:', 'Pages:')) . '</span>',
                        'after'  => '</nav>',
                    ]);
                    ?>
                </div>
            </div>

            <?php if (!empty($article_tags)) : ?>
                <footer class="dd-container article-footer">
                    <span class="article-footer__label"><?php echo esc_html(donut_design_text('موضوعات', 'Topics')); ?></span>
                    <ul class="article-tags">
                        <?php foreach ($article_tags as $tag) :
                            $tag_url = get_tag_link($tag->term_id);
                            if (is_wp_error($tag_url)) continue;
                        ?>
                            <li><a href="<?php echo esc_url($tag_url); ?>"><?php echo esc_html($tag->name); ?></a></li>
                        <?php endforeach; ?>
                    </ul>
                </footer>
            <?php endif; ?>
        </article>

        <?php if ($previous_article || $next_article) : ?>
            <nav class="dd-container article-post-navigation" aria-label="<?php echo esc_attr(donut_design_text('مطالب مجاور', 'Adjacent articles')); ?>">
                <?php if ($previous_article) : ?>
                    <a class="article-post-navigation__item article-post-navigation__item--previous" href="<?php echo esc_url(get_permalink($previous_article)); ?>">
                        <span class="article-post-navigation__label"><?php echo esc_html(donut_design_text('مقاله قبلی', 'Previous article')); ?></span>
                        <span class="article-post-navigation__title"><?php echo esc_html(get_the_title($previous_article)); ?></span>
                        <span class="article-post-navigation__arrow" aria-hidden="true"><?php echo $is_rtl ? '→' : '←'; ?></span>
                    </a>
                <?php endif; ?>
                <?php if ($next_article) : ?>
                    <a class="article-post-navigation__item article-post-navigation__item--next" href="<?php echo esc_url(get_permalink($next_article)); ?>">
                        <span class="article-post-navigation__label"><?php echo esc_html(donut_design_text('مقاله بعدی', 'Next article')); ?></span>
                        <span class="article-post-navigation__title"><?php echo esc_html(get_the_title($next_article)); ?></span>
                        <span class="article-post-navigation__arrow" aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span>
                    </a>
                <?php endif; ?>
            </nav>
        <?php endif; ?>

        <?php if ($related_articles->have_posts()) : ?>
            <section class="dd-container article-related" aria-labelledby="article-related-title">
                <div class="article-related__heading">
                    <div>
                        <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('برای ادامه مسیر', 'KEEP EXPLORING')); ?></p>
                        <h2 class="dd-heading-2" id="article-related-title"><?php echo esc_html(donut_design_text('مطالب مرتبط', 'Related articles')); ?></h2>
                    </div>
                    <a class="dd-text-link" href="<?php echo esc_url(donut_design_page_url('insights')); ?>">
                        <?php echo esc_html(donut_design_text('همه مقالات', 'All insights')); ?>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>

                <div class="article-related__grid">
                    <?php while ($related_articles->have_posts()) : $related_articles->the_post(); ?>
                        <article <?php post_class('article-related-card dd-card'); ?>>
                            <a class="article-related-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(sprintf(donut_design_text('خواندن: %s', 'Read: %s'), get_the_title())); ?>">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large', ['class' => 'article-related-card__image', 'loading' => 'lazy', 'decoding' => 'async']); ?>
                                <?php else : ?>
                                    <span class="article-related-card__placeholder" aria-hidden="true">✳</span>
                                <?php endif; ?>
                            </a>
                            <div class="article-related-card__body">
                                <time class="dd-meta" datetime="<?php echo esc_attr(get_the_date(DATE_W3C)); ?>"><?php echo esc_html(get_the_date()); ?></time>
                                <h3 class="dd-heading-3"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                                <a class="dd-text-link" href="<?php the_permalink(); ?>">
                                    <?php echo esc_html(donut_design_text('ادامه مطلب', 'Read article')); ?>
                                    <span aria-hidden="true">↗</span>
                                </a>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>
            </section>
            <?php wp_reset_postdata(); ?>
        <?php endif; ?>
    </main>

<?php
endwhile;

get_footer();
