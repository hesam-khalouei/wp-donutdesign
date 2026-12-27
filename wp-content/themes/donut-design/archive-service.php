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
<section class="services-hero dd-page-intro" aria-labelledby="services-title">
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
  <div class="services-hero-art" aria-label="<?php echo esc_attr(donut_design_text('سه مرحله‌ی پیوسته از شناخت مسئله تا ساخت راه‌حل','Three connected stages from understanding the challenge to building the solution')); ?>">
   <div class="services-flow-rail" aria-hidden="true"></div>
   <div class="services-flow-card services-flow-card--strategy"><span class="services-flow-number">01</span><span class="services-flow-copy"><strong><?php echo esc_html(donut_design_text('استراتژی','STRATEGY')); ?></strong><small><?php echo esc_html(donut_design_text('شناخت و جهت‌دهی','DISCOVER & DEFINE')); ?></small></span><span class="services-flow-symbol" aria-hidden="true">↗</span></div>
   <div class="services-flow-card services-flow-card--design"><span class="services-flow-number">02</span><span class="services-flow-copy"><strong><?php echo esc_html(donut_design_text('طراحی','DESIGN')); ?></strong><small><?php echo esc_html(donut_design_text('ایده‌پردازی و تجربه','IDEATE & DESIGN')); ?></small></span><span class="services-flow-symbol" aria-hidden="true">✳</span></div>
   <div class="services-flow-card services-flow-card--technology"><span class="services-flow-number">03</span><span class="services-flow-copy"><strong><?php echo esc_html(donut_design_text('فناوری','TECHNOLOGY')); ?></strong><small><?php echo esc_html(donut_design_text('ساخت و بهبود','BUILD & EVOLVE')); ?></small></span><span class="services-flow-symbol" aria-hidden="true">⌘</span></div>
   <div class="services-flow-footnote"><span class="services-flow-footnote-line"></span><span><?php echo esc_html(donut_design_text('یک مسیر منسجم، با تخصص‌های درست','ONE CONNECTED PROCESS · THE RIGHT EXPERTISE')); ?></span></div>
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
<section class="services-end-section dd-section" aria-labelledby="services-approach-title">
 <div class="dd-container"><div class="services-approach-panel">
  <div class="services-approach-heading"><p class="dd-section-eyebrow"><?php echo esc_html(donut_design_text('شیوه‌ی همکاری','HOW WE WORK')); ?></p>
   <h2 id="services-approach-title" class="dd-heading-2"><?php echo wp_kses_post(donut_design_text('هسته‌ای ثابت،<br><em>تخصص‌های متناسب.</em>','A focused core,<br><em>the right expertise.</em>')); ?></h2>
  </div>
  <div class="services-approach-body"><p class="dd-copy"><?php echo esc_html(donut_design_text('شما مستقیماً با مسئول پروژه در ارتباط هستید. بسته به نیاز هر کار، متخصصان مناسب را کنار هم می‌آوریم؛ بدون پیچیدگی یک ساختار بزرگ و بدون تحمیل یک تیم ثابت به همه‌ی پروژه‌ها.','You work directly with the project lead. We bring in the right specialists for each brief — without the overhead of a large agency or a one-size-fits-all team.')); ?></p>
   <span class="services-approach-note"><?php echo esc_html(donut_design_text('همکاری چابک · تیم متناسب با پروژه','LEAN COLLABORATION · PROJECT-LED TEAM')); ?></span>
  </div>
 </div></div>
</section>
</main><?php get_footer(); ?>