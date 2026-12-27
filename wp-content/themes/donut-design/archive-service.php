<?php
/**
 * Donut Design — Services archive.
 */
get_header();
$contact_page = get_page_by_path('contact', OBJECT, 'page');
$contact_id = $contact_page && function_exists('pll_get_post') ? pll_get_post($contact_page->ID) : 0;
$contact_url = $contact_id ? get_permalink($contact_id) : ($contact_page ? get_permalink($contact_page->ID) : home_url('/contact/'));
$service_count = isset($GLOBALS['wp_query']->found_posts) ? (int) $GLOBALS['wp_query']->found_posts : 0;
?>
<main id="main-content" class="inner-page services-archive">
<section class="services-hero" aria-labelledby="services-title">
 <div class="dd-container services-hero-layout">
  <div class="services-hero-copy">
   <span class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('توانمندی‌های دونات','WHAT WE DO')); ?></span>
   <h1 id="services-title" class="dd-display"><?php echo wp_kses_post(donut_design_text('از ایده تا اجرا،<br><em>یک مسیر روشن.</em>','From idea to impact,<br><em>one clear path.</em>')); ?></h1>
   <p class="dd-copy services-hero-intro"><?php echo esc_html(donut_design_text('استراتژی، طراحی و فناوری را کنار هم می‌آوریم تا مسئله‌های پیچیده به تجربه‌هایی ساده، کاربردی و ماندگار تبدیل شوند.','We bring strategy, design and technology together to turn complex challenges into clear, useful and lasting experiences.')); ?></p>
   <div class="services-hero-actions">
    <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html(donut_design_text('درباره پروژه‌تان صحبت کنیم','Let’s talk about your project')); ?><span aria-hidden="true"><?php echo is_rtl() ? '←' : '→'; ?></span></a>
    <span class="dd-meta services-hero-note"><?php echo esc_html(donut_design_text('همکاری مستقل، متناسب با نیاز هر پروژه','Independent studio · tailored to each project')); ?></span>
   </div>
  </div>
  <div class="services-hero-art" aria-hidden="true">
   <div class="services-art-grid"></div><div class="services-art-glow"></div>
   <div class="services-art-orbit services-art-orbit--one"></div><div class="services-art-orbit services-art-orbit--two"></div>
   <div class="services-art-core"><span class="services-art-core-inner"></span><span class="services-art-core-light"></span></div>
   <span class="services-art-node services-art-node--one"></span><span class="services-art-node services-art-node--two"></span><span class="services-art-node services-art-node--three"></span>
   <span class="services-art-label services-art-label--top">STRATEGY</span><span class="services-art-label services-art-label--bottom">DESIGN · BUILD</span><span class="services-art-caption">IDEA <span>→</span> IMPACT</span>
  </div>
 </div>
</section>
<section class="services-list-section dd-section" aria-labelledby="services-list-title">
 <div class="dd-container">
  <div class="dd-section-heading services-list-heading"><div><p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('حوزه‌های تخصص','OUR CAPABILITIES')); ?></p><h2 id="services-list-title" class="dd-heading-2"><?php echo esc_html(donut_design_text('تخصص درست، برای مسئله‌ی درست.','The right expertise for the right challenge.')); ?></h2></div>
  <span class="dd-meta services-count"><?php echo esc_html(sprintf('%02d',$service_count)); ?> <span><?php echo esc_html(donut_design_text('حوزه','SERVICES')); ?></span></span></div>
  <div class="service-grid service-grid-large"><?php if(have_posts()): while(have_posts()): the_post(); get_template_part('template-parts/cards/service'); endwhile; else: ?>
   <div class="dd-card col-span-full p-10 text-center"><h2 class="dd-heading-3"><?php echo esc_html(donut_design_text('خدمات در حال آماده‌سازی هستند.','Services are being prepared.')); ?></h2><p class="dd-copy mt-3"><?php echo esc_html(donut_design_text('به‌زودی جزئیات خدمات را اینجا منتشر می‌کنیم.','Detailed service information will be published here soon.')); ?></p></div>
  <?php endif; ?></div><?php the_posts_pagination(); ?>
 </div>
</section>
<section class="services-end-section dd-section"><div class="dd-container"><div class="services-end-panel">
 <div class="services-end-mark" aria-hidden="true">✳</div><div class="services-end-copy"><p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('قدم بعدی','YOUR NEXT STEP')); ?></p>
 <h2 class="dd-heading-2"><?php echo esc_html(donut_design_text('نیاز شما شاید ترکیبی از این‌ها باشد.','Your challenge may need a mix of these.')); ?></h2>
 <p class="dd-copy"><?php echo esc_html(donut_design_text('با مسئله و هدف‌تان شروع می‌کنیم و مسیر همکاری را متناسب با آن شکل می‌دهیم.','We start with your challenge and goals, then shape the right collaboration around them.')); ?></p></div>
 <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html(donut_design_text('شروع گفتگو','Start a conversation')); ?><span aria-hidden="true"><?php echo is_rtl() ? '←' : '→'; ?></span></a>
</div></div></section>
</main><?php get_footer(); ?>