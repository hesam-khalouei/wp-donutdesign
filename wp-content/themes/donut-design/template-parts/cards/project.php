
<?php
$project_categories = wp_get_post_terms(
    get_the_ID(),
    'project_category',
    ['fields' => 'slugs']
);

if (is_wp_error($project_categories)) {
    $project_categories = [];
}
?>

<article
    <?php post_class('project-card dd-card dd-card--interactive overflow-hidden reveal'); ?>
    data-project-card
    data-categories="<?php echo esc_attr(implode(' ', $project_categories)); ?>"
>
    <a
        class="project-image"
        href="<?php the_permalink(); ?>"
        aria-label="<?php echo esc_attr(get_the_title()); ?>"
    >
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['loading' => 'lazy']); ?>
        <?php else : ?>
            <span class="image-placeholder"><b>d.</b></span>
        <?php endif; ?>

        <span class="image-arrow" aria-hidden="true">↗</span>
    </a>

    <div class="project-card-meta">
        <div class="project-card-info">
            <h3 class="dd-heading-3">
                <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
            </h3>

            <?php
            $client = get_post_meta(get_the_ID(), '_project_client', true);

            if ($client) :
            ?>
                <p class="dd-meta"><?php echo esc_html($client); ?></p>
            <?php endif; ?>
        </div>

        <?php
        $year = get_post_meta(get_the_ID(), '_project_year', true);

        if ($year) :
        ?>
            <span class="project-year dd-meta"><?php echo esc_html($year); ?></span>
        <?php endif; ?>
    </div>
</article>
