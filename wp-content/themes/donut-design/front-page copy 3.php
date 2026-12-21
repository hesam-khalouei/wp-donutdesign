<?php

/**
 * Donut Design: homepage v3 (scroll version).
 * Animated: hero particle intro (spiral into donut), stacked project cards,
 * 3D service cards that rise on scroll, and a process timeline that fills on scroll.
 * Static and clean: team, pricing, FAQ, closing.
 */
get_header();

/* =========================================================
   LANGUAGE — Polylang first, locale fallback
========================================================= */

$locale = function_exists('determine_locale') ? determine_locale() : get_locale();

$lang = 'en';

if (function_exists('pll_current_language')) {
  $pll_lang = pll_current_language('slug');

  if (in_array($pll_lang, ['fa', 'en', 'ar'], true)) {
    $lang = $pll_lang;
  }
} else {
  if (strpos($locale, 'fa') === 0) {
    $lang = 'fa';
  } elseif (strpos($locale, 'ar') === 0) {
    $lang = 'ar';
  }
}

$is_rtl = in_array($lang, ['fa', 'ar'], true);

/* =========================================================
   TRANSLATIONS
========================================================= */

$S = [
  'fa' => [
    'brand' => 'دونات دیزاین',
    'theme_dark' => 'تیره',
    'theme_lite' => 'روشن',
    'hint' => 'اسکرول کنید',
    'h1' => 'ایده را می‌چرخانیم تا محصول شود.',
    'sub' => 'استراتژی، طراحی و توسعه، در یک مسیر.',
    'cta' => 'شروع یک همکاری',
    'cta2' => 'دیدن کارها',
    'work_k' => 'کارهای منتخب',
    'work_h' => 'کارهایی که حرکت ایجاد می‌کنند.',
    'work_all' => 'همه‌ی پروژه‌ها',
    'work_empty' => 'پروژه‌ای برای نمایش نیست.',
    'svc_k' => 'خدمات',
    'svc_h' => 'از ایده تا اجرا، در یک مدار.',
    'svc_all' => 'همه‌ی خدمات',
    'svc' => [['طراحی محصول', 'از ایده تا محصول آماده‌ی تولید، همراه با مهندسان.'], ['هویت برند', 'جهت‌گیری برند، لوگو و سیستمی که با کسب‌وکار رشد کند.'], ['سیستم طراحی', 'کامپوننت‌ها و قواعدی که تیم را هماهنگ نگه می‌دارد.'], ['موشن', 'انیمیشنی که ایده را زنده می‌کند؛ از آن‌بوردینگ تا لانچ.']],
    'proc_k' => 'مسیر همکاری',
    'proc_h' => 'قدم‌به‌قدم، با دید روشن.',
    'proc' => [['شناخت', 'هدف‌ها، مخاطبان و چالش‌ها را می‌شناسیم.'], ['تعریف مسیر', 'استراتژی و نقشه‌ی راه را با هم مشخص می‌کنیم.'], ['طراحی و ساخت', 'راه‌حل را طراحی، آزمایش و پیاده‌سازی می‌کنیم.'], ['رشد و بهبود', 'نتیجه را می‌سنجیم و برای بهتر شدن ادامه می‌دهیم.']],
    'team_k' => 'تیم',
    'team_h' => 'تیم کوچک، کار بزرگ.',
    'team_roles' => ['طراح محصول', 'مهندس هوش مصنوعی', 'طراح گرافیک', 'طراح موشن'],
    'team_nums' => [5, 2, 2, 1],
    'team_copy' => 'هر پروژه یک طراح ارشد و یک مدیر پروژه دارد؛ بقیه‌ی متخصصان بسته به نیاز اضافه می‌شوند.',
    'price_k' => 'قیمت‌گذاری',
    'price_h' => 'یک پروژه‌ی مشخص، یا همکاری ماهانه.',
    'plans' => [['پروژه', 'وب‌سایت، برند یا تجربه‌ی محصول از ایده تا تحویل.', 'از ۶٬۰۰۰ دلار', ['مدیر پروژه و طراح ارشد', 'کاوش، طراحی و اصلاح', 'بازبینی‌های زمان‌بندی‌شده', 'توسعه بر اساس نیاز']], ['همکار طراحی', 'تیم طراحی شما برای محصول، برند و هر چیزی اطراف آن.', 'از ۱۲٬۰۰۰ دلار در ماه', ['۸۰ ساعت کار تیمی در ماه', 'مدیر پروژه و طراح ارشد', 'محصول، وب‌سایت و برند', 'دک، موشن و دارایی‌های لانچ']]],
    'faq_k' => 'پرسش‌های متداول',
    'faq' => [['قیمت‌ها چگونه تعیین می‌شود؟', 'پروژه‌ها با هزینه‌ی ثابت بر اساس دامنه‌ی توافق‌شده انجام می‌شوند. همکاری ماهانه بر اساس ساعت‌های تیم است.'], ['آیا می‌توانیم با یک پروژه شروع کنیم؟', 'بله. لازم نیست حتماً وارد همکاری ماهانه شوید.'], ['آیا با توسعه‌دهندگان ما کار می‌کنید؟', 'بله. فایل‌های مرتب، دارایی‌ها و نمونه‌های تعاملی را تحویل می‌دهیم و در توسعه کنار تیم شما هستیم.'], ['برای شروع به بریف کامل نیاز است؟', 'نه. فقط بگویید چه می‌سازید، برای چه کسی و کجا کمک می‌خواهید.']],
    'end_1' => 'بیایید بچرخانیم.',
    'end_2' => 'برند، محصول یا وب‌سایت؛ بگویید چه می‌سازید.',
    'end_cta' => 'رزرو تماس',
    'open' => 'مشاهده',
    'footer' => 'تمام حقوق محفوظ است',
    'all' => 'همه',
  ],
  'ar' => [
    'brand' => 'Donut Design',
    'theme_dark' => 'داكن',
    'theme_lite' => 'فاتح',
    'hint' => 'مرّر للأسفل',
    'h1' => 'ندوّر الفكرة حتى تصبح منتجاً.',
    'sub' => 'الاستراتيجية والتصميم والتطوير في مسار واحد.',
    'cta' => 'ابدأ تعاوناً',
    'cta2' => 'استكشف الأعمال',
    'work_k' => 'أعمال مختارة',
    'work_h' => 'أعمال تصنع الحركة.',
    'work_all' => 'كل المشاريع',
    'work_empty' => 'لا توجد مشاريع للعرض.',
    'svc_k' => 'الخدمات',
    'svc_h' => 'من الفكرة إلى التنفيذ، في مدار واحد.',
    'svc_all' => 'كل الخدمات',
    'svc' => [['تصميم المنتج', 'من الفكرة إلى منتج جاهز للإنتاج مع فريق المهندسين.'], ['هوية العلامة', 'توجه العلامة وشعارها ونظام ينمو مع عملك.'], ['أنظمة التصميم', 'مكونات وقواعد تُبقي الفريق متناسقاً.'], ['الحركة', 'حركة تُحيي الفكرة، من الإعداد الأولي حتى الإطلاق.']],
    'proc_k' => 'مسار التعاون',
    'proc_h' => 'خطوة بخطوة، برؤية واضحة.',
    'proc' => [['الاكتشاف', 'نتعرّف على أهدافك وجمهورك وتحدياتك.'], ['تحديد المسار', 'نحدد الاستراتيجية وخارطة الطريق معاً.'], ['التصميم والبناء', 'نصمم الحل ونختبره وننفذه.'], ['النمو والتحسين', 'نقيس النتائج ونواصل التحسين.']],
    'team_k' => 'الفريق',
    'team_h' => 'فريق صغير، عمل كبير.',
    'team_roles' => ['مصمم منتجات', 'مهندس ذكاء اصطناعي', 'مصمم جرافيك', 'مصمم حركة'],
    'team_nums' => [5, 2, 2, 1],
    'team_copy' => 'لكل مشروع مصمم أول ومدير مشروع، ويُضاف المتخصصون حسب الحاجة.',
    'price_k' => 'الأسعار',
    'price_h' => 'مشروع محدد، أو تعاون شهري.',
    'plans' => [['مشروع', 'موقع أو علامة أو تجربة منتج من الفكرة حتى التسليم.', 'من 6٬000 دولار', ['مدير مشروع ومصمم أول', 'استكشاف وتصميم وتحسين', 'مراجعات مجدولة', 'تطوير حسب الحاجة']], ['شريك تصميم', 'فريق التصميم الخاص بك للمنتج والعلامة وكل ما حولهما.', 'من 12٬000 دولار شهرياً', ['80 ساعة عمل فريق شهرياً', 'مدير مشروع ومصمم أول', 'منتج وموقع وعلامة', 'عروض وحركة وأصول الإطلاق']]],
    'faq_k' => 'أسئلة شائعة',
    'faq' => [['كيف تُحدد الأسعار؟', 'تُنفذ المشاريع بسعر ثابت حسب النطاق المتفق عليه، والتعاون الشهري حسب ساعات الفريق.'], ['هل يمكن البدء بمشروع واحد؟', 'نعم، ولا يلزمك الدخول في تعاون شهري.'], ['هل تعملون مع مطوريننا؟', 'نعم. نسلم ملفات منظمة وأصولاً ونماذج تفاعلية، ونبقى إلى جانب فريقكم أثناء التطوير.'], ['هل أحتاج إلى موجز كامل؟', 'لا. أخبرنا فقط بما تبنيه ولمن ومكان حاجتك للمساعدة.']],
    'end_1' => 'لنُدَوِّر معاً.',
    'end_2' => 'علامة أو منتج أو موقع، أخبرنا بما تبنيه.',
    'end_cta' => 'احجز مكالمة',
    'open' => 'عرض',
    'footer' => 'جميع الحقوق محفوظة',
    'all' => 'الكل',
  ],
  'en' => [
    'brand' => 'Donut Design',
    'theme_dark' => 'Dark',
    'theme_lite' => 'Light',
    'hint' => 'Scroll',
    'h1' => 'We spin ideas into digital products.',
    'sub' => 'Strategy, design and engineering on one path.',
    'cta' => 'Start a collaboration',
    'cta2' => 'See our work',
    'work_k' => 'Selected work',
    'work_h' => 'Work that moves things.',
    'work_all' => 'All projects',
    'work_empty' => 'No projects to show yet.',
    'svc_k' => 'Services',
    'svc_h' => 'Idea to launch, in one orbit.',
    'svc_all' => 'All services',
    'svc' => [['Product design', 'From first idea to production-ready product, shipped with engineers.'], ['Brand identity', 'Direction, logo and a system that grows with the business.'], ['Design systems', 'Components and rules that keep every team aligned.'], ['Motion', 'Animation that brings ideas to life, from onboarding to launch.']],
    'proc_k' => 'How we work',
    'proc_h' => 'A clear path, step by step.',
    'proc' => [['Discover', 'We learn your goals, audience and challenges.'], ['Define', 'Together we shape the strategy and roadmap.'], ['Design & build', 'We design, test and build the solution.'], ['Evolve', 'We measure outcomes and keep improving.']],
    'team_k' => 'Team',
    'team_h' => 'Small team. Big work.',
    'team_roles' => ['Product designers', 'AI engineers', 'Graphic designers', 'Motion designer'],
    'team_nums' => [5, 2, 2, 1],
    'team_copy' => 'Every project gets a design lead and a project manager, with specialists brought in as the work needs.',
    'price_k' => 'Pricing',
    'price_h' => 'A focused project, or an ongoing partnership.',
    'plans' => [['Project', 'A website, brand or product experience, from direction to delivery.', 'From $6,000', ['Design lead & project manager', 'Exploration, design & refinement', 'Scheduled reviews & handoff', 'Development scoped to your needs']], ['Design partner', 'Your design team for the product, brand and everything around it.', 'From $12,000 / month', ['80 team hours per month', 'Design lead & project manager', 'Product, websites & brand', 'Decks, motion & launch assets']]],
    'faq_k' => 'FAQ',
    'faq' => [['How does pricing work?', 'Projects are fixed-fee based on the agreed scope. Partnerships are based on team hours each month.'], ['Can we start with one project?', 'Yes. There is no requirement to move into an ongoing partnership.'], ['Do you work with our developers?', 'Yes. We hand over organized files, assets and prototypes, and stay close to your team during the build.'], ['Do we need a full brief?', 'No. Just tell us what you are building, for whom, and where you need help.']],
    'end_1' => 'Let’s spin it up.',
    'end_2' => 'A brand, a product or a website. Tell us what you are building.',
    'end_cta' => 'Book a call',
    'open' => 'View',
    'footer' => 'All rights reserved',
    'all' => 'All',
  ],
];

$s = $S[$lang];

/* =========================================================
   URLS
========================================================= */

$page = function ($slug, $fallback) {
  $url = function_exists('donut_design_page_url')
    ? donut_design_page_url($slug)
    : '';

  return !empty($url) ? $url : $fallback;
};

$projects_archive = get_post_type_archive_link('project');
$services_archive = get_post_type_archive_link('service');

$projects_url = $page(
  'projects',
  $projects_archive ?: home_url('/')
);

$services_url = $page(
  'services',
  $services_archive ?: home_url('/')
);

$contact_url = $page(
  'contact',
  home_url('/contact/')
);

/* =========================================================
   LANGUAGE QUERY ARGUMENTS
========================================================= */

$language_args = [];

if (function_exists('pll_current_language')) {
  $current_language = pll_current_language('slug');

  if (!empty($current_language)) {
    $language_args['lang'] = $current_language;
  }
}

/* =========================================================
   PROJECTS — REAL WORDPRESS POSTS
========================================================= */

$projects = new WP_Query(array_merge([
  'post_type'           => 'project',
  'post_status'         => 'publish',
  'posts_per_page'      => 6,
  'ignore_sticky_posts' => true,
], $language_args));

/* =========================================================
   PROJECT CATEGORIES — CURRENT LANGUAGE
========================================================= */

$category_args = [
  'taxonomy'   => 'project_category',
  'hide_empty' => true,
];

if (function_exists('pll_current_language')) {
  $category_args['lang'] = $lang;
}

$categories = get_terms($category_args);

if (is_wp_error($categories) || !is_array($categories)) {
  $categories = [];
}

/* =========================================================
   SERVICES — REAL WORDPRESS POSTS
========================================================= */

$services = new WP_Query(array_merge([
  'post_type'           => 'service',
  'post_status'         => 'publish',
  'posts_per_page'      => 4,
  'orderby'             => [
    'menu_order' => 'ASC',
    'date'       => 'DESC',
  ],
  'ignore_sticky_posts' => true,
], $language_args));

?>

<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;700;900&display=swap" rel="stylesheet">

<main id="v3" class="<?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($lang); ?>" data-theme="dark">

  <style>
    #v3 {
      --bg: #07070a;
      --bg2: #100e0b;
      --ink: #f3efe8;
      --mute: #9b968c;
      --acc: #ff5a2a;
      --acc2: #ffb089;
      --line: #f3efe822;
      --card: #14120f;
      --on-acc: #fff;
      background: var(--bg);
      color: var(--ink);
      font: 400 16px/1.9 Vazirmatn, system-ui, sans-serif;
      overflow-x: clip;
      transition: background .6s, color .6s
    }

    #v3[data-theme=light] {
      --bg: #f6f2ea;
      --bg2: #ece6da;
      --ink: #15120e;
      --mute: #6b6459;
      --acc: #e0401a;
      --acc2: #ff9f74;
      --line: #15120e22;
      --card: #fffdf8
    }

    #v3 * {
      box-sizing: border-box
    }

    #v3 a {
      color: inherit;
      text-decoration: none
    }

    #v3 button {
      font: inherit;
      color: inherit
    }

    #v3 :focus-visible {
      outline: 2px solid var(--acc);
      outline-offset: 4px;
      border-radius: 4px
    }

    #v3 h1,
    #v3 h2,
    #v3 h3 {
      margin: 0;
      font-weight: 900;
      line-height: 1.08;
      letter-spacing: -.012em
    }

    #v3 p {
      margin: 0;
      color: var(--mute);
      max-width: 56ch
    }

    .v3-w {
      width: min(1280px, 100% - 48px);
      margin-inline: auto
    }

    .v3-sec {
      position: relative;
      padding: clamp(90px, 11vw, 160px) 0;
      border-top: 1px solid var(--line)
    }

    .v3-k {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      font-size: 14px;
      color: var(--mute);
      margin-bottom: 16px
    }

    .v3-k::before {
      content: "";
      width: 8px;
      height: 8px;
      border-radius: 50%;
      background: var(--acc)
    }

    .v3-h2 {
      font-size: clamp(40px, 6vw, 92px)
    }

    .v3-head {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      align-items: end;
      gap: 24px;
      margin-bottom: 56px
    }

    .v3-btn {
      display: inline-flex;
      align-items: center;
      gap: 12px;
      padding: 15px 28px;
      border-radius: 999px;
      background: var(--acc);
      color: var(--on-acc);
      font-weight: 700;
      box-shadow: 0 14px 40px -12px var(--acc);
      transition: transform .35s, box-shadow .35s
    }

    .v3-btn:hover {
      transform: translateY(-3px);
      box-shadow: 0 22px 50px -12px var(--acc)
    }

    .v3-ghost {
      display: inline-flex;
      align-items: center;
      gap: 10px;
      padding: 14px 22px;
      border-radius: 999px;
      border: 1px solid var(--line);
      font-weight: 700;
      transition: border-color .3s, color .3s
    }

    .v3-ghost:hover {
      border-color: var(--acc);
      color: var(--acc)
    }

    .v3-theme {
      position: fixed;
      top: 18px;
      inset-inline-end: 20px;
      z-index: 50;
      padding: 9px 18px;
      border-radius: 999px;
      border: 1px solid var(--line);
      background: var(--card);
      cursor: pointer;
      font-size: 14px;
      font-weight: 700
    }

    .v3-theme:hover {
      border-color: var(--acc)
    }

    /* hero with particle intro */
    .v3-hero {
      position: relative;
      height: 190vh
    }

    .v3-hero-stick {
      position: sticky;
      top: 0;
      height: 100vh;
      height: 100svh;
      overflow: hidden;
      display: grid;
      place-items: center
    }

    #v3-cv {
      position: absolute;
      inset: 0;
      width: 100%;
      height: 100%
    }

    .v3-veil {
      position: absolute;
      inset: 0;
      pointer-events: none;
      background: radial-gradient(70vw 70vh at 50% 50%, transparent 42%, var(--bg) 100%);
      opacity: .85
    }

    .v3-hero-copy {
      position: relative;
      z-index: 2;
      text-align: center;
      padding: 0 7vw;
      max-width: 1100px
    }

    .v3-hero-copy h1 {
      font-size: clamp(42px, 7.4vw, 118px);
      text-shadow: 0 2px 30px var(--bg)
    }

    .v3-hero-copy p {
      margin: 24px auto 0;
      font-size: clamp(15px, 1.3vw, 19px)
    }

    .v3-hero-copy .row {
      display: flex;
      gap: 14px;
      justify-content: center;
      flex-wrap: wrap;
      margin-top: 34px
    }

    .v3-hint {
      position: absolute;
      bottom: 26px;
      inset-inline-start: 50%;
      translate: -50% 0;
      font-size: 12px;
      letter-spacing: .14em;
      color: var(--mute);
      z-index: 2
    }

    .v3-hint::after {
      content: "";
      display: block;
      margin: 10px auto 0;
      width: 1px;
      height: 26px;
      background: linear-gradient(var(--acc), transparent);
      animation: v3-drop 1.8s ease-in-out infinite
    }

    @keyframes v3-drop {
      0% {
        transform: scaleY(0);
        transform-origin: top
      }

      50% {
        transform: scaleY(1);
        transform-origin: top
      }

      51% {
        transform-origin: bottom
      }

      100% {
        transform: scaleY(0);
        transform-origin: bottom
      }
    }

    /* stacked project cards */
    .v3-card {
      position: sticky;
      top: calc(110px + var(--i) * 18px);
      display: grid;
      grid-template-columns: 1.25fr .75fr;
      height: min(72vh, 620px);
      margin-bottom: 6vh;
      border-radius: 32px;
      overflow: hidden;
      background: var(--card);
      border: 1px solid var(--line);
      box-shadow: 0 -24px 60px -28px #000a;
      opacity: calc(.35 + var(--p, 1) * .65);
      transform: translateY(calc((1 - var(--p, 1)) * 80px)) rotateX(calc((1 - var(--p, 1)) * 14deg));
      transform-origin: 50% 100%;
      transition: transform .2s linear, opacity .2s linear
    }

    .v3-card .img {
      position: relative;
      overflow: hidden;
      background: var(--bg2)
    }

    .v3-card .img img {
      width: 100%;
      height: 100%;
      object-fit: cover;
      transform: scale(calc(1.12 - var(--p, 1) * .12));
      transition: transform .4s linear
    }

    .v3-card .txt {
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      padding: clamp(24px, 4vw, 50px);
      background: var(--card)
    }

    .v3-card .no {
      font-size: 13px;
      color: var(--mute);
      letter-spacing: .08em
    }

    .v3-card h3 {
      font-size: clamp(28px, 3.6vw, 52px);
      margin: 14px 0
    }

    .v3-card .lbl {
      display: inline-block;
      padding: 6px 14px;
      border-radius: 999px;
      border: 1px solid var(--line);
      font-size: 13px;
      color: var(--mute)
    }

    .v3-card[hidden] {
      display: none
    }

    .v3-filters {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-bottom: 40px
    }

    .v3-filters button {
      padding: 10px 20px;
      border-radius: 999px;
      border: 1px solid var(--line);
      background: none;
      cursor: pointer;
      font-weight: 700;
      font-size: 15px
    }

    .v3-filters button[aria-pressed=true] {
      background: var(--ink);
      color: var(--bg);
      border-color: var(--ink)
    }

    /* services: 3D cards that rise on scroll */
    .v3-svc {
      display: grid;
      grid-template-columns: repeat(2, 1fr);
      gap: 24px;
      perspective: 1200px
    }

    .v3-sc {
      position: relative;
      min-height: 300px;
      padding: 34px;
      border-radius: 26px;
      background: var(--card);
      border: 1px solid var(--line);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
      gap: 24px;
      opacity: var(--p, 1);
      transform: translate3d(0, calc((1 - var(--p, 1)) * 120px), 0) rotateX(calc((1 - var(--p, 1)) * 30deg)) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
      transform-style: preserve-3d;
      transition: box-shadow .5s
    }

    .v3-sc:hover {
      box-shadow: 0 30px 60px -28px var(--acc)
    }

    .v3-sc .ico {
      width: 58px;
      height: 58px;
      border-radius: 40% 60% 52% 48%;
      background: linear-gradient(145deg, var(--acc2), var(--acc));
      box-shadow: inset -8px -10px 18px rgba(0, 0, 0, .25);
      animation: v3-blob 9s ease-in-out infinite;
      transform: translateZ(40px)
    }

    .v3-sc:nth-child(2n) .ico {
      animation-delay: -3s
    }

    .v3-sc:nth-child(3n) .ico {
      animation-delay: -6s
    }

    @keyframes v3-blob {
      50% {
        border-radius: 55% 45% 38% 62%;
        transform: translateZ(40px) rotate(16deg)
      }
    }

    .v3-sc h3 {
      font-size: clamp(24px, 2.6vw, 34px);
      transform: translateZ(30px)
    }

    .v3-sc .arr {
      color: var(--acc);
      font-size: 22px;
      transform: translateZ(30px)
    }

    /* process: timeline fills on scroll */
    .v3-proc {
      position: relative;
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 24px;
      padding-top: 40px
    }

    .v3-proc::before {
      content: "";
      position: absolute;
      top: 14px;
      inset-inline: 0;
      height: 2px;
      background: var(--line)
    }

    .v3-proc::after {
      content: "";
      position: absolute;
      top: 14px;
      inset-inline-start: 0;
      height: 2px;
      width: calc(var(--p, 0) * 100%);
      background: linear-gradient(90deg, var(--acc), var(--acc2))
    }

    .v3-step {
      position: relative;
      padding-top: 34px
    }

    .v3-step .dot {
      position: absolute;
      top: 0;
      inset-inline-start: 0;
      width: 30px;
      height: 30px;
      border-radius: 50%;
      background: var(--bg);
      border: 2px solid var(--line);
      display: grid;
      place-items: center;
      font-size: 11px;
      font-weight: 700;
      color: var(--mute);
      transition: border-color .4s, background .4s, color .4s
    }

    .v3-step.on .dot {
      border-color: var(--acc);
      background: var(--acc);
      color: #fff
    }

    .v3-step h3 {
      font-size: clamp(20px, 2vw, 26px);
      margin-bottom: 10px
    }

    /* static blocks */
    .v3-team {
      display: grid;
      grid-template-columns: repeat(4, 1fr);
      gap: 18px;
      margin: 40px 0
    }

    .v3-team div {
      padding: 28px 20px;
      border-radius: 22px;
      background: var(--card);
      border: 1px solid var(--line)
    }

    .v3-team b {
      display: block;
      font: 900 52px/1 Vazirmatn, sans-serif;
      color: var(--acc)
    }

    .v3-team span {
      font-weight: 700
    }

    .v3-plans {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 22px
    }

    .v3-plan {
      padding: 36px;
      border-radius: 30px;
      background: var(--card);
      border: 1px solid var(--line)
    }

    .v3-plan .pr {
      font: 900 clamp(28px, 3vw, 40px) Vazirmatn, sans-serif;
      margin: 14px 0 20px;
      color: var(--ink)
    }

    .v3-plan ul {
      margin: 0 0 26px;
      padding: 0;
      list-style: none;
      display: grid;
      gap: 10px;
      color: var(--ink)
    }

    .v3-plan li::before {
      content: "✳  ";
      color: var(--acc)
    }

    .v3-faq details {
      border-bottom: 1px solid var(--line);
      padding: 24px 0
    }

    .v3-faq summary {
      cursor: pointer;
      font-size: clamp(18px, 2vw, 24px);
      font-weight: 700;
      list-style: none;
      display: flex;
      justify-content: space-between;
      gap: 20px
    }

    .v3-faq summary::after {
      content: "+";
      color: var(--acc);
      font-size: 26px;
      transition: transform .3s
    }

    .v3-faq details[open] summary::after {
      transform: rotate(45deg)
    }

    .v3-faq details p {
      margin-top: 14px
    }

    .v3-end {
      text-align: center;
      padding-bottom: 40px
    }

    .v3-end h2 {
      font-size: clamp(50px, 10vw, 150px);
      margin-bottom: 26px
    }

    .v3-foot {
      display: flex;
      flex-wrap: wrap;
      justify-content: space-between;
      gap: 12px;
      margin-top: 90px;
      padding-top: 24px;
      border-top: 1px solid var(--line);
      font-size: 14px;
      color: var(--mute)
    }

    [data-r] {
      opacity: 0;
      transform: translateY(24px);
      transition: opacity .8s, transform .8s cubic-bezier(.2, .7, .2, 1)
    }

    [data-r].on {
      opacity: 1;
      transform: none
    }

    @media (max-width:900px) {
      .v3-card {
        grid-template-columns: 1fr;
        height: auto;
        top: auto;
        position: relative;
        opacity: 1;
        transform: none
      }

      .v3-card .img {
        aspect-ratio: 4/3
      }

      .v3-svc,
      .v3-plans {
        grid-template-columns: 1fr
      }

      .v3-team {
        grid-template-columns: 1fr 1fr
      }

      .v3-proc {
        grid-template-columns: 1fr 1fr;
        row-gap: 44px
      }

      .v3-proc::before,
      .v3-proc::after {
        display: none
      }
    }

    @media (max-width:600px) {
      .v3-w {
        width: calc(100% - 32px)
      }

      .v3-theme {
        top: 12px;
        inset-inline-end: 12px
      }
    }

    @media (prefers-reduced-motion:reduce) {

      #v3 *,
      #v3 *::before,
      #v3 *::after {
        animation: none !important;
        transition: none !important
      }

      .v3-card,
      .v3-sc {
        opacity: 1 !important;
        transform: none !important;
        position: relative !important;
        top: auto !important
      }

      .v3-hero {
        height: auto
      }

      .v3-hero-stick {
        position: relative;
        height: auto;
        padding: 160px 0 100px
      }

      #v3-cv {
        display: none
      }

      [data-r] {
        opacity: 1;
        transform: none
      }
    }
  </style>

  <button class="v3-theme" type="button" id="v3-theme"><?php echo esc_html($s['theme_lite']); ?></button>

  <!-- Hero: particle intro, spiral into donut -->
  <section class="v3-hero" aria-label="<?php echo esc_attr($s['brand']); ?>">
    <div class="v3-hero-stick">
      <canvas id="v3-cv" aria-hidden="true"></canvas>
      <div class="v3-veil" aria-hidden="true"></div>
      <div class="v3-hero-copy">
        <h1><?php echo esc_html($s['h1']); ?></h1>
        <p><?php echo esc_html($s['sub']); ?></p>
        <div class="row">
          <a class="v3-btn" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($s['cta']); ?> <span aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span></a>
          <a class="v3-ghost" href="<?php echo esc_url($projects_url); ?>"><?php echo esc_html($s['cta2']); ?></a>
        </div>
      </div>
      <span class="v3-hint"><?php echo esc_html($s['hint']); ?></span>
    </div>
  </section>

  <!-- Projects: stacked cards -->
  <section class="v3-sec">
    <div class="v3-w">
      <div class="v3-head">
        <div>
          <p class="v3-k"><?php echo esc_html($s['work_k']); ?></p>
          <h2 class="v3-h2"><?php echo esc_html($s['work_h']); ?></h2>
        </div>
        <a class="v3-ghost" href="<?php echo esc_url($projects_url); ?>"><?php echo esc_html($s['work_all']); ?></a>
      </div>

      <?php if ($categories) : ?>
        <div class="v3-filters" role="group" aria-label="<?php echo esc_attr($s['work_k']); ?>">
          <button type="button" aria-pressed="true" data-f="*"><?php echo esc_html($s['all']); ?></button>
          <?php foreach ($categories as $cat) : ?>
            <button type="button" aria-pressed="false" data-f="<?php echo esc_attr($cat->slug); ?>"><?php echo esc_html($cat->name); ?></button>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <div class="v3-stack">
        <?php if ($projects->have_posts()) : $i = 0;
          while ($projects->have_posts()) : $projects->the_post();
            $terms = get_the_terms(get_the_ID(), 'project_category');
            $slugs = $terms && !is_wp_error($terms) ? implode(' ', wp_list_pluck($terms, 'slug')) : '';
            $label = $terms && !is_wp_error($terms) ? $terms[0]->name : '';
            $i++;
        ?>
            <a class="v3-card" style="--i:<?php echo (int) $i; ?>" href="<?php the_permalink(); ?>" data-p data-cats="<?php echo esc_attr($slugs); ?>">
              <div class="img">
                <?php
                if (has_post_thumbnail()) {
                  the_post_thumbnail('large', ['loading' => 'lazy']);
                }
                ?>
              </div>
              <div class="txt">
                <div>
                  <span class="no"><?php echo esc_html(sprintf('%02d', $i)); ?></span>
                  <h3><?php the_title(); ?></h3>
                  <?php if ($label) : ?><span class="lbl"><?php echo esc_html($label); ?></span><?php endif; ?>
                </div>
                <span class="v3-ghost" style="align-self:flex-start"><?php echo esc_html($s['open']); ?> <span aria-hidden="true"><?php echo $is_rtl ? '←' : '↗'; ?></span></span>
              </div>
            </a>
          <?php endwhile;
          wp_reset_postdata();
        else : ?>
          <p><?php echo esc_html($s['work_empty']); ?></p>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Services: 3D cards rise on scroll -->
  <section class="v3-sec">
    <div class="v3-w">
      <div class="v3-head">
        <div>
          <p class="v3-k"><?php echo esc_html($s['svc_k']); ?></p>
          <h2 class="v3-h2"><?php echo esc_html($s['svc_h']); ?></h2>
        </div>
        <a class="v3-ghost" href="<?php echo esc_url($services_url); ?>"><?php echo esc_html($s['svc_all']); ?></a>
      </div>

      <div class="v3-svc">
        <?php if ($services->have_posts()) : ?>
          <?php while ($services->have_posts()) : $services->the_post(); ?>
            <?php
            $service_title = get_the_title();
            $service_description = get_the_excerpt();

            if (empty(trim(wp_strip_all_tags($service_description)))) {
              $service_description = get_the_content();
            }

            $service_description = wp_trim_words(
              wp_strip_all_tags(strip_shortcodes($service_description)),
              24,
              '…'
            );
            ?>
            <article class="v3-sc" data-p data-tilt>
              <span class="ico" aria-hidden="true"></span>
              <div>
                <h3><?php echo esc_html($service_title); ?></h3>
                <p style="margin-top:12px"><?php echo esc_html($service_description); ?></p>
              </div>
              <span class="arr" aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span>
            </article>
          <?php endwhile;
          wp_reset_postdata(); ?>
        <?php else : ?>
          <?php foreach ($s['svc'] as $sv) : ?>
            <article class="v3-sc" data-p data-tilt>
              <span class="ico" aria-hidden="true"></span>
              <div>
                <h3><?php echo esc_html($sv[0]); ?></h3>
                <p style="margin-top:12px"><?php echo esc_html($sv[1]); ?></p>
              </div>
              <span class="arr" aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span>
            </article>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>
  </section>

  <!-- Process: timeline fills on scroll -->
  <section class="v3-sec" id="v3-proc">
    <div class="v3-w">
      <p class="v3-k"><?php echo esc_html($s['proc_k']); ?></p>
      <h2 class="v3-h2" style="margin-bottom:60px"><?php echo esc_html($s['proc_h']); ?></h2>
      <div class="v3-proc" id="v3-proc-line">
        <?php foreach ($s['proc'] as $k => $st) : ?>
          <article class="v3-step" data-step>
            <span class="dot"><?php echo esc_html(sprintf('%02d', $k + 1)); ?></span>
            <h3><?php echo esc_html($st[0]); ?></h3>
            <p><?php echo esc_html($st[1]); ?></p>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Team -->
  <section class="v3-sec">
    <div class="v3-w">
      <p class="v3-k" data-r><?php echo esc_html($s['team_k']); ?></p>
      <h2 class="v3-h2" data-r><?php echo esc_html($s['team_h']); ?></h2>
      <div class="v3-team" data-r>
        <?php foreach ($s['team_roles'] as $k => $role) : ?>
          <div><b><?php echo esc_html($s['team_nums'][$k]); ?></b><span><?php echo esc_html($role); ?></span></div>
        <?php endforeach; ?>
      </div>
      <p data-r><?php echo esc_html($s['team_copy']); ?></p>
    </div>
  </section>

  <!-- Pricing -->
  <section class="v3-sec">
    <div class="v3-w">
      <p class="v3-k" data-r><?php echo esc_html($s['price_k']); ?></p>
      <h2 class="v3-h2" style="margin-bottom:48px" data-r><?php echo esc_html($s['price_h']); ?></h2>
      <div class="v3-plans">
        <?php foreach ($s['plans'] as $p) : ?>
          <article class="v3-plan" data-r>
            <h3><?php echo esc_html($p[0]); ?></h3>
            <p style="margin-top:10px"><?php echo esc_html($p[1]); ?></p>
            <p class="pr"><?php echo esc_html($p[2]); ?></p>
            <ul><?php foreach ($p[3] as $li) : ?><li><?php echo esc_html($li); ?></li><?php endforeach; ?></ul>
            <a class="v3-btn" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($s['end_cta']); ?></a>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- FAQ -->
  <section class="v3-sec">
    <div class="v3-w">
      <p class="v3-k" data-r><?php echo esc_html($s['faq_k']); ?></p>
      <div class="v3-faq" data-r>
        <?php foreach ($s['faq'] as $f) : ?>
          <details>
            <summary><?php echo esc_html($f[0]); ?></summary>
            <p><?php echo esc_html($f[1]); ?></p>
          </details>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <!-- Closing -->
  <section class="v3-sec v3-end">
    <div class="v3-w">
      <h2 data-r><?php echo esc_html($s['end_1']); ?></h2>
      <p style="margin:0 auto" data-r><?php echo esc_html($s['end_2']); ?></p>
      <div style="margin-top:36px" data-r><a class="v3-btn" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($s['end_cta']); ?></a></div>
      <div class="v3-foot"><span>Donut Design © <?php echo esc_html(date('Y')); ?></span><span><?php echo esc_html($s['footer']); ?></span></div>
    </div>
  </section>

</main>

<script>
  (function() {
    'use strict';

    const root = document.getElementById('v3');
    if (!root) return;

    const L = <?php echo wp_json_encode(['dark' => $s['theme_dark'], 'light' => $s['theme_lite']]); ?>;
    const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
    const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
    const smooth = t => t * t * (3 - 2 * t);

    /* theme */
    const key = 'donut-design-theme';
    const tBtn = document.getElementById('v3-theme');

    let isDark = true;
    let saved;

    try {
      saved = localStorage.getItem(key);
    } catch (e) {}

    function setTheme(v) {
      root.dataset.theme = v;
      isDark = v === 'dark';

      if (tBtn) {
        tBtn.textContent = isDark ? L.light : L.dark;
      }
    }

    setTheme(
      saved === 'dark' || saved === 'light' ?
      saved :
      (window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark')
    );

    if (tBtn) {
      tBtn.onclick = () => {
        const v = isDark ? 'light' : 'dark';
        setTheme(v);

        try {
          localStorage.setItem(key, v);
        } catch (e) {}
      };
    }

    if (reduce) {
      root.querySelectorAll('[data-r]').forEach(el => el.classList.add('on'));
      root.querySelectorAll('[data-step]').forEach(el => el.classList.add('on'));
      return;
    }

    /* reveal for static blocks */
    const io = new IntersectionObserver((en, ob) => {
      en.forEach(x => {
        if (x.isIntersecting) {
          x.target.classList.add('on');
          ob.unobserve(x.target);
        }
      });
    }, {
      threshold: .15
    });

    root.querySelectorAll('[data-r]').forEach(el => io.observe(el));

    /* project filter */
    const fBtns = root.querySelectorAll('[data-f]');
    const cards = [...root.querySelectorAll('.v3-card')];

    fBtns.forEach(b => {
      b.onclick = () => {
        fBtns.forEach(x => {
          x.setAttribute('aria-pressed', x === b ? 'true' : 'false');
        });

        cards.forEach(c => {
          c.hidden = !(
            b.dataset.f === '*' ||
            (c.dataset.cats || '').split(' ').includes(b.dataset.f)
          );
        });
      };
    });

    /* scroll-linked progress for [data-p] elements, and the process timeline */
    const pEls = [...root.querySelectorAll('[data-p]')];
    const procWrap = document.getElementById('v3-proc-line');
    const procSec = document.getElementById('v3-proc');
    const steps = [...root.querySelectorAll('[data-step]')];

    function updateScroll() {
      const vh = window.innerHeight;

      pEls.forEach(el => {
        const r = el.getBoundingClientRect();
        const p = smooth(clamp((vh - r.top) / (vh * .75), 0, 1));
        el.style.setProperty('--p', p.toFixed(3));
      });

      if (procWrap && procSec) {
        const r = procSec.getBoundingClientRect();
        const pr = clamp((vh * .7 - r.top) / (r.height + vh * .3), 0, 1);

        procWrap.style.setProperty('--p', pr.toFixed(3));

        steps.forEach((st, i) => {
          st.classList.toggle('on', pr > (i + .4) / steps.length);
        });
      }
    }

    let ticking = false;

    window.addEventListener('scroll', () => {
      if (!ticking) {
        ticking = true;

        requestAnimationFrame(() => {
          updateScroll();
          ticking = false;
        });
      }
    }, {
      passive: true
    });

    window.addEventListener('resize', updateScroll);
    updateScroll();

    /* 3D tilt on service cards (desktop) */
    if (fine) {
      root.querySelectorAll('[data-tilt]').forEach(card => {
        card.addEventListener('pointermove', e => {
          const r = card.getBoundingClientRect();
          const x = (e.clientX - r.left) / r.width;
          const y = (e.clientY - r.top) / r.height;

          card.style.setProperty('--rx', ((.5 - y) * 10).toFixed(2) + 'deg');
          card.style.setProperty('--ry', ((x - .5) * 12).toFixed(2) + 'deg');
        });

        card.addEventListener('pointerleave', () => {
          card.style.setProperty('--rx', '0deg');
          card.style.setProperty('--ry', '0deg');
        });
      });
    }

    /* hero particle intro: spiral into donut */
    const hero = root.querySelector('.v3-hero');
    const cv = document.getElementById('v3-cv');

    if (!hero || !cv) return;

    const ctx = cv.getContext('2d');
    if (!ctx) return;

    const isMobile = window.innerWidth < 700;
    const N = isMobile ? 800 : 1400;
    const rnd = Math.random;

    const spiral = new Float32Array(N * 3);
    const donut = new Float32Array(N * 3);

    for (let i = 0; i < N; i++) {
      const t = i / N;
      const arm = i % 3;
      const r = (.14 + .96 * Math.pow(t, .78)) * 1.75;
      const a = arm * 2.094 + t * 9.5;

      spiral[i * 3] = Math.cos(a) * r;
      spiral[i * 3 + 1] = (rnd() - .5) * .07 * (1 + r);
      spiral[i * 3 + 2] = Math.sin(a) * r;

      const u = rnd() * 6.2832;
      const v = rnd() * 6.2832;
      const R = .86;
      const rr = .3;
      const q = R + rr * Math.cos(v);

      donut[i * 3] = q * Math.cos(u);
      donut[i * 3 + 1] = rr * Math.sin(v);
      donut[i * 3 + 2] = q * Math.sin(u);
    }

    const pos = new Float32Array(spiral);
    const off = new Float32Array(N * 2);
    const vel = new Float32Array(N * 2);
    const accent = new Uint8Array(N);

    for (let i = 0; i < N; i++) {
      accent[i] = rnd() < .07 ? 1 : 0;
    }

    let W = 0;
    let H = 0;
    let DPR = 1;

    function size() {
      DPR = Math.min(window.devicePixelRatio || 1, 2);
      W = cv.clientWidth;
      H = cv.clientHeight;

      cv.width = Math.round(W * DPR);
      cv.height = Math.round(H * DPR);

      ctx.setTransform(DPR, 0, 0, DPR, 0, 0);
    }

    size();
    window.addEventListener('resize', size);

    let mx = -9999;
    let my = -9999;
    let inside = false;

    hero.addEventListener('pointermove', e => {
      const r = cv.getBoundingClientRect();

      mx = e.clientX - r.left;
      my = e.clientY - r.top;
      inside = true;
    }, {
      passive: true
    });

    hero.addEventListener('pointerleave', () => {
      inside = false;
    });

    let visible = true;

    new IntersectionObserver(en => {
      visible = en[0].isIntersecting;
    }).observe(hero);

    let last = performance.now();
    let t0 = last;

    function frame(now) {
      requestAnimationFrame(frame);

      if (!visible) {
        last = now;
        return;
      }

      const dt = Math.min(40, now - last) / 1000;
      last = now;

      const r = hero.getBoundingClientRect();
      const p = clamp(
        -r.top / Math.max(1, hero.offsetHeight - window.innerHeight),
        0,
        1
      );

      const f = smooth(clamp((p - .15) / .6, 0, 1));
      const k = 1 - Math.exp(-dt * 5);

      for (let i = 0; i < N; i++) {
        const j = i * 3;

        pos[j] += (
          spiral[j] +
          (donut[j] - spiral[j]) * f -
          pos[j]
        ) * k;

        pos[j + 1] += (
          spiral[j + 1] +
          (donut[j + 1] - spiral[j + 1]) * f -
          pos[j + 1]
        ) * k;

        pos[j + 2] += (
          spiral[j + 2] +
          (donut[j + 2] - spiral[j + 2]) * f -
          pos[j + 2]
        ) * k;
      }

      const time = (now - t0) / 1000;
      const yaw = time * .15 + p * 2.2 + (inside ? (mx / W - .5) * .7 : 0);
      const pitch = .46 + (inside ? (my / H - .5) * .4 : 0);

      const cy = Math.cos(yaw);
      const sy = Math.sin(yaw);
      const cp = Math.cos(pitch);
      const sp = Math.sin(pitch);

      const scale = Math.min(W, H) * (isMobile ? .3 : .52);
      const cx0 = W / 2;
      const cy0 = H / 2;

      const base = isDark ? '243,239,232' : '21,18,14';
      const acc = isDark ? '255,90,42' : '224,64,26';

      ctx.clearRect(0, 0, W, H);

      for (let i = 0; i < N; i++) {
        const j = i * 3;

        const x = pos[j];
        const y = pos[j + 1];
        const z = pos[j + 2];

        const x1 = x * cy + z * sy;
        const z1 = -x * sy + z * cy;
        const y2 = y * cp - z1 * sp;
        const z2 = y * sp + z1 * cp;

        const persp = 1 / (1 - z2 * .34);

        let sx = cx0 + x1 * scale * persp + off[i * 2];
        let sy2 = cy0 - y2 * scale * persp + off[i * 2 + 1];

        if (inside) {
          const dx = sx - mx;
          const dy = sy2 - my;
          const d2 = dx * dx + dy * dy;

          if (d2 < 9000) {
            const d = Math.sqrt(d2) || 1;
            const push = Math.pow(1 - d / 95, 2) * 3;

            vel[i * 2] += dx / d * push;
            vel[i * 2 + 1] += dy / d * push;
          }
        }

        vel[i * 2] = (vel[i * 2] - off[i * 2] * .05) * .87;
        vel[i * 2 + 1] = (vel[i * 2 + 1] - off[i * 2 + 1] * .05) * .87;

        off[i * 2] += vel[i * 2];
        off[i * 2 + 1] += vel[i * 2 + 1];

        sx = cx0 + x1 * scale * persp + off[i * 2];
        sy2 = cy0 - y2 * scale * persp + off[i * 2 + 1];

        const depth = clamp((z2 + 1.1) / 2.2, 0, 1);
        const a = (.12 + depth * .75) * (accent[i] ? 1 : .8);
        const rad = (accent[i] ? 1.7 : .9 + depth * .85) * persp;

        if (accent[i]) {
          ctx.fillStyle = 'rgba(' + acc + ',' + (a * .16).toFixed(3) + ')';
          ctx.beginPath();
          ctx.arc(sx, sy2, rad * 3.2, 0, 6.2832);
          ctx.fill();

          ctx.fillStyle = 'rgba(' + acc + ',' + a.toFixed(3) + ')';
        } else {
          ctx.fillStyle = 'rgba(' + base + ',' + a.toFixed(3) + ')';
        }

        ctx.beginPath();
        ctx.arc(sx, sy2, rad, 0, 6.2832);
        ctx.fill();
      }
    }

    requestAnimationFrame(frame);
  })();
</script>

<?php get_footer(); ?>