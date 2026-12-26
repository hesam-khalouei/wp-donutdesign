<?php get_header();
$articles = new WP_Query(['post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 9]);

$lang = function_exists('pll_current_language') ? pll_current_language('slug') : substr(determine_locale(), 0, 2);
$is_rtl = in_array($lang, ['fa', 'ar'], true);
$contact = function_exists('donut_design_page_url') ? donut_design_page_url('contact') : '';
$contact = $contact ?: home_url('/contact/');
?>
<style>
    #v3 .in-top {
        width: min(1280px, 100% - 48px);
        margin-inline: auto;
        padding: clamp(140px, 18vh, 210px) 0 72px
    }

    #v3 .in-top h1 {
        font-size: clamp(42px, 7vw, 108px);
        margin-bottom: 28px
    }

    #v3 .in-top em {
        font-style: normal;
        color: var(--acc)
    }

    #v3 .in-grid {
        width: min(1280px, 100% - 48px);
        margin: 0 auto 120px;
        display: grid;
        grid-template-columns: repeat(3, minmax(0, 1fr));
        gap: 24px
    }

    #v3 .in-card {
        display: flex;
        flex-direction: column;
        border-radius: 26px;
        overflow: hidden;
        background: var(--card);
        border: 1px solid var(--line);
        transition: border-color .3s
    }

    #v3 .in-card:hover {
        border-color: var(--acc)
    }

    #v3 .in-img {
        display: grid;
        place-items: center;
        aspect-ratio: 4/3;
        background: var(--bg2);
        overflow: hidden
    }

    #v3 .in-img img {
        width: 100%;
        height: 100%;
        object-fit: cover
    }

    #v3 .in-img b {
        font-size: 48px;
        color: var(--acc)
    }

    #v3 .in-txt {
        display: flex;
        flex-direction: column;
        align-items: flex-start;
        gap: 14px;
        padding: 28px;
        flex: 1
    }

    #v3 .in-meta {
        display: flex;
        flex-wrap: wrap;
        gap: 16px;
        font-size: 13px;
        color: var(--mute)
    }

    #v3 .in-card h2 {
        font-size: clamp(22px, 2.2vw, 30px);
        line-height: 1.25
    }

    #v3 .in-more {
        margin-top: auto;
        color: var(--acc);
        font-weight: 700
    }

    #v3 .in-card.is-lead {
        grid-column: 1/-1;
        flex-direction: row
    }

    #v3 .is-lead .in-img {
        width: 55%;
        min-height: 380px;
        aspect-ratio: auto
    }

    #v3 .is-lead .in-txt {
        justify-content: center;
        padding: clamp(28px, 4vw, 56px)
    }

    #v3 .is-lead h2 {
        font-size: clamp(30px, 4vw, 56px)
    }

    #v3 .is-lead .in-more {
        margin-top: 0
    }

    #v3 .in-empty {
        grid-column: 1/-1;
        text-align: center;
        padding: 60px 0
    }

    #v3 .in-empty p {
        margin: 16px auto 0
    }

    #v3 .in-btn {
        color: #1a0a04;
        margin-top: 36px
    }

    #v3.is-rtl h1,
    #v3.is-rtl h2 {
        letter-spacing: 0;
        line-height: 1.35
    }

    @media(max-width:900px) {
        #v3 .in-grid {
            grid-template-columns: 1fr 1fr
        }

        #v3 .in-card.is-lead {
            flex-direction: column
        }

        #v3 .is-lead .in-img {
            width: 100%;
            min-height: 0;
            aspect-ratio: 4/3
        }
    }

    @media(max-width:600px) {
        #v3 .in-grid {
            grid-template-columns: 1fr
        }
    }
</style>

<main id="v3" class="<?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">
    <header class="in-top" id="main-content">
        <p class="v3-k"><?php echo esc_html(donut_design_text('یادداشت‌ها و ایده‌ها', 'Thoughts and ideas')); ?></p>
        <h1><?php echo wp_kses_post(donut_design_text('فکرهایی برای<br><em>فردای بهتر.</em>', 'Ideas for<br><em>a better tomorrow.</em>')); ?></h1>
        <p><?php echo esc_html(donut_design_text('نگاه‌ها، تجربه‌ها و آموخته‌های ما درباره طراحی، برند، محصول و فناوری.', 'Perspectives and lessons on design, brands, products and technology.')); ?></p>
    </header>

    <div class="in-grid">
        <?php if ($articles->have_posts()) : ?>
            <?php while ($articles->have_posts()) : $articles->the_post(); ?>
                <?php $cats = get_the_category(); ?>
                <article class="in-card<?php echo $articles->current_post === 0 ? ' is-lead' : ''; ?>">
                    <a class="in-img" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
                        <?php if (has_post_thumbnail()) {
                            the_post_thumbnail('large', ['loading' => 'lazy']);
                        } else { ?><b>✳</b><?php } ?>
                    </a>
                    <div class="in-txt">
                        <div class="in-meta">
                            <span><?php echo esc_html(get_the_date()); ?></span>
                            <?php if ($cats) { ?><span><?php echo esc_html($cats[0]->name); ?></span><?php } ?>
                        </div>
                        <h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
                        <p><?php echo esc_html(get_the_excerpt()); ?></p>
                        <a class="in-more" href="<?php the_permalink(); ?>"><?php echo esc_html(donut_design_text('ادامه مطلب', 'Read article')); ?></a>
                    </div>
                </article>
            <?php endwhile;
            wp_reset_postdata(); ?>
        <?php else : ?>
            <div class="in-empty">
                <h2><?php echo esc_html(donut_design_text('یادداشت‌های دونات به‌زودی منتشر می‌شوند.', 'Fresh insights are coming soon.')); ?></h2>
                <p><?php echo esc_html(donut_design_text('مقاله‌ها را از بخش نوشته‌ها در پیشخوان وردپرس اضافه کنید.', 'Publish articles from Posts in your WordPress dashboard.')); ?></p>
            </div>
        <?php endif; ?>
    </div>

    <section class="v3-sec v3-end">
        <div class="v3-w">
            <h2 class="v3-h2"><?php echo esc_html(donut_design_text('چیزی برای ساختن دارید؟', 'Have something to build?')); ?></h2>
            <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact); ?>"><?php echo esc_html(donut_design_text('رزرو تماس', 'Book a call')); ?></a>
        </div>
    </section>
</main>
<?php get_footer(); ?>