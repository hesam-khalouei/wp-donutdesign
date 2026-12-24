<?php

/**
 * Template Name: Donut About
 * Uses the homepage stylesheet (#v3 tokens, buttons, cards).
 */
get_header();

$lang = function_exists('pll_current_language')
  ? pll_current_language('slug')
  : substr(determine_locale(), 0, 2);
if (!in_array($lang, ['fa', 'ar', 'en'], true)) {
  $lang = 'en';
}
$is_rtl = $lang !== 'en';

$S = [
  'en' => [
    'k' => 'About us',
    'h1' => 'One team around the whole product.',
    'sub' => 'Donut Design brings strategy, design and engineering onto one path, so decisions don’t get lost between handoffs.',
    'cta' => 'Book a call',
    'work' => 'See our work',
    'team_h' => 'Who is in the circle',
    'people' => 'people',
    'roles' => ['Product designers', 'AI engineers', 'Graphic designers', 'Motion designer'],
    'val_h' => 'What you can expect',
    'vals' => [
      ['Clear ownership', 'Every project gets a design lead and a project manager. Specialists join as the work needs them.'],
      ['An agreed scope', 'Projects are fixed-fee. Partnerships are based on team hours each month.'],
      ['Work your developers can use', 'We hand over organized files, assets and prototypes, and stay close during the build.'],
    ],
    'end' => 'Tell us what you are building.',
    'end_p' => 'No full brief needed. Say who it is for and where you need help.',
  ],
  'fa' => [
    'k' => 'درباره‌ی ما',
    'h1' => 'یک تیم، در کنار تمام محصول.',
    'sub' => 'دونات دیزاین استراتژی، طراحی و توسعه را در یک مسیر کنار هم می‌آورد تا تصمیم‌ها بین تحویل‌ها گم نشوند.',
    'cta' => 'رزرو تماس',
    'work' => 'دیدن کارها',
    'team_h' => 'چه کسانی در این حلقه‌اند',
    'people' => 'نفر',
    'roles' => ['طراح محصول', 'مهندس هوش مصنوعی', 'طراح گرافیک', 'طراح موشن'],
    'val_h' => 'از ما چه انتظاری داشته باشید',
    'vals' => [
      ['مسئولیت روشن', 'هر پروژه یک طراح ارشد و یک مدیر پروژه دارد. متخصصان بسته به نیاز اضافه می‌شوند.'],
      ['دامنه‌ی توافق‌شده', 'پروژه‌ها هزینه‌ی ثابت دارند و همکاری ماهانه بر اساس ساعت‌های تیم است.'],
      ['خروجی آماده‌ی توسعه', 'فایل‌های مرتب، دارایی‌ها و نمونه‌های تعاملی را تحویل می‌دهیم و در توسعه کنارتان می‌مانیم.'],
    ],
    'end' => 'بگویید چه می‌سازید.',
    'end_p' => 'به بریف کامل نیاز نیست. بگویید برای چه کسی است و کجا کمک می‌خواهید.',
  ],
  'ar' => [
    'k' => 'من نحن',
    'h1' => 'فريق واحد حول المنتج كله.',
    'sub' => 'تجمع Donut Design الاستراتيجية والتصميم والتطوير في مسار واحد، حتى لا تضيع القرارات بين مراحل التسليم.',
    'cta' => 'احجز مكالمة',
    'work' => 'استكشف الأعمال',
    'team_h' => 'من في الدائرة',
    'people' => 'أشخاص',
    'roles' => ['مصممو منتجات', 'مهندسا ذكاء اصطناعي', 'مصمما جرافيك', 'مصمم حركة'],
    'val_h' => 'ما الذي تتوقعه منا',
    'vals' => [
      ['مسؤولية واضحة', 'لكل مشروع مصمم أول ومدير مشروع، وينضم المتخصصون حسب الحاجة.'],
      ['نطاق متفق عليه', 'المشاريع بسعر ثابت، والتعاون الشهري حسب ساعات الفريق.'],
      ['ملفات جاهزة للمطورين', 'نسلم ملفات منظمة وأصولاً ونماذج تفاعلية، ونبقى قريبين أثناء التطوير.'],
    ],
    'end' => 'أخبرنا بما تبنيه.',
    'end_p' => 'لا حاجة إلى موجز كامل. أخبرنا لمن هو وأين تحتاج إلى المساعدة.',
  ],
];
$s = $S[$lang];

$num = function ($n) use ($lang) {
  $sets = ['fa' => '۰۱۲۳۴۵۶۷۸۹', 'ar' => '٠١٢٣٤٥٦٧٨٩'];
  if (!isset($sets[$lang])) {
    return (string) $n;
  }
  return strtr((string) $n, array_combine(
    str_split('0123456789'),
    preg_split('//u', $sets[$lang], -1, PREG_SPLIT_NO_EMPTY)
  ));
};

$url = function ($slug, $fallback) {
  $u = function_exists('donut_design_page_url') ? donut_design_page_url($slug) : '';
  return $u ?: $fallback;
};
$contact = $url('contact', home_url('/contact/'));
$projects = $url('projects', get_post_type_archive_link('project') ?: home_url('/'));
$counts = [5, 2, 2, 1];
?>
<style>
  #v3 .ab-hero {
    width: min(1280px, 100% - 48px);
    margin-inline: auto;
    padding: clamp(140px, 18vh, 210px) 0 100px
  }

  #v3 .ab-hero h1 {
    font-size: clamp(42px, 7vw, 108px);
    max-width: 13ch;
    margin-bottom: 28px
  }

  #v3 .ab-hero h1+p {
    font-size: 18px;
    margin-bottom: 36px
  }

  #v3 .ab-actions {
    display: flex;
    flex-wrap: wrap;
    gap: 14px
  }

  #v3 .ab-btn {
    color: #1a0a04
  }

  #v3 .ab-team {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: clamp(40px, 7vw, 110px);
    align-items: center;
    margin-top: 56px
  }

  #v3 .ab-ring {
    width: min(100%, 420px);
    aspect-ratio: 1;
    margin: auto;
    border-radius: 50%;
    display: grid;
    place-items: center;
    background: conic-gradient(var(--bg) 0 1deg, var(--acc) 1deg 180deg, var(--bg) 180deg 181deg, var(--acc2) 181deg 252deg, var(--bg) 252deg 253deg, var(--ink) 253deg 324deg, var(--bg) 324deg 325deg, var(--mute) 325deg)
  }

  #v3 .ab-hole {
    width: 58%;
    aspect-ratio: 1;
    border-radius: 50%;
    background: var(--bg);
    display: grid;
    place-content: center;
    text-align: center
  }

  #v3 .ab-hole b {
    font-size: 72px;
    line-height: 1.1
  }

  #v3 .ab-list {
    list-style: none;
    margin: 0;
    padding: 0
  }

  #v3 .ab-list li {
    display: flex;
    align-items: center;
    gap: 16px;
    padding: 20px 0;
    border-bottom: 1px solid var(--line);
    font-weight: 700;
    font-size: 20px
  }

  #v3 .ab-list i {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    background: var(--c);
    flex: none
  }

  #v3 .ab-list b {
    margin-inline-start: auto;
    font-size: 32px
  }

  #v3 .ab-vals {
    margin-top: 48px
  }

  #v3 .ab-val {
    display: grid;
    grid-template-columns: 1fr 1.2fr;
    gap: 24px;
    padding: 36px 0;
    border-top: 1px solid var(--line)
  }

  #v3 .ab-val h3 {
    font-size: clamp(22px, 2.6vw, 34px)
  }

  #v3.is-rtl h1,
  #v3.is-rtl h2,
  #v3.is-rtl h3 {
    letter-spacing: 0;
    line-height: 1.3
  }

  @media(max-width:800px) {

    #v3 .ab-team,
    #v3 .ab-val {
      grid-template-columns: 1fr
    }
  }
</style>

<main id="v3" class="<?php echo $is_rtl ? 'is-rtl' : 'is-ltr'; ?>" dir="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>" lang="<?php echo esc_attr($lang); ?>">

  <header class="ab-hero">
    <p class="v3-k"><?php echo esc_html($s['k']); ?></p>
    <h1><?php echo esc_html($s['h1']); ?></h1>
    <p><?php echo esc_html($s['sub']); ?></p>
    <div class="ab-actions">
      <a class="v3-btn ab-btn" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($s['cta']); ?></a>
      <a class="v3-ghost" href="<?php echo esc_url($projects); ?>"><?php echo esc_html($s['work']); ?></a>
    </div>
  </header>

  <section class="v3-sec">
    <div class="v3-w">
      <h2 class="v3-h2"><?php echo esc_html($s['team_h']); ?></h2>
      <div class="ab-team">
        <div class="ab-ring" aria-hidden="true">
          <div class="ab-hole">
            <b><?php echo esc_html($num(array_sum($counts))); ?></b>
            <span><?php echo esc_html($s['people']); ?></span>
          </div>
        </div>
        <ul class="ab-list">
          <?php foreach (['--acc', '--acc2', '--ink', '--mute'] as $i => $color) : ?>
            <li>
              <i style="--c:var(<?php echo esc_attr($color); ?>)" aria-hidden="true"></i>
              <span><?php echo esc_html($s['roles'][$i]); ?></span>
              <b><?php echo esc_html($num($counts[$i])); ?></b>
            </li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </section>

  <section class="v3-sec">
    <div class="v3-w">
      <h2 class="v3-h2"><?php echo esc_html($s['val_h']); ?></h2>
      <div class="ab-vals">
        <?php foreach ($s['vals'] as $v) : ?>
          <div class="ab-val">
            <h3><?php echo esc_html($v[0]); ?></h3>
            <p><?php echo esc_html($v[1]); ?></p>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </section>

  <section class="v3-sec v3-end">
    <div class="v3-w">
      <h2 class="v3-h2"><?php echo esc_html($s['end']); ?></h2>
      <p style="margin:24px auto 36px"><?php echo esc_html($s['end_p']); ?></p>
      <a class="v3-btn ab-btn" href="<?php echo esc_url($contact); ?>"><?php echo esc_html($s['cta']); ?></a>
    </div>
  </section>
</main>
<?php get_footer(); ?>