<?php
/**
 * Donut Design — Single project case study.
 * Dynamic content is sourced from the Project post and its custom fields.
 */
get_header();
while (have_posts()) :
    the_post();
    $id = get_the_ID();
    $client = get_post_meta($id, '_project_client', true);
    $year = get_post_meta($id, '_project_year', true);
    $role = get_post_meta($id, '_project_role', true);
    $live_url = get_post_meta($id, '_project_live_url', true);
    $challenge = get_post_meta($id, '_project_challenge', true);
    $case_sections = get_post_meta($id, '_project_case_sections', true);
    $case_sections = is_array($case_sections) ? array_values(array_filter($case_sections, 'is_array')) : [];

    $solution = get_post_meta($id, '_project_solution', true);
    $outcome = get_post_meta($id, '_project_result', true);
    $video_url = get_post_meta($id, '_project_video_url', true);
    $gallery_ids = get_post_meta($id, '_project_gallery', true);
    $gallery_ids = is_array($gallery_ids) ? array_values(array_unique(array_filter(array_map('absint', $gallery_ids)))) : [];
    $gallery = [];
    foreach ($gallery_ids as $gallery_image_id) {
        $full_image_url = wp_get_attachment_image_url($gallery_image_id, 'full');
        if (!$full_image_url) continue;
        $gallery[] = ['id' => $gallery_image_id, 'full_url' => $full_image_url];
    }
    $related = get_post_meta($id, '_project_related_services', true);
    $related = is_array($related) ? array_values(array_filter(array_map('absint', $related))) : [];
    $terms = get_the_terms($id, 'project_category');
    if (is_wp_error($terms) || !is_array($terms)) $terms = [];
    $video_embed = $video_url ? wp_oembed_get($video_url) : false;
    $content = trim(get_the_content());
?>
<main id="main-content" class="inner-page single-project-page">
    <section class="project-detail-hero dd-page-intro">
        <div class="dd-container project-detail-hero__inner">
            <a class="project-back-link" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
                <span aria-hidden="true"><?php echo is_rtl() ? '→' : '←'; ?></span>
                <?php echo esc_html(donut_design_text('بازگشت به پروژه‌ها', 'Back to selected work')); ?>
            </a>
            <div class="project-detail-hero__content">
                <div class="project-detail-hero__main">
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('مطالعه موردی', 'PROJECT CASE STUDY')); ?></span>
                    <?php if ($terms) : ?><div class="project-detail-categories"><?php foreach (array_slice($terms, 0, 3) as $term) : ?><span><?php echo esc_html($term->name); ?></span><?php endforeach; ?></div><?php endif; ?>
                    <h1 class="project-detail-title"><?php the_title(); ?></h1>
                    <?php if (has_excerpt()) : ?><p class="project-detail-intro"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
                </div>
            </div>
        </div>
    </section>

    <section class="dd-container project-cover-section">
            <aside class="project-facts" aria-label="<?php echo esc_attr(donut_design_text('اطلاعات پروژه', 'Project overview')); ?>">
                <?php foreach ([
                    'client' => ['fa' => 'مشتری', 'en' => 'CLIENT', 'value' => $client],
                    'year' => ['fa' => 'سال', 'en' => 'YEAR', 'value' => $year],
                    'role' => ['fa' => 'نقش دونات', 'en' => 'OUR ROLE', 'value' => $role],
                ] as $fact) : if (!$fact['value']) continue; ?>
                    <div class="project-fact"><span><?php echo esc_html(donut_design_text($fact['fa'], $fact['en'])); ?></span><strong><?php echo esc_html($fact['value']); ?></strong></div>
                <?php endforeach; ?>
                <?php if ($live_url) : ?><a class="project-live-link" href="<?php echo esc_url($live_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(donut_design_text('مشاهده پروژه زنده', 'Visit live project')); ?><span aria-hidden="true">↗</span></a><?php endif; ?>
            </aside>

        <?php if (has_post_thumbnail()) : ?>
            <figure class="project-cover"><?php the_post_thumbnail('full', ['class' => 'project-cover__image', 'loading' => 'eager', 'fetchpriority' => 'high', 'data-lightbox-src' => wp_get_attachment_image_url(get_post_thumbnail_id($id), 'full'), 'data-lightbox-alt' => get_the_title($id)]); ?></figure>
        <?php else : ?>
            <div class="project-cover project-cover--placeholder" aria-hidden="true"><span class="project-cover__orbit project-cover__orbit--one"></span><span class="project-cover__orbit project-cover__orbit--two"></span><span class="project-cover__mark">d.</span></div>
        <?php endif; ?>
    </section>

    <?php if ($video_url) : ?><section class="dd-container project-video-section"><div class="project-video">
        <?php if ($video_embed) : echo $video_embed; else : ?><a class="dd-button dd-button--secondary" href="<?php echo esc_url($video_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(donut_design_text('تماشای ویدئوی پروژه', 'Watch project video')); ?> ↗</a><?php endif; ?>
    </div></section><?php endif; ?>

    <?php if ($case_sections || $challenge || $solution || $outcome || $content) : ?>
    <section class="project-story-section dd-section">
        <div class="dd-container project-story-layout">
            <aside class="project-story-aside"><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('از مسئله تا نتیجه', 'THE THINKING')); ?></span><h2><?php echo esc_html(donut_design_text('پشت هر تصمیم، یک دلیل.', 'Every decision has a reason.')); ?></h2><p><?php echo esc_html(donut_design_text('نگاهی به مسیر شکل‌گیری این تجربه؛ از مسئله‌ای که باید حل می‌شد تا راهکاری که ساخته شد.', 'A closer look at the thinking behind the work, from the challenge to the solution.')); ?></p></aside>
            <div class="project-story-content dd-prose">
                <?php if ($case_sections) : ?>
                    <?php foreach ($case_sections as $index => $section) :
                        $section_title = isset($section['title']) ? trim($section['title']) : '';
                        $section_body = isset($section['body']) ? trim($section['body']) : '';
                        $section_image = isset($section['image']) ? absint($section['image']) : 0;
                        if ($section_title === '' && $section_body === '' && !$section_image) continue;
                    ?>
                        <article class="project-story-block project-story-block--custom">
                            <span class="project-story-index"><?php echo esc_html(sprintf('%02d', $index + 1)); ?></span>
                            <div class="project-story-block__body">
                                <?php if ($section_title !== '') : ?><h3><?php echo esc_html($section_title); ?></h3><?php endif; ?>
                                <?php if ($section_body !== '') : ?><div class="project-story-block__description"><?php echo wpautop(esc_html($section_body)); ?></div><?php endif; ?>
                                <?php if ($section_image && wp_attachment_is_image($section_image)) : ?>
                                    <figure class="project-story-block__image"><?php echo wp_get_attachment_image($section_image, 'large', false, ['loading' => 'lazy', 'data-lightbox-src' => wp_get_attachment_image_url($section_image, 'full'), 'data-lightbox-alt' => get_post_meta($section_image, '_wp_attachment_image_alt', true) ?: get_the_title($id)]); ?></figure>
                                <?php endif; ?>
                            </div>
                        </article>
                    <?php endforeach; ?>
                <?php else : ?>
                    <?php $index = 0; foreach ([
                        ['value' => $challenge, 'fa' => 'چالش', 'en' => 'The challenge'],
                        ['value' => $solution, 'fa' => 'راهکار', 'en' => 'The solution'],
                        ['value' => $outcome, 'fa' => 'نتیجه', 'en' => 'The outcome'],
                    ] as $story) : if (!$story['value']) continue; $index++; ?>
                        <section class="project-story-block"><span class="project-story-index"><?php echo esc_html(sprintf('%02d', $index)); ?></span><div><h3><?php echo esc_html(donut_design_text($story['fa'], $story['en'])); ?></h3><?php echo wpautop(esc_html($story['value'])); ?></div></section>
                    <?php endforeach; ?>
                <?php endif; ?>
                <?php if ($content) : ?><div class="project-editorial-content"><?php the_content(); ?></div><?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($gallery) : ?>
    <section class="project-gallery-section dd-section"><div class="dd-container">
        <div class="project-section-heading"><div><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('جزئیات و اجرا', 'IN THE DETAILS')); ?></span><h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('نگاهی نزدیک‌تر.', 'A closer look.')); ?></h2></div><span class="project-gallery-count"><?php echo esc_html(sprintf('%02d', count($gallery))); ?> <?php echo esc_html(donut_design_text('تصویر', 'IMAGES')); ?></span></div>
        <div class="project-gallery"><?php foreach ($gallery as $i => $gallery_image) : $image_id = $gallery_image['id']; ?>
            <button class="project-gallery-item dd-media-trigger" type="button" data-lightbox-src="<?php echo esc_url($gallery_image['full_url']); ?>" data-lightbox-alt="<?php echo esc_attr(get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: get_the_title($id)); ?>" aria-label="<?php echo esc_attr(sprintf(donut_design_text('نمایش تصویر %d در اندازه بزرگ', 'View image %d'), $i + 1)); ?>"><?php echo wp_get_attachment_image($image_id, 'large', false, ['loading' => 'lazy', 'decoding' => 'async', 'alt' => get_post_meta($image_id, '_wp_attachment_image_alt', true) ?: sprintf(donut_design_text('تصویر پروژه %s', 'Project image: %s'), get_the_title($id))]); ?><span class="project-gallery-item__zoom" aria-hidden="true">↗</span></button>
        <?php endforeach; ?></div>
    </div></section>
    <?php endif; ?>

    <?php
    $visible_services = [];
    foreach ($related as $service_id) {
        if (get_post_type($service_id) !== 'service' || get_post_status($service_id) !== 'publish') continue;
        if (function_exists('pll_get_post')) {
            $translated = pll_get_post($service_id);
            if ($translated && get_post_status($translated) === 'publish') $service_id = $translated;
        }
        $visible_services[$service_id] = $service_id;
    }
    if ($visible_services) :
    ?>
    <section class="project-related-section dd-section"><div class="dd-container">
        <div class="project-section-heading"><div><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('توانمندی‌های به‌کاررفته', 'WHAT MADE IT HAPPEN')); ?></span><h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('خدمات مرتبط', 'Related services')); ?></h2></div><a class="dd-text-link" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>"><?php echo esc_html(donut_design_text('همه خدمات', 'Explore all services')); ?> ↗</a></div>
        <div class="project-related-grid"><?php foreach ($visible_services as $service_id) : ?>
            <a class="project-related-card dd-card" href="<?php echo esc_url(get_permalink($service_id)); ?>"><span class="project-related-card__media"><?php if (has_post_thumbnail($service_id)) : echo get_the_post_thumbnail($service_id, 'medium_large', ['loading' => 'lazy', 'alt' => esc_attr(get_the_title($service_id))]); else : ?><span class="project-related-card__symbol" aria-hidden="true">✳</span><?php endif; ?></span><span class="project-related-card__title"><?php echo esc_html(get_the_title($service_id)); ?></span><span class="project-related-card__arrow" aria-hidden="true">↗</span></a>
        <?php endforeach; ?></div>
    </div></section>
    <?php endif; ?>

    <?php
    // Find the next published project in the current language, then wrap to the
    // nearest previous project when this is the latest item.
    $next_project_args = [
        'post_type' => 'project',
        'post_status' => 'publish',
        'posts_per_page' => 1,
        'post__not_in' => [$id],
        'orderby' => 'date',
        'order' => 'ASC',
        'date_query' => [[
            'after' => get_post_field('post_date', $id),
            'inclusive' => false,
        ]],
        'no_found_rows' => true,
        'ignore_sticky_posts' => true,
    ];
    if (function_exists('pll_current_language')) {
        $current_language = pll_current_language('slug');
        if ($current_language) $next_project_args['lang'] = $current_language;
    }
    $next_project_query = new WP_Query($next_project_args);

    if (!$next_project_query->have_posts()) {
        unset($next_project_args['date_query']);
        $next_project_args['date_query'] = [[
            'before' => get_post_field('post_date', $id),
            'inclusive' => false,
        ]];
        $next_project_args['order'] = 'DESC';
        $next_project_query = new WP_Query($next_project_args);
    }

    if ($next_project_query->have_posts()) :
        $next_project_query->the_post();
        $next_project_id = get_the_ID();
        $next_project_terms = get_the_terms($next_project_id, 'project_category');
        if (is_wp_error($next_project_terms) || !is_array($next_project_terms)) $next_project_terms = [];
    ?>
    <section class="project-next-section dd-section" aria-labelledby="project-next-title">
        <div class="dd-container">
            <div class="project-next-heading">
                <div>
                    <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('ادامه مسیر', 'KEEP EXPLORING')); ?></span>
                    <h2 id="project-next-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('پروژه بعدی', 'Next project')); ?></h2>
                </div>
                <span class="project-next-count"><?php echo esc_html(donut_design_text('یک نگاه دیگر به کارهای ما', 'ANOTHER PROJECT TO EXPLORE')); ?></span>
            </div>

            <a class="project-next-card" href="<?php the_permalink(); ?>">
                <span class="project-next-card__media">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['loading' => 'lazy', 'alt' => esc_attr(get_the_title())]); ?>
                    <?php else : ?>
                        <span class="project-next-card__placeholder" aria-hidden="true"><span>d.</span></span>
                    <?php endif; ?>
                </span>
                <span class="project-next-card__content">
                    <?php if ($next_project_terms) : ?>
                        <span class="project-next-card__categories">
                            <?php foreach (array_slice($next_project_terms, 0, 2) as $next_term) : ?>
                                <span><?php echo esc_html($next_term->name); ?></span>
                            <?php endforeach; ?>
                        </span>
                    <?php endif; ?>
                    <span class="project-next-card__title"><?php the_title(); ?></span>
                    <?php if (has_excerpt()) : ?><span class="project-next-card__excerpt"><?php echo esc_html(get_the_excerpt()); ?></span><?php endif; ?>
                    <span class="project-next-card__link"><?php echo esc_html(donut_design_text('مشاهده مطالعه موردی', 'Explore case study')); ?><span aria-hidden="true">↗</span></span>
                </span>
            </a>
        </div>
    </section>
    <?php
        wp_reset_postdata();
    endif;
    ?>
</main>
<?php endwhile; get_footer();