<?php
/**
 * Donut Design — Single Service detail page.
 *
 * Content is driven by the WordPress service post, its taxonomy and service
 * meta fields. Existing service meta remains compatible.
 */
get_header();

while (have_posts()) :
    the_post();

    $service_id = get_the_ID();
    $subtitle = trim((string) get_post_meta($service_id, '_service_subtitle', true));
    $short_description = trim((string) get_post_meta($service_id, '_service_short_description', true));
    $audience = trim((string) get_post_meta($service_id, '_service_audience', true));
    $scope = trim((string) get_post_meta($service_id, '_service_scope', true));
    $benefits = trim((string) get_post_meta($service_id, '_service_benefits', true));
    $process = trim((string) get_post_meta($service_id, '_service_process', true));
    $deliverables = trim((string) get_post_meta($service_id, '_service_deliverables', true));
    $faq = trim((string) get_post_meta($service_id, '_service_faq', true));
    $related = get_post_meta($service_id, '_service_related_projects', true);
    $service_terms = get_the_terms($service_id, 'service_category');

    if (!is_array($related)) {
        $related = [];
    }

    $related = array_values(array_filter(array_map('absint', $related), function ($project_id) {
        return get_post_type($project_id) === 'project' && get_post_status($project_id) === 'publish';
    }));

    // Keep the hero concise: use one lead paragraph, never subtitle + excerpt + short description together.
    $hero_intro = $short_description ?: ($subtitle ?: get_the_excerpt());
    $content_html = trim(get_the_content());
    $content_html = $content_html ? apply_filters('the_content', $content_html) : '';

    $parse_service_lines = function ($value) {
        return array_values(array_filter(array_map('trim', preg_split('/\r\n|\r|\n/', (string) $value))));
    };

    $faq_items = [];
    foreach ($parse_service_lines($faq) as $faq_line) {
        $faq_parts = explode('|', $faq_line, 2);
        $question = trim($faq_parts[0]);
        $answer = trim($faq_parts[1] ?? '');
        if ($question !== '' && $answer !== '') {
            $faq_items[] = ['question' => $question, 'answer' => $answer];
        }
    }

    $service_schema = [
        '@context' => 'https://schema.org',
        '@type' => 'Service',
        '@id' => get_permalink($service_id) . '#service',
        'name' => get_the_title(),
        'url' => get_permalink($service_id),
        'description' => wp_strip_all_tags($hero_intro ?: get_the_title()),
        'provider' => [
            '@type' => 'Organization',
            'name' => 'Donut Design',
            'url' => donut_design_home_url(),
        ],
    ];
    if (has_post_thumbnail($service_id)) {
        $service_schema['image'] = get_the_post_thumbnail_url($service_id, 'full');
    }
?>
<main id="main-content" class="inner-page single-service-page">

    <section class="service-detail-hero" aria-labelledby="service-detail-title">
        <div class="dd-container service-detail-hero__inner">
            <a class="service-back-link" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                <span aria-hidden="true"><?php echo is_rtl() ? '→' : '←'; ?></span>
                <?php echo esc_html(donut_design_text('همه خدمات', 'All services')); ?>
            </a>

            <div class="service-detail-hero__content">
                <div class="service-detail-hero__copy">
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('خدمت دونات', 'DONUT SERVICE')); ?></span>

                    <?php if (!empty($service_terms) && !is_wp_error($service_terms)) : ?>
                        <div class="service-detail-categories" aria-label="<?php echo esc_attr(donut_design_text('دسته‌بندی خدمت', 'Service categories')); ?>">
                            <?php foreach (array_slice($service_terms, 0, 3) as $term) : ?>
                                <span class="dd-badge"><?php echo esc_html($term->name); ?></span>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>

                    <h1 id="service-detail-title" class="service-detail-title"><?php the_title(); ?></h1>

                    <?php if ($hero_intro) : ?>
                        <p class="service-detail-intro dd-copy"><?php echo esc_html($hero_intro); ?></p>
                    <?php endif; ?>

                    <div class="service-detail-hero__actions">
                        <a class="dd-button dd-button--primary" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                            <?php echo esc_html(donut_design_text('شروع گفت‌وگو درباره این خدمت', 'Discuss this service')); ?>
                            <span aria-hidden="true">↗</span>
                        </a>
                        <?php if (!empty($related)) : ?>
                            <a class="dd-text-link" href="#service-related-work"><?php echo esc_html(donut_design_text('دیدن نمونه‌کارهای مرتبط', 'Explore related work')); ?></a>
                        <?php endif; ?>
                    </div>
                </div>


            </div>
                <div class="service-detail-hero__visual" aria-hidden="true">
                    <?php if (has_post_thumbnail($service_id)) : ?>
                        <div class="service-detail-hero__image">
                            <?php the_post_thumbnail('full', ['loading' => 'eager', 'alt' => '']); ?>
                        </div>
                    <?php else : ?>
                        <div class="service-detail-hero__art">
                            <span class="service-detail-orbit service-detail-orbit--one"></span>
                            <span class="service-detail-orbit service-detail-orbit--two"></span>
                            <span class="service-detail-orbit service-detail-orbit--three"></span>
                            <span class="service-detail-art-mark">d.</span>
                        </div>
                    <?php endif; ?>
                    <span class="service-detail-hero__visual-caption"><?php echo esc_html(donut_design_text('استراتژی · طراحی · اجرا', 'STRATEGY · DESIGN · DELIVERY')); ?></span>
                </div>
        </div>
    </section>

    <?php if ($content_html) : ?>
        <section class="dd-section service-overview" aria-labelledby="service-overview-title">
            <div class="dd-container service-overview__layout">
                <div class="service-overview__heading">
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('درک مسئله', 'THE OPPORTUNITY')); ?></span>
                    <h2 id="service-overview-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('این خدمت چه مسئله‌ای را پوشش می‌دهد؟', 'What this service is designed to address')); ?></h2>
                </div>
                <div class="service-overview__body dd-prose"><?php echo $content_html; ?></div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($benefits || $scope) : ?>
        <section class="dd-section service-value-section" aria-labelledby="service-value-title">
            <div class="dd-container">
                <div class="dd-section-heading service-section-heading">
                    <div>
                        <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('ارزش و محدوده خدمت', 'VALUE & SCOPE')); ?></span>
                        <h2 id="service-value-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('چه چیزی را بهتر می‌کنیم؟', 'What this service helps improve')); ?></h2>
                    </div>
                </div>
                <div class="service-value-grid <?php echo ($benefits && $scope) ? 'service-value-grid--split' : 'service-value-grid--single'; ?>">
                    <?php if ($benefits) : ?>
                        <article class="service-info-panel service-info-panel--value">
                            <h3><?php echo esc_html(donut_design_text('ارزش برای کسب‌وکار', 'Business value')); ?></h3>
                            <ul class="service-check-list">
                                <?php foreach ($parse_service_lines($benefits) as $benefit) : ?>
                                    <li><span aria-hidden="true">↗</span><?php echo esc_html($benefit); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endif; ?>
                    <?php if ($scope) : ?>
                        <article class="service-info-panel">
                            <h3><?php echo esc_html(donut_design_text('محدوده همکاری', 'What we can work on')); ?></h3>
                            <ul class="service-check-list service-check-list--scope">
                                <?php foreach ($parse_service_lines($scope) as $scope_item) : ?>
                                    <li><span aria-hidden="true">＋</span><?php echo esc_html($scope_item); ?></li>
                                <?php endforeach; ?>
                            </ul>
                        </article>
                    <?php endif; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($deliverables) : ?>
        <section class="dd-section service-deliverables-section" aria-labelledby="service-deliverables-title">
            <div class="dd-container service-deliverables-layout">
                <div>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('خروجی‌های ملموس', 'TANGIBLE OUTPUTS')); ?></span>
                    <h2 id="service-deliverables-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('در پایان چه چیزی در اختیار شماست؟', 'What you’ll have in hand')); ?></h2>
                    <p class="dd-copy service-deliverables-note"><?php echo esc_html(donut_design_text('خروجی‌ها با توجه به دامنه و نیاز واقعی پروژه مشخص می‌شوند.', 'Deliverables are shaped around the actual needs and scope of each project.')); ?></p>
                </div>
                <ul class="service-deliverables-list">
                    <?php foreach ($parse_service_lines($deliverables) as $index => $deliverable) : ?>
                        <li><span class="service-deliverable-index"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span><span><?php echo esc_html($deliverable); ?></span><span class="service-deliverable-arrow" aria-hidden="true">↗</span></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($audience) : ?>
        <section class="dd-section service-audience-section" aria-labelledby="service-audience-title">
            <div class="dd-container service-audience-panel">
                <div>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('مناسب برای', 'A GOOD FIT FOR')); ?></span>
                    <h2 id="service-audience-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('این خدمت برای چه موقعیت‌هایی مناسب است؟', 'When this service is the right fit')); ?></h2>
                </div>
                <div class="dd-prose service-audience-copy"><?php echo wpautop(esc_html($audience)); ?></div>
            </div>
        </section>
    <?php endif; ?>

    <?php if ($process) : ?>
        <section class="dd-section service-process-section" aria-labelledby="service-process-title">
            <div class="dd-container">
                <div class="dd-section-heading service-section-heading">
                    <div>
                        <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('مسیر همکاری', 'HOW WE WORK')); ?></span>
                        <h2 id="service-process-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('قدم‌به‌قدم، با دید روشن.', 'A clear path, step by step.')); ?></h2>
                    </div>
                </div>
                <ol class="service-process-list">
                    <?php foreach ($parse_service_lines($process) as $index => $process_step) : ?>
                        <li><span class="service-process-number"><?php echo esc_html(str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT)); ?></span><div><h3><?php echo esc_html($process_step); ?></h3></div></li>
                    <?php endforeach; ?>
                </ol>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($related)) : ?>
        <section class="dd-section service-related-section" id="service-related-work" aria-labelledby="service-related-title">
            <div class="dd-container">
                <div class="dd-section-heading service-section-heading">
                    <div>
                        <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('از تجربه تا نتیجه', 'SELECTED WORK')); ?></span>
                        <h2 id="service-related-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('این تخصص در عمل', 'This expertise in practice')); ?></h2>
                    </div>
                    <a class="dd-text-link" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>"><?php echo esc_html(donut_design_text('همه پروژه‌ها', 'View all projects')); ?> ↗</a>
                </div>
                <div class="project-related-grid service-related-project-grid">
                    <?php foreach ($related as $project_id) : ?>
                        <a class="project-related-card dd-card" href="<?php echo esc_url(get_permalink($project_id)); ?>">
                            <span class="project-related-card__media">
                                <?php if (has_post_thumbnail($project_id)) : ?>
                                    <?php echo get_the_post_thumbnail($project_id, 'medium_large', ['loading' => 'lazy', 'alt' => esc_attr(get_the_title($project_id))]); ?>
                                <?php else : ?>
                                    <span class="project-related-card__symbol" aria-hidden="true">✳</span>
                                <?php endif; ?>
                            </span>
                            <span class="project-related-card__title"><?php echo esc_html(get_the_title($project_id)); ?></span>
                            <span class="project-related-card__arrow" aria-hidden="true">↗</span>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php if (!empty($faq_items)) : ?>
        <section class="dd-section service-faq-section" aria-labelledby="service-faq-title">
            <div class="dd-container service-faq-layout">
                <div class="service-faq-heading">
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('پیش از شروع', 'BEFORE WE BEGIN')); ?></span>
                    <h2 id="service-faq-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('پاسخ به سؤال‌های مهم', 'Answers to the important questions')); ?></h2>
                </div>
                <div class="service-faq-list">
                    <?php foreach ($faq_items as $faq_item) : ?>
                        <details class="dd-accordion">
                            <summary><?php echo esc_html($faq_item['question']); ?></summary>
                            <div class="dd-accordion__content"><p class="dd-copy"><?php echo esc_html($faq_item['answer']); ?></p></div>
                        </details>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <?php
    // Find the next published service in the current language; wrap to the previous one.
    $next_service_args = [
        'post_type' => 'service',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'post__not_in' => [$service_id],
        'orderby' => 'date',
        'order' => 'ASC',
        'date_query' => [[
            'after' => get_post_field('post_date', $service_id),
            'inclusive' => false,
        ]],
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
    ];
    if (function_exists('pll_current_language')) {
        $current_language = pll_current_language('slug');
        if ($current_language) $next_service_args['lang'] = $current_language;
    }
    $next_service_query = new WP_Query($next_service_args);
    if (!$next_service_query->have_posts()) {
        $next_service_args['date_query'] = [[
            'before' => get_post_field('post_date', $service_id),
            'inclusive' => false,
        ]];
        $next_service_args['order'] = 'DESC';
        $next_service_query = new WP_Query($next_service_args);
    }
    if ($next_service_query->have_posts()) :
        $next_service_query->the_post();
        $next_service_id = get_the_ID();
        $next_service_terms = get_the_terms($next_service_id, 'service_category');
        if (is_wp_error($next_service_terms) || !is_array($next_service_terms)) $next_service_terms = [];
    ?>
    <section class="service-next-section dd-section" aria-labelledby="service-next-title">
        <div class="dd-container">
            <div class="project-next-heading">
                <div>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('ادامه مسیر', 'KEEP EXPLORING')); ?></span>
                    <h2 id="service-next-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('خدمت بعدی', 'Next service')); ?></h2>
                </div>
                <span class="project-next-count"><?php echo esc_html(donut_design_text('یک نگاه دیگر به توانمندی‌های دونات', 'ANOTHER SERVICE TO EXPLORE')); ?></span>
            </div>
            <a class="project-next-card service-next-card" href="<?php the_permalink(); ?>">
                <span class="project-next-card__media">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['loading' => 'lazy', 'alt' => esc_attr(get_the_title())]); ?>
                    <?php else : ?>
                        <span class="project-next-card__placeholder" aria-hidden="true"><span>d.</span></span>
                    <?php endif; ?>
                </span>
                <span class="project-next-card__content">
                    <?php if ($next_service_terms) : ?>
                        <span class="project-next-card__categories">
                            <?php foreach (array_slice($next_service_terms, 0, 2) as $next_term) : ?>
                                <span><?php echo esc_html($next_term->name); ?></span>
                            <?php endforeach; ?>
                        </span>
                    <?php endif; ?>
                    <span class="project-next-card__title"><?php the_title(); ?></span>
                    <?php if (has_excerpt()) : ?><span class="project-next-card__excerpt"><?php echo esc_html(get_the_excerpt()); ?></span><?php endif; ?>
                    <span class="project-next-card__link"><?php echo esc_html(donut_design_text('مشاهده جزئیات خدمت', 'Explore service')); ?><span aria-hidden="true">↗</span></span>
                </span>
            </a>
        </div>
    </section>
    <?php wp_reset_postdata(); endif; ?>

</main>
<script type="application/ld+json"><?php echo wp_json_encode($service_schema, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?></script>
<?php
endwhile;
get_footer();
?>
