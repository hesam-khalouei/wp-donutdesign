<?php
$footer_home     = donut_design_home_url();
$footer_work     = get_post_type_archive_link('project');
$footer_services = get_post_type_archive_link('service');
$footer_about    = donut_design_page_url('about');
$footer_insights = donut_design_page_url('insights');
$footer_contact  = donut_design_page_url('contact');
$footer_project  = donut_design_page_url('start-a-project');
?>


<style id="donut-footer-art-layout">
    /* Footer CTA artwork: two independent rows */
    .footer-cta .footer-cta-art {
        position: relative !important;
        display: flex !important;
        flex-direction: column !important;
        align-items: stretch !important;
        justify-content: flex-start !important;
        width: 100% !important;
        min-height: 0 !important;
        height: auto !important;
        gap: 0 !important;
        overflow: visible !important;
        isolation: isolate;
    }

    .footer-cta .footer-donut-row {
        position: relative !important;
        display: block !important;
        width: 100% !important;
        max-width: 620px;
        height: 390px !important;
        flex: 0 0 auto !important;
        margin: 0 auto !important;
        overflow: visible !important;
        isolation: isolate;
    }

    .footer-cta .footer-donut-row .footer-donut-canvas {
        position: absolute !important;
        inset: 0 !important;
        display: block !important;
        width: 100% !important;
        height: 100% !important;
        max-width: none !important;
        z-index: 2;
        transform: none !important;
        pointer-events: none;
    }

    .footer-cta .footer-donut-row .footer-orbit {
        position: absolute;
        z-index: 1;
        pointer-events: none;
    }

    .footer-cta .footer-art-label {
        position: relative !important;
        inset: auto !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 100% !important;
        min-height: 72px !important;
        height: auto !important;
        margin: 18px 0 0 !important;
        padding: 0 12px !important;
        transform: none !important;
        text-align: center !important;
        white-space: nowrap !important;
        z-index: 4;
        pointer-events: none;
    }

    @media (max-width: 767px) {
        .footer-cta .footer-donut-row {
            height: 280px !important;
        }

        .footer-cta .footer-art-label {
            min-height: 62px !important;
            margin-top: 14px !important;
        }
    }
</style>

<footer class="site-footer">

    <!-- Footer CTA -->
    <div class="dd-container">
        <section class="footer-cta">
            <div class="footer-cta-content">
                <span class="footer-eyebrow">
                    <span class="footer-status-dot"></span>
                    <?php echo esc_html(donut_design_text('پروژه بعدی شما', 'YOUR NEXT PROJECT')); ?>
                </span>

                <h2>
                    <?php echo esc_html(donut_design_text('ایده‌ای در ذهن دارید؟', 'Have an idea?')); ?>
                    <span><?php echo esc_html(donut_design_text('بیایید بسازیمش.', 'Let’s make it happen.')); ?></span>
                </h2>

                <p>
                    <?php
                    echo esc_html(
                        donut_design_text(
                            'از اولین ایده تا اجرای نهایی، برای ساختن تجربه‌ای متمایز کنار شما هستیم.',
                            'From the first idea to the final execution, let’s create something meaningful together.'
                        )
                    );
                    ?>
                </p>

                <a class="dd-button dd-button--primary gap-6" href="<?php echo esc_url($footer_project); ?>">
                    <span><?php echo esc_html(donut_design_text('درباره پروژه‌تان صحبت کنیم', 'Tell us about your project')); ?></span>
                    <span class="text-xl font-normal" aria-hidden="true">↗</span>
                </a>
            </div>


            <div class="footer-cta-art" aria-hidden="true">

                <!-- Row 1: animated donut only -->
                <div class="footer-donut-row">
                    <div class="footer-orbit footer-orbit-one"></div>
                    <div class="footer-orbit footer-orbit-two"></div>

                    <canvas
                        id="footer-donut-canvas"
                        class="footer-donut-canvas"
                        aria-hidden="true"></canvas>
                </div>

                <!-- Row 2: label below the donut -->
                <div class="footer-art-label">DESIGN / THINK / MAKE</div>

                <script>
                    (() => {
                        const canvas = document.getElementById('footer-donut-canvas');

                        if (!canvas || canvas.dataset.initialized === 'true') return;
                        canvas.dataset.initialized = 'true';

                        const ctx = canvas.getContext('2d');
                        const art = canvas.closest('.footer-donut-row');

                        if (!ctx || !art) return;

                        const TAU = Math.PI * 2;
                        const COUNT = 900;

                        const reduceMotion = window.matchMedia(
                            '(prefers-reduced-motion: reduce)'
                        ).matches;

                        let width = 0;
                        let height = 0;
                        let dpr = 1;
                        let raf = null;
                        let visible = false;
                        let isLight = false;

                        const particles = [];

                        let seed = 73921;

                        function random() {
                            seed = (seed * 16807) % 2147483647;
                            return (seed - 1) / 2147483646;
                        }

                        /* =========================================
                           PARTICLE DONUT GEOMETRY
                        ========================================= */

                        for (let i = 0; i < COUNT; i++) {
                            const u = random() * TAU;
                            const v = random() * TAU;

                            const majorRadius = 0.86;
                            const minorRadius = 0.3;
                            const q = majorRadius + minorRadius * Math.cos(v);

                            particles.push({
                                x: q * Math.cos(u),
                                y: minorRadius * Math.sin(v),
                                z: q * Math.sin(u),
                                accent: random() < 0.075,
                                size: 0.8 + random() * 1.15
                            });
                        }

                        /* =========================================
                           GLOBAL THEME DETECTION
                        ========================================= */

                        function detectTheme() {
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

                            if (
                                themeValues.includes('light') ||
                                themeValues.includes('bright') ||
                                hasLightClass
                            ) {
                                isLight = true;
                            } else if (
                                themeValues.includes('dark') ||
                                hasDarkClass
                            ) {
                                isLight = false;
                            } else {
                                isLight =
                                    getComputedStyle(html).colorScheme === 'light';
                            }
                        }

                        /* =========================================
                           CANVAS RESIZE
                        ========================================= */

                        function resize() {
                            const rect = art.getBoundingClientRect();

                            width = rect.width;
                            height = rect.height;

                            if (!width || !height) return;

                            dpr = Math.min(window.devicePixelRatio || 1, 2);

                            canvas.width = Math.round(width * dpr);
                            canvas.height = Math.round(height * dpr);

                            ctx.setTransform(dpr, 0, 0, dpr, 0, 0);

                            if (reduceMotion) {
                                draw(0);
                            }
                        }

                        /* =========================================
                           DONUT RENDERING
                        ========================================= */

                        function draw(time) {
                            if (!width || !height) return;

                            ctx.clearRect(0, 0, width, height);

                            const centerX = width / 2;
                            const centerY = height / 2.5;

                            const mobile = width < 480;

                            // Fit the complete donut inside its own row.
                            // Width and height are both considered to prevent edge clipping.
                            const scale = Math.min(
                                width * (mobile ? 0.32 : 0.34),
                                height * 0.37
                            );

                            // More appealing three-quarter perspective.
                            const yaw = reduceMotion ? 0.65 : time * 0.00022;
                            const pitch = -0.6;

                            const cosYaw = Math.cos(yaw);
                            const sinYaw = Math.sin(yaw);
                            const cosPitch = Math.cos(pitch);
                            const sinPitch = Math.sin(pitch);

                            const projected = [];

                            for (const particle of particles) {
                                const rotatedX =
                                    particle.x * cosYaw +
                                    particle.z * sinYaw;

                                const rotatedZ = -particle.x * sinYaw +
                                    particle.z * cosYaw;

                                const rotatedY =
                                    particle.y * cosPitch -
                                    rotatedZ * sinPitch;

                                const depthZ =
                                    particle.y * sinPitch +
                                    rotatedZ * cosPitch;

                                const perspective =
                                    1 / (1 - depthZ * 0.6);

                                projected.push({
                                    x: centerX + rotatedX * scale * perspective,
                                    y: centerY + rotatedY * scale * perspective,
                                    z: depthZ,
                                    size: particle.size * perspective,
                                    accent: particle.accent
                                });
                            }

                            // Back-to-front particle rendering.
                            projected.sort((a, b) => a.z - b.z);

                            for (const particle of projected) {
                                const alpha = Math.max(
                                    0.25,
                                    Math.min(1, 0.55 + particle.z * 0.45)
                                );

                                if (particle.accent) {
                                    ctx.fillStyle =
                                        `rgba(255,116,72,${alpha})`;
                                } else if (isLight) {
                                    ctx.fillStyle =
                                        `rgba(35,37,40,${alpha * 0.72})`;
                                } else {
                                    ctx.fillStyle =
                                        `rgba(245,241,234,${alpha * 0.82})`;
                                }

                                ctx.beginPath();
                                ctx.arc(
                                    particle.x,
                                    particle.y,
                                    particle.size,
                                    0,
                                    TAU
                                );
                                ctx.fill();
                            }
                        }

                        /* =========================================
                           ANIMATION CONTROL
                        ========================================= */

                        function animate(time) {
                            raf = null;

                            if (!visible || reduceMotion) return;

                            draw(time);

                            raf = requestAnimationFrame(animate);
                        }

                        function start() {
                            if (reduceMotion || !visible || raf !== null) return;

                            raf = requestAnimationFrame(animate);
                        }

                        function stop() {
                            if (raf !== null) {
                                cancelAnimationFrame(raf);
                                raf = null;
                            }
                        }

                        /* =========================================
                           INITIALIZATION
                        ========================================= */

                        detectTheme();
                        resize();
                        draw(0);

                        let resizeObserver;

                        if ('ResizeObserver' in window) {
                            resizeObserver = new ResizeObserver(resize);
                            resizeObserver.observe(art);
                        } else {
                            window.addEventListener('resize', resize);
                        }

                        const themeObserver = new MutationObserver(() => {
                            detectTheme();

                            if (reduceMotion) {
                                draw(0);
                            }
                        });

                        themeObserver.observe(document.documentElement, {
                            attributes: true,
                            attributeFilter: ['class', 'data-theme', 'style']
                        });

                        themeObserver.observe(document.body, {
                            attributes: true,
                            attributeFilter: ['class', 'data-theme']
                        });

                        window.addEventListener(
                            'donut-theme-change',
                            detectTheme
                        );

                        window.addEventListener(
                            'theme-change',
                            detectTheme
                        );

                        /* =========================================
                           VIEWPORT VISIBILITY
                        ========================================= */

                        if ('IntersectionObserver' in window) {
                            const visibilityObserver = new IntersectionObserver(
                                entries => {
                                    visible = entries.some(
                                        entry => entry.isIntersecting
                                    );

                                    if (visible) {
                                        if (reduceMotion) {
                                            draw(0);
                                        } else {
                                            start();
                                        }
                                    } else {
                                        stop();
                                    }
                                }, {
                                    threshold: 0.05
                                }
                            );

                            visibilityObserver.observe(art);
                        } else {
                            visible = true;
                            start();
                        }
                    })();
                </script>

            </div>

        </section>
    </div>

    <!-- Main footer -->
    <div class="footer-main">
        <div class="dd-container">

            <div class="footer-top">

                <!-- Brand -->
                <div class="footer-brand-block">

                    <a class="brand brand-footer" href="<?php echo esc_url($footer_home); ?>">
                        <?php
                        $custom_logo_id = get_theme_mod('custom_logo');

                        if ($custom_logo_id) :
                            echo wp_get_attachment_image(
                                $custom_logo_id,
                                'full',
                                false,
                                [
                                    'class' => 'custom-logo',
                                    'alt'   => 'Donut Design',
                                ]
                            );
                        else :
                        ?>
                            <span class="brand-mark" aria-hidden="true">D</span>
                            <span class="brand-name">donut<span>design</span></span>
                        <?php endif; ?>
                    </a>

                    <p>
                        <?php
                        echo esc_html(
                            donut_design_text(
                                'استودیوی مستقل طراحی و فناوری؛ جایی که استراتژی، طراحی و تکنولوژی به هم می‌رسند.',
                                'An independent design and technology studio where strategy, creativity and technology come together.'
                            )
                        );
                        ?>
                    </p>

                    <span class="footer-location">
                        <span class="footer-status-dot"></span>
                        <?php echo esc_html(donut_design_text('ایران · همکاری در سراسر جهان', 'Iran · Working worldwide')); ?>
                    </span>
                </div>

                <!-- Explore -->
                <nav class="footer-links" aria-label="<?php echo esc_attr(donut_design_text('دسترسی سریع', 'Explore')); ?>">
                    <h3><?php echo esc_html(donut_design_text('کاوش', 'Explore')); ?></h3>

                    <a href="<?php echo esc_url($footer_work); ?>">
                        <?php echo esc_html(donut_design_text('پروژه‌ها', 'Selected work')); ?>
                    </a>

                    <a href="<?php echo esc_url($footer_services); ?>">
                        <?php echo esc_html(donut_design_text('خدمات', 'Services')); ?>
                    </a>

                    <a href="<?php echo esc_url($footer_about); ?>">
                        <?php echo esc_html(donut_design_text('درباره ما', 'About us')); ?>
                    </a>

                    <a href="<?php echo esc_url($footer_insights); ?>">
                        <?php echo esc_html(donut_design_text('مطالب', 'Insights')); ?>
                    </a>
                </nav>

                <!-- Contact -->
                <div class="footer-contact">
                    <h3><?php echo esc_html(donut_design_text('ارتباط', 'Get in touch')); ?></h3>

                    <a href="<?php echo esc_url($footer_contact); ?>">
                        <?php echo esc_html(donut_design_text('فرم تماس', 'Contact form')); ?>
                    </a>

                    <a href="<?php echo esc_url($footer_project); ?>">
                        <?php echo esc_html(donut_design_text('تعریف یک پروژه جدید', 'Start a project')); ?>
                    </a>

                    <a class="footer-contact-link" href="<?php echo esc_url($footer_project); ?>">
                        <?php echo esc_html(donut_design_text('بیایید صحبت کنیم', 'Let’s talk')); ?>
                        <span aria-hidden="true">↗</span>
                    </a>
                </div>

            </div>

            <!-- Bottom -->
            <div class="footer-bottom">

                <p class="footer-copyright">
                    © <?php echo esc_html(wp_date('Y')); ?> Donut Design.
                    <?php echo esc_html(donut_design_text('تمام حقوق محفوظ است.', 'All rights reserved.')); ?>
                </p>

                <span class="footer-signature">
                    <?php echo esc_html(donut_design_text('با فکر طراحی شده.', 'Made with intention.')); ?>
                    <span aria-hidden="true">✳</span>
                </span>

                <a class="back-to-top" href="#top" aria-label="<?php echo esc_attr(donut_design_text('بازگشت به بالا', 'Back to top')); ?>">
                    <span aria-hidden="true">↑</span>
                </a>

            </div>

        </div>
    </div>

</footer>

<?php wp_footer(); ?>
</body>

</html>