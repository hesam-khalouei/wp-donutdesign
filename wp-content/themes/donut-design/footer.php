<footer class="site-footer">
  <div class="container footer-top">
    <div class="footer-brand-block">
      <a class="brand brand-footer" href="<?php echo esc_url(donut_design_home_url()); ?>" aria-label="Donut Design home"><img class="brand-logo brand-logo-footer" src="<?php echo esc_url(get_theme_file_uri('/assets/images/donut-design-logo.svg')); ?>" alt="Donut Design" width="160" height="64" loading="lazy"></a>
      <p><?php echo esc_html(donut_design_text('ایده‌های خوب را به تجربه‌هایی ماندگار تبدیل می‌کنیم. از هویت برند تا محصول دیجیتال، کنار شما هستیم.','We turn good ideas into meaningful experiences — from brand identity to digital products.')); ?></p>
    </div>
    <div class="footer-links"><h3><?php echo esc_html(donut_design_text('کاوش','Explore')); ?></h3><a href="<?php echo esc_url(get_post_type_archive_link('project')); ?>"><?php echo esc_html(donut_design_text('پروژه‌ها','Work')); ?></a><a href="<?php echo esc_url(get_post_type_archive_link('service')); ?>"><?php echo esc_html(donut_design_text('خدمات','Services')); ?></a><a href="<?php echo esc_url(donut_design_page_url('about')); ?>"><?php echo esc_html(donut_design_text('درباره ما','About')); ?></a><a href="<?php echo esc_url(donut_design_page_url('insights')); ?>"><?php echo esc_html(donut_design_text('مجله','Insights')); ?></a></div>
    <div class="footer-contact"><h3><?php echo esc_html(donut_design_text('بیایید صحبت کنیم','Let’s talk')); ?></h3><a href="<?php echo esc_url(donut_design_page_url('contact')); ?>"><?php echo esc_html(donut_design_text('فرم تماس با ما','Contact form')); ?> ↗</a><a href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>"><?php echo esc_html(donut_design_text('پروژه‌تان را تعریف کنید','Tell us about your project')); ?> ↗</a></div>
  </div>
  <div class="container footer-bottom"><span>© <?php echo esc_html(wp_date('Y')); ?> Donut Design. <?php echo esc_html(donut_design_text('تمام حقوق محفوظ است.','All rights reserved.')); ?></span><span><?php echo esc_html(donut_design_text('ساخته‌شده با دقت و خلاقیت.','Made with care and creativity.')); ?></span></div>
</footer>
<?php wp_footer(); ?>
</body>
</html>
