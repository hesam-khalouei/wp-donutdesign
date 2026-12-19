
<?php get_header(); ?>

<main id="main-content" class="inner-page">

  <!-- About Hero -->
  <section class="page-hero section-pad">
    <div class="container">
      <span class="eyebrow">
        <?php echo esc_html(donut_design_text('درباره دونات', 'ABOUT DONUT')); ?>
      </span>

      <h1>
        <?php
        echo wp_kses_post(
          donut_design_text(
            'از ایده تا اجرا،<br><em>یک مسیر منسجم.</em>',
            'From idea to execution,<br><em>one coherent process.</em>'
          )
        );
        ?>
      </h1>

      <p>
        <?php
        echo esc_html(
          donut_design_text(
            'دونات یک استودیوی مستقل طراحی و فناوری است که به کسب‌وکارها کمک می‌کند ایده‌هایشان را به برندها و تجربه‌های دیجیتال اثربخش تبدیل کنند. ما استراتژی، طراحی و تکنولوژی را در یک مسیر منسجم کنار هم قرار می‌دهیم؛ از شکل‌دادن به هویت برند تا طراحی و توسعه محصولات دیجیتال.',
            'Donut is an independent design and technology studio helping businesses turn ideas into meaningful brands and effective digital experiences. We bring strategy, design and technology together in one coherent process, from shaping brand identities to designing and developing digital products.'
          )
        );
        ?>
      </p>
    </div>
  </section>

  <!-- Our Belief -->
  <section class="section-pad">
    <div class="container about-story">

      <div class="about-statement">
        <span class="eyebrow">
          <?php echo esc_html(donut_design_text('رویکرد ما', 'OUR APPROACH')); ?>
        </span>

        <h2>
          <?php
          echo wp_kses_post(
            donut_design_text(
              'راه‌حل خوب،<br>از <em>سؤال درست</em><br>شروع می‌شود.',
              'Good solutions<br>start with<br><em>the right questions.</em>'
            )
          );
          ?>
        </h2>
      </div>

      <div class="about-copy">
        <p class="lead-paragraph">
          <?php
          echo esc_html(
            donut_design_text(
              'قبل از آنکه به سراغ طراحی برویم، تلاش می‌کنیم مسئله را درست بشناسیم. نیاز کاربران، اهداف کسب‌وکار و محدودیت‌های واقعی پروژه را بررسی می‌کنیم تا راه‌حلی پیدا کنیم که فقط ظاهر خوبی نداشته باشد، بلکه در عمل هم کارآمد باشد.',
              'Before we start designing, we take the time to understand the problem. We explore user needs, business goals and real project constraints to create solutions that not only look good, but work effectively in practice.'
            )
          );
          ?>
        </p>

        <p>
          <?php
          echo esc_html(
            donut_design_text(
              'از نگاه ما، طراحی زمانی ارزشمند است که میان نیاز انسان، هدف کسب‌وکار و امکانات تکنولوژی ارتباطی معنادار ایجاد کند.',
              'To us, design becomes valuable when it creates a meaningful connection between human needs, business objectives and the possibilities of technology.'
            )
          );
          ?>
        </p>
      </div>

    </div>
  </section>

  <!-- Collaboration Model -->
  <section class="about-collaboration section-pad">
    <div class="container">

      <div class="about-collaboration-intro">
        <span class="eyebrow">
          <?php echo esc_html(donut_design_text('مدل همکاری', 'HOW WE COLLABORATE')); ?>
        </span>

        <h2>
          <?php
          echo wp_kses_post(
            donut_design_text(
              'یک استودیوی مستقل،<br><em>با شبکه‌ای از تخصص‌ها.</em>',
              'An independent studio,<br><em>powered by a network of experts.</em>'
            )
          );
          ?>
        </h2>

        <p>
          <?php
          echo esc_html(
            donut_design_text(
              'هر پروژه به ترکیب متفاوتی از مهارت‌ها نیاز دارد. به همین دلیل، دونات به‌جای محدودشدن به یک ساختار ثابت، با شبکه‌ای از متخصصان مستقل همکاری می‌کند.',
              'Every project requires a different combination of skills. Rather than limiting ourselves to a fixed team structure, Donut works with a network of independent specialists.'
            )
          );
          ?>
        </p>

        <p>
          <?php
          echo esc_html(
            donut_design_text(
              'ما ارتباط با مشتری، مدیریت پروژه و هدایت مسیر اجرا را بر عهده می‌گیریم و متناسب با نیاز هر پروژه، افراد و تخصص‌های مناسب را کنار هم قرار می‌دهیم. از هماهنگی میان بخش‌های مختلف تا کیفیت و یکپارچگی نتیجه نهایی، یک مسیر مشخص و مسئولانه وجود دارد.',
              'We manage client relationships, lead projects and guide execution. Based on each project’s needs, we bring together the right people and expertise, maintaining a clear and accountable process from coordination to the quality and consistency of the final result.'
            )
          );
          ?>
        </p>
      </div>

      <div class="about-specialties">
        <div class="about-specialties-heading">
          <span class="eyebrow">
            <?php echo esc_html(donut_design_text('حوزه‌های تخصصی', 'AREAS OF EXPERTISE')); ?>
          </span>
          <p>
            <?php
            echo esc_html(
              donut_design_text(
                'تخصص‌هایی که کنار هم قرار می‌گیرند.',
                'Expertise that comes together around each project.'
              )
            );
            ?>
          </p>
        </div>

        <div class="about-specialties-grid">

          <article>
            <span>01</span>
            <h3><?php echo esc_html(donut_design_text('استراتژی و هویت برند', 'Brand Strategy & Identity')); ?></h3>
            <p><?php echo esc_html(donut_design_text('استراتژی برند، طراحی لوگو، تایپوگرافی و سیستم هویت بصری.', 'Brand strategy, logo design, typography and visual identity systems.')); ?></p>
          </article>

          <article>
            <span>02</span>
            <h3><?php echo esc_html(donut_design_text('طراحی محصول دیجیتال', 'Digital Product Design')); ?></h3>
            <p><?php echo esc_html(donut_design_text('تحقیق، تجربه و رابط کاربری، معماری اطلاعات و مدیریت محصول.', 'Research, UX/UI design, information architecture and product management.')); ?></p>
          </article>

          <article>
            <span>03</span>
            <h3><?php echo esc_html(donut_design_text('گرافیک و ارتباطات بصری', 'Graphic Design & Visual Communication')); ?></h3>
            <p><?php echo esc_html(donut_design_text('طراحی گرافیک، تبلیغات، کمپین‌های بصری و موشن دیزاین.', 'Graphic design, advertising, visual campaigns and motion design.')); ?></p>
          </article>

          <article>
            <span>04</span>
            <h3><?php echo esc_html(donut_design_text('طراحی و توسعه فناوری', 'Design & Technology')); ?></h3>
            <p><?php echo esc_html(donut_design_text('طراحی وب‌سایت و توسعه فرانت‌اند و بک‌اند.', 'Website design, frontend and backend development.')); ?></p>
          </article>

          <article>
            <span>05</span>
            <h3><?php echo esc_html(donut_design_text('بازاریابی و رشد', 'Marketing & Growth')); ?></h3>
            <p><?php echo esc_html(donut_design_text('استراتژی بازاریابی، دیجیتال مارکتینگ و بهینه‌سازی برای موتورهای جست‌وجو.', 'Marketing strategy, digital marketing and search engine optimization.')); ?></p>
          </article>

        </div>
      </div>

    </div>
  </section>

  <!-- Our Principles -->
  <section class="manifesto-section section-pad">
    <div class="container">

      <span class="eyebrow eyebrow-light">
        <?php echo esc_html(donut_design_text('چیزی که به آن پایبندیم', 'OUR PRINCIPLES')); ?>
      </span>

      <div class="values-grid">

        <article>
          <span>01</span>
          <h3><?php echo esc_html(donut_design_text('کنجکاوی', 'Curiosity')); ?></h3>
          <p>
            <?php
            echo esc_html(
              donut_design_text(
                'قبل از پیشنهاد راه‌حل، مسئله را از زاویه‌های مختلف بررسی می‌کنیم و فرض‌های اولیه را به چالش می‌کشیم.',
                'Before proposing a solution, we examine the problem from different perspectives and challenge our initial assumptions.'
              )
            );
            ?>
          </p>
        </article>

        <article>
          <span>02</span>
          <h3><?php echo esc_html(donut_design_text('سادگی هدفمند', 'Purposeful simplicity')); ?></h3>
          <p>
            <?php
            echo esc_html(
              donut_design_text(
                'پیچیدگی را فقط زمانی می‌پذیریم که ارزش واقعی ایجاد کند؛ هر تصمیم و جزئیات باید دلیل روشنی داشته باشد.',
                'We embrace complexity only when it creates real value. Every decision and detail should have a clear reason.'
              )
            );
            ?>
          </p>
        </article>

        <article>
          <span>03</span>
          <h3><?php echo esc_html(donut_design_text('همکاری شفاف', 'Transparent collaboration')); ?></h3>
          <p>
            <?php
            echo esc_html(
              donut_design_text(
                'در طول پروژه، درباره مسیر، اولویت‌ها و تصمیم‌ها شفاف صحبت می‌کنیم تا همکاری قابل پیش‌بینی و روشن باشد.',
                'Throughout each project, we communicate clearly about direction, priorities and decisions, making collaboration transparent and predictable.'
              )
            );
            ?>
          </p>
        </article>

        <article>
          <span>04</span>
          <h3><?php echo esc_html(donut_design_text('بهبود مستمر', 'Continuous improvement')); ?></h3>
          <p>
            <?php
            echo esc_html(
              donut_design_text(
                'بازخورد را بخشی از فرایند می‌دانیم و راه‌حل‌ها را بر اساس تجربه و آموخته‌های هر مرحله بهبود می‌دهیم.',
                'We treat feedback as part of the process and improve our solutions through experience and learning at every stage.'
              )
            );
            ?>
          </p>
        </article>

      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="section-pad cta-section">
    <div class="container cta-panel">

      <span class="eyebrow">
        <?php echo esc_html(donut_design_text('شروع یک همکاری تازه', 'LET’S WORK TOGETHER')); ?>
      </span>

      <h2>
        <?php
        echo wp_kses_post(
          donut_design_text(
            'بیایید ایده‌تان را<br><em>به واقعیت نزدیک‌تر کنیم.</em>',
            'Let’s bring your<br><em>ideas closer to reality.</em>'
          )
        );
        ?>
      </h2>

      <p>
        <?php
        echo esc_html(
          donut_design_text(
            'از یک ایده اولیه تا توسعه یک برند یا محصول دیجیتال؛ گفت‌وگو را از همین‌جا شروع کنیم.',
            'From an early idea to a brand or digital product, let’s start the conversation here.'
          )
        );
        ?>
      </p>

      <a class="button button-dark" href="<?php echo esc_url(donut_design_page_url('start-a-project')); ?>">
        <?php echo esc_html(donut_design_text('شروع یک پروژه', 'Start a project')); ?> ↗
      </a>

    </div>
  </section>

</main>

<?php get_footer(); ?>
