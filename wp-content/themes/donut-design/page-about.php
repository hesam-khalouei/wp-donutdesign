<?php
/**
 * Template Name: Donut About
 * Shared design-system composition for the About page.
 */
get_header();

$lang = function_exists('pll_current_language')
    ? pll_current_language('slug')
    : substr(determine_locale(), 0, 2);

if (!in_array($lang, ['fa', 'ar', 'en'], true)) {
    $lang = 'en';
}

$is_rtl = $lang !== 'en';

$copy = [
    'en' => [
        'eyebrow' => 'About Donut Design',
        'title' => 'A focused studio for the whole product.',
        'intro' => 'We bring strategy, design and technology together around the problem you need to solve — then shape the right team for the work.',
        'primary' => 'Start a conversation',
        'secondary' => 'Explore our work',
        'approach_kicker' => 'How we collaborate',
        'approach_title' => 'A close-knit core. The right specialists.',
        'approach_copy' => 'Donut Design is an independent design and technology studio. We lead the relationship, guide the work and bring in trusted specialists from relevant disciplines when a project needs them.',
        'studio_note' => 'A lean, hands-on studio model: one clear lead, a flexible specialist network and a consistent point of contact throughout the project.',
        'specialties_kicker' => 'What we bring together',
        'specialties_title' => 'Three disciplines. One connected process.',
        'specialties_intro' => 'The work moves between these disciplines as needed. We do not treat strategy, design and development as disconnected handoffs.',
        'specialties' => [
            ['01', 'Strategy & direction', 'Product strategy, research, art direction and brand direction.'],
            ['02', 'Design & experience', 'Product design, UX/UI, identity, typography and motion.'],
            ['03', 'Technology & growth', 'Frontend and backend development, SEO and digital marketing.'],
        ],
        'principles_kicker' => 'What you can expect',
        'principles_title' => 'Clear thinking. Thoughtful execution.',
        'principles' => [
            ['01', 'Clear ownership', 'You work directly with the studio lead. We keep communication focused and decisions connected from start to finish.'],
            ['02', 'The right people for the work', 'Specialists join when their expertise is useful. The team is shaped around the project, not a fixed headcount.'],
            ['03', 'A scope that makes sense', 'We agree on goals, deliverables and milestones before work begins. Estimates are based on the actual scope, with project-based and ongoing ways to collaborate.'],
            ['04', 'Useful outcomes', 'Design and technology are considered together, so what we deliver is clear, practical and ready for the next step.'],
        ],
        'end_kicker' => 'Have something in mind?',
        'end_title' => 'Let’s make the next step clear.',
        'end_copy' => 'You do not need a complete brief. Tell us what you are building, who it is for and where you need support.',
        'end_cta' => 'Tell us about your project',
    ],
    'fa' => [
        'eyebrow' => 'درباره دونات دیزاین',
        'title' => 'استودیویی متمرکز برای ساختن تجربه‌ای کامل.',
        'intro' => 'استراتژی، طراحی و فناوری را حول مسئله‌ای که باید حل شود کنار هم می‌آوریم و متناسب با نیاز پروژه، ترکیب مناسبی از تخصص‌ها را شکل می‌دهیم.',
        'primary' => 'شروع گفتگو',
        'secondary' => 'مشاهده پروژه‌ها',
        'approach_kicker' => 'شیوه همکاری ما',
        'approach_title' => 'هسته‌ای متمرکز، همراه با متخصصان مناسب.',
        'approach_copy' => 'دونات دیزاین یک استودیوی مستقل طراحی و فناوری است. ارتباط با شما و هدایت مسیر پروژه را بر عهده می‌گیریم و هرجا نیاز باشد از متخصصان حوزه‌های مرتبط کمک می‌گیریم.',
        'studio_note' => 'مدلی چابک و مستقیم: یک راهبر مشخص، شبکه‌ای منعطف از متخصصان و یک نقطه تماس ثابت در تمام مسیر همکاری.',
        'specialties_kicker' => 'تخصص‌هایی که کنار هم قرار می‌گیرند',
        'specialties_title' => 'سه حوزه، یک مسیر منسجم.',
        'specialties_intro' => 'پروژه بر اساس نیازش میان این حوزه‌ها حرکت می‌کند؛ استراتژی، طراحی و توسعه را به شکل تحویل‌های جدا و گسسته نمی‌بینیم.',
        'specialties' => [
            ['۰۱', 'استراتژی و جهت‌دهی', 'استراتژی محصول، پژوهش، آرت‌دایرکشن و جهت‌دهی برند.'],
            ['۰۲', 'طراحی و تجربه', 'طراحی محصول، تجربه و رابط کاربری، هویت بصری، تایپوگرافی و موشن.'],
            ['۰۳', 'فناوری و رشد', 'توسعه فرانت‌اند و بک‌اند، سئو و بازاریابی دیجیتال.'],
        ],
        'principles_kicker' => 'انتظاری که می‌توانید داشته باشید',
        'principles_title' => 'فکر روشن، اجرای سنجیده.',
        'principles' => [
            ['۰۱', 'مسئولیت‌پذیری روشن', 'ارتباط شما مستقیماً با راهبر استودیوست. گفتگوها و تصمیم‌ها را از ابتدا تا انتهای مسیر منسجم نگه می‌داریم.'],
            ['۰۲', 'تخصص متناسب با پروژه', 'متخصصان زمانی به همکاری اضافه می‌شوند که تجربه آن‌ها برای پروژه مفید باشد؛ ترکیب تیم بر اساس نیاز کار شکل می‌گیرد، نه یک تعداد ثابت.'],
            ['۰۳', 'دامنه همکاری شفاف', 'پیش از شروع، هدف‌ها، خروجی‌ها و مراحل را مشخص می‌کنیم. برآورد هزینه بر اساس دامنه واقعی کار است و امکان همکاری پروژه‌ای یا مستمر وجود دارد.'],
            ['۰۴', 'خروجی قابل استفاده', 'طراحی و فناوری را در کنار هم می‌بینیم تا نتیجه نهایی روشن، کاربردی و آماده گام بعدی باشد.'],
        ],
        'end_kicker' => 'ایده‌ای در ذهن دارید؟',
        'end_title' => 'بیایید قدم بعدی را روشن کنیم.',
        'end_copy' => 'لازم نیست بریف کاملی داشته باشید. بگویید چه می‌سازید، برای چه کسانی و در کدام بخش به همراهی نیاز دارید.',
        'end_cta' => 'درباره پروژه‌تان صحبت کنیم',
    ],
    'ar' => [
        'eyebrow' => 'عن Donut Design',
        'title' => 'استوديو متخصص لبناء تجربة متكاملة.',
        'intro' => 'نجمع الاستراتيجية والتصميم والتقنية حول المشكلة التي تحتاج إلى حل، ثم نختار الخبرات المناسبة لطبيعة العمل.',
        'primary' => 'ابدأ محادثة',
        'secondary' => 'استكشف أعمالنا',
        'approach_kicker' => 'كيف نتعاون',
        'approach_title' => 'فريق أساسي مركز، وخبراء حسب الحاجة.',
        'approach_copy' => 'Donut Design استوديو مستقل للتصميم والتقنية. نقود العلاقة ومسار العمل، ونستعين بمتخصصين موثوقين من المجالات المناسبة عندما يتطلب المشروع ذلك.',
        'studio_note' => 'نموذج عمل مرن ومباشر: قائد واضح، شبكة خبراء مرنة ونقطة اتصال ثابتة طوال المشروع.',
        'specialties_kicker' => 'خبرات نعمل على جمعها',
        'specialties_title' => 'ثلاثة مجالات ضمن مسار واحد.',
        'specialties_intro' => 'يتنقل العمل بين هذه المجالات بحسب الحاجة. لا نتعامل مع الاستراتيجية والتصميم والتطوير كخطوات منفصلة.',
        'specialties' => [
            ['٠١', 'الاستراتيجية والتوجيه', 'استراتيجية المنتجات والبحث والتوجيه الفني وتوجيه العلامة التجارية.'],
            ['٠٢', 'التصميم والتجربة', 'تصميم المنتجات وتجربة المستخدم والهوية والطباعة والحركة.'],
            ['٠٣', 'التقنية والنمو', 'تطوير الواجهات والخلفيات وتحسين محركات البحث والتسويق الرقمي.'],
        ],
        'principles_kicker' => 'ما الذي تتوقعه منا',
        'principles_title' => 'تفكير واضح وتنفيذ مدروس.',
        'principles' => [
            ['٠١', 'مسؤولية واضحة', 'تتعامل مباشرة مع قائد الاستوديو، ونحافظ على وضوح التواصل وترابط القرارات طوال المشروع.'],
            ['٠٢', 'الخبرات المناسبة للعمل', 'ينضم المتخصصون عندما تكون خبراتهم مفيدة. يتشكل الفريق وفق احتياجات المشروع، وليس وفق عدد ثابت.'],
            ['٠٣', 'نطاق عمل متفق عليه', 'نتفق على الأهداف والمخرجات والمراحل قبل البدء. تُبنى التقديرات على نطاق العمل الفعلي، مع إمكانية التعاون لمشروع محدد أو بشكل مستمر.'],
            ['٠٤', 'نتائج قابلة للاستخدام', 'نربط التصميم بالتقنية حتى تكون المخرجات واضحة وعملية وجاهزة للخطوة التالية.'],
        ],
        'end_kicker' => 'هل لديك فكرة؟',
        'end_title' => 'لنحدد الخطوة التالية معاً.',
        'end_copy' => 'لا تحتاج إلى موجز كامل. أخبرنا بما تبنيه ولمن، وأين تحتاج إلى الدعم.',
        'end_cta' => 'أخبرنا عن مشروعك',
    ],
];

$s = $copy[$lang];
$contact_url = function_exists('donut_design_page_url')
    ? donut_design_page_url('start-a-project')
    : home_url('/start-a-project/');
$projects_url = get_post_type_archive_link('project') ?: home_url('/');
?>

<main id="main-content" class="dd-page about-page <?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($lang); ?>">

    <!-- About hero: editorial headline paired with a bespoke studio mark. -->
    <section class="about-hero dd-page-intro dd-container">
        <div class="about-hero__layout">
            <div class="about-hero__copy">
                <p class="dd-section-eyebrow"><?php echo esc_html($s['eyebrow']); ?></p>
                <h1 class="dd-display about-hero__title"><?php echo esc_html($s['title']); ?></h1>
                <p class="dd-copy mt-7 max-w-3xl text-lg md:mt-9 md:text-xl"><?php echo esc_html($s['intro']); ?></p>
                <div class="mt-9 flex flex-wrap items-center gap-3 md:mt-11">
                    <a class="dd-button dd-button--primary" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($s['primary']); ?><span aria-hidden="true">↗</span></a>
                    <a class="dd-button dd-button--secondary" href="<?php echo esc_url($projects_url); ?>"><?php echo esc_html($s['secondary']); ?></a>
                </div>
            </div>

            <div class="about-hero__art" aria-hidden="true">
                <div class="about-hero__art-grid"></div>
                <div class="about-hero__particle-field">
                    <i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i><i></i>
                </div>
                <div class="about-hero__donut">
                    <span class="about-hero__donut-core"></span>
                    <span class="about-hero__donut-highlight"></span>
                </div>
                <div class="about-hero__orbit about-hero__orbit--outer"></div>
                <div class="about-hero__orbit about-hero__orbit--inner"></div>
                <span class="about-hero__tag about-hero__tag--strategy">01 / STRATEGY</span>
                <span class="about-hero__tag about-hero__tag--design">02 / DESIGN</span>
                <span class="about-hero__tag about-hero__tag--technology">03 / BUILD</span>
                <span class="about-hero__art-caption">IDEA → PRODUCT · DONUT DESIGN</span>
            </div>
        </div>
    </section>

    <!-- Studio model is deliberately a full-width editorial panel, not a narrow sidebar. -->
    <section class="dd-section about-studio-section">
        <div class="dd-container">
            <div class="about-studio-panel dd-card">
                <div class="about-studio-panel__intro">
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['approach_kicker']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['approach_title']); ?></h2>
                </div>
                <div class="about-studio-panel__body">
                    <p class="dd-copy text-lg"><?php echo esc_html($s['approach_copy']); ?></p>
                    <div class="about-studio-panel__note">
                        <span class="about-studio-panel__note-mark" aria-hidden="true">+</span>
                        <p class="dd-copy"><?php echo esc_html($s['studio_note']); ?></p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Three connected disciplines describe the studio's integrated offer. -->
    <section class="dd-section about-specialties-section">
        <div class="dd-container">
            <div class="dd-section-heading">
                <div class="max-w-3xl">
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['specialties_kicker']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['specialties_title']); ?></h2>
                    <p class="dd-copy mt-5 max-w-2xl"><?php echo esc_html($s['specialties_intro']); ?></p>
                </div>
            </div>
            <div class="about-specialties-grid">
                <?php foreach ($s['specialties'] as $item) : ?>
                    <article class="dd-card about-specialty-card">
                        <span class="about-specialty-card__number dd-meta dd-meta--brand"><?php echo esc_html($item[0]); ?></span>
                        <h3 class="dd-heading-3"><?php echo esc_html($item[1]); ?></h3>
                        <p class="dd-copy"><?php echo esc_html($item[2]); ?></p>
                        <span class="about-specialty-card__line" aria-hidden="true"></span>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <!-- Principles stay content-led and use the shared card component. -->
    <section class="dd-section about-principles-section">
        <div class="dd-container">
            <div class="dd-section-heading">
                <div class="max-w-3xl">
                    <p class="dd-section-eyebrow"><?php echo esc_html($s['principles_kicker']); ?></p>
                    <h2 class="dd-heading-2"><?php echo esc_html($s['principles_title']); ?></h2>
                </div>
            </div>

            <div class="grid gap-4 md:grid-cols-2">
                <?php foreach ($s['principles'] as $index => $principle) : ?>
                    <article class="dd-card about-principle-card p-6 md:p-8">
                        <span class="about-principle-card__number dd-meta dd-meta--brand"><?php echo esc_html($principle[0]); ?></span>
                        <h3 class="dd-heading-3 mt-5"><?php echo esc_html($principle[1]); ?></h3>
                        <p class="dd-copy mt-3"><?php echo esc_html($principle[2]); ?></p>
                    </article>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <section class="dd-container pb-20 pt-10 md:pb-28">
        <div class="dd-card about-end-panel bg-surface-raised p-7 md:p-12 lg:p-16">
            <p class="dd-section-eyebrow"><?php echo esc_html($s['end_kicker']); ?></p>
            <div class="flex flex-col items-start justify-between gap-8 lg:flex-row lg:items-end">
                <div class="max-w-3xl">
                    <h2 class="dd-heading-2"><?php echo esc_html($s['end_title']); ?></h2>
                    <p class="dd-copy mt-5 max-w-2xl"><?php echo esc_html($s['end_copy']); ?></p>
                </div>
                <a class="dd-button dd-button--primary shrink-0" href="<?php echo esc_url($contact_url); ?>"><?php echo esc_html($s['end_cta']); ?><span aria-hidden="true">↗</span></a>
            </div>
        </div>
    </section>
</main>

<?php get_footer(); ?>
