<?php get_header();
while (have_posts()): the_post();
    $gallery = get_post_meta(get_the_ID(), '_project_gallery', true);
    if (!is_array($gallery)) $gallery = [];
    $related = get_post_meta(get_the_ID(), '_project_related_services', true);
    if (!is_array($related)) $related = [];
?>
    <main id="main-content" class="inner-page single-project">
        <section class="single-hero dd-page-intro py-section-y">
            <div class="dd-container"><a class="dd-text-link mb-8" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">← <?php echo esc_html(donut_design_text('بازگشت به پروژه‌ها', 'Back to work')); ?></a><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('مطالعه موردی', 'PROJECT CASE STUDY')); ?></span>
                <h1 class="dd-display max-w-[16ch]"><?php the_title(); ?></h1><?php if (has_excerpt()): ?><p class="single-intro dd-copy mt-6 max-w-2xl"><?php the_excerpt(); ?></p><?php endif; ?><div class="project-facts">
                    <div><span><?php echo esc_html(donut_design_text('مشتری', 'Client')); ?></span><strong><?php echo esc_html(get_post_meta(get_the_ID(), '_project_client', true) ?: '—'); ?></strong></div>
                    <div><span><?php echo esc_html(donut_design_text('سال', 'Year')); ?></span><strong><?php echo esc_html(get_post_meta(get_the_ID(), '_project_year', true) ?: get_the_date('Y')); ?></strong></div>
                    <div><span><?php echo esc_html(donut_design_text('نقش ما', 'Our role')); ?></span><strong><?php echo esc_html(get_post_meta(get_the_ID(), '_project_role', true) ?: '—'); ?></strong></div>
                </div>
            </div>
        </section>
        <?php if (has_post_thumbnail()): ?><section class="dd-container project-cover"><?php the_post_thumbnail('full', ['loading' => 'eager']); ?></section><?php endif; ?>
        <?php $video_url = get_post_meta(get_the_ID(), '_project_video_url', true);
        if ($video_url) : $video_embed = wp_oembed_get($video_url); ?><section class="dd-container project-video"><?php if ($video_embed) {
                                                                                                                                                                                                echo $video_embed;
                                                                                                                                                                                            } else { ?><a class="dd-text-link" href="<?php echo esc_url($video_url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(donut_design_text('مشاهده ویدئوی پروژه', 'Watch project video')); ?> ↗</a><?php } ?></section><?php endif; ?>
        <section class="py-section-y">
            <div class="dd-container case-content">
                <div class="case-sidebar"><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('درباره پروژه', 'THE PROJECT')); ?></span><?php $url = get_post_meta(get_the_ID(), '_project_live_url', true);
                                                                                                                                                if ($url): ?><a class="dd-text-link" href="<?php echo esc_url($url); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html(donut_design_text('مشاهده پروژه زنده', 'Visit live project')); ?> ↗</a><?php endif; ?></div>
                <div class="case-main dd-prose"><?php if (get_post_meta(get_the_ID(), '_project_challenge', true)): ?><h2><?php echo esc_html(donut_design_text('چالش', 'The challenge')); ?></h2>
                        <p><?php echo nl2br(esc_html(get_post_meta(get_the_ID(), '_project_challenge', true))); ?></p><?php endif; ?><?php if (get_post_meta(get_the_ID(), '_project_solution', true)): ?><h2><?php echo esc_html(donut_design_text('راهکار', 'The solution')); ?></h2>
                        <p><?php echo nl2br(esc_html(get_post_meta(get_the_ID(), '_project_solution', true))); ?></p><?php endif; ?><?php if (get_post_meta(get_the_ID(), '_project_result', true)): ?><h2><?php echo esc_html(donut_design_text('نتیجه', 'The outcome')); ?></h2>
                        <p><?php echo nl2br(esc_html(get_post_meta(get_the_ID(), '_project_result', true))); ?></p><?php endif; ?><div class="entry-content"><?php the_content(); ?></div>
                </div>
            </div>
        </section>
        <?php if ($gallery): ?><section class="py-section-y gallery-section">
                <div class="dd-container">
                    <div class="section-heading">
                        <div><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('جزئیات بیشتر', 'MORE DETAILS')); ?></span>
                            <h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('نگاهی نزدیک‌تر.', 'A closer look.')); ?></h2>
                        </div>
                    </div>
                    <div class="project-gallery"><?php foreach ($gallery as $image_id): $full = wp_get_attachment_image_url($image_id, 'full');
                                                        if (!$full) continue; ?><button class="gallery-item dd-media-trigger" type="button" data-lightbox-src="<?php echo esc_url($full); ?>" aria-label="<?php echo esc_attr(donut_design_text('نمایش تصویر بزرگ', 'View image')); ?>"><?php echo wp_get_attachment_image($image_id, 'large', ['loading' => 'lazy']); ?></button><?php endforeach; ?></div>
                </div>
            </section><?php endif; ?>
        <?php if ($related) : ?>
            <section class="py-section-y related-section">
                <div class="dd-container">

                    <span class="dd-section-eyebrow">
                        <?php echo esc_html(donut_design_text('خدمات مرتبط', 'RELATED SERVICES')); ?>
                    </span>

                    <div class="service-grid">

                        <?php foreach ($related as $service_id) :
                            if (get_post_status($service_id) !== 'publish') {
                                continue;
                            }
                        ?>

                            <a class="service-card related-service-card dd-card dd-card--interactive flex flex-col gap-4 p-6"
                                href="<?php echo esc_url(get_permalink($service_id)); ?>">

                                <?php if (has_post_thumbnail($service_id)) : ?>
                                    <span class="related-service-image dd-card-media aspect-video rounded-control">
                                        <?php
                                        echo get_the_post_thumbnail(
                                            $service_id,
                                            'medium_large',
                                            [
                                                'loading' => 'lazy',
                                                'alt' => esc_attr(get_the_title($service_id)),
                                            ]
                                        );
                                        ?>
                                    </span>
                                <?php endif; ?>

                                <span class="service-icon grid size-11 place-items-center rounded-control bg-brand/10 text-2xl text-brand" aria-hidden="true">✳</span>

                                <h3 class="dd-heading-3"><?php echo esc_html(get_the_title($service_id)); ?></h3>

                                <span class="card-arrow">↗</span>

                            </a>

                        <?php endforeach; ?>

                    </div>
                </div>
            </section>
        <?php endif; ?>
        <section class="py-section-y">
            <div class="dd-container cta-panel rounded-panel p-8 md:p-16"><span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('پروژه بعدی می‌تواند مال شما باشد', 'YOUR PROJECT COULD BE NEXT')); ?></span>
                <h2 class="dd-heading-1 mt-6 mb-4"><?php echo esc_html(donut_design_text('با هم شروع کنیم؟', 'Shall we start?')); ?></h2><a class="dd-button dd-button--primary" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>"><?php echo esc_html(donut_design_text('شروع گفتگو', 'Start a conversation')); ?> ↗</a>
            </div>
        </section>
    </main><?php endwhile;
        get_footer(); ?>