
<?php get_header(); ?>

<main id="main-content" class="inner-page">

    <section class="page-hero dd-page-intro py-section-y">
        <div class="dd-container">
            <span class="dd-section-eyebrow">
                <?php echo esc_html(donut_design_text('نمونه‌کارها', 'SELECTED WORK')); ?>
            </span>

            <h1 class="dd-display max-w-[16ch]">
                <?php echo wp_kses_post(donut_design_text('ایده‌هایی که<br>به تجربه تبدیل شدند.', 'Ideas turned<br>into experiences.')); ?>
            </h1>

            <p class="dd-copy mt-7 max-w-2xl">
                <?php echo esc_html(donut_design_text('منتخبی از پروژه‌هایی که با ترکیب استراتژی، خلاقیت و تکنولوژی شکل گرفته‌اند.', 'A selection of projects shaped by strategy, creativity and technology.')); ?>
            </p>
        </div>
    </section>

    <section class="py-section-y ">
        <div class="dd-container">

            <div class="mb-10 flex flex-wrap gap-2.5" data-project-filters>
                <button type="button" class="dd-filter" data-filter="all" aria-pressed="true">
                    <?php echo esc_html(donut_design_text('همه', 'All')); ?>
                </button>

                <?php
                $terms = get_terms([
                    'taxonomy'   => 'project_category',
                    'hide_empty' => true,
                ]);

                if (!is_wp_error($terms) && $terms) :
                    foreach ($terms as $term) :
                ?>
                    <button
                        type="button"
                        class="dd-filter"
                        aria-pressed="false"
                        data-filter="<?php echo esc_attr($term->slug); ?>"
                    >
                        <?php echo esc_html($term->name); ?>
                    </button>
                <?php
                    endforeach;
                endif;
                ?>
            </div>

            <div class="project-grid" data-project-grid>

                <?php if (have_posts()) : ?>

                    <?php while (have_posts()) : the_post(); ?>

                        <?php
                        get_template_part('template-parts/cards/project');
                        ?>

                    <?php endwhile; ?>

                <?php else : ?>

                    <div class="dd-card col-span-full p-10 text-center">
                        <span class="empty-icon">✳</span>

                        <h2 class="dd-heading-3">
                            <?php echo esc_html(donut_design_text('هنوز پروژه‌ای منتشر نشده است.', 'No projects published yet.')); ?>
                        </h2>

                        <p class="dd-copy mt-3">
                            <?php echo esc_html(donut_design_text('به‌زودی نمونه‌کارهای دونات را در این بخش می‌بینید.', 'Our selected work will be featured here soon.')); ?>
                        </p>
                    </div>

                <?php endif; ?>

            </div>

            <?php the_posts_pagination(); ?>

        </div>
    </section>

</main>

<?php get_footer(); ?>
