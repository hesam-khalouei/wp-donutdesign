<!-- 
<?php get_header(); ?>

<main id="main-content" class="inner-page services-page">
    <section class="page-hero section-pad">
        <div class="container">
            <span class="eyebrow">
                <?php echo esc_html(donut_design_text('توانمندی‌های دونات', 'WHAT WE DO')); ?>
            </span>
            <h1>
                <?php echo esc_html(donut_design_text('خدماتی برای ساختن آینده.', 'Services designed to move ideas forward.')); ?>
            </h1>
        </div>
    </section>

    <section class="section-pad">
        <div class="container">
            <div class="service-grid">
                <?php if (have_posts()) : ?>
                    <?php while (have_posts()) : the_post(); ?>
                        <article <?php post_class('service-card reveal'); ?>>
                            <a class="service-card-link" href="<?php the_permalink(); ?>">

                                <span class="service-index">
                                    <?php echo esc_html(str_pad((string) get_the_ID(), 2, '0', STR_PAD_LEFT)); ?>
                                </span>

                                <?php if (has_post_thumbnail()) : ?>
                                    <div class="service-card-image">
                                        <?php
                                        the_post_thumbnail('large', [
                                            'loading' => 'lazy',
                                            'alt' => esc_attr(get_the_title())
                                        ]);
                                        ?>
                                    </div>
                                <?php else : ?>
                                    <span class="service-icon">✳</span>
                                <?php endif; ?>

                                <h3><?php the_title(); ?></h3>

                                <p>
                                    <?php
                                    echo esc_html(
                                        get_post_meta(get_the_ID(), '_service_short_description', true)
                                        ?: get_the_excerpt()
                                    );
                                    ?>
                                </p>

                                <span class="card-arrow">↗</span>
                            </a>
                        </article>
                    <?php endwhile; ?>
                <?php endif; ?>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?> -->
