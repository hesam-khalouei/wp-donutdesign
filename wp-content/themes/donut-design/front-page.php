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

        'team_k' => 'مدل همکاری',
        'team_h' => 'تخصص‌های متنوع، یک همکاری منسجم.',
        'team_copy' => 'دونات دیزاین یک استودیوی مستقل طراحی و فناوری است. مدیریت مسیر همکاری را بر عهده می‌گیریم و متناسب با نیاز هر پروژه، متخصصان حوزه‌های مرتبط را کنار هم می‌آوریم؛ از استراتژی و طراحی تا توسعه و اجرا.',

        'price_k' => 'مدل‌های همکاری',
        'price_h' => 'یک پروژه‌ی مشخص، یا همراهی در مسیر رشد.',

        'plans' => [
            [
                'پروژه‌محور',
                'همکاری متمرکز برای یک هدف مشخص، با دامنه و خروجی‌های روشن.',
                'تعریف‌شده بر اساس دامنه‌ی پروژه',
                ['دامنه و خروجی‌های توافق‌شده', 'انتخاب متخصصان متناسب با نیاز', 'مراحل و بازبینی‌های مشخص', 'طراحی و توسعه بر اساس نیاز'],
            ],
            [
                'همکاری مستمر',
                'همراهی در مسیر رشد محصول، برند یا تجربه‌ی دیجیتال شما.',
                'همکاری منعطف و ادامه‌دار',
                ['تعیین مشترک اولویت‌ها', 'ترکیب منعطف تخصص‌ها', 'پیگیری و بازبینی منظم', 'پشتیبانی در طراحی و فناوری'],
            ],
        ],

        'faq_k' => 'پرسش‌های متداول',
        'faq' => [
            ['هزینه‌ی همکاری چگونه مشخص می‌شود؟', 'ابتدا هدف‌ها، دامنه و محدودیت‌های پروژه را بررسی می‌کنیم؛ سپس بر اساس خروجی‌های موردنیاز، پیشنهاد همکاری و برآورد هزینه ارائه می‌دهیم.'],
            ['آیا می‌توانیم با یک پروژه شروع کنیم؟', 'بله. لازم نیست حتماً وارد همکاری مستمر شوید.'],
            ['آیا با توسعه‌دهندگان ما کار می‌کنید؟', 'بله. فایل‌های مرتب، دارایی‌ها و نمونه‌های تعاملی را تحویل می‌دهیم و در توسعه کنار تیم شما هستیم.'],
            ['برای شروع به بریف کامل نیاز است؟', 'نه. فقط بگویید چه می‌سازید، برای چه کسی و کجا کمک می‌خواهید.'],
        ],

        'end_cta' => 'رزرو تماس',
        'open' => 'مشاهده',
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

        'team_k' => 'طريقة تعاوننا',
        'team_h' => 'خبرات متنوعة، وتعاون متكامل.',
        'team_copy' => 'Donut Design استوديو مستقل للتصميم والتقنية. نتولى قيادة التعاون ونجمع المتخصصين المناسبين وفق احتياجات كل مشروع، من الاستراتيجية والتصميم إلى التطوير والتنفيذ.',

        'price_k' => 'طرق التعاون',
        'price_h' => 'مشروع محدد، أو تعاون مستمر.',

        'plans' => [
            [
                'مشروع محدد',
                'تعاون مركز لهدف واضح ونطاق ومخرجات متفق عليها.',
                'وفق نطاق المشروع',
                ['نطاق ومخرجات واضحة', 'اختيار المتخصصين حسب الحاجة', 'مراحل ومراجعات محددة', 'تصميم وتطوير وفق المتطلبات'],
            ],
            [
                'تعاون مستمر',
                'دعم متواصل مع تطور منتجك أو علامتك أو تجربتك الرقمية.',
                'تعاون مرن ومستمر',
                ['تحديد الأولويات معاً', 'مزيج مرن من التخصصات', 'متابعة ومراجعات منتظمة', 'دعم في التصميم والتقنية'],
            ],
        ],

        'faq_k' => 'أسئلة شائعة',
        'faq' => [
            ['كيف تُحدد تكلفة التعاون؟', 'نفهم أولاً الأهداف والنطاق والقيود، ثم نقدم مقترحاً للتعاون وتقديراً للتكلفة وفق المخرجات المطلوبة.'],
            ['هل يمكن البدء بمشروع واحد؟', 'نعم، ولا يلزمك الدخول في تعاون مستمر.'],
            ['هل تعملون مع مطوريننا؟', 'نعم. نسلم ملفات منظمة وأصولاً ونماذج تفاعلية، ونبقى إلى جانب فريقكم أثناء التطوير.'],
            ['هل أحتاج إلى موجز كامل؟', 'لا. أخبرنا فقط بما تبنيه ولمن ومكان حاجتك للمساعدة.'],
        ],

        'end_cta' => 'احجز مكالمة',
        'open' => 'عرض',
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

        'team_k' => 'Our model',
        'team_h' => 'A focused studio, built around your project.',
        'team_copy' => 'Donut Design is an independent design and technology studio. We lead each engagement and bring in specialists from relevant disciplines as the work requires—from strategy and design to engineering and delivery.',

        'price_k' => 'Engagement models',
        'price_h' => 'A focused project, or an ongoing partnership.',

        'plans' => [
            [
                'Project-based',
                'A focused engagement with clear goals, scope and deliverables agreed together.',
                'Scoped to the project',
                ['Clear scope and deliverables', 'Specialists selected for the work', 'Defined milestones and reviews', 'Design and development as needed'],
            ],
            [
                'Ongoing collaboration',
                'Continued support as your product, brand or digital experience evolves.',
                'A flexible ongoing engagement',
                ['Priorities agreed together', 'A flexible mix of disciplines', 'Regular progress and reviews', 'Support across design and technology'],
            ],
        ],

        'faq_k' => 'FAQ',
        'faq' => [
            ['How is an engagement scoped?', 'We first understand the goals, scope and constraints, then propose an approach and estimate based on the work required.'],
            ['Can we start with one project?', 'Yes. There is no requirement to move into an ongoing partnership.'],
            ['Do you work with our developers?', 'Yes. We hand over organized files, assets and prototypes, and stay close to your team during the build.'],
            ['Do we need a full brief?', 'No. Just tell us what you are building, for whom, and where you need help.'],
        ],

        'end_cta' => 'Book a call',
        'open' => 'View',
        'all' => 'All',
        'step' => 'Step',
    ],
];

$s = $S[$lang];

/* =========================================================
   URLS
========================================================= */

$projects_archive = get_post_type_archive_link('project');
$services_archive = get_post_type_archive_link('service');

$page = function ($slug, $fallback) {
    $source_page = get_page_by_path($slug, OBJECT, 'page');

    if ($source_page) {
        $translated_id = function_exists('pll_get_post')
            ? pll_get_post($source_page->ID)
            : 0;

        return get_permalink($translated_id ?: $source_page->ID);
    }

    return $fallback ?: home_url('/');
};

$projects_url = $page('projects', $projects_archive);
$services_url = $page('services', $services_archive);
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
   PROJECT CATEGORIES — ONLY CATEGORIES PRESENT IN SELECTED WORK
========================================================= */

$categories = [];

foreach ($projects->posts as $project_post) {
    $project_terms = get_the_terms($project_post->ID, 'project_category');

    if (!$project_terms || is_wp_error($project_terms)) {
        continue;
    }

    foreach ($project_terms as $project_term) {
        $categories[$project_term->term_id] = $project_term;
    }
}

$categories = array_values($categories);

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
                <h1 class="dd-display"><?php echo esc_html($s['h1']); ?></h1>
                <p class="dd-copy text-body leading-relaxed"><?php echo esc_html($s['sub']); ?></p>
            </div>
            <div class="v3-hero-actions flex flex-wrap items-center justify-center gap-2.5 px-4 md:gap-3.5 md:px-5">

                <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact_url); ?>">
                    <?php echo esc_html($s['cta']); ?>
                    <span aria-hidden="true"><?php echo $is_rtl ? '←' : '→'; ?></span>
                </a>

                <a class="dd-button dd-button--secondary" href="<?php echo esc_url($projects_url); ?>">
                    <?php echo esc_html($s['cta2']); ?>
                </a>

            </div>


            <span class="v3-hint dd-meta tracking-widest"><?php echo esc_html($s['hint']); ?></span>

        </div>



    </section>


    <!-- =====================================================
     PROJECTS
===================================================== -->

    <section class="v3-sec dd-section">

        <div class="dd-container">

            <div class="dd-section-heading">

                <div>
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['work_k']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['work_h']); ?></h2>
                </div>

                <a class="dd-button dd-button--secondary" href="<?php echo esc_url($projects_url); ?>">
                    <?php echo esc_html($s['work_all']); ?>
                </a>

            </div>

            <?php if ($categories) : ?>

                <div class="mb-10 flex flex-wrap gap-2.5" role="group" aria-label="<?php echo esc_attr($s['work_k']); ?>">

                    <button class="dd-filter" type="button" aria-pressed="true" data-f="*">
                        <?php echo esc_html($s['all']); ?>
                    </button>

                    <?php foreach ($categories as $cat) : ?>

                        <button
                            class="dd-filter"
                            type="button"
                            aria-pressed="false"
                            data-f="<?php echo esc_attr($cat->slug); ?>">
                            <?php echo esc_html($cat->name); ?>
                        </button>

                    <?php endforeach; ?>

                </div>

            <?php endif; ?>

            <div >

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
                            class="v3-card dd-card dd-card--interactive"
                            style="--i:<?php echo (int) $i; ?>"
                            href="<?php the_permalink(); ?>"
                            data-p
                            data-cats="<?php echo esc_attr($slugs); ?>">

                            <div class="img">

                                <?php
                                if (has_post_thumbnail()) {
                                    the_post_thumbnail('large', [
                                        'loading' => 'lazy',
                                        'alt' => esc_attr(get_the_title()),
                                    ]);
                                }
                                ?>

                            </div>

                            <div class="txt bg-surface min-w-0 p-6 md:p-10 flex flex-col justify-between gap-6">

                                <div>

                                    <span class="dd-meta">
                                        <?php echo esc_html(sprintf('%02d', $i)); ?>
                                    </span>

                                    <h3 class="dd-heading-3"><?php the_title(); ?></h3>

                                    <?php if ($label) : ?>
                                        <span class="dd-badge"><?php echo esc_html($label); ?></span>
                                    <?php endif; ?>

                                </div>

                                <span class="dd-button dd-button--secondary self-start">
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

    <section class="v3-sec dd-section">

        <div class="dd-container">

            <div class="dd-section-heading">

                <div>
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['svc_k']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['svc_h']); ?></h2>
                </div>

                <a class="dd-button dd-button--secondary" href="<?php echo esc_url($services_url); ?>">
                    <?php echo esc_html($s['svc_all']); ?>
                </a>

            </div>

            <div class="v3-svc grid grid-cols-1 gap-6 md:grid-cols-2">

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

                        <a class="v3-sc dd-card dd-card--interactive min-h-75 p-8 flex flex-col justify-between gap-6" data-p data-tilt href="<?php the_permalink(); ?>">

                            <span class="ico" aria-hidden="true"></span>

                            <div>
                                <h3 class="dd-heading-3 mb-1.5 md:mb-2.5"><?php echo esc_html($service_title); ?></h3>
                                <p class="dd-copy mt-3">
                                    <?php echo esc_html($service_description); ?>
                                </p>
                            </div>

                            <span class="arr text-brand text-2xl" aria-hidden="true">
                                <?php echo $is_rtl ? '←' : '→'; ?>
                            </span>

                        </a>

                    <?php endwhile; ?>

                    <?php wp_reset_postdata(); ?>

                <?php else : ?>

                    <?php foreach ($s['svc'] as $sv) : ?>

                        <article class="v3-sc dd-card min-h-75 p-8 flex flex-col justify-between gap-6" data-p data-tilt>

                            <span class="ico" aria-hidden="true"></span>

                            <div>
                                <h3 class="dd-heading-3 mb-1.5 md:mb-2.5"><?php echo esc_html($sv[0]); ?></h3>
                                <p class="dd-copy mt-3"><?php echo esc_html($sv[1]); ?></p>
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

    <section class="v3-process border-t border-border" id="v3-proc">

        <div class="v3-process-sticky">

            <div class="v3-process-inner dd-container dd-container--wide pt-10 md:pt-12 lg:pt-16">

                <div class="v3-process-copy">

                    <p class="dd-section-eyebrow"><?php echo esc_html($s['proc_k']); ?></p>

                    <h2 class="dd-heading-1 mb-3 md:mb-5">
                        <span class="block"><?php echo esc_html($s['proc_h1']); ?></span>
                        <span class="mt-2 block text-brand"><?php echo esc_html($s['proc_h2']); ?></span>
                    </h2>

                    <p class="dd-copy text-small leading-relaxed"><?php echo esc_html($s['proc_intro']); ?></p>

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

                    <div class="dd-meta tracking-widest flex w-full items-center gap-2.5 mb-3 md:gap-4.5 md:mb-4.5">

                        <span class="current text-brand font-extrabold" id="v3-process-current">01</span>

                        <div class="v3-process-progress-line">
                            <span id="v3-process-progress-fill"></span>
                        </div>

                        <span>04</span>

                    </div>

                    <div class="v3-process-cards grid grid-cols-2 gap-2.5 md:grid-cols-4 md:gap-3.5">

                        <?php foreach ($process_cards as $card) : ?>

                            <article class="v3-process-card dd-glass-card min-h-29 md:min-h-44 p-3 md:p-5" data-process-card>

                                <span class="number dd-meta dd-meta--brand tracking-widest flex items-center gap-1.5 mb-2 md:gap-2.25 md:mb-3.5">
                                    <?php echo esc_html($card['number']); ?>
                                </span>

                                <h3 class="dd-heading-3 mb-1.5 md:mb-2.5"><?php echo esc_html($card['title']); ?></h3>

                                <p class="text-small leading-relaxed text-content-muted max-w-[34ch]"><?php echo esc_html($card['text']); ?></p>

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

    <section class="v3-sec dd-section">

        <div class="dd-container">

            <div class="dd-section-heading" data-r>
                <div>
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['team_k']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['team_h']); ?></h2>
                </div>
            </div>

            <div class="v3-team mt-0 mb-10 grid grid-cols-1 gap-4" data-r>
                <div class="v3-team-copy dd-surface w-full max-w-none p-6 md:p-10">
                    <p class="dd-copy text-lg leading-relaxed md:text-xl"><?php echo esc_html($s['team_copy']); ?></p>
                </div>
            </div>

        </div>

    </section>

    <!-- =====================================================
     PRICING
===================================================== -->

    <section class="v3-sec dd-section">

        <div class="dd-container">

            <div class="dd-section-heading" data-r>
                <div>
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['price_k']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['price_h']); ?></h2>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">

                <?php foreach ($s['plans'] as $p) : ?>

                    <article class="v3-plan dd-card p-6 md:p-9" data-r>

                        <h3 class="dd-heading-3 mb-1.5 md:mb-2.5"><?php echo esc_html($p[0]); ?></h3>

                        <p class="dd-copy mt-2.5"><?php echo esc_html($p[1]); ?></p>

                        <span class="dd-badge dd-badge--brand"><?php echo esc_html($p[2]); ?></span>

                        <ul class="mb-7 grid list-none gap-2.5 p-0 text-content">

                            <?php foreach ($p[3] as $li) : ?>
                                <li><?php echo esc_html($li); ?></li>
                            <?php endforeach; ?>

                        </ul>

                        <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact_url); ?>">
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

    <section class="v3-sec dd-section">

        <div class="dd-container">

            <p class="dd-section-eyebrow" data-r><?php echo esc_html($s['faq_k']); ?></p>

            <div class="v3-faq" data-r>

                <?php foreach ($s['faq'] as $f) : ?>

                    <details class="dd-accordion">
                        <summary><?php echo esc_html($f[0]); ?></summary>
                        <p class="dd-copy dd-accordion__content"><?php echo esc_html($f[1]); ?></p>
                    </details>

                <?php endforeach; ?>

            </div>

        </div>

    </section>

</main>



<?php get_footer(); ?>
