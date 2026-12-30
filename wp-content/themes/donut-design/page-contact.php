
<?php
get_header();

$contact_url = get_permalink();
$contact_error = isset($_GET['error']) ? sanitize_key(wp_unslash($_GET['error'])) : '';
$contact_sent  = isset($_GET['sent']) ? sanitize_key(wp_unslash($_GET['sent'])) : '';
?>

<main id="main-content" class="inner-page contact-page">

    <section class="page-hero dd-page-intro contact-hero">
        <div class="dd-container contact-hero__inner">

            <span class="dd-section-eyebrow">
                <?php echo esc_html(donut_design_text('در تماس باشیم', 'GET IN TOUCH')); ?>
            </span>

            <h1 class="dd-display contact-hero__title">
                <?php
                echo wp_kses_post(
                    donut_design_text(
                        'هر همکاری خوب،<br><em>با یک گفتگو</em> شروع می‌شود.',
                        'Every good collaboration<br>starts with <em>a conversation.</em>'
                    )
                );
                ?>
            </h1>

            <p class="dd-copy contact-hero__description">
                <?php
                echo esc_html(
                    donut_design_text(
                        'درباره ایده، چالش یا پروژه‌تان برایمان بنویسید. در اولین فرصت با شما تماس می‌گیریم.',
                        'Tell us about your idea, challenge or project. We’ll get back to you as soon as we can.'
                    )
                );
                ?>
            </p>

            <div class="contact-hero__note">
                <span class="contact-status-dot" aria-hidden="true"></span>
                <?php echo esc_html(donut_design_text('آماده شنیدن ایده‌های تازه‌ایم', 'OPEN TO NEW PROJECTS')); ?>
            </div>

        </div>
    </section>

    <section class="contact-main py-section-y">
        <div class="dd-container">

            <div class="contact-layout">

                <aside class="contact-details">

                    <span class="dd-section-eyebrow">
                        <?php echo esc_html(donut_design_text('ارتباط با دونات', 'LET’S CONNECT')); ?>
                    </span>

                    <h2 class="dd-heading-2 contact-details__title">
                        <?php
                        echo esc_html(
                            donut_design_text(
                                'از ایده‌ات برایمان بگو.',
                                'Tell us what you have in mind.'
                            )
                        );
                        ?>
                    </h2>

                    <p class="dd-copy contact-details__description">
                        <?php
                        echo esc_html(
                            donut_design_text(
                                'چه پروژه‌ای در ذهن دارید، چه به دنبال مشورت هستید، خوشحال می‌شویم از شما بشنویم.',
                                'Whether you have a project in mind or just need a conversation, we’d love to hear from you.'
                            )
                        );
                        ?>
                    </p>

                    <figure class="contact-details__art">
                        <img
                            src="<?php echo esc_url(get_theme_file_uri('assets/src/images/contact/contact-orbit.webp')); ?>"
                            alt="<?php echo esc_attr(donut_design_text('حلقه‌ای سه‌بعدی نارنجی با مدارهای شناور؛ نمادی از پیوند و همکاری', 'A sculptural orange ring with floating orbital elements, symbolising connection and collaboration')); ?>"
                            width="520"
                            height="562"
                            loading="lazy"
                            decoding="async"
                        >
                    </figure>

                    <a class="contact-email dd-heading-3" href="#contact-form">
                        <?php echo esc_html(donut_design_text('ارسال پیام', 'Send us a message')); ?>
                        <span aria-hidden="true">↗</span>
                    </a>

                    <div class="contact-detail">
                        <span class="dd-meta">
                            <?php echo esc_html(donut_design_text('محدوده همکاری', 'WORKING WORLDWIDE')); ?>
                        </span>

                        <strong class="dd-copy text-small">
                            <?php echo esc_html(donut_design_text('ایران و سراسر جهان', 'Iran & worldwide')); ?>
                        </strong>
                    </div>

                    <div class="contact-detail">
                        <span class="dd-meta">
                            <?php echo esc_html(donut_design_text('چه چیزی می‌توانید بفرستید؟', 'WHAT CAN YOU SHARE?')); ?>
                        </span>

                        <p class="dd-copy text-small">
                            <?php
                            echo esc_html(
                                donut_design_text(
                                    'ایده اولیه، نیاز کسب‌وکار، سؤال یا شرح یک پروژه؛ هرچه برای شروع گفتگو لازم است.',
                                    'An early idea, a business challenge, a question or a project brief. Anything that helps us start the conversation.'
                                )
                            );
                            ?>
                        </p>
                    </div>

                </aside>

                <div class="contact-form-wrap dd-surface">

                    <div class="contact-form-heading">
                        <span class="dd-meta">
                            <?php echo esc_html(donut_design_text('پیام شما', 'YOUR MESSAGE')); ?>
                        </span>

                        <h2 class="dd-heading-3">
                            <?php echo esc_html(donut_design_text('گفتگو را شروع کنیم.', 'Let’s start a conversation.')); ?>
                        </h2>

                        <p class="dd-copy text-small">
                            <?php echo esc_html(donut_design_text('فرم زیر را پر کنید تا با شما در ارتباط باشیم.', 'Fill in the form and we’ll get back to you.')); ?>
                        </p>
                    </div>

                    <?php if ($contact_error !== '') : ?>
                        <div class="dd-alert dd-alert--error" role="alert">
                            <?php echo esc_html(donut_design_text('ارسال پیام انجام نشد. اطلاعات را بررسی و دوباره تلاش کنید.', 'Your message could not be sent. Please check your details and try again.')); ?>
                        </div>
                    <?php elseif ($contact_sent === '1') : ?>
                        <div class="dd-alert dd-alert--success" role="status">
                            <?php echo esc_html(donut_design_text('پیام شما ارسال شد. ممنون که با ما تماس گرفتید.', 'Your message has been sent. Thanks for reaching out.')); ?>
                        </div>
                    <?php endif; ?>

                    <form
                        id="contact-form"
                        class="contact-form"
                        method="post"
                        action="<?php echo esc_url(admin_url('admin-post.php')); ?>"
                    >

                        <input type="hidden" name="action" value="donut_contact">

                        <input
                            type="hidden"
                            name="redirect_to"
                            value="<?php echo esc_url($contact_url); ?>"
                        >

                        <?php wp_nonce_field('donut_contact_form', 'donut_contact_nonce'); ?>

                        <div class="hp-field" aria-hidden="true">
                            <label>
                                Leave this field empty
                                <input
                                    type="text"
                                    name="company_website"
                                    tabindex="-1"
                                    autocomplete="off"
                                >
                            </label>
                        </div>

                        <label class="dd-form-label" for="contact-name">
                            <?php echo esc_html(donut_design_text('نام شما', 'Your name')); ?>

                            <input
                                id="contact-name"
                                class="dd-field"
                                type="text"
                                name="name"
                                autocomplete="name"
                                maxlength="100"
                                required
                            >
                        </label>

                        <label class="dd-form-label" for="contact-email">
                            <?php echo esc_html(donut_design_text('ایمیل', 'Email address')); ?>

                            <input
                                id="contact-email"
                                class="dd-field"
                                type="email"
                                name="email"
                                autocomplete="email"
                                maxlength="190"
                                required
                            >
                        </label>

                        <label class="dd-form-label" for="contact-subject">
                            <?php echo esc_html(donut_design_text('موضوع پیام', 'What is this about?')); ?>

                            <select id="contact-subject" class="dd-field" name="subject">
                                <option value="project">
                                    <?php echo esc_html(donut_design_text('یک پروژه جدید', 'A new project')); ?>
                                </option>
                                <option value="question">
                                    <?php echo esc_html(donut_design_text('یک سؤال', 'A question')); ?>
                                </option>
                                <option value="other">
                                    <?php echo esc_html(donut_design_text('سایر', 'Something else')); ?>
                                </option>
                            </select>
                        </label>

                        <label class="dd-form-label" for="contact-message">
                            <?php echo esc_html(donut_design_text('پیام شما', 'Your message')); ?>

                            <textarea
                                id="contact-message"
                                class="dd-field contact-message-field"
                                name="message"
                                rows="6"
                                minlength="10"
                                maxlength="5000"
                                required
                            ></textarea>
                        </label>

                        <div class="contact-form-footer">
                            <p class="dd-copy text-small">
                                <?php echo esc_html(donut_design_text('اطلاعات شما فقط برای پاسخ به پیام استفاده می‌شود.', 'Your details will only be used to reply to your message.')); ?>
                            </p>

                            <button class="dd-button dd-button--primary contact-submit" type="submit">
                                <?php echo esc_html(donut_design_text('ارسال پیام', 'Send message')); ?>
                                <span aria-hidden="true">↗</span>
                            </button>
                        </div>

                    </form>

                </div>

            </div>

        </div>
    </section>

</main>

<?php get_footer(); ?>
