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

    <style>
        /* =========================================================
   FOUNDATION
========================================================= */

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
            overflow: clip;
            transition: background .6s, color .6s;
            position: relative;
            isolation: isolate;
        }

        /* Light theme is inherited from the global header/site theme. */

        #v3[data-theme="light"],
        html[data-theme="light"] #v3,
        body[data-theme="light"] #v3,
        html.light-theme #v3,
        body.light-theme #v3,
        html.theme-light #v3,
        body.theme-light #v3,
        html.is-light #v3,
        body.is-light #v3 {
            --bg: #f6f2ea;
            --bg2: #ece6da;
            --ink: #15120e;
            --mute: #6b6459;
            --acc: #e0401a;
            --acc2: #ff9f74;
            --line: #15120e22;
            --card: #fffdf8;
        }

        #v3 * {
            box-sizing: border-box;
        }

        #v3 a {
            color: inherit;
            text-decoration: none;
        }

        #v3 button {
            font: inherit;
            color: inherit;
        }

        #v3 :focus-visible {
            outline: 2px solid var(--acc);
            outline-offset: 4px;
            border-radius: 4px;
        }

        #v3 h1,
        #v3 h2,
        #v3 h3 {
            margin: 0;
            font-weight: 900;
            line-height: 1.08;
            letter-spacing: -.025em;
        }

        #v3 p {
            margin: 0;
            color: var(--mute);
            max-width: 56ch;
        }

        .v3-w {
            width: min(1280px, 100% - 48px);
            margin-inline: auto;
        }

        .v3-sec {
            position: relative;
            padding: clamp(90px, 11vw, 160px) 0;
            border-top: 1px solid var(--line);
        }

        .v3-k {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: var(--mute);
            margin-bottom: 16px;
        }

        .v3-k::before {
            content: "";
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--acc);
        }

        .v3-h2 {
            font-size: clamp(40px, 6vw, 92px);
        }

        .v3-head {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: end;
            gap: 24px;
            margin-bottom: 56px;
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
            transition: transform .35s, box-shadow .35s;
        }

        .v3-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 22px 50px -12px var(--acc);
        }

        .v3-ghost {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 14px 22px;
            border-radius: 999px;
            border: 1px solid var(--line);
            font-weight: 700;
            transition: border-color .3s, color .3s;
        }

        .v3-ghost:hover {
            border-color: var(--acc);
            color: var(--acc);
        }

        /* =========================================================
   SHARED PARTICLE CANVASES — BACK / FRONT DEPTH
========================================================= */

        #v3-cv-back,
        #v3-cv-front {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            pointer-events: none;
            opacity: 0;
            visibility: hidden;
            transition: opacity .65s ease, visibility .65s;
        }

        #v3-cv-back {
            z-index: 1;
        }

        #v3-cv-front {
            z-index: 3;
        }

        #v3-cv-back.is-visible,
        #v3-cv-front.is-visible {
            visibility: visible;
        }

        /* =========================================================
   HERO
========================================================= */

        .v3-hero {
            position: relative;
            height: 190vh;
            isolation: isolate;
        }

        .v3-hero-stick {
            position: sticky;
            top: 0;
            height: 100vh;
            height: 100svh;
            overflow: hidden;
            display: grid;
            place-items: center;
            isolation: isolate;
        }

        .v3-veil {
            position: absolute;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background:
                radial-gradient(70vw 70vh at 50% 50%,
                    transparent 38%,
                    var(--bg) 100%);
            opacity: .8;
        }

        /* Headline sits between the two particle layers. */

        .v3-hero-copy {
            position: relative;
            z-index: 2;
            text-align: center;
            padding: 0 7vw;
            max-width: 1100px;
            pointer-events: none;
        }

        .v3-hero-copy h1 {
            font-size: clamp(42px, 7.4vw, 118px);
            text-shadow: 0 2px 30px var(--bg);
        }

        .v3-hero-copy p {
            margin: 24px auto 0;
            font-size: clamp(15px, 1.3vw, 19px);
            text-shadow: 0 2px 24px var(--bg);
        }

        /* CTA has its own independent high stacking layer. */

        .v3-hero-actions {
            position: absolute;
            z-index: 10;
            left: 0;
            right: 0;
            bottom: clamp(100px, 16vh, 170px);

            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            padding-inline: 20px;

            opacity: 1;
            visibility: visible;
            pointer-events: auto;
        }

        .v3-hero-actions a {
            position: relative;
            z-index: 10;
            isolation: isolate;
            box-shadow: 0 12px 34px -14px var(--acc);
        }

        .v3-hero-actions .v3-ghost {
            background: color-mix(in srgb, var(--bg) 82%, transparent);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
        }

        .v3-hint {
            position: absolute;
            bottom: 26px;
            left: 50%;
            translate: -50% 0;
            font-size: 12px;
            letter-spacing: .14em;
            color: var(--mute);
            z-index: 5;
            white-space: nowrap;
        }

        .v3-hint::after {
            content: "";
            display: block;
            margin: 10px auto 0;
            width: 1px;
            height: 26px;
            background: linear-gradient(var(--acc), transparent);
            animation: v3-drop 1.8s ease-in-out infinite;
        }

        @keyframes v3-drop {
            0% {
                transform: scaleY(0);
                transform-origin: top;
            }

            50% {
                transform: scaleY(1);
                transform-origin: top;
            }

            51% {
                transform-origin: bottom;
            }

            100% {
                transform: scaleY(0);
                transform-origin: bottom;
            }
        }

        /* =========================================================
   PROJECT CARDS
========================================================= */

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
            transform:
                translateY(calc((1 - var(--p, 1)) * 80px)) rotateX(calc((1 - var(--p, 1)) * 14deg));
            transform-origin: 50% 100%;
            transition: transform .2s linear, opacity .2s linear;
        }

        .v3-card .img {
            position: relative;
            overflow: hidden;
            background: var(--bg2);
        }

        .v3-card .img img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scale(calc(1.12 - var(--p, 1) * .12));
            transition: transform .4s linear;
        }

        .v3-card .txt {
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: clamp(24px, 4vw, 50px);
            background: var(--card);
        }

        .v3-card .no {
            font-size: 13px;
            color: var(--mute);
            letter-spacing: .08em;
        }

        .v3-card h3 {
            font-size: clamp(28px, 3.6vw, 52px);
            margin: 14px 0;
        }

        .v3-card .lbl {
            display: inline-block;
            padding: 6px 14px;
            border-radius: 999px;
            border: 1px solid var(--line);
            font-size: 13px;
            color: var(--mute);
        }

        .v3-card[hidden] {
            display: none;
        }

        .v3-filters {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 40px;
        }

        .v3-filters button {
            padding: 10px 20px;
            border-radius: 999px;
            border: 1px solid var(--line);
            background: none;
            cursor: pointer;
            font-weight: 700;
            font-size: 15px;
        }

        .v3-filters button[aria-pressed="true"] {
            background: var(--ink);
            color: var(--bg);
            border-color: var(--ink);
        }

        /* =========================================================
   SERVICES
========================================================= */

        .v3-svc {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 24px;
            perspective: 1200px;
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
            transform:
                translate3d(0, calc((1 - var(--p, 1)) * 120px), 0) rotateX(calc((1 - var(--p, 1)) * 30deg)) rotateX(var(--rx, 0deg)) rotateY(var(--ry, 0deg));
            transform-style: preserve-3d;
            transition: box-shadow .5s;
        }

        .v3-sc:hover {
            box-shadow: 0 30px 60px -28px var(--acc);
        }

        .v3-sc .ico {
            width: 58px;
            height: 58px;
            border-radius: 40% 60% 52% 48%;
            background: linear-gradient(145deg, var(--acc2), var(--acc));
            box-shadow: inset -8px -10px 18px rgba(0, 0, 0, .25);
            animation: v3-blob 9s ease-in-out infinite;
            transform: translateZ(40px);
        }

        .v3-sc:nth-child(2n) .ico {
            animation-delay: -3s;
        }

        .v3-sc:nth-child(3n) .ico {
            animation-delay: -6s;
        }

        @keyframes v3-blob {
            50% {
                border-radius: 55% 45% 38% 62%;
                transform: translateZ(40px) rotate(16deg);
            }
        }

        .v3-sc h3 {
            font-size: clamp(24px, 2.6vw, 34px);
            transform: translateZ(30px);
        }

        .v3-sc .arr {
            color: var(--acc);
            font-size: 22px;
            transform: translateZ(30px);
        }

        /* =========================================================
   HOW WE WORK — DOUBLE DIAMOND
========================================================= */

        .v3-process {
            position: relative;
            height: 430vh;
            border-top: 1px solid var(--line);
            isolation: isolate;
        }

        .v3-process-sticky {
            position: sticky;
            top: 0;
            height: 100vh;
            height: 100svh;
            min-height: 680px;
            overflow: hidden;
            isolation: isolate;
        }

        .v3-process-inner {
            position: relative;
            width: min(1280px, 100% - 48px);
            height: 100%;
            margin-inline: auto;
        }

        .v3-process-copy {
            position: absolute;
            z-index: 4;
            top: clamp(65px, 10vh, 120px);
            inset-inline-start: 0;
            width: min(43%, 510px);
        }

        .v3-process-copy .v3-k {
            margin-bottom: 18px;
        }

        .v3-process-copy h2 {
            font-size: clamp(40px, 5.2vw, 76px);
            line-height: .98;
            letter-spacing: -.055em;
            margin-bottom: 20px;
        }

        .v3-process-copy h2 span {
            display: block;
        }

        .v3-process-copy h2 span+span {
            color: var(--acc);
            margin-top: 7px;
        }

        .v3-process-copy>p {
            font-size: 14px;
            line-height: 1.9;
            max-width: 420px;
        }

        .v3-process-visual {
            position: absolute;
            top: 8%;
            inset-inline-end: 0;
            width: 60%;
            height: 57%;
            pointer-events: none;
        }

        .v3-process-bottom {
            position: absolute;
            z-index: 5;
            inset-inline: 0;
            bottom: clamp(58px, 9vh, 94px);
        }

        .v3-process-progress {
            display: flex;
            align-items: center;
            gap: 18px;
            width: 100%;
            margin-bottom: 18px;
            color: var(--mute);
            font-size: 11px;
            letter-spacing: .14em;
        }

        .v3-process-progress .current {
            color: var(--acc);
            font-weight: 800;
        }

        .v3-process-progress-line {
            height: 2px;
            flex: 1;
            background: var(--line);
            overflow: hidden;
            position: relative;
            border-radius: 10px;
        }

        .v3-process-progress-line span {
            position: absolute;
            inset-block: 0;
            inset-inline-start: 0;
            width: 0;
            background: var(--acc);
            box-shadow: 0 0 14px var(--acc);
            border-radius: 10px;
            transition: width .12s linear;
        }

        .v3-process-cards {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 14px;
        }

        .v3-process-card {
            position: relative;
            min-height: 174px;
            padding: 20px 21px;
            overflow: hidden;
            border-radius: 20px;

            background:
                linear-gradient(145deg,
                    color-mix(in srgb, var(--card) 62%, transparent),
                    color-mix(in srgb, var(--card) 34%, transparent));

            border: 1px solid color-mix(in srgb, var(--ink) 13%, transparent);

            -webkit-backdrop-filter: blur(24px) saturate(145%);
            backdrop-filter: blur(24px) saturate(145%);

            box-shadow:
                0 18px 55px rgba(0, 0, 0, .12),
                inset 0 1px 0 rgba(255, 255, 255, .07);

            opacity: .16;
            transform: translateY(20px) scale(.97);
            filter: blur(5px);

            transition:
                opacity .5s ease,
                transform .65s cubic-bezier(.2, .8, .2, 1),
                filter .5s ease,
                border-color .45s ease,
                box-shadow .45s ease;
        }

        #v3[data-theme="light"] .v3-process-card,
        html[data-theme="light"] #v3 .v3-process-card,
        body[data-theme="light"] #v3 .v3-process-card,
        html.light-theme #v3 .v3-process-card,
        body.light-theme #v3 .v3-process-card,
        html.theme-light #v3 .v3-process-card,
        body.theme-light #v3 .v3-process-card,
        html.is-light #v3 .v3-process-card,
        body.is-light #v3 .v3-process-card {
            background:
                linear-gradient(145deg,
                    rgba(255, 255, 255, .76),
                    rgba(255, 253, 248, .48));

            border-color: rgba(21, 18, 14, .12);

            box-shadow:
                0 18px 55px rgba(54, 39, 22, .08),
                inset 0 1px 0 rgba(255, 255, 255, .85);
        }

        .v3-process-card::before {
            content: "";
            position: absolute;
            inset: 0;
            pointer-events: none;
            opacity: 0;
            background:
                radial-gradient(280px 130px at 10% 0%,
                    color-mix(in srgb, var(--acc) 18%, transparent),
                    transparent 70%);
            transition: opacity .5s ease;
        }

        .v3-process-card.active {
            opacity: 1;
            transform: translateY(0) scale(1);
            filter: blur(0);
            border-color: color-mix(in srgb, var(--acc) 62%, transparent);
            box-shadow:
                0 18px 55px -24px color-mix(in srgb, var(--acc) 40%, transparent),
                inset 0 1px 0 rgba(255, 255, 255, .12);
        }

        .v3-process-card.active::before {
            opacity: 1;
        }

        .v3-process-card .number {
            position: relative;
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 10px;
            font-weight: 800;
            color: var(--acc);
            margin-bottom: 14px;
            letter-spacing: .13em;
        }

        .v3-process-card .number::before {
            content: "";
            width: 6px;
            height: 6px;
            flex: 0 0 6px;
            border-radius: 50%;
            background: var(--acc);
            box-shadow: 0 0 12px var(--acc);
        }

        .v3-process-card h3 {
            position: relative;
            font-size: clamp(18px, 1.65vw, 25px);
            line-height: 1.2;
            margin-bottom: 10px;
        }

        .v3-process-card p {
            position: relative;
            font-size: 12px;
            line-height: 1.75;
            max-width: 34ch;
        }

        /* =========================================================
   STATIC SECTIONS
========================================================= */

        .v3-team {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 18px;
            margin: 40px 0;
        }

        .v3-team div {
            padding: 28px 20px;
            border-radius: 22px;
            background: var(--card);
            border: 1px solid var(--line);
        }

        .v3-team b {
            display: block;
            font: 900 52px/1 Vazirmatn, sans-serif;
            color: var(--acc);
        }

        .v3-team span {
            font-weight: 700;
        }

        .v3-plans {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 22px;
        }

        .v3-plan {
            padding: 36px;
            border-radius: 30px;
            background: var(--card);
            border: 1px solid var(--line);
        }

        .v3-plan .pr {
            font: 900 clamp(28px, 3vw, 40px) Vazirmatn, sans-serif;
            margin: 14px 0 20px;
            color: var(--ink);
        }

        .v3-plan ul {
            margin: 0 0 26px;
            padding: 0;
            list-style: none;
            display: grid;
            gap: 10px;
            color: var(--ink);
        }

        .v3-plan li::before {
            content: "✳  ";
            color: var(--acc);
        }

        .v3-faq details {
            border-bottom: 1px solid var(--line);
            padding: 24px 0;
        }

        .v3-faq summary {
            cursor: pointer;
            font-size: clamp(18px, 2vw, 24px);
            font-weight: 700;
            list-style: none;
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .v3-faq summary::after {
            content: "+";
            color: var(--acc);
            font-size: 26px;
            transition: transform .3s;
        }

        .v3-faq details[open] summary::after {
            transform: rotate(45deg);
        }

        .v3-faq details p {
            margin-top: 14px;
        }

        .v3-end {
            text-align: center;
            padding-bottom: 40px;
        }

        .v3-end h2 {
            font-size: clamp(50px, 10vw, 150px);
            margin-bottom: 26px;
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
            color: var(--mute);
        }

        /* =========================================================
   REVEALS
========================================================= */

        [data-r] {
            opacity: 0;
            transform: translateY(24px);
            transition: opacity .8s, transform .8s cubic-bezier(.2, .7, .2, 1);
        }

        [data-r].on {
            opacity: 1;
            transform: none;
        }

        /* =========================================================
   RESPONSIVE
========================================================= */

        @media (max-width: 900px) {
            .v3-card {
                grid-template-columns: 1fr;
                height: auto;
                top: auto;
                position: relative;
                opacity: 1;
                transform: none;
            }

            .v3-card .img {
                aspect-ratio: 4 / 3;
            }

            .v3-svc,
            .v3-plans {
                grid-template-columns: 1fr;
            }

            .v3-team {
                grid-template-columns: 1fr 1fr;
            }

            .v3-process {
                height: 390vh;
            }

            .v3-process-copy {
                top: 7%;
                width: min(52%, 420px);
            }

            .v3-process-copy h2 {
                font-size: clamp(38px, 6vw, 58px);
            }

            .v3-process-visual {
                top: 8%;
                width: 62%;
                height: 55%;
            }

            .v3-process-bottom {
                bottom: 62px;
            }

            .v3-process-cards {
                gap: 9px;
            }

            .v3-process-card {
                min-height: 154px;
                padding: 15px;
                border-radius: 16px;
            }

            .v3-process-card h3 {
                font-size: 18px;
            }

            .v3-process-card p {
                font-size: 11px;
            }
        }

        @media (max-width: 600px) {
            .v3-w {
                width: calc(100% - 32px);
            }

            .v3-hero-copy {
                padding-inline: 22px;
                transform: translateY(-35px);
            }

            .v3-hero-copy h1 {
                font-size: clamp(38px, 10vw, 58px);
                line-height: 1.2;
            }

            .v3-hero-copy p {
                margin-top: 18px;
                font-size: 14px;
            }

            .v3-hero-actions {
                bottom: 105px;
                gap: 10px;
                padding-inline: 16px;
            }

            .v3-hero-actions .v3-btn,
            .v3-hero-actions .v3-ghost {
                padding: 12px 18px;
                font-size: 13px;
            }

            .v3-team {
                grid-template-columns: 1fr 1fr;
            }

            .v3-process {
                height: 360vh;
            }

            .v3-process-sticky {
                min-height: 620px;
            }

            .v3-process-inner {
                width: calc(100% - 32px);
            }

            .v3-process-copy {
                top: 8%;
                width: 100%;
                max-width: 100%;
            }

            .v3-process-copy h2 {
                font-size: clamp(34px, 9vw, 48px);
                margin-bottom: 12px;
            }

            .v3-process-copy>p {
                font-size: 12px;
                max-width: 42ch;
            }

            .v3-process-visual {
                top: 22%;
                inset-inline: 0;
                width: 100%;
                height: 40%;
            }

            .v3-process-bottom {
                bottom: 48px;
            }

            .v3-process-progress {
                gap: 10px;
                margin-bottom: 12px;
            }

            .v3-process-cards {
                grid-template-columns: repeat(2, minmax(0, 1fr));
                gap: 9px;
            }

            .v3-process-card {
                min-height: 116px;
                padding: 12px;
                border-radius: 14px;
            }

            .v3-process-card .number {
                margin-bottom: 7px;
                font-size: 8px;
                gap: 6px;
            }

            .v3-process-card h3 {
                font-size: 16px;
                margin-bottom: 5px;
            }

            .v3-process-card p {
                font-size: 10px;
                line-height: 1.6;
            }
        }

        /* =========================================================
   REDUCED MOTION
========================================================= */

        @media (prefers-reduced-motion: reduce) {

            #v3 *,
            #v3 *::before,
            #v3 *::after {
                animation: none !important;
                transition: none !important;
            }

            .v3-card,
            .v3-sc {
                opacity: 1 !important;
                transform: none !important;
                position: relative !important;
                top: auto !important;
            }

            .v3-hero {
                height: auto;
            }

            .v3-hero-stick {
                position: relative;
                height: auto;
                min-height: 80vh;
                padding: 160px 0 100px;
            }

            #v3-cv-back,
            #v3-cv-front {
                display: none !important;
            }

            .v3-process {
                height: auto;
            }

            .v3-process-sticky {
                position: relative;
                height: auto;
                min-height: 100vh;
                padding: 80px 0;
                overflow: visible;
            }

            .v3-process-inner {
                height: auto;
            }

            .v3-process-copy,
            .v3-process-bottom {
                position: relative;
                inset: auto;
                width: 100%;
                margin-bottom: 30px;
            }

            .v3-process-visual {
                display: none;
            }

            .v3-process-card {
                opacity: 1;
                transform: none;
                filter: none;
            }

            [data-r] {
                opacity: 1;
                transform: none;
            }
        }
    </style>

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

<script>
    (function() {
        'use strict';

        const root = document.getElementById('v3');
        if (!root) return;

        const canvasBack = document.getElementById('v3-cv-back');
        const canvasFront = document.getElementById('v3-cv-front');

        const hero = root.querySelector('.v3-hero');
        const heroActions = root.querySelector('.v3-hero-actions');

        const secondSection = hero ?
            hero.nextElementSibling :
            null;
        const processSection = document.getElementById('v3-proc');

        const teamSection = root.querySelector('.v3-team') ?
            root.querySelector('.v3-team').closest('.v3-sec') :
            null;

        const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;

        const clamp = (v, a, b) => Math.max(a, Math.min(b, v));
        const smooth = t => t * t * (3 - 2 * t);
        const mix = (a, b, t) => a + (b - a) * t;
        const TAU = Math.PI * 2;

        /* =====================================================
           GLOBAL THEME SYNC
           Theme is controlled by the site's header.
           No local toggle or localStorage override here.
        ===================================================== */

        let isDark = true;

        function detectGlobalTheme() {
            const html = document.documentElement;
            const body = document.body;

            const themeValues = [
                html.dataset.theme,
                body.dataset.theme,
                html.dataset.colorScheme,
                body.dataset.colorScheme,
                html.dataset.mode,
                body.dataset.mode
            ].filter(Boolean).map(value => value.toLowerCase());

            const lightClasses = [
                'light-theme',
                'theme-light',
                'is-light',
                'light',
                'light-mode',
                'mode-light'
            ];

            const darkClasses = [
                'dark-theme',
                'theme-dark',
                'is-dark',
                'dark',
                'dark-mode',
                'mode-dark'
            ];

            const hasLightClass = lightClasses.some(name =>
                html.classList.contains(name) ||
                body.classList.contains(name)
            );

            const hasDarkClass = darkClasses.some(name =>
                html.classList.contains(name) ||
                body.classList.contains(name)
            );

            const explicitlyLight = [
                'light',
                'bright'
            ].includes(themeValues.find(value => ['light', 'bright'].includes(value)));

            const explicitlyDark = [
                'dark'
            ].includes(themeValues.find(value =>
                value === 'dark'
            ));

            if (explicitlyLight || hasLightClass) {
                isDark = false;
            } else if (explicitlyDark || hasDarkClass) {
                isDark = true;
            } else {
                const colorScheme = getComputedStyle(html).colorScheme;

                if (colorScheme === 'light') {
                    isDark = false;
                } else if (colorScheme === 'dark') {
                    isDark = true;
                }
            }

            root.dataset.theme = isDark ? 'dark' : 'light';
        }

        detectGlobalTheme();

        const themeObserver = new MutationObserver(() => {
            detectGlobalTheme();
        });

        themeObserver.observe(document.documentElement, {
            attributes: true,
            attributeFilter: ['class', 'data-theme']
        });

        themeObserver.observe(document.body, {
            attributes: true,
            attributeFilter: ['class', 'data-theme']
        });

        /* Optional event hook for themes toggled through a header script. */

        window.addEventListener('donut-theme-change', detectGlobalTheme);
        window.addEventListener('theme-change', detectGlobalTheme);

        /* =====================================================
           REDUCED MOTION
        ===================================================== */

        if (reduce) {
            root.querySelectorAll('[data-r]').forEach(el => {
                el.classList.add('on');
            });

            root.querySelectorAll('[data-process-card]').forEach(el => {
                el.classList.add('active');
            });

            return;
        }

        /* =====================================================
           REVEAL OBSERVER
        ===================================================== */

        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('on');
                    observer.unobserve(entry.target);
                }
            });
        }, {
            threshold: .15
        });

        root.querySelectorAll('[data-r]').forEach(el => {
            revealObserver.observe(el);
        });

        /* =====================================================
           PROJECT FILTER
        ===================================================== */

        const filterButtons = [...root.querySelectorAll('[data-f]')];
        const projectCards = [...root.querySelectorAll('.v3-card')];

        filterButtons.forEach(button => {
            button.addEventListener('click', () => {
                filterButtons.forEach(item => {
                    item.setAttribute(
                        'aria-pressed',
                        item === button ? 'true' : 'false'
                    );
                });

                projectCards.forEach(card => {
                    const selected = button.dataset.f;
                    const categories = (card.dataset.cats || '').split(' ');

                    card.hidden = !(
                        selected === '*' ||
                        categories.includes(selected)
                    );
                });
            });
        });

        /* =====================================================
           SCROLL PROGRESS — PROJECTS AND SERVICES
        ===================================================== */

        const progressElements = [...root.querySelectorAll('[data-p]')];

        function updateScrollElements() {
            const vh = window.innerHeight;

            progressElements.forEach(el => {
                const rect = el.getBoundingClientRect();

                const progress = smooth(
                    clamp((vh - rect.top) / (vh * .75), 0, 1)
                );

                el.style.setProperty('--p', progress.toFixed(3));
            });
        }

        let scrollTicking = false;

        function requestScrollUpdate() {
            if (scrollTicking) return;

            scrollTicking = true;

            requestAnimationFrame(() => {
                updateScrollElements();
                scrollTicking = false;
            });
        }

        window.addEventListener('scroll', requestScrollUpdate, {
            passive: true
        });

        window.addEventListener('resize', requestScrollUpdate);
        updateScrollElements();

        /* =====================================================
           SERVICE TILT
        ===================================================== */

        if (fine) {
            root.querySelectorAll('[data-tilt]').forEach(card => {

                card.addEventListener('pointermove', event => {
                    const rect = card.getBoundingClientRect();

                    const x = (event.clientX - rect.left) / rect.width;
                    const y = (event.clientY - rect.top) / rect.height;

                    card.style.setProperty(
                        '--rx',
                        ((.5 - y) * 10).toFixed(2) + 'deg'
                    );

                    card.style.setProperty(
                        '--ry',
                        ((x - .5) * 12).toFixed(2) + 'deg'
                    );
                });

                card.addEventListener('pointerleave', () => {
                    card.style.setProperty('--rx', '0deg');
                    card.style.setProperty('--ry', '0deg');
                });

            });
        }

        /* =====================================================
           PARTICLE ENGINE
        ===================================================== */

        if (!canvasBack || !canvasFront || !hero || !processSection) return;

        const ctxBack = canvasBack.getContext('2d');
        const ctxFront = canvasFront.getContext('2d');

        if (!ctxBack || !ctxFront) return;

        const N = window.innerWidth < 700 ? 850 : 1500;
        const random = Math.random;

        const spiral = new Float32Array(N * 3);
        const donut = new Float32Array(N * 3);
        const doubleDiamond = new Float32Array(N * 3);
        const position = new Float32Array(N * 3);

        const offset = new Float32Array(N * 2);
        const velocity = new Float32Array(N * 2);
        const accent = new Uint8Array(N);

        /* =====================================================
           GALAXY SPIRAL + ORIGINAL DONUT
        ===================================================== */

        for (let i = 0; i < N; i++) {

            const t = i / N;
            const arm = i % 3;

            const radius = (.14 + .96 * Math.pow(t, .78)) * 1.75;
            const angle = arm * 2.094 + t * 9.5;

            spiral[i * 3] = Math.cos(angle) * radius;
            spiral[i * 3 + 1] = (random() - .5) * .07 * (1 + radius);
            spiral[i * 3 + 2] = Math.sin(angle) * radius;

            const u = random() * TAU;
            const v = random() * TAU;

            const majorRadius = .86;
            const minorRadius = .3;
            const q = majorRadius + minorRadius * Math.cos(v);

            donut[i * 3] = q * Math.cos(u);
            donut[i * 3 + 1] = minorRadius * Math.sin(v);
            donut[i * 3 + 2] = q * Math.sin(u);

            accent[i] = random() < .075 ? 1 : 0;
        }

        position.set(spiral);

        /* =====================================================
           DOUBLE DIAMOND PARTICLE DISTRIBUTION
        ===================================================== */

        function sampleDiamondPoint() {

            const chooseLeft = random() < .5;
            const centerX = chooseLeft ? -1.05 : 1.05;

            const width = 1.05;
            const height = 1.15;

            let x;
            let y;

            const distribution = random();

            /*
             * 62% particles on the diamond edges.
             */

            if (distribution < .62) {

                const vertices = [
                    [0, -height],
                    [width, 0],
                    [0, height],
                    [-width, 0],
                ];

                const edge = Math.floor(random() * 4);
                const t = random();

                const a = vertices[edge];
                const b = vertices[(edge + 1) % 4];

                x = mix(a[0], b[0], t);
                y = mix(a[1], b[1], t);

                const edgeJitter = .035;

                x += (random() - .5) * edgeJitter;
                y += (random() - .5) * edgeJitter;

            } else if (distribution < .90) {

                /*
                 * 20% interior particles.
                 */

                const angle = random() * TAU;
                const radius = .48 + Math.pow(random(), 1.8) * .48;

                const boundaryX = Math.cos(angle) * width;
                const boundaryY = Math.sin(angle) * height;

                x = boundaryX * radius;
                y = boundaryY * radius;

            } else {

                /*
                 * Central junction cluster.
                 */

                const gaussianX =
                    random() + random() + random() + random() - 2;

                const gaussianY =
                    random() + random() + random() + random() - 2;

                x = gaussianX * .40;
                y = gaussianY * .46;

            }

            return [
                x + centerX,
                y,
                (random() - .5) * .035
            ];
        }

        for (let i = 0; i < N; i++) {
            const point = sampleDiamondPoint();

            doubleDiamond[i * 3] = point[0];
            doubleDiamond[i * 3 + 1] = point[1];
            doubleDiamond[i * 3 + 2] = point[2];
        }

        /* =====================================================
           CANVAS SIZE
        ===================================================== */

        let W = 0;
        let H = 0;
        let DPR = 1;

        function resizeCanvas() {
            DPR = Math.min(window.devicePixelRatio || 1, 2);

            W = window.innerWidth;
            H = window.innerHeight;

            [canvasBack, canvasFront].forEach(canvas => {
                canvas.width = Math.round(W * DPR);
                canvas.height = Math.round(H * DPR);

                canvas.style.width = W + 'px';
                canvas.style.height = H + 'px';
            });

            ctxBack.setTransform(DPR, 0, 0, DPR, 0, 0);
            ctxFront.setTransform(DPR, 0, 0, DPR, 0, 0);
        }

        resizeCanvas();
        window.addEventListener('resize', resizeCanvas);

        /* =====================================================
           POINTER INTERACTION
        ===================================================== */

        let mouseX = -9999;
        let mouseY = -9999;
        let pointerInside = false;

        hero.addEventListener('pointermove', event => {
            mouseX = event.clientX;
            mouseY = event.clientY;
            pointerInside = true;
        }, {
            passive: true
        });

        hero.addEventListener('pointerleave', () => {
            pointerInside = false;
        });

        /* =====================================================
           SECTION VISIBILITY
        ===================================================== */

        let heroVisible = false;
        let processVisible = false;
        let teamVisible = false;

        const visibilityObserver = new IntersectionObserver(entries => {

            entries.forEach(entry => {

                if (entry.target === hero) {
                    heroVisible = entry.isIntersecting;
                }

                if (entry.target === processSection) {
                    processVisible = entry.isIntersecting;
                }

                if (entry.target === teamSection) {
                    teamVisible = entry.isIntersecting;
                }

            });

        }, {
            threshold: 0
        });

        visibilityObserver.observe(hero);
        visibilityObserver.observe(processSection);

        if (teamSection) {
            visibilityObserver.observe(teamSection);
        }

        /* =====================================================
           SECTION SCROLL PROGRESS
        ===================================================== */

        function getProgress(section) {
            const rect = section.getBoundingClientRect();

            const distance = Math.max(
                1,
                section.offsetHeight - window.innerHeight
            );

            return clamp(-rect.top / distance, 0, 1);
        }

        /* =====================================================
           PROCESS UI
        ===================================================== */

        const processCards = [
            ...root.querySelectorAll('[data-process-card]')
        ];

        const processProgressFill = document.getElementById(
            'v3-process-progress-fill'
        );

        const processCurrent = document.getElementById(
            'v3-process-current'
        );

        function updateProcessInterface(progress) {

            if (processProgressFill) {
                processProgressFill.style.width =
                    (progress * 100).toFixed(2) + '%';
            }

            const activeIndex = Math.min(
                3,
                Math.max(0, Math.floor(progress * 4))
            );

            if (processCurrent) {
                processCurrent.textContent =
                    String(activeIndex + 1).padStart(2, '0');
            }

            processCards.forEach((card, index) => {

                const start = index * .25 + .025;
                const active = progress >= start;

                card.classList.toggle('active', active);

            });
        }

        /* =====================================================
           DOUBLE DIAMOND ROUTE
        ===================================================== */

        function drawRoute(progress, centerX, centerY, scale, opacity) {

            const nodes = [
                [centerX - scale * 2.1, centerY],
                [centerX - scale * 1.05, centerY - scale * 1.15],
                [centerX, centerY],
                [centerX + scale * 1.05, centerY + scale * 1.15],
                [centerX + scale * 2.1, centerY],
            ];

            const segments = [
                [0, 1],
                [1, 2],
                [2, 3],
                [3, 4],
            ];

            ctxFront.save();

            ctxFront.globalAlpha = opacity;
            ctxFront.lineWidth = Math.max(1.2, Math.min(2, W * .0015));
            ctxFront.lineCap = 'round';
            ctxFront.lineJoin = 'round';

            ctxFront.shadowColor = isDark ?
                'rgba(255,90,42,.8)' :
                'rgba(224,64,26,.65)';

            ctxFront.shadowBlur = 18;

            segments.forEach((segment, index) => {

                const segmentProgress = clamp(
                    progress * 4 - index,
                    0,
                    1
                );

                if (segmentProgress <= 0) return;

                const a = nodes[segment[0]];
                const b = nodes[segment[1]];

                ctxFront.beginPath();
                ctxFront.moveTo(a[0], a[1]);

                ctxFront.lineTo(
                    mix(a[0], b[0], segmentProgress),
                    mix(a[1], b[1], segmentProgress)
                );

                ctxFront.strokeStyle = isDark ?
                    'rgba(255,116,72,.98)' :
                    'rgba(224,64,26,.98)';

                ctxFront.stroke();
            });

            nodes.forEach((node, index) => {

                const nodeProgress = clamp(
                    progress * 5 - index,
                    0,
                    1
                );

                if (nodeProgress <= 0) return;

                ctxFront.beginPath();

                ctxFront.arc(
                    node[0],
                    node[1],
                    3 + nodeProgress * 2,
                    0,
                    TAU
                );

                ctxFront.fillStyle = isDark ? '#ff7448' : '#e0401a';
                ctxFront.fill();

                ctxFront.beginPath();

                ctxFront.arc(
                    node[0],
                    node[1],
                    9 + nodeProgress * 4,
                    0,
                    TAU
                );

                ctxFront.strokeStyle = isDark ?
                    'rgba(255,116,72,.3)' :
                    'rgba(224,64,26,.24)';

                ctxFront.lineWidth = 1;
                ctxFront.stroke();

            });

            ctxFront.restore();
        }

        /* =====================================================
           ANIMATION LOOP
        ===================================================== */

        let lastFrame = performance.now();
        let startTime = lastFrame;

        function frame(now) {

            requestAnimationFrame(frame);

            const inProcessPhase = processVisible || teamVisible;

            if (!heroVisible && !inProcessPhase) {
                ctxBack.clearRect(0, 0, W, H);
                ctxFront.clearRect(0, 0, W, H);

                canvasBack.style.opacity = '0';
                canvasFront.style.opacity = '0';

                canvasBack.classList.remove('is-visible');
                canvasFront.classList.remove('is-visible');

                if (heroActions) {
                    heroActions.style.opacity = '0';
                    heroActions.style.visibility = 'hidden';
                    heroActions.style.pointerEvents = 'none';
                }

                return;
            }

            const delta = Math.min(40, now - lastFrame) / 1000;
            lastFrame = now;

            const heroProgress = getProgress(hero);
            const processProgress = getProgress(processSection);

            const mobile = W < 700;
            const time = (now - startTime) / 1000;

            /* =================================================
               TEAM TRANSITION
            ================================================= */

            let teamFade = 0;

            if (teamSection) {

                const teamRect = teamSection.getBoundingClientRect();

                teamFade = smooth(
                    clamp((H - teamRect.top) / H, 0, 1)
                );

            }

            const processPhase = inProcessPhase;

            /* =================================================
               HERO PHASES
            ================================================= */

            const heroMorph = smooth(
                clamp(heroProgress / .58, 0, 1)
            );

            /*
             * Hero particles stay visible until the next section
             * enters the viewport.
             *
             * Fade starts when the next section reaches the viewport
             * bottom and completes when it reaches viewport center.
             */

            const secondSectionTop = secondSection ?
                secondSection.getBoundingClientRect().top :
                H;

            const secondSectionProgress = clamp(
                (H - secondSectionTop) / (H * .5),
                0,
                1
            );

            const heroFade = 1 - smooth(secondSectionProgress);

            /* =================================================
               PROCESS PHASES
            ================================================= */

            const processFade = smooth(
                clamp(processProgress / .12, 0, 1)
            );

            const diamondMorph = smooth(
                clamp((processProgress - .04) / .39, 0, 1)
            );

            const movementProgress = smooth(
                clamp((processProgress - .31) / .29, 0, 1)
            );

            const routeProgress = smooth(
                clamp((processProgress - .48) / .48, 0, 1)
            );

            updateProcessInterface(routeProgress);

            /* =================================================
               DIAMOND -> DONUT MORPH
            ================================================= */

            const effectiveDiamondMorph =
                diamondMorph * (1 - teamFade);

            /* =================================================
               PARTICLE TARGETS
            ================================================= */

            const easing = 1 - Math.exp(-delta * 5.5);

            for (let i = 0; i < N; i++) {

                const j = i * 3;

                let targetX;
                let targetY;
                let targetZ;

                if (processPhase) {

                    targetX = mix(
                        donut[j],
                        doubleDiamond[j],
                        effectiveDiamondMorph
                    );

                    targetY = mix(
                        donut[j + 1],
                        doubleDiamond[j + 1],
                        effectiveDiamondMorph
                    );

                    targetZ = mix(
                        donut[j + 2],
                        doubleDiamond[j + 2],
                        effectiveDiamondMorph
                    );

                } else {

                    targetX = mix(
                        spiral[j],
                        donut[j],
                        heroMorph
                    );

                    targetY = mix(
                        spiral[j + 1],
                        donut[j + 1],
                        heroMorph
                    );

                    targetZ = mix(
                        spiral[j + 2],
                        donut[j + 2],
                        heroMorph
                    );

                }

                position[j] += (targetX - position[j]) * easing;
                position[j + 1] += (targetY - position[j + 1]) * easing;
                position[j + 2] += (targetZ - position[j + 2]) * easing;

            }

            /* =================================================
               CAMERA AND COMPOSITION
            ================================================= */

            let centerX = W / 2;
            let centerY = H / 2;

            const heroScale = Math.min(W, H) * (
                mobile ? .34 : .49
            );

            const diamondScale = Math.min(W, H) * (
                mobile ? .17 : .205
            );

            let scale = heroScale;

            const heroYaw = time * .13 + heroProgress * 2.1;
            const heroPitch = .44;

            let yaw = heroYaw;
            let pitch = heroPitch;

            if (
                pointerInside &&
                heroVisible &&
                !processPhase
            ) {

                yaw += (mouseX / W - .5) * .65;
                pitch += (mouseY / H - .5) * .35;

            }

            if (processPhase) {

                const targetX = W * (
                    mobile ? .5 : .73
                );

                const targetY = H * (
                    mobile ? .43 : .39
                );

                const compositionProgress =
                    movementProgress * (1 - teamFade);

                centerX = mix(
                    W / 2,
                    targetX,
                    compositionProgress
                );

                centerY = mix(
                    H / 2,
                    targetY,
                    compositionProgress
                );

                scale = mix(
                    heroScale,
                    diamondScale,
                    effectiveDiamondMorph
                );

                yaw = mix(
                    heroYaw,
                    0,
                    effectiveDiamondMorph
                );

                pitch = mix(
                    heroPitch,
                    0,
                    effectiveDiamondMorph
                );

            }

            const cosYaw = Math.cos(yaw);
            const sinYaw = Math.sin(yaw);
            const cosPitch = Math.cos(pitch);
            const sinPitch = Math.sin(pitch);

            const baseColor = isDark ?
                '243,239,232' :
                '7,7,10';

            const accentColor = isDark ?
                '255,90,42' :
                '224,64,26';

            ctxBack.clearRect(0, 0, W, H);
            ctxFront.clearRect(0, 0, W, H);

            /* =================================================
               CANVAS OPACITY
            ================================================= */

            let canvasOpacity = 0;

            if (heroVisible && !processPhase) {
                canvasOpacity = heroFade;
            } else if (processPhase) {
                canvasOpacity = processFade * (1 - teamFade);
            }

            canvasBack.classList.toggle(
                'is-visible',
                canvasOpacity > .005
            );

            canvasFront.classList.toggle(
                'is-visible',
                canvasOpacity > .005
            );
            if (heroActions) {
                heroActions.style.opacity = heroFade.toFixed(3);

                const actionsVisible = heroFade > .005;

                heroActions.style.visibility = actionsVisible ?
                    'visible' :
                    'hidden';

                heroActions.style.pointerEvents = actionsVisible ?
                    'auto' :
                    'none';
            }
            canvasBack.style.opacity = canvasOpacity.toFixed(3);
            canvasFront.style.opacity = canvasOpacity.toFixed(3);

            /* =================================================
               PARTICLE RENDERING — DEPTH SPLIT

               About 72% of particles are rendered behind
               the headline; the remaining particles are
               rendered on the front canvas, above the text.

               The front canvas remains below Hero CTAs.
            ================================================= */

            for (let i = 0; i < N; i++) {

                const j = i * 3;

                const x = position[j];
                const y = position[j + 1];
                const z = position[j + 2];

                const rotatedX = x * cosYaw + z * sinYaw;
                const rotatedZ = -x * sinYaw + z * cosYaw;

                const rotatedY = y * cosPitch - rotatedZ * sinPitch;
                const depthZ = y * sinPitch + rotatedZ * cosPitch;

                const perspective = 1 / (1 - depthZ * .30);

                let screenX = centerX + rotatedX * scale * perspective;
                let screenY = centerY - rotatedY * scale * perspective;

                /* Mouse repulsion is only active in Hero. */

                if (
                    pointerInside &&
                    heroVisible &&
                    !processPhase
                ) {

                    const dx = screenX - mouseX;
                    const dy = screenY - mouseY;
                    const distanceSquared = dx * dx + dy * dy;

                    if (distanceSquared < 9000) {

                        const distance = Math.sqrt(distanceSquared) || 1;
                        const push = Math.pow(1 - distance / 95, 2) * 3;

                        velocity[i * 2] += dx / distance * push;
                        velocity[i * 2 + 1] += dy / distance * push;

                    }

                }

                velocity[i * 2] = (
                    velocity[i * 2] - offset[i * 2] * .05
                ) * .87;

                velocity[i * 2 + 1] = (
                    velocity[i * 2 + 1] - offset[i * 2 + 1] * .05
                ) * .87;

                offset[i * 2] += velocity[i * 2];
                offset[i * 2 + 1] += velocity[i * 2 + 1];

                screenX += offset[i * 2];
                screenY += offset[i * 2 + 1];

                const depth = clamp(
                    (depthZ + 1.1) / 2.2,
                    0,
                    1
                );

                const isDiamond =
                    processPhase && effectiveDiamondMorph > .55;

                const alpha = (
                    .16 + depth * .72
                ) * (accent[i] ? 1 : .78);

                const radius = (
                    accent[i] ?
                    (isDiamond ? 1.9 : 1.7) :
                    .85 + depth * .75
                ) * perspective;

                /*
                 * Assign particles to independent depth layers.
                 * The subset remains consistent while scrolling.
                 */

                const particleContext = (i % 7 === 0) ?
                    ctxFront :
                    ctxBack;

                if (accent[i]) {

                    particleContext.fillStyle =
                        'rgba(' + accentColor + ',' +
                        (alpha * .17).toFixed(3) + ')';

                    particleContext.beginPath();
                    particleContext.arc(
                        screenX,
                        screenY,
                        radius * 3.1,
                        0,
                        TAU
                    );
                    particleContext.fill();

                    particleContext.fillStyle =
                        'rgba(' + accentColor + ',' + alpha.toFixed(3) + ')';

                } else {

                    particleContext.fillStyle =
                        'rgba(' + baseColor + ',' + alpha.toFixed(3) + ')';

                }

                particleContext.beginPath();
                particleContext.arc(screenX, screenY, radius, 0, TAU);
                particleContext.fill();

            }

            /* =================================================
               ORANGE ROUTE
            ================================================= */

            if (
                processVisible &&
                effectiveDiamondMorph > .82
            ) {

                const routeOpacity = smooth(
                    clamp((effectiveDiamondMorph - .82) / .18, 0, 1)
                );

                drawRoute(
                    routeProgress,
                    centerX,
                    centerY,
                    scale,
                    routeOpacity
                );

            }

        }

        requestAnimationFrame(frame);

    })();
</script>

<?php get_footer(); ?>