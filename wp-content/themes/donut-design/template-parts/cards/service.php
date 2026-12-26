
<?php
/**
 * Service card template.
 */
?>

<article <?php post_class('service-card dd-card dd-card--interactive overflow-hidden reveal'); ?>>

    <a class="service-card-link dd-card-link flex h-full flex-col" href="<?php the_permalink(); ?>">

        <?php if (has_post_thumbnail()) : ?>
            <div class="service-card-image dd-card-media aspect-video">
                <?php
                the_post_thumbnail('large', [
                    'loading' => 'lazy',
                    'alt'     => esc_attr(get_the_title()),
                ]);
                ?>
            </div>
        <?php endif; ?>

        <div class="service-card-content flex flex-1 flex-col p-6 md:p-7">
        <span class="service-index dd-meta">
            <?php echo esc_html(str_pad((string) get_the_ID(), 2, '0', STR_PAD_LEFT)); ?>
        </span>

        <span class="service-icon mb-5 mt-7 grid size-11 place-items-center rounded-control bg-brand/10 text-2xl text-brand" aria-hidden="true">✳</span>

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
