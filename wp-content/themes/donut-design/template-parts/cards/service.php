<?php
/**
 * Service card template.
 */
?>

<article <?php post_class('service-card dd-card dd-card--interactive'); ?>>

    <a class="service-card-link dd-card-link flex h-full flex-col" href="<?php the_permalink(); ?>">

        <div class="service-card-image dd-card-media aspect-video rounded-t-card<?php echo has_post_thumbnail() ? '' : ' service-card-image--placeholder'; ?>">
            <?php if (has_post_thumbnail()) : ?>
                <?php
                the_post_thumbnail('large', [
                    'loading' => 'lazy',
                    'alt'     => esc_attr(get_the_title()),
                ]);
                ?>
            <?php else : ?>
                <span class="service-card-placeholder-orb" aria-hidden="true"></span>
            <?php endif; ?>
        </div>

        <div class="service-card-content flex flex-1 flex-col p-6 md:p-7">
            <h3 class="dd-heading-3 mb-2"><?php the_title(); ?></h3>

            <p class="dd-copy mt-2 max-w-[34ch]">
                <?php
                $description = get_post_meta(get_the_ID(), '_service_short_description', true);

                if (empty($description)) {
                    $description = get_the_excerpt();
                }

                echo esc_html($description);
                ?>
            </p>
        </div>

    </a>

</article>
