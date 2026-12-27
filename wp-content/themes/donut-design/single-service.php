
<?php
get_header();

while (have_posts()) :
    the_post();

    $benefits = get_post_meta(get_the_ID(), '_service_benefits', true);
    $process = get_post_meta(get_the_ID(), '_service_process', true);
    $deliverables = get_post_meta(get_the_ID(), '_service_deliverables', true);
    $faq = get_post_meta(get_the_ID(), '_service_faq', true);
    $related = get_post_meta(get_the_ID(), '_service_related_projects', true);

    if (!is_array($related)) {
        $related = [];
    }
?>

<main id="main-content" class="inner-page">

    <section class="page-hero dd-page-intro py-section-y service-single-hero">
        <div class="dd-container">

            <a class="dd-text-link mb-8" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                ← <?php echo esc_html(donut_design_text('همه خدمات', 'All services')); ?>
            </a>

            <span class="dd-section-eyebrow">
                <?php echo esc_html(donut_design_text('خدمت دونات', 'DONUT SERVICE')); ?>
            </span>

            <h1 class="dd-display max-w-[16ch]"><?php the_title(); ?></h1>

            <?php
            $subtitle = get_post_meta(get_the_ID(), '_service_subtitle', true);
            if ($subtitle) :
            ?>
                <p class="single-intro dd-copy mt-6 max-w-2xl"><?php echo esc_html($subtitle); ?></p>
            <?php endif; ?>

            <?php if (has_excerpt()) : ?>
                <p class="dd-copy mt-4 max-w-2xl"><?php the_excerpt(); ?></p>
            <?php endif; ?>

            <a class="dd-button dd-button--primary mt-7" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                <?php echo esc_html(donut_design_text('برای این خدمت درخواست بدهید', 'Start a conversation')); ?> ↗
            </a>

        </div>
    </section>

    <?php if (has_post_thumbnail()) : ?>
        <section class="py-section-y service-featured-media">
            <div class="dd-container">
                <div class="service-featured-image">
                    <?php
                    the_post_thumbnail('large', [
                        'loading' => 'eager',
                        'alt' => esc_attr(get_the_title())
                    ]);
                    ?>
                </div>
            </div>
        </section>
    <?php endif; ?>

    <section class="py-section-y">
        <div class="dd-container service-detail-layout">

            <div class="service-detail-main dd-prose">

                <div class="entry-content">
                    <?php the_content(); ?>
                </div>

                <?php if ($benefits) : ?>
                    <h2>
                        <?php echo esc_html(donut_design_text('این خدمت چه ارزشی ایجاد می‌کند؟', 'What this service makes possible')); ?>
                    </h2>
                    <div class="prose-list">
                        <?php echo wpautop(esc_html($benefits)); ?>
                    </div>
                <?php endif; ?>

                <?php if ($deliverables) : ?>
                    <h2>
                        <?php echo esc_html(donut_design_text('خروجی‌های پروژه', 'What you’ll receive')); ?>
                    </h2>
                    <div class="prose-list">
                        <?php echo wpautop(esc_html($deliverables)); ?>
                    </div>
                <?php endif; ?>

            </div>

            <aside class="service-detail-aside dd-surface p-7">

                <span class="dd-section-eyebrow">
                    <?php echo esc_html(donut_design_text('مراحل همکاری', 'THE PROCESS')); ?>
                </span>

                <div class="dd-prose">
                    <?php
                    echo $process
                        ? wpautop(esc_html($process))
                        : '<p>' . esc_html(donut_design_text('شناخت، تعریف مسیر، طراحی و تحویل.', 'Discover, define, design and deliver.')) . '</p>';
                    ?>
                </div>

                <a class="dd-text-link mt-6" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                    <?php echo esc_html(donut_design_text('درباره نیازتان صحبت کنیم', 'Tell us what you need')); ?> ↗
                </a>

            </aside>

        </div>
    </section>

    <?php
    if ($faq) :
        $faq_lines = array_filter(
            array_map('trim', preg_split('/\r\n|\r|\n/', $faq))
        );
    ?>
        <section class="py-section-y faq-section">
            <div class="dd-container faq-layout">

                <div>
                    <span class="dd-section-eyebrow">
                        <?php echo esc_html(donut_design_text('سؤالات پرتکرار', 'COMMON QUESTIONS')); ?>
                    </span>
                    <h2 class="dd-heading-2">
                        <?php echo esc_html(donut_design_text('سؤالی دارید؟', 'Questions?')); ?>
                    </h2>
                </div>

                <div class="faq-list">
                    <?php foreach ($faq_lines as $line) :
                        $parts = explode('|', $line, 2);
                    ?>
                        <details class="dd-accordion">
                            <summary>
                                <?php echo esc_html(trim($parts[0])); ?>
                                
                            </summary>
                            <div class="dd-accordion__content"><p class="dd-copy"><?php echo esc_html(trim($parts[1] ?? '')); ?></p></div>
                        </details>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
    <?php endif; ?>

    <?php if ($related) : ?>
        <section class="py-section-y">
            <div class="dd-container">

                <div class="section-heading">
                    <h2 class="dd-heading-2">
                        <?php echo esc_html(donut_design_text('پروژه‌های مرتبط', 'Related projects')); ?>
                    </h2>
                </div>

                <div class="project-grid">
                    <?php foreach ($related as $project_id) :
                        if (get_post_status($project_id) !== 'publish') {
                            continue;
                        }
                    ?>
                        <article class="project-card dd-card overflow-hidden">
                            <a class="project-image dd-card-media dd-card-link aspect-[1.42] rounded-control" href="<?php echo esc_url(get_permalink($project_id)); ?>">
                               <?php if (has_post_thumbnail($project_id)) : ?><?php echo get_the_post_thumbnail($project_id, 'medium_large', ['loading' => 'lazy', 'alt' => esc_attr(get_the_title($project_id))]); ?><?php else : ?><span class="image-placeholder"><b>d.</b></span><?php endif; ?>
                                <span class="image-arrow">↗</span>
                            </a>

                            <h3 class="dd-heading-3 m-0 p-6">
                                <a class="dd-card-link" href="<?php echo esc_url(get_permalink($project_id)); ?>">
                                    <?php echo esc_html(get_the_title($project_id)); ?>
                                </a>
                            </h3>
                        </article>
                    <?php endforeach; ?>
                </div>

            </div>
        </section>
    <?php endif; ?>

</main>

<?php
endwhile;

get_footer();
?>
