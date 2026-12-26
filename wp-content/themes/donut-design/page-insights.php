<?php
/**
 * Template Name: Donut Insights
 * Editorial listing built from the shared design system.
 */
get_header();

$articles = new WP_Query([
    'post_type'      => 'post',
    'post_status'    => 'publish',
    'posts_per_page' => 9,
]);

$lang = function_exists('pll_current_language')
    ? pll_current_language('slug')
    : substr(determine_locale(), 0, 2);

if (!in_array($lang, ['fa', 'ar', 'en'], true)) {
    $lang = 'en';
}

$is_rtl = $lang !== 'en';
$contact = function_exists('donut_design_page_url')
    ? donut_design_page_url('start-a-project')
    : home_url('/start-a-project/');
?>

<main id="main-content" class="dd-page <?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($lang); ?>">

    <header class="dd-container pt-28 pb-16 md:pt-40 md:pb-20">
        <div class="max-w-4xl">
            <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('یادداشت‌ها و ایده‌ها', 'Thoughts and ideas')); ?></p>
            <h1 class="dd-display max-w-[16ch]"><?php echo wp_kses_post(donut_design_text('فکرهایی برای<br><span class="text-brand">فردای بهتر.</span>', 'Ideas for<br><span class="text-brand">a better tomorrow.</span>')); ?></h1>
            <p class="dd-copy mt-7 max-w-3xl text-lg md:mt-9 md:text-xl"><?php echo esc_html(donut_design_text('نگاه‌ها، تجربه‌ها و آموخته‌های ما درباره طراحی، برند، محصول و فناوری.', 'Perspectives and lessons on design, brands, products and technology.')); ?></p>
        </div>
    </header>

    <section class="dd-container pb-20 md:pb-28">
        <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">
            <?php if ($articles->have_posts()) : ?>
                <?php while ($articles->have_posts()) : $articles->the_post(); ?>
                    <?php
                    $cats = get_the_category();
                    $is_lead = $articles->current_post === 0;
                    ?>
                    <article class="dd-card dd-card--interactive flex min-w-0 flex-col overflow-hidden <?php echo $is_lead ? 'sm:col-span-2 lg:col-span-3 lg:grid lg:grid-cols-2' : ''; ?>">
                        <a class="group relative block aspect-[4/3] overflow-hidden bg-surface-raised <?php echo $is_lead ? 'lg:aspect-auto lg:min-h-96' : ''; ?>" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                            <?php if (has_post_thumbnail()) : ?>
                                <?php the_post_thumbnail('large', ['loading' => 'lazy', 'class' => 'size-full object-cover transition-transform duration-500 group-hover:scale-[1.03]']); ?>
                            <?php else : ?>
                                <span class="grid size-full place-items-center text-5xl font-semibold text-brand" aria-hidden="true">✳</span>
                            <?php endif; ?>
                        </a>

                        <div class="flex min-w-0 flex-1 flex-col items-start gap-4 p-6 md:p-8">
                            <div class="flex flex-wrap items-center gap-x-4 gap-y-2">
                                <span class="dd-meta"><?php echo esc_html(get_the_date()); ?></span>
                                <?php if ($cats) : ?>
                                    <span class="dd-meta"><?php echo esc_html($cats[0]->name); ?></span>
                                <?php endif; ?>
                            </div>

                            <h2 class="<?php echo $is_lead ? 'dd-heading-2' : 'dd-heading-3'; ?>">
                                <a class="transition-colors hover:text-brand focus-visible:outline-2 focus-visible:outline-offset-4" href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                            </h2>

                            <p class="dd-copy"><?php echo esc_html(get_the_excerpt()); ?></p>

                            <a class="dd-text-link mt-auto" href="<?php the_permalink(); ?>">
                                <?php echo esc_html(donut_design_text('ادامه مطلب', 'Read article')); ?>
                                <span aria-hidden="true">↗</span>
                            </a>
                        </div>
                    </article>
                <?php endwhile; wp_reset_postdata(); ?>
            <?php else : ?>
                <div class="dd-card col-span-full px-6 py-16 text-center md:px-10">
                    <h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('یادداشت‌های دونات به‌زودی منتشر می‌شوند.', 'Fresh insights are coming soon.')); ?></h2>
                    <p class="dd-copy mx-auto mt-4 max-w-xl"><?php echo esc_html(donut_design_text('مقاله‌ها را از بخش نوشته‌ها در پیشخوان وردپرس اضافه کنید.', 'Publish articles from Posts in your WordPress dashboard.')); ?></p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <section class="dd-container pb-20 md:pb-28">
        <div class="dd-card bg-surface-raised p-7 md:p-12 lg:p-16">
            <p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('برای ساختن آماده‌اید؟', 'Ready to make something?')); ?></p>
            <div class="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-end">
                <h2 class="dd-heading-2 max-w-3xl"><?php echo esc_html(donut_design_text('چیزی برای ساختن دارید؟', 'Have something to build?')); ?></h2>
                <a class="dd-button dd-button--primary shrink-0" href="<?php echo esc_url($contact); ?>"><?php echo esc_html(donut_design_text('شروع گفتگو', 'Start a conversation')); ?><span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>

</main>

<?php get_footer(); ?>
