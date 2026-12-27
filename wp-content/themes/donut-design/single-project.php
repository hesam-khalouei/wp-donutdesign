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
    $solution = get_post_meta($id, '_project_solution', true);
    $outcome = get_post_meta($id, '_project_result', true);
    $video_url = get_post_meta($id, '_project_video_url', true);
    $gallery = get_post_meta($id, '_project_gallery', true);
    $gallery = is_array($gallery) ? array_values(array_filter(array_map('absint', $gallery), 'wp_attachment_is_image')) : [];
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
            </div>
        </div>
    </section>

    <section class="dd-container project-cover-section">
        <?php if (has_post_thumbnail()) : ?>
            <figure class="project-cover"><?php the_post_thumbnail('full', ['class' => 'project-cover__image', 'loading' => 'eager', 'fetchpriority' => 'high']); ?></figure>
        <?php else : ?>
            <div class="project-cover project-cover--placeholder" aria-hidden="true"><span class="project-cover__orbit project-cover__orbit--one"></span><span class="project-cover__orbit project-cover__orbit--two"></span><span class="project-cover__mark">d.</span></div>
        <?php endif; ?>
    </section>

    <?php if ($video_url) : ?><section class="dd-container project-video-section"><div class="project-video">
        <?php if ($video_embed) : echo $video_embed; else : ?><a class="dd-button dd-button--secondary" href="<?php echo esc_url($video_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(donut_design_text('تماشای ویدئوی پروژه', 'Watch project video')); ?> ↗</a><?php endif; ?>
    </div></section><?php endif; ?>

    <?php if ($challenge || $solution || $outcome || $content) : ?>
    <section class="project-story-section dd-section">
        <div class="dd-container project-story-layout">
            <aside class="project-story-aside"><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('از مسئله تا نتیجه', 'THE THINKING')); ?></span><h2><?php echo esc_html(donut_design_text('پشت هر تصمیم، یک دلیل.', 'Every decision has a reason.')); ?></h2><p><?php echo esc_html(donut_design_text('نگاهی به مسیر شکل‌گیری این تجربه؛ از مسئله‌ای که باید حل می‌شد تا راهکاری که ساخته شد.', 'A closer look at the thinking behind the work, from the challenge to the solution.')); ?></p></aside>
            <div class="project-story-content dd-prose">
                <?php $index = 0; foreach ([
                    ['value' => $challenge, 'fa' => 'چالش', 'en' => 'The challenge'],
                    ['value' => $solution, 'fa' => 'راهکار', 'en' => 'The solution'],
                    ['value' => $outcome, 'fa' => 'نتیجه', 'en' => 'The outcome'],
                ] as $story) : if (!$story['value']) continue; $index++; ?>
                    <section class="project-story-block"><span class="project-story-index"><?php echo esc_html(sprintf('%02d', $index)); ?></span><div><h3><?php echo esc_html(donut_design_text($story['fa'], $story['en'])); ?></h3><?php echo wpautop(esc_html($story['value'])); ?></div></section>
                <?php endforeach; ?>
                <?php if ($content) : ?><div class="project-editorial-content"><?php the_content(); ?></div><?php endif; ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    <?php if ($gallery) : ?>
    <section class="project-gallery-section dd-section"><div class="dd-container">
        <div class="project-section-heading"><div><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('جزئیات و اجرا', 'IN THE DETAILS')); ?></span><h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('نگاهی نزدیک‌تر.', 'A closer look.')); ?></h2></div><span class="project-gallery-count"><?php echo esc_html(sprintf('%02d', count($gallery))); ?> <?php echo esc_html(donut_design_text('تصویر', 'IMAGES')); ?></span></div>
        <div class="project-gallery"><?php foreach ($gallery as $i => $image_id) : $full = wp_get_attachment_image_url($image_id, 'full'); if (!$full) continue; ?>
            <button class="project-gallery-item dd-media-trigger" type="button" data-lightbox-src="<?php echo esc_url($full); ?>" aria-label="<?php echo esc_attr(sprintf(donut_design_text('نمایش تصویر %d در اندازه بزرگ', 'View image %d'), $i + 1)); ?>"><?php echo wp_get_attachment_image($image_id, 'large', false, ['loading' => 'lazy']); ?><span class="project-gallery-item__zoom" aria-hidden="true">↗</span></button>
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

    <section class="project-next-section dd-section"><div class="dd-container"><div class="project-next-panel">
        <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('پروژه بعدی می‌تواند مال شما باشد', 'YOUR PROJECT COULD BE NEXT')); ?></span>
        <h2><?php echo esc_html(donut_design_text('ایده‌ای در ذهن دارید؟', 'Have something in mind?')); ?></h2>
        <p><?php echo esc_html(donut_design_text('بیایید درباره مسئله، هدف و مسیری که می‌توانیم با هم بسازیم صحبت کنیم.', 'Let’s talk about the challenge, the ambition and what we could create together.')); ?></p>
        <a class="dd-button dd-button--primary" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>"><?php echo esc_html(donut_design_text('شروع یک پروژه', 'Start a project')); ?> ↗</a>
    </div></div></section>
</main>
<?php endwhile; get_footer();