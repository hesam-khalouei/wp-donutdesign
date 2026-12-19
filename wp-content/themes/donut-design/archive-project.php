<?php get_header(); ?>
<main id="main-content" class="inner-page">
<section class="page-hero section-pad"><div class="container"><span class="eyebrow"><?php echo esc_html(donut_design_text('نمونه‌کارها','SELECTED WORK')); ?></span><h1><?php echo wp_kses_post(donut_design_text('ایده‌هایی که<br>به تجربه تبدیل شدند.','Ideas turned<br>into experiences.')); ?></h1><p><?php echo esc_html(donut_design_text('منتخبی از پروژه‌هایی که با ترکیب استراتژی، خلاقیت و تکنولوژی شکل گرفته‌اند.','A selection of projects shaped by strategy, creativity and technology.')); ?></p></div></section>
<section class="section-pad listing-section"><div class="container">
<div class="filter-bar" data-project-filters>
<button class="filter-button is-active" data-filter="all" type="button"><?php echo esc_html(donut_design_text('همه','All')); ?></button>
<?php $terms = get_terms(['taxonomy' => 'project_category', 'hide_empty' => true]); if (!is_wp_error($terms) && $terms) { foreach ($terms as $term) { ?>
<button class="filter-button" data-filter="<?php echo esc_attr($term->slug); ?>" type="button"><?php echo esc_html($term->name); ?></button>
<?php } } ?>
</div>
<div class="project-grid" data-project-grid>
<?php if (have_posts()): while (have_posts()): the_post(); $slugs = wp_get_post_terms(get_the_ID(), 'project_category', ['fields' => 'slugs']); ?>
<article <?php post_class('project-card reveal'); ?> data-project-card data-categories="<?php echo esc_attr(implode(' ', $slugs)); ?>"><a class="project-image" href="<?php the_permalink(); ?>"><?php if (has_post_thumbnail()) { the_post_thumbnail('large', ['loading' => 'lazy']); } else { ?><span class="image-placeholder"><b>d.</b></span><?php } ?><span class="image-arrow">↗</span></a><div class="project-card-meta"><div><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html(get_the_excerpt()); ?></p></div><span class="project-year"><?php echo esc_html(get_post_meta(get_the_ID(), '_project_year', true)); ?></span></div></article>
<?php endwhile; else: ?><div class="empty-state"><span class="empty-icon">✳</span><h2><?php echo esc_html(donut_design_text('هنوز پروژه‌ای منتشر نشده است.','No projects published yet.')); ?></h2><p><?php echo esc_html(donut_design_text('به‌زودی نمونه‌کارهای دونات را در این بخش می‌بینید.','Our selected work will be featured here soon.')); ?></p></div><?php endif; ?>
</div><?php the_posts_pagination(); ?></div></section>
</main><?php get_footer(); ?>
