
<?php
get_header();

$projects = new WP_Query([
    'post_type'      => 'project',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
]);

$services = new WP_Query([
    'post_type'      => 'service',
    'post_status'    => 'publish',
    'posts_per_page' => 6,
]);

$is_rtl = function_exists('donut_design_is_rtl')
    ? donut_design_is_rtl()
    : true;
?>

<style>
/* =========================================================
   DONUT DESIGN — HOMEPAGE HERO PILOT
   All styles are scoped to #donut-hero.
========================================================= */

#donut-hero {
    --dh-bg: #111211;
    --dh-surface: #1b1d1b;
    --dh-text: #f5f3ed;
    --dh-muted: #a4a59e;
    --dh-accent: #ff7448;
    --dh-line: rgba(255,255,255,.13);

    position: relative;
    isolation: isolate;
    overflow: hidden;
    min-height: min(790px, calc(100svh - 70px));
    display: flex;
    flex-direction: column;
    justify-content: center;
    color: var(--dh-text);
    background:
        radial-gradient(ellipse at 75% 48%, rgba(255,116,72,.10), transparent 34%),
        radial-gradient(ellipse at 12% 90%, rgba(255,255,255,.035), transparent 36%),
        var(--dh-bg);
}

#donut-hero *,
#donut-hero *::before,
#donut-hero *::after {
    box-sizing: border-box;
}

#donut-hero::before {
    content: "";
    position: absolute;
    inset: 0;
    z-index: -1;
    pointer-events: none;
    opacity: .16;
    background-image:
        linear-gradient(rgba(255,255,255,.035) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255,255,255,.035) 1px, transparent 1px);
    background-size: 72px 72px;
    mask-image: linear-gradient(to bottom, black, transparent 90%);
}

#donut-hero .dh-glow {
    position: absolute;
    width: 520px;
    height: 520px;
    border-radius: 50%;
    background: rgba(255,116,72,.10);
    filter: blur(100px);
    top: 10%;
    inset-inline-end: 8%;
    z-index: -1;
    pointer-events: none;
}

#donut-hero .dh-container {
    width: min(100% - 64px, 1440px);
    margin-inline: auto;
}

#donut-hero .dh-main {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(360px, .95fr);
    align-items: center;
    gap: clamp(40px, 7vw, 110px);
    padding-block: clamp(80px, 10vw, 130px) 65px;
}

#donut-hero .dh-copy {
    position: relative;
    z-index: 2;
    max-width: 650px;
    animation: dh-enter .8s cubic-bezier(.2,.7,.2,1) both;
}

#donut-hero .dh-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 30px;
    color: #d3d0c8;
    font-size: 12px;
    letter-spacing: .12em;
    font-weight: 500;
}

#donut-hero .dh-dot {
    width: 8px;
    height: 8px;
    border-radius: 50%;
    background: var(--dh-accent);
    box-shadow: 0 0 18px rgba(255,116,72,.8);
    flex: 0 0 auto;
}

#donut-hero h1 {
    margin: 0;
    color: var(--dh-text);
    font-size: clamp(42px, 5.3vw, 76px);
    line-height: 1.35;
    font-weight: 700;
    letter-spacing: -.045em;
    max-width: 720px;
}

#donut-hero h1 em {
    color: var(--dh-accent);
    font-style: normal;
}

#donut-hero .dh-description {
    max-width: 570px;
    margin: 28px 0 0;
    color: var(--dh-muted);
    font-size: clamp(14px, 1.15vw, 16px);
    line-height: 2.15;
}

#donut-hero .dh-actions {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 22px;
    margin-top: 36px;
}

#donut-hero .dh-primary {
    min-height: 54px;
    padding: 0 25px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 20px;
    color: #171513;
    background: var(--dh-accent);
    border: 1px solid var(--dh-accent);
    border-radius: 3px;
    font-size: 14px;
    font-weight: 600;
    text-decoration: none;
    transition: transform .25s ease, background .25s ease, box-shadow .25s ease;
}

#donut-hero .dh-primary:hover {
    transform: translateY(-3px);
    background: #ff8965;
    box-shadow: 0 12px 35px rgba(255,116,72,.2);
}

#donut-hero .dh-primary:focus-visible,
#donut-hero .dh-secondary:focus-visible {
    outline: 2px solid #fff;
    outline-offset: 5px;
}

#donut-hero .dh-primary span,
#donut-hero .dh-secondary span {
    font-size: 18px;
    line-height: 1;
}

#donut-hero .dh-secondary {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    color: var(--dh-text);
    font-size: 14px;
    text-decoration: none;
    transition: color .2s ease;
}

#donut-hero .dh-secondary:hover {
    color: var(--dh-accent);
}

#donut-hero .dh-proof {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-top: 52px;
    color: #85867f;
    font-size: 11px;
    letter-spacing: .06em;
}

#donut-hero .dh-proof::before {
    content: "";
    width: 34px;
    height: 1px;
    background: var(--dh-accent);
}

#donut-hero .dh-proof p {
    margin: 0;
}

/* 3D visual */

#donut-hero .dh-visual {
    position: relative;
    min-height: 500px;
    display: grid;
    place-items: center;
    perspective: 1000px;
    animation: dh-enter-visual 1.1s .12s cubic-bezier(.2,.7,.2,1) both;
}

#donut-hero .dh-scene {
    position: relative;
    width: min(100%, 520px);
    aspect-ratio: 1;
    display: grid;
    place-items: center;
    transform-style: preserve-3d;
    transform: rotateX(var(--dh-rotate-x, 0deg)) rotateY(var(--dh-rotate-y, 0deg));
    transition: transform .35s ease-out;
}

#donut-hero .dh-orbit {
    position: absolute;
    width: 75%;
    height: 75%;
    border: 1px solid rgba(255,255,255,.18);
    border-radius: 50%;
    transform-style: preserve-3d;
}

#donut-hero .dh-orbit-one {
    transform: rotateX(68deg) rotateZ(-28deg);
}

#donut-hero .dh-orbit-two {
    width: 88%;
    height: 54%;
    border-color: rgba(255,116,72,.55);
    transform: rotateX(64deg) rotateZ(52deg);
}

#donut-hero .dh-orbit-three {
    width: 58%;
    height: 92%;
    border-color: rgba(255,255,255,.10);
    transform: rotateY(62deg) rotateZ(-28deg);
}

#donut-hero .dh-ring {
    position: absolute;
    width: 57%;
    height: 57%;
    border-radius: 50%;
    border: 24px solid transparent;
    border-top-color: #ff936f;
    border-left-color: #d94f32;
    border-right-color: #743b30;
    border-bottom-color: #272321;
    transform: rotateX(62deg) rotateZ(-35deg);
    filter: drop-shadow(0 22px 35px rgba(0,0,0,.4));
    box-shadow:
        inset 0 0 24px rgba(255,255,255,.08),
        0 0 45px rgba(255,116,72,.13);
}

#donut-hero .dh-ring-inner {
    position: absolute;
    width: 37%;
    height: 37%;
    border-radius: 50%;
    border: 1px solid rgba(255,255,255,.13);
    background:
        radial-gradient(circle at 35% 30%, rgba(255,255,255,.16), transparent 34%),
        linear-gradient(145deg, #34312e, #171716 70%);
    box-shadow:
        0 25px 70px rgba(0,0,0,.55),
        inset 0 0 25px rgba(255,255,255,.05);
    transform: translateZ(30px);
}

#donut-hero .dh-core {
    position: absolute;
    width: 15%;
    height: 15%;
    display: grid;
    place-items: center;
    color: var(--dh-accent);
    font-size: clamp(22px, 3vw, 38px);
    font-weight: 700;
    transform: translateZ(58px);
    text-shadow: 0 0 28px rgba(255,116,72,.5);
}

#donut-hero .dh-orbit-dot {
    position: absolute;
    width: 13px;
    height: 13px;
    border-radius: 50%;
    background: var(--dh-accent);
    box-shadow: 0 0 22px rgba(255,116,72,.85);
    top: 20%;
    inset-inline-end: 20%;
    transform: translateZ(45px);
}

#donut-hero .dh-visual-label {
    position: absolute;
    color: rgba(255,255,255,.48);
    font-size: 10px;
    letter-spacing: .16em;
    text-transform: uppercase;
}

#donut-hero .dh-label-top {
    top: 8%;
    inset-inline-end: 4%;
}

#donut-hero .dh-label-bottom {
    bottom: 8%;
    inset-inline-start: 4%;
}

#donut-hero .dh-visual-caption {
    position: absolute;
    bottom: 4%;
    inset-inline-end: 5%;
    display: flex;
    align-items: center;
    gap: 10px;
    color: #b7b4ac;
    font-size: 11px;
}

#donut-hero .dh-visual-caption::before {
    content: "";
    width: 22px;
    height: 1px;
    background: var(--dh-accent);
}

#donut-hero .dh-bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
    padding-block: 20px 25px;
    border-top: 1px solid var(--dh-line);
    color: #8e8f88;
    font-size: 11px;
    letter-spacing: .04em;
}

#donut-hero .dh-bottom span {
    display: inline-block;
}

/* Entrance animations */

@keyframes dh-enter {
    from { opacity: 0; transform: translateY(24px); }
    to { opacity: 1; transform: translateY(0); }
}

@keyframes dh-enter-visual {
    from { opacity: 0; transform: translateY(18px) scale(.96); }
    to { opacity: 1; transform: translateY(0) scale(1); }
}

@keyframes dh-float {
    0%, 100% { transform: translateY(0) rotateX(62deg) rotateZ(-35deg); }
    50% { transform: translateY(-9px) rotateX(62deg) rotateZ(-32deg); }
}

#donut-hero .dh-ring {
    animation: dh-float 7s ease-in-out infinite;
}

/* Responsive */

@media (max-width: 980px) {
    #donut-hero .dh-main {
        grid-template-columns: 1fr  .85fr;
        gap: 25px;
    }

    #donut-hero .dh-visual {
        min-height: 390px;
    }

    #donut-hero .dh-ring {
        border-width: 18px;
    }
}

@media (max-width: 720px) {
    #donut-hero {
        min-height: auto;
    }

    #donut-hero .dh-container {
        width: min(100% - 40px, 560px);
    }

    #donut-hero .dh-main {
        grid-template-columns: 1fr;
        gap: 20px;
        padding-block: 70px 35px;
    }

    #donut-hero .dh-copy {
        order: 1;
    }

    #donut-hero .dh-visual {
        order: 2;
        min-height: 300px;
        margin-top: 5px;
    }

    #donut-hero .dh-scene {
        width: min(88%, 330px);
    }

    #donut-hero .dh-eyebrow {
        margin-bottom: 22px;
    }

    #donut-hero h1 {
        font-size: clamp(38px, 10vw, 58px);
        line-height: 1.4;
    }

    #donut-hero .dh-description {
        margin-top: 20px;
        font-size: 14px;
        line-height: 2;
    }

    #donut-hero .dh-actions {
        margin-top: 26px;
        gap: 18px;
    }

    #donut-hero .dh-proof {
        margin-top: 30px;
    }

    #donut-hero .dh-bottom {
        flex-wrap: wrap;
        gap: 10px 20px;
        font-size: 10px;
    }

    #donut-hero .dh-label-top {
        top: 0;
    }

    #donut-hero .dh-label-bottom {
        bottom: 0;
    }
}

@media (max-width: 420px) {
    #donut-hero .dh-container {
        width: calc(100% - 32px);
    }

    #donut-hero .dh-actions {
        align-items: stretch;
        flex-direction: column;
    }

    #donut-hero .dh-primary {
        width: 100%;
    }

    #donut-hero .dh-secondary {
        justify-content: center;
        min-height: 38px;
    }

    #donut-hero .dh-visual {
        min-height: 270px;
    }
}

@media (prefers-reduced-motion: reduce) {
    #donut-hero *,
    #donut-hero *::before,
    #donut-hero *::after {
        animation-duration: .01ms !important;
        animation-iteration-count: 1 !important;
        scroll-behavior: auto !important;
        transition-duration: .01ms !important;
    }

    #donut-hero .dh-scene {
        transform: none !important;
    }
}
</style>

<main id="main-content">

<section id="donut-hero" class="section-pad" aria-labelledby="donut-hero-title">
    <div class="dh-glow" aria-hidden="true"></div>

    <div class="dh-container dh-main">

        <div class="dh-copy">
            <div class="dh-eyebrow">
                <span class="dh-dot" aria-hidden="true"></span>
                <?php echo esc_html(donut_design_text(
                    'استودیوی طراحی و فناوری',
                    'Full-service design & technology studio'
                )); ?>
            </div>

            <h1 id="donut-hero-title">
                <?php echo wp_kses_post(donut_design_text(
                    'از مسئله شروع می‌کنیم،<br><em>نه از ظاهر.</em>',
                    'Start with the problem.<br><em>Not the polish.</em>'
                )); ?>
            </h1>

            <p class="dh-description">
                <?php echo esc_html(donut_design_text(
                    'در دونات، استراتژی، طراحی و توسعه در یک مسیر کنار هم قرار می‌گیرند؛ از هویت برند و ارتباطات بصری تا وب‌سایت و محصول دیجیتال. کار را با شناخت مسئله شروع می‌کنیم و تا رسیدن به راه‌حل قابل استفاده ادامه می‌دهیم.',
                    'At Donut, strategy, design and development work as one. From brand identity and visual communication to websites and digital products, we start by understanding the problem and stay with it through delivery.'
                )); ?>
            </p>

            <div class="dh-actions">
                <a class="dh-primary" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
                    <?php echo esc_html(donut_design_text('دیدن پروژه‌ها', 'Explore our work')); ?>
                    <span aria-hidden="true">↗</span>
                </a>

                <a class="dh-secondary" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
                    <?php echo esc_html(donut_design_text(
                        'درباره پروژه‌تان صحبت کنیم',
                        'Let’s talk about your project'
                    )); ?>
                    <span aria-hidden="true">↗</span>
                </a>
            </div>

            <div class="dh-proof">
                <p>
                    <?php echo esc_html(donut_design_text(
                        'استراتژی / هویت / محصول / توسعه',
                        'Strategy / Identity / Product / Development'
                    )); ?>
                </p>
            </div>
        </div>

        <div class="dh-visual" aria-label="<?php echo esc_attr(donut_design_text(
            'ترکیب انتزاعی سه‌بعدی نماد دونات دیزاین',
            'Abstract three-dimensional Donut Design composition'
        )); ?>">
            <div class="dh-scene" data-dh-scene>
                <div class="dh-orbit dh-orbit-one" aria-hidden="true"></div>
                <div class="dh-orbit dh-orbit-two" aria-hidden="true"></div>
                <div class="dh-orbit dh-orbit-three" aria-hidden="true"></div>
                <div class="dh-ring" aria-hidden="true"></div>
                <div class="dh-ring-inner" aria-hidden="true"></div>
                <div class="dh-core" aria-hidden="true">D</div>
                <div class="dh-orbit-dot" aria-hidden="true"></div>
            </div>

            <span class="dh-visual-label dh-label-top">DONUT DESIGN / 2027</span>

            <span class="dh-visual-label dh-label-bottom">
                STRATEGY — DESIGN — TECHNOLOGY
            </span>

            <div class="dh-visual-caption">
                <?php echo esc_html(donut_design_text(
                    'فکر دقیق. اجرای یکپارچه.',
                    'Clear thinking. Joined-up making.'
                )); ?>
            </div>
        </div>

    </div>

    <div class="dh-container dh-bottom">
        <span>
            <?php echo esc_html(donut_design_text(
                'طراحی برند · محصول · تجربه',
                'Brand · Product · Experience'
            )); ?>
        </span>

        <span>
            <?php echo esc_html(donut_design_text(
                'ایران / همکاری بین‌المللی',
                'Iran / Working worldwide'
            )); ?>
        </span>
    </div>
</section>

<section class="intro-strip">
    <div class="container intro-strip-inner">
        <span class="eyebrow">
            <?php echo esc_html(donut_design_text('از فکر تا اجرا', 'FROM THINKING TO MAKING')); ?>
        </span>
        <p>
            <?php echo esc_html(donut_design_text(
                'ما فقط چیزی را زیبا نمی‌کنیم؛ مسئله را می‌فهمیم، مسیر را طراحی می‌کنیم و راه‌حل را به نتیجه می‌رسانیم.',
                'We don’t just make things look good. We understand the problem, design the path, and deliver the solution.'
            )); ?>
        </p>
        <span class="intro-symbol">✳</span>
    </div>
</section>

<section class="section-pad work-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?php echo esc_html(donut_design_text('انتخابی از کارهای ما', 'A SELECTION OF OUR WORK')); ?>
                </span>
                <h2>
                    <?php echo esc_html(donut_design_text('کارهایی که حرف می‌زنند.', 'Work that speaks.')); ?>
                </h2>
            </div>
            <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('project')); ?>">
                <?php echo esc_html(donut_design_text('همه پروژه‌ها', 'All projects')); ?> <span>↗</span>
            </a>
        </div>

        <?php if ($projects->have_posts()) : ?>
            <div class="project-grid home-project-grid">
                <?php
                while ($projects->have_posts()) :
                    $projects->the_post();
                    get_template_part('template-parts/cards/project');
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <div class="empty-state">
                <span class="empty-icon">✳</span>
                <h3><?php echo esc_html(donut_design_text('اولین پروژه‌ها به‌زودی اینجا هستند.', 'Our first projects will appear here soon.')); ?></h3>
                <p><?php echo esc_html(donut_design_text('پروژه‌ها را از پیشخوان وردپرس اضافه کنید تا در این بخش نمایش داده شوند.', 'Add projects in your WordPress dashboard and they will show up here.')); ?></p>
            </div>
        <?php endif; ?>
    </div>
</section>

<section class="section-pad services-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?php echo esc_html(donut_design_text('چه کاری انجام می‌دهیم؟', 'WHAT WE DO')); ?>
                </span>
                <h2>
                    <?php echo esc_html(donut_design_text('از تصویر بزرگ تا جزئیات کوچک.', 'From the big picture to the smallest detail.')); ?>
                </h2>
            </div>
            <p class="heading-description">
                <?php echo esc_html(donut_design_text(
                    'تخصص‌های مختلف را در یک مسیر منسجم کنار هم می‌آوریم تا هر نقطه تماس برند شما، یک تجربه هماهنگ بسازد.',
                    'We bring different disciplines together in one coherent process, so every touchpoint of your brand feels connected.'
                )); ?>
            </p>
        </div>

        <?php if ($services->have_posts()) : ?>
            <div class="service-grid">
                <?php
                while ($services->have_posts()) :
                    $services->the_post();
                    get_template_part('template-parts/cards/service');
                endwhile;
                wp_reset_postdata();
                ?>
            </div>
        <?php else : ?>
            <div class="service-grid">
                <a class="service-card" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                    <span class="service-index">01</span>
                    <span class="service-icon">✳</span>
                    <h3><?php echo esc_html(donut_design_text('هویت برند و طراحی گرافیک', 'Brand identity & graphic design')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('ساخت هویتی منسجم، قابل تشخیص و ماندگار.', 'Distinctive, consistent and memorable brand identities.')); ?></p>
                    <span class="card-arrow">↗</span>
                </a>
                <a class="service-card" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                    <span class="service-index">02</span>
                    <span class="service-icon">⌘</span>
                    <h3><?php echo esc_html(donut_design_text('طراحی محصول دیجیتال', 'Digital product design')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('تجربه‌های ساده و هوشمند برای وب و موبایل.', 'Thoughtful digital experiences for web and mobile.')); ?></p>
                    <span class="card-arrow">↗</span>
                </a>
                <a class="service-card" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                    <span class="service-index">03</span>
                    <span class="service-icon">◒</span>
                    <h3><?php echo esc_html(donut_design_text('وب‌سایت و توسعه', 'Websites & development')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('از طراحی رابط تا توسعه و راه‌اندازی.', 'From interface design to development and launch.')); ?></p>
                    <span class="card-arrow">↗</span>
                </a>
            </div>
        <?php endif; ?>

        <div class="services-foot">
            <span><?php echo esc_html(donut_design_text('و هر چیزی که برای رشد ایده‌تان لازم است.', 'And everything else your idea needs to grow.')); ?></span>
            <a class="text-link" href="<?php echo esc_url(get_post_type_archive_link('service')); ?>">
                <?php echo esc_html(donut_design_text('آشنایی با همه خدمات', 'Discover all services')); ?> ↗
            </a>
        </div>
    </div>
</section>

<section class="manifesto-section section-pad">
    <div class="container manifesto-grid">
        <div>
            <span class="eyebrow eyebrow-light">
                <?php echo esc_html(donut_design_text('چرا دونات؟', 'WHY DONUT')); ?>
            </span>
            <h2>
                <?php echo wp_kses_post(donut_design_text(
                    'خلاقیت، وقتی<br>به نتیجه برسد<br><em>ارزشمند است.</em>',
                    'Creativity is<br>valuable when<br><em>it moves things forward.</em>'
                )); ?>
            </h2>
        </div>

        <div class="manifesto-points">
            <article>
                <span>01</span>
                <div>
                    <h3><?php echo esc_html(donut_design_text('نگاه یکپارچه', 'One connected vision')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('استراتژی، طراحی و تکنولوژی را جدا از هم نمی‌بینیم.', 'Strategy, design and technology work better together.')); ?></p>
                </div>
            </article>
            <article>
                <span>02</span>
                <div>
                    <h3><?php echo esc_html(donut_design_text('همکاری شفاف', 'Transparent collaboration')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('در هر مرحله می‌دانید چه می‌سازیم، چرا می‌سازیم و قدم بعدی چیست.', 'You know what we’re making, why it matters and what comes next.')); ?></p>
                </div>
            </article>
            <article>
                <span>03</span>
                <div>
                    <h3><?php echo esc_html(donut_design_text('تمرکز بر اثر واقعی', 'Focused on real impact')); ?></h3>
                    <p><?php echo esc_html(donut_design_text('زیبایی مهم است؛ اما راه‌حل باید برای آدم‌ها و کسب‌وکارها کار کند.', 'Aesthetics matter, but solutions must work for people and businesses.')); ?></p>
                </div>
            </article>
        </div>
    </div>
</section>

<section class="section-pad process-section">
    <div class="container">
        <div class="section-heading">
            <div>
                <span class="eyebrow">
                    <?php echo esc_html(donut_design_text('مسیر همکاری', 'HOW WE WORK')); ?>
                </span>
                <h2>
                    <?php echo esc_html(donut_design_text('قدم‌به‌قدم، با دید روشن.', 'A clear path, step by step.')); ?>
                </h2>
            </div>
            <p class="heading-description">
                <?php echo esc_html(donut_design_text(
                    'فرآیندی منعطف و شفاف که از شناخت مسئله شروع می‌شود و با تحویل راه‌حل ادامه پیدا می‌کند.',
                    'A flexible, transparent process that starts with understanding and moves toward meaningful delivery.'
                )); ?>
            </p>
        </div>

        <div class="process-grid">
            <article>
                <span>01</span>
                <h3><?php echo esc_html(donut_design_text('شناخت', 'Discover')); ?></h3>
                <p><?php echo esc_html(donut_design_text('هدف‌ها، مخاطبان و چالش‌ها را می‌شناسیم.', 'We learn about your goals, audience and challenges.')); ?></p>
            </article>
            <article>
                <span>02</span>
                <h3><?php echo esc_html(donut_design_text('تعریف مسیر', 'Define')); ?></h3>
                <p><?php echo esc_html(donut_design_text('استراتژی و نقشه راه را با هم مشخص می‌کنیم.', 'Together, we shape the strategy and roadmap.')); ?></p>
            </article>
            <article>
                <span>03</span>
                <h3><?php echo esc_html(donut_design_text('طراحی و ساخت', 'Design & build')); ?></h3>
                <p><?php echo esc_html(donut_design_text('راه‌حل را طراحی، آزمایش و پیاده‌سازی می‌کنیم.', 'We design, test and build the solution.')); ?></p>
            </article>
            <article>
                <span>04</span>
                <h3><?php echo esc_html(donut_design_text('رشد و بهبود', 'Evolve')); ?></h3>
                <p><?php echo esc_html(donut_design_text('نتیجه را می‌سنجیم و برای بهترشدن ادامه می‌دهیم.', 'We measure outcomes and keep making things better.')); ?></p>
            </article>
        </div>
    </div>
</section>

<section class="cta-section section-pad">
    <div class="container cta-panel">
        <div class="cta-orb">✳</div>
        <span class="eyebrow">
            <?php echo esc_html(donut_design_text('یک ایده در ذهن دارید؟', 'HAVE AN IDEA?')); ?>
        </span>
        <h2>
            <?php echo wp_kses_post(donut_design_text(
                'بیایید چیزی<br><em>ماندگار بسازیم.</em>',
                'Let’s make<br><em>something matter.</em>'
            )); ?>
        </h2>
        <p>
            <?php echo esc_html(donut_design_text(
                'از یک سؤال ساده شروع کنیم. درباره چیزی که می‌خواهید بسازید با ما صحبت کنید.',
                'Start with a simple conversation. Tell us what you’re thinking of building.'
            )); ?>
        </p>
        <a class="button button-dark" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
            <?php echo esc_html(donut_design_text('شروع یک پروژه', 'Start a project')); ?>
            <span>↗</span>
        </a>
    </div>
</section>

</main>

<script>
(function () {
    const hero = document.getElementById('donut-hero');
    if (!hero) return;

    const scene = hero.querySelector('[data-dh-scene]');
    if (!scene) return;

    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)');
    const desktopPointer = window.matchMedia('(hover: hover) and (pointer: fine)');

    if (reduceMotion.matches || !desktopPointer.matches) return;

    let frame = null;

    hero.addEventListener('pointermove', function (event) {
        const bounds = hero.getBoundingClientRect();

        const x = (event.clientX - bounds.left) / bounds.width;
        const y = (event.clientY - bounds.top) / bounds.height;

        const rotateY = (x - 0.5) * 9;
        const rotateX = (0.5 - y) * 7;

        if (frame) cancelAnimationFrame(frame);

        frame = requestAnimationFrame(function () {
            scene.style.setProperty('--dh-rotate-x', rotateX.toFixed(2) + 'deg');
            scene.style.setProperty('--dh-rotate-y', rotateY.toFixed(2) + 'deg');
        });
    }, { passive: true });

    hero.addEventListener('pointerleave', function () {
        scene.style.setProperty('--dh-rotate-x', '0deg');
        scene.style.setProperty('--dh-rotate-y', '0deg');
    });
})();
</script>

<?php get_footer(); ?>
