<article <?php post_class('service-card reveal'); ?>>
    <a class="service-card-link" href="<?php the_permalink(); ?>">
        <span class="service-index">
            <?php echo esc_html(str_pad((string) get_the_ID(), 2, '0', STR_PAD_LEFT)); ?>
        </span>

        <span class="service-icon">✳</span>

        <h3><?php the_title(); ?></h3>

        <p>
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