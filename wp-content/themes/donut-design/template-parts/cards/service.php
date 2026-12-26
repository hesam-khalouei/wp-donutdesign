
<?php
/**
 * Service card template.
 */
?>

<article <?php post_class('service-card dd-card dd-card--interactive reveal'); ?>>

    <a class="service-card-link" href="<?php the_permalink(); ?>">

        <?php if (has_post_thumbnail()) : ?>
            <div class="service-card-image">
                <?php
                the_post_thumbnail('large', [
                    'loading' => 'lazy',
                    'alt'     => esc_attr(get_the_title()),
                ]);
                ?>
            </div>
        <?php endif; ?>

        <span class="service-index dd-meta">
            <?php echo esc_html(str_pad((string) get_the_ID(), 2, '0', STR_PAD_LEFT)); ?>
        </span>

        <span class="service-icon" aria-hidden="true">✳</span>

        <h3 class="dd-heading-3"><?php the_title(); ?></h3>

        <p class="dd-copy">
            <?php
            $description = get_post_meta(get_the_ID(), '_service_short_description', true);

            if (empty($description)) {
                $description = get_the_excerpt();
            }

            echo esc_html($description);
            ?>
        </p>

    </a>

</article>
