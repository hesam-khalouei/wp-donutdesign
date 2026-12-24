<?php

/**
 * Donut Design — Homepage V4
 * Layered galaxy / donut / double-diamond particle system.
 * Scroll-driven process timeline with glass cards.
 */
get_header();

/* =========================================================
   LANGUAGE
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

        'svc' => [
            ['طراحی محصول', 'از ایده تا محصول آماده‌ی تولید، همراه با مهندسان.'],
            ['هویت برند', 'جهت‌گیری برند، لوگو و سیستمی که با کسب‌وکار رشد کند.'],
            ['سیستم طراحی', 'کامپوننت‌ها و قواعدی که تیم را هماهنگ نگه می‌دارد.'],
            ['موشن', 'انیمیشنی که ایده را زنده می‌کند؛ از آن‌بوردینگ تا لانچ.'],
        ],

        'proc_k' => 'مسیر همکاری',
        'proc_h1' => 'مسیر روشن،',
        'proc_h2' => 'قدم‌به‌قدم',
        'proc_intro' => 'هر تصمیم از شناخت مسئله شروع می‌شود و با ساختن راه‌حلی مؤثر به نتیجه می‌رسد.',

        'proc' => [
            ['شناخت', 'هدف‌ها، مخاطبان و چالش‌ها را می‌شناسیم.'],
            ['تعریف مسیر', 'استراتژی و نقشه‌ی راه را با هم مشخص می‌کنیم.'],
            ['طراحی و ساخت', 'راه‌حل را طراحی، آزمایش و پیاده‌سازی می‌کنیم.'],
            ['رشد و بهبود', 'نتیجه را می‌سنجیم و برای بهتر شدن ادامه می‌دهیم.'],
        ],

        'team_k' => 'تیم',
        'team_h' => 'تیم کوچک، کار بزرگ.',
        'team_roles' => ['طراح محصول', 'مهندس هوش مصنوعی', 'طراح گرافیک', 'طراح موشن'],
        'team_nums' => [5, 2, 2, 1],
        'team_copy' => 'هر پروژه یک طراح ارشد و یک مدیر پروژه دارد؛ بقیه‌ی متخصصان بسته به نیاز اضافه می‌شوند.',

        'price_k' => 'قیمت‌گذاری',
        'price_h' => 'یک پروژه‌ی مشخص، یا همکاری ماهانه.',

        'plans' => [
            [
                'پروژه',
                'وب‌سایت، برند یا تجربه‌ی محصول از ایده تا تحویل.',
                'از ۶٬۰۰۰ دلار',
                ['مدیر پروژه و طراح ارشد', 'کاوش، طراحی و اصلاح', 'بازبینی‌های زمان‌بندی‌شده', 'توسعه بر اساس نیاز'],
            ],
            [
                'همکار طراحی',
                'تیم طراحی شما برای محصول، برند و هر چیزی اطراف آن.',
                'از ۱۲٬۰۰۰ دلار در ماه',
                ['۸۰ ساعت کار تیمی در ماه', 'مدیر پروژه و طراح ارشد', 'محصول، وب‌سایت و برند', 'دک، موشن و دارایی‌های لانچ'],
            ],
        ],

        'faq_k' => 'پرسش‌های متداول',
        'faq' => [
            ['قیمت‌ها چگونه تعیین می‌شود؟', 'پروژه‌ها با هزینه‌ی ثابت بر اساس دامنه‌ی توافق‌شده انجام می‌شوند. همکاری ماهانه بر اساس ساعت‌های تیم است.'],
            ['آیا می‌توانیم با یک پروژه شروع کنیم؟', 'بله. لازم نیست حتماً وارد همکاری ماهانه شوید.'],
            ['آیا با توسعه‌دهندگان ما کار می‌کنید؟', 'بله. فایل‌های مرتب، دارایی‌ها و نمونه‌های تعاملی را تحویل می‌دهیم و در توسعه کنار تیم شما هستیم.'],
            ['برای شروع به بریف کامل نیاز است؟', 'نه. فقط بگویید چه می‌سازید، برای چه کسی و کجا کمک می‌خواهید.'],
        ],

        'end_1' => 'بیایید بچرخانیم.',
        'end_2' => 'برند، محصول یا وب‌سایت؛ بگویید چه می‌سازید.',
        'end_cta' => 'رزرو تماس',
        'open' => 'مشاهده',
        'footer' => 'تمام حقوق محفوظ است',
        'all' => 'همه',
        'step' => 'مرحله',
    ],

    'ar' => [
        'brand' => 'Donut Design',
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

        'svc' => [
            ['تصميم المنتج', 'من الفكرة إلى منتج جاهز للإنتاج مع فريق المهندسين.'],
            ['هوية العلامة', 'توجه العلامة وشعارها ونظام ينمو مع عملك.'],
            ['أنظمة التصميم', 'مكونات وقواعد تُبقي الفريق متناسقاً.'],
            ['الحركة', 'حركة تُحيي الفكرة، من الإعداد الأولي حتى الإطلاق.'],
        ],

        'proc_k' => 'مسار التعاون',
        'proc_h1' => 'مسار واضح،',
        'proc_h2' => 'خطوة بخطوة',
        'proc_intro' => 'يبدأ كل قرار بفهم المشكلة وينتهي ببناء حل فعّال.',

        'proc' => [
            ['الاكتشاف', 'نتعرّف على أهدافك وجمهورك وتحدياتك.'],
            ['تحديد المسار', 'نحدد الاستراتيجية وخارطة الطريق معاً.'],
            ['التصميم والبناء', 'نصمم الحل ونختبره وننفذه.'],
            ['النمو والتحسين', 'نقيس النتائج ونواصل التحسين.'],
        ],

        'team_k' => 'الفريق',
        'team_h' => 'فريق صغير، عمل كبير.',
        'team_roles' => ['مصمم منتجات', 'مهندس ذكاء اصطناعي', 'مصمم جرافيك', 'مصمم حركة'],
        'team_nums' => [5, 2, 2, 1],
        'team_copy' => 'لكل مشروع مصمم أول ومدير مشروع، ويُضاف المتخصصون حسب الحاجة.',

        'price_k' => 'الأسعار',
        'price_h' => 'مشروع محدد، أو تعاون شهري.',

        'plans' => [
            [
                'مشروع',
                'موقع أو علامة أو تجربة منتج من الفكرة حتى التسليم.',
                'من 6٬000 دولار',
                ['مدير مشروع ومصمم أول', 'استكشاف وتصميم وتحسين', 'مراجعات مجدولة', 'تطوير حسب الحاجة'],
            ],
            [
                'شريك تصميم',
                'فريق التصميم الخاص بك للمنتج والعلامة وكل ما حولهما.',
                'من 12٬000 دولار شهرياً',
                ['80 ساعة عمل فريق شهرياً', 'مدير مشروع ومصمم أول', 'منتج وموقع وعلامة', 'عروض وحركة وأصول الإطلاق'],
            ],
        ],

        'faq_k' => 'أسئلة شائعة',
        'faq' => [
            ['كيف تُحدد الأسعار؟', 'تُنفذ المشاريع بسعر ثابت حسب النطاق المتفق عليه، والتعاون الشهري حسب ساعات الفريق.'],
            ['هل يمكن البدء بمشروع واحد؟', 'نعم، ولا يلزمك الدخول في تعاون شهري.'],
            ['هل تعملون مع مطوريننا؟', 'نعم. نسلم ملفات منظمة وأصولاً ونماذج تفاعلية، ونبقى إلى جانب فريقكم أثناء التطوير.'],
            ['هل أحتاج إلى موجز كامل؟', 'لا. أخبرنا فقط بما تبنيه ولمن ومكان حاجتك للمساعدة.'],
        ],

        'end_1' => 'لنُدَوِّر معاً.',
        'end_2' => 'علامة أو منتج أو موقع، أخبرنا بما تبنيه.',
        'end_cta' => 'احجز مكالمة',
        'open' => 'عرض',
        'footer' => 'جميع الحقوق محفوظة',
        'all' => 'الكل',
        'step' => 'المرحلة',
    ],

    'en' => [
        'brand' => 'Donut Design',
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

        'svc' => [
            ['Product design', 'From first idea to production-ready product, shipped with engineers.'],
            ['Brand identity', 'Direction, logo and a system that grows with the business.'],
            ['Design systems', 'Components and rules that keep every team aligned.'],
            ['Motion', 'Animation that brings ideas to life, from onboarding to launch.'],
        ],

        'proc_k' => 'How we work',
        'proc_h1' => 'a clear path,',
        'proc_h2' => 'step by step',
        'proc_intro' => 'Every decision starts with understanding the problem and ends with building something meaningful.',

        'proc' => [
            ['Discover', 'We learn your goals, audience and challenges.'],
            ['Define', 'Together we shape the strategy and roadmap.'],
            ['Develop', 'We design, test and build the solution.'],
            ['Deliver', 'We measure outcomes and keep improving.'],
        ],

        'team_k' => 'Team',
        'team_h' => 'Small team. Big work.',
        'team_roles' => ['Product designers', 'AI engineers', 'Graphic designers', 'Motion designer'],
        'team_nums' => [5, 2, 2, 1],
        'team_copy' => 'Every project gets a design lead and a project manager, with specialists brought in as the work needs.',

        'price_k' => 'Pricing',
        'price_h' => 'A focused project, or an ongoing partnership.',

        'plans' => [
            [
                'Project',
                'A website, brand or product experience, from direction to delivery.',
                'From $6,000',
                ['Design lead & project manager', 'Exploration, design & refinement', 'Scheduled reviews & handoff', 'Development scoped to your needs'],
            ],
            [
                'Design partner',
                'Your design team for the product, brand and everything around it.',
                'From $12,000 / month',
                ['80 team hours per month', 'Design lead & project manager', 'Product, websites & brand', 'Decks, motion & launch assets'],
            ],
        ],

        'faq_k' => 'FAQ',
        'faq' => [
            ['How does pricing work?', 'Projects are fixed-fee based on the agreed scope. Partnerships are based on team hours each month.'],
            ['Can we start with one project?', 'Yes. There is no requirement to move into an ongoing partnership.'],
            ['Do you work with our developers?', 'Yes. We hand over organized files, assets and prototypes, and stay close to your team during the build.'],
            ['Do we need a full brief?', 'No. Just tell us what you are building, for whom, and where you need help.'],
        ],

        'end_1' => 'Let’s spin it up.',
        'end_2' => 'A brand, a product or a website. Tell us what you are building.',
        'end_cta' => 'Book a call',
        'open' => 'View',
        'footer' => 'All rights reserved',
        'all' => 'All',
        'step' => 'Step',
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

$projects_url = $page('projects', $projects_archive ?: home_url('/'));
$services_url = $page('services', $services_archive ?: home_url('/'));
$contact_url = $page('contact', home_url('/contact/'));

/* =========================================================
   LANGUAGE QUERY
========================================================= */

$language_args = [];

if (function_exists('pll_current_language')) {
    $current_language = pll_current_language('slug');

    if (!empty($current_language)) {
        $language_args['lang'] = $current_language;
    }
}

/* =========================================================
   PROJECTS
========================================================= */

$projects = new WP_Query(array_merge([
    'post_type'           => 'project',
    'post_status'         => 'publish',
    'posts_per_page'      => 6,
    'ignore_sticky_posts' => true,
], $language_args));

/* =========================================================
   PROJECT CATEGORIES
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
   SERVICES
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
<link href="https://fonts.googleapis.com/css2?family=Vazirmatn:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">

<main
    id="v3"
    class="<?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>"
    dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>"
    lang="<?php echo esc_attr($lang); ?>">



    <canvas id="v3-cv-back" aria-hidden="true"></canvas>
    <canvas id="v3-cv-front" aria-hidden="true"></canvas>

    <!-- =====================================================
     HERO
===================================================== -->

    <section class="v3-hero" aria-label="<?php echo esc_attr($s['brand']); ?>">

        <div class="v3-hero-stick">

            <div class="v3-veil" aria-hidden="true"></div>

            <div class="v3-hero-copy">
                <h1><?php echo esc_html($s['h1']); ?></h1>
                <p><?php echo esc_html($s['sub']); ?></p>
            </div>
            <div class="v3-hero-actions">

                <a class="v3-btn" href="<?php echo esc_url($contact_url); ?>">
                    <?php echo esc_html($s['cta']); ?>
                    <span aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span>
                </a>

                <a class="v3-ghost" href="<?php echo esc_url($projects_url); ?>">
                    <?php echo esc_html($s['cta2']); ?>
                </a>

            </div>


            <span class="v3-hint"><?php echo esc_html($s['hint']); ?></span>

        </div>



    </section>


    <!-- =====================================================
     PROJECTS
===================================================== -->

    <section class="v3-sec">

        <div class="v3-w">

            <div class="v3-head">

                <div>
                    <p class="v3-k"><?php echo esc_html($s['work_k']); ?></p>
                    <h2 class="v3-h2"><?php echo esc_html($s['work_h']); ?></h2>
                </div>

                <a class="v3-ghost" href="<?php echo esc_url($projects_url); ?>">
                    <?php echo esc_html($s['work_all']); ?>
                </a>

            </div>

            <?php if ($categories) : ?>

                <div class="v3-filters" role="group" aria-label="<?php echo esc_attr($s['work_k']); ?>">

                    <button type="button" aria-pressed="true" data-f="*">
                        <?php echo esc_html($s['all']); ?>
                    </button>

                    <?php foreach ($categories as $cat) : ?>

                        <button
                            type="button"
                            aria-pressed="false"
                            data-f="<?php echo esc_attr($cat->slug); ?>">
                            <?php echo esc_html($cat->name); ?>
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div class="v3-stack">

                <?php if ($projects->have_posts()) : ?>

                    <?php
                    $i = 0;

                    while ($projects->have_posts()) :
                        $projects->the_post();

                        $terms = get_the_terms(get_the_ID(), 'project_category');

                        $slugs = $terms && !is_wp_error($terms)
                            ? implode(' ', wp_list_pluck($terms, 'slug'))
                            : '';

                        $label = $terms && !is_wp_error($terms)
                            ? $terms[0]->name
                            : '';

                        $i++;
                    ?>

                        <a
                            class="v3-card"
                            style="--i:<?php echo (int) $i; ?>"
                            href="<?php the_permalink(); ?>"
                            data-p
                            data-cats="<?php echo esc_attr($slugs); ?>">

                            <div class="img">

                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('large', [
                                        'loading' => 'lazy',
                                    ]);
                                }
                                ?>

                            </div>

                            <div class="txt">

                                <div>

                                    <span class="no">
                                        <?php echo esc_html(sprintf('%02d', $i)); ?>
                                    </span>

                                    <h3><?php the_title(); ?></h3>

                                    <?php if ($label) : ?>
                                        <span class="lbl"><?php echo esc_html($label); ?></span>
                                    <?php endif; ?>

                                </div>

                                <span class="v3-ghost" style="align-self:flex-start">
                                    <?php echo esc_html($s['open']); ?>
                                    <span aria-hidden="true"><?php echo $is_rtl ? '←' : '↗'; ?></span>
                                </span>

                            </div>

                        </a>

                    <?php endwhile; ?>

                    <?php wp_reset_postdata(); ?>

                <?php else : ?>

                    <p><?php echo esc_html($s['work_empty']); ?></p>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
     SERVICES
===================================================== -->

    <section class="v3-sec">

        <div class="v3-w">

            <div class="v3-head">

                <div>
                    <p class="v3-k"><?php echo esc_html($s['svc_k']); ?></p>
                    <h2 class="v3-h2"><?php echo esc_html($s['svc_h']); ?></h2>
                </div>

                <a class="v3-ghost" href="<?php echo esc_url($services_url); ?>">
                    <?php echo esc_html($s['svc_all']); ?>
                </a>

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
                                <p style="margin-top:12px">
                                    <?php echo esc_html($service_description); ?>
                                </p>
                            </div>

                            <span class="arr" aria-hidden="true">
                                <?php echo $is_rtl ? '←' : '→'; ?>
                            </span>

                        </article>

                    <?php endwhile; ?>

                    <?php wp_reset_postdata(); ?>

                <?php else : ?>

                    <?php foreach ($s['svc'] as $sv) : ?>

                        <article class="v3-sc" data-p data-tilt>

                            <span class="ico" aria-hidden="true"></span>

                            <div>
                                <h3><?php echo esc_html($sv[0]); ?></h3>
                                <p style="margin-top:12px"><?php echo esc_html($sv[1]); ?></p>
                            </div>

                            <span class="arr" aria-hidden="true">
                                <?php echo $is_rtl ? '←' : '→'; ?>
                            </span>

                        </article>

                    <?php endforeach; ?>

                <?php endif; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
     HOW WE WORK — DOUBLE DIAMOND
===================================================== -->

    <section class="v3-process" id="v3-proc">

        <div class="v3-process-sticky">

            <div class="v3-process-inner">

                <div class="v3-process-copy">

                    <p class="v3-k"><?php echo esc_html($s['proc_k']); ?></p>

                    <h2>
                        <span><?php echo esc_html($s['proc_h1']); ?></span>
                        <span><?php echo esc_html($s['proc_h2']); ?></span>
                    </h2>

                    <p><?php echo esc_html($s['proc_intro']); ?></p>

                </div>

                <div class="v3-process-visual" aria-hidden="true"></div>

                <?php
                $process_cards = [
                    [
                        'number' => '01 / DISCOVER',
                        'title' => $s['proc'][0][0],
                        'text' => $s['proc'][0][1],
                    ],
                    [
                        'number' => '02 / DEFINE',
                        'title' => $s['proc'][1][0],
                        'text' => $s['proc'][1][1],
                    ],
                    [
                        'number' => '03 / DEVELOP',
                        'title' => $s['proc'][2][0],
                        'text' => $s['proc'][2][1],
                    ],
                    [
                        'number' => '04 / DELIVER',
                        'title' => $s['proc'][3][0],
                        'text' => $s['proc'][3][1],
                    ],
                ];
                ?>

                <div class="v3-process-bottom">

                    <div class="v3-process-progress">

                        <span class="current" id="v3-process-current">01</span>

                        <div class="v3-process-progress-line">
                            <span id="v3-process-progress-fill"></span>
                        </div>

                        <span>04</span>

                    </div>

                    <div class="v3-process-cards">

                        <?php foreach ($process_cards as $card) : ?>

                            <article class="v3-process-card" data-process-card>

                                <span class="number">
                                    <?php echo esc_html($card['number']); ?>
                                </span>

                                <h3><?php echo esc_html($card['title']); ?></h3>

                                <p><?php echo esc_html($card['text']); ?></p>

                            </article>

                        <?php endforeach; ?>

                    </div>

                </div>

            </div>

        </div>

    </section>

    <!-- =====================================================
     TEAM
===================================================== -->

    <section class="v3-sec">

        <div class="v3-w">

            <p class="v3-k" data-r><?php echo esc_html($s['team_k']); ?></p>

            <h2 class="v3-h2" data-r><?php echo esc_html($s['team_h']); ?></h2>

            <div class="v3-team" data-r>

                <?php foreach ($s['team_roles'] as $k => $role) : ?>

                    <div>
                        <b><?php echo esc_html($s['team_nums'][$k]); ?></b>
                        <span><?php echo esc_html($role); ?></span>
                    </div>

                <?php endforeach; ?>

            </div>

            <p data-r><?php echo esc_html($s['team_copy']); ?></p>

        </div>

    </section>

    <!-- =====================================================
     PRICING
===================================================== -->

    <section class="v3-sec">

        <div class="v3-w">

            <p class="v3-k" data-r><?php echo esc_html($s['price_k']); ?></p>

            <h2 class="v3-h2" style="margin-bottom:48px" data-r>
                <?php echo esc_html($s['price_h']); ?>
            </h2>

            <div class="v3-plans">

                <?php foreach ($s['plans'] as $p) : ?>

                    <article class="v3-plan" data-r>

                        <h3><?php echo esc_html($p[0]); ?></h3>

                        <p style="margin-top:10px"><?php echo esc_html($p[1]); ?></p>

                        <p class="pr"><?php echo esc_html($p[2]); ?></p>

                        <ul>

                            <?php foreach ($p[3] as $li) : ?>
                                <li><?php echo esc_html($li); ?></li>
                            <?php endforeach; ?>

                        </ul>

                        <a class="v3-btn" href="<?php echo esc_url($contact_url); ?>">
                            <?php echo esc_html($s['end_cta']); ?>
                        </a>

                    </article>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

    <!-- =====================================================
     FAQ
===================================================== -->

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

    <!-- =====================================================
     CLOSING
===================================================== -->

    <section class="v3-sec v3-end">

        <div class="v3-w">

            <h2 data-r><?php echo esc_html($s['end_1']); ?></h2>

            <p style="margin:0 auto" data-r>
                <?php echo esc_html($s['end_2']); ?>
            </p>

            <div style="margin-top:36px" data-r>

                <a class="v3-btn" href="<?php echo esc_url($contact_url); ?>">
                    <?php echo esc_html($s['end_cta']); ?>
                </a>

            </div>

            <div class="v3-foot">

                <span>Donut Design © <?php echo esc_html(date('Y')); ?></span>

                <span><?php echo esc_html($s['footer']); ?></span>

            </div>

        </div>

    </section>

</main>



<?php get_footer(); ?>
