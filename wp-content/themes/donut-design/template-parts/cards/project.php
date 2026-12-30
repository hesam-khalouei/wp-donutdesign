<?php
$project_terms = get_the_terms(get_the_ID(), 'project_category');
if (is_wp_error($project_terms) || !is_array($project_terms)) {
    $project_terms = [];
}
$client = get_post_meta(get_the_ID(), '_project_client', true);
$year = get_post_meta(get_the_ID(), '_project_year', true);
?>
<article <?php post_class('projects-card dd-card'); ?>>
    <a class="projects-card__media" href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr(get_the_title()); ?>">
        <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', ['class' => 'projects-card__image', 'loading' => 'lazy', 'alt' => esc_attr(get_the_title())]); ?>
        <?php else : ?>
            <span class="projects-card__placeholder" aria-hidden="true"><span>d.</span></span>
        <?php endif; ?>
        <span class="projects-card__open" aria-hidden="true">↗</span>
    </a>
    <div class="projects-card__body">
        <?php if ($project_terms) : ?>
            <div class="projects-card__categories">
                <?php foreach (array_slice($project_terms, 0, 2) as $term) : ?>
                    <span><?php echo esc_html($term->name); ?></span>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
        <div class="projects-card__details">
            <div class="projects-card__copy">
                <h3 class="dd-heading-3 projects-card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                <?php if ($client) : ?><p class="dd-meta projects-card__client"><?php echo esc_html($client); ?></p><?php endif; ?>
            </div>
            <?php if ($year) : ?><span class="projects-card__year dd-meta"><?php echo esc_html($year); ?></span><?php endif; ?>
        </div>
    </div>
</article>
