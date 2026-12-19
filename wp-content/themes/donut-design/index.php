<?php get_header(); ?>
<main id="main-content" class="inner-page"><section class="section-pad"><div class="container article-grid"><?php if (have_posts()): while (have_posts()): the_post(); ?><article class="article-card"><h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2><p><?php echo esc_html(get_the_excerpt()); ?></p></article><?php endwhile; the_posts_pagination(); else: ?><p><?php echo esc_html(donut_design_text('محتوایی برای نمایش وجود ندارد.','Nothing to display yet.')); ?></p><?php endif; ?></div></section></main>
<?php get_footer(); ?>
