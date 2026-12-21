
<?php
get_header();

$is_rtl = function_exists('donut_design_is_rtl') ? donut_design_is_rtl() : is_rtl();
$t = fn($fa, $en) => $is_rtl ? $fa : $en;

$projects_url = get_post_type_archive_link('project') ?: home_url('/projects/');
$services_url = get_post_type_archive_link('service') ?: home_url('/services/');
$contact_url = function_exists('donut_design_page_url') ? donut_design_page_url('contact') : home_url('/contact/');

$projects = new WP_Query([
    'post_type' => 'project',
    'post_status' => 'publish',
    'posts_per_page' => 5,
    'orderby' => 'date',
    'order' => 'DESC',
]);

$services = new WP_Query([
    'post_type' => 'service',
    'post_status' => 'publish',
    'posts_per_page' => 8,
    'orderby' => 'menu_order',
    'order' => 'ASC',
]);
?>

<main id="donut-future" class="<?php echo $is_rtl ? 'rtl' : 'ltr'; ?>">

<style>
#donut-future{
    --bg:#f4f3ef;
    --fg:#191a18;
    --muted:#85867f;
    --line:rgba(25,26,24,.15);
    --panel:#e9e8e2;
    --orange:#f16224;
    --glow:rgba(241,98,36,.25);
    background:var(--bg);color:var(--fg);
    font-family:inherit;overflow:hidden;
    transition:background .5s,color .5s;
}
#donut-future *{box-sizing:border-box}
#donut-future a{color:inherit;text-decoration:none}
#donut-future button{font:inherit}
#donut-future .df-wrap{width:min(1360px,calc(100% - 72px));margin:auto}
#donut-future .df-micro{font-size:10px;letter-spacing:.16em;font-weight:650;text-transform:uppercase}
#donut-future .df-muted{color:var(--muted)}
#donut-future .df-header{
    height:82px;display:flex;align-items:center;justify-content:space-between;
    border-bottom:1px solid var(--line);position:relative;z-index:10;
}
#donut-future .df-logo{display:flex;align-items:center;gap:11px;font-size:12px;font-weight:800;letter-spacing:.12em}
#donut-future .df-logo-mark{
    width:30px;height:30px;display:grid;place-items:center;
    border:1px solid var(--orange);border-radius:50%;color:var(--orange);
    font-size:17px;font-weight:800;
}
#donut-future .df-header-nav{display:flex;gap:30px;font-size:11px}
#donut-future .df-header-nav a{color:var(--muted);transition:color .25s}
#donut-future .df-header-nav a:hover{color:var(--orange)}
#donut-future .df-header-actions{display:flex;align-items:center;gap:15px}
#donut-future .df-theme{
    width:35px;height:35px;border:1px solid var(--line);border-radius:50%;
    background:transparent;color:inherit;cursor:pointer;
}
#donut-future .df-header-cta{
    font-size:11px;font-weight:700;padding:11px 16px;
    background:var(--orange);color:#171816!important;border-radius:30px;
    transition:transform .25s,box-shadow .25s;
}
#donut-future .df-header-cta:hover{transform:translateY(-3px);box-shadow:0 7px 20px var(--glow)}

/* HERO */
#donut-future .df-hero{
    min-height:760px;position:relative;padding:70px 0 45px;
    display:flex;flex-direction:column;justify-content:space-between;
}
#donut-future .df-hero-meta{display:flex;justify-content:space-between;align-items:center}
#donut-future .df-status{display:flex;align-items:center;gap:9px}
#donut-future .df-status i{
    width:7px;height:7px;border-radius:50%;background:var(--orange);
    box-shadow:0 0 12px var(--orange);
}
#donut-future .df-hero-content{position:relative;z-index:3;margin-top:55px}
#donut-future .df-title{
    margin:0;max-width:1100px;font-size:clamp(70px,12.4vw,172px);
    line-height:.82;letter-spacing:-.09em;font-weight:700;
}
#donut-future.rtl .df-title{font-size:clamp(62px,10vw,140px);line-height:1.35;letter-spacing:-.055em}
#donut-future .df-title span{display:block}
#donut-future .df-title .df-title-second{padding-inline-start:13%}
#donut-future .df-title .df-title-last{
    color:var(--orange);padding-inline-start:27%;
}
#donut-future .df-hero-note{
    max-width:280px;margin-inline-start:auto;margin-top:35px;
    font-size:13px;line-height:2;color:var(--muted);
}
#donut-future .df-hero-note strong{color:var(--fg);font-weight:650}
#donut-future .df-hero-footer{
    display:flex;align-items:end;justify-content:space-between;
    gap:25px;border-top:1px solid var(--line);padding-top:20px;
}
#donut-future .df-hero-footer p{max-width:390px;margin:0;font-size:12px;line-height:1.9;color:var(--muted)}
#donut-future .df-scroll{
    display:flex;align-items:center;gap:12px;font-size:10px;letter-spacing:.12em;
}
#donut-future .df-scroll span{
    width:30px;height:30px;border:1px solid var(--line);border-radius:50%;
    display:grid;place-items:center;animation:dfScroll 1.8s infinite;
}
@keyframes dfScroll{50%{transform:translateY(5px)}}

/* ABSTRACT OBJECT */
#donut-future .df-art{
    position:absolute;z-index:1;top:48%;inset-inline-end:7%;
    width:clamp(280px,38vw,510px);aspect-ratio:1;
    transform:translateY(-50%);pointer-events:none;
}
#donut-future .df-art-halo{
    position:absolute;inset:2%;border-radius:50%;
    background:radial-gradient(circle,rgba(241,98,36,.16),transparent 67%);
    filter:blur(15px);
}
#donut-future .df-art-ring{
    position:absolute;inset:7%;border:1px solid rgba(241,98,36,.45);
    border-radius:50%;transform:rotateX(65deg) rotate(-25deg);
}
#donut-future .df-art-ring.r2{
    inset:17%;transform:rotateY(65deg) rotate(35deg);
    border-color:var(--line);
}
#donut-future .df-art-ring.r3{
    inset:28%;transform:rotateX(70deg) rotate(65deg);
    border-color:rgba(241,98,36,.35);
}
#donut-future .df-art-object{
    position:absolute;inset:28%;border-radius:42% 58% 60% 40% / 45% 38% 62% 55%;
    background:
        radial-gradient(ellipse at 29% 24%,rgba(255,255,255,.9),transparent 17%),
        radial-gradient(ellipse at 36% 28%,#ffb18e 0%,#f16224 27%,#bd4315 57%,#65230f 100%);
    box-shadow:inset -22px -24px 40px rgba(0,0,0,.24),0 25px 70px rgba(241,98,36,.2);
    animation:dfMorph 12s ease-in-out infinite,dfLevitate 6s ease-in-out infinite;
}
#donut-future .df-art-object::before{
    content:"";position:absolute;inset:16%;border-radius:50%;
    border:1px solid rgba(255,255,255,.6);transform:rotateX(65deg) scale(1.3);
}
#donut-future .df-art-object::after{
    content:"";position:absolute;width:18%;height:18%;right:15%;bottom:20%;
    border-radius:50%;background:rgba(255,255,255,.5);filter:blur(10px);
}
@keyframes dfMorph{
    0%,100%{border-radius:42% 58% 60% 40% / 45% 38% 62% 55%;transform:rotate(0)}
    50%{border-radius:60% 40% 42% 58% / 55% 60% 40% 45%;transform:rotate(30deg)}
}
@keyframes dfLevitate{50%{translate:0 -16px}}
#donut-future .df-art-orbit{
    position:absolute;inset:0;border-radius:50%;
    animation:dfRotate 30s linear infinite;
}
#donut-future .df-art-orbit::after{
    content:"";position:absolute;top:10%;left:18%;
    width:8px;height:8px;background:var(--orange);border-radius:50%;
    box-shadow:0 0 18px var(--orange);
}
@keyframes dfRotate{to{transform:rotate(360deg)}}

/* RUNNING LINE */
#donut-future .df-marquee{
    padding:18px 0;overflow:hidden;border-block:1px solid var(--line);
    background:var(--panel);
}
#donut-future .df-marquee-track{display:flex;width:max-content;animation:dfMarquee 30s linear infinite}
#donut-future .df-marquee-item{
    display:flex;align-items:center;gap:30px;padding-inline:24px;
    font-size:12px;font-weight:700;letter-spacing:.12em;white-space:nowrap;
}
#donut-future .df-marquee-item i{font-style:normal;color:var(--orange);font-size:20px}
@keyframes dfMarquee{to{transform:translateX(-50%)}}

/* PHILOSOPHY */
#donut-future .df-section{padding:130px 0}
#donut-future .df-intro{
    display:grid;grid-template-columns:.75fr 1.25fr;gap:60px;
}
#donut-future .df-intro-aside{padding-top:12px}
#donut-future .df-intro-aside .df-micro{color:var(--orange)}
#donut-future .df-intro-copy h2{
    margin:0;font-size:clamp(38px,6vw,78px);font-weight:600;
    letter-spacing:-.07em;line-height:1.05;
}
#donut-future.rtl .df-intro-copy h2{line-height:1.5;letter-spacing:-.04em}
#donut-future .df-intro-copy h2 span{color:var(--orange)}
#donut-future .df-intro-copy p{
    max-width:530px;margin:32px 0 0;color:var(--muted);
    font-size:13px;line-height:2.1;
}

/* PROJECTS */
#donut-future .df-work{padding-top:30px}
#donut-future .df-work-heading{
    display:flex;justify-content:space-between;align-items:end;
    margin-bottom:55px;gap:25px;
}
#donut-future .df-work-heading h2{
    margin:15px 0 0;font-size:clamp(48px,8vw,105px);
    letter-spacing:-.085em;line-height:.9;font-weight:650;
}
#donut-future .df-work-heading a{
    font-size:11px;border-bottom:1px solid var(--fg);padding-bottom:8px;
}
#donut-future .df-work-feature{
    display:grid;grid-template-columns:1.2fr .8fr;gap:25px;
    align-items:center;margin-bottom:100px;
}
#donut-future .df-work-feature:nth-of-type(even){grid-template-columns:.8fr 1.2fr}
#donut-future .df-work-feature:nth-of-type(even) .df-work-visual{order:2}
#donut-future .df-work-visual{
    position:relative;display:block;overflow:hidden;
    aspect-ratio:1.35;background:var(--panel);border-radius:5px;
}
#donut-future .df-work-visual img{
    width:100%;height:100%;object-fit:cover;transition:transform 1s cubic-bezier(.2,.7,.2,1);
}
#donut-future .df-work-feature:hover .df-work-visual img{transform:scale(1.045)}
#donut-future .df-work-fallback{
    width:100%;height:100%;display:grid;place-items:center;
    background:linear-gradient(145deg,#d9d5cc,#b7b3a9);
    color:#333;font-size:100px;font-weight:700;
}
#donut-future .df-work-copy{padding:20px 4vw}
#donut-future .df-work-copy .df-micro{color:var(--orange)}
#donut-future .df-work-copy h3{
    font-size:clamp(28px,4vw,52px);font-weight:600;
    letter-spacing:-.06em;line-height:1.1;margin:20px 0;
}
#donut-future .df-work-copy p{color:var(--muted);font-size:12px;line-height:1.9}
#donut-future .df-work-link{
    display:inline-flex;align-items:center;gap:14px;margin-top:25px;
    font-size:11px;font-weight:700;
}
#donut-future .df-work-link span{
    width:35px;height:35px;border:1px solid var(--line);border-radius:50%;
    display:grid;place-items:center;transition:.3s;
}
#donut-future .df-work-feature:hover .df-work-link span{
    background:var(--orange);border-color:var(--orange);color:#171816;transform:rotate(45deg);
}

/* SERVICES */
#donut-future .df-services-section{
    padding:110px 0;background:var(--panel);
}
#donut-future .df-services-head{
    display:flex;justify-content:space-between;align-items:end;gap:25px;margin-bottom:45px;
}
#donut-future .df-services-head h2{
    font-size:clamp(45px,7vw,85px);letter-spacing:-.075em;
    font-weight:650;margin:15px 0 0;line-height:.95;
}
#donut-future .df-services-grid{
    display:grid;grid-template-columns:repeat(4,1fr);
    border-top:1px solid var(--line);border-inline-start:1px solid var(--line);
}
#donut-future .df-service{
    min-height:180px;padding:22px;display:flex;flex-direction:column;
    justify-content:space-between;border-inline-end:1px solid var(--line);
    border-bottom:1px solid var(--line);transition:background .3s;
}
#donut-future .df-service:hover{background:var(--bg)}
#donut-future .df-service small{font-size:10px;color:var(--orange)}
#donut-future .df-service h3{
    margin:30px 0 0;font-size:19px;font-weight:600;line-height:1.35;
}
#donut-future .df-service span{font-size:16px;color:var(--orange);align-self:flex-end}

/* METHOD */
#donut-future .df-method{
    display:grid;grid-template-columns:1fr 1fr;gap:80px;
}
#donut-future .df-method-title h2{
    margin:18px 0;font-size:clamp(42px,6vw,75px);
    letter-spacing:-.07em;line-height:1.02;font-weight:600;
}
#donut-future.rtl .df-method-title h2{line-height:1.45}
#donut-future .df-method-title h2 span{color:var(--orange)}
#donut-future .df-method-title p{max-width:390px;color:var(--muted);font-size:13px;line-height:2}
#donut-future .df-method-steps{border-top:1px solid var(--line)}
#donut-future .df-step{
    display:grid;grid-template-columns:45px 1fr;gap:20px;
    padding:24px 0;border-bottom:1px solid var(--line);
}
#donut-future .df-step small{font-size:10px;color:var(--orange)}
#donut-future .df-step h3{margin:0 0 8px;font-size:18px;font-weight:650}
#donut-future .df-step p{margin:0;color:var(--muted);font-size:12px;line-height:1.8}

/* CTA */
#donut-future .df-cta{
    position:relative;overflow:hidden;background:#171816;color:#f4f3ef;
    padding:130px 0 45px;
}
#donut-future .df-cta::before{
    content:"";position:absolute;width:650px;height:650px;
    border:1px solid rgba(241,98,36,.3);border-radius:50%;
    inset-inline-end:-260px;top:-320px;
    box-shadow:0 0 0 50px rgba(241,98,36,.035),0 0 0 100px rgba(241,98,36,.025);
}
#donut-future .df-cta-inner{position:relative;z-index:2}
#donut-future .df-cta h2{
    max-width:1100px;margin:35px 0 65px;
    font-size:clamp(65px,12vw,155px);line-height:.84;
    font-weight:650;letter-spacing:-.09em;
}
#donut-future.rtl .df-cta h2{line-height:1.4;letter-spacing:-.05em}
#donut-future .df-cta h2 span{color:var(--orange)}
#donut-future .df-cta-bottom{
    display:flex;align-items:end;justify-content:space-between;gap:30px;
    border-top:1px solid rgba(255,255,255,.2);padding-top:25px;
}
#donut-future .df-cta-bottom p{max-width:420px;color:#a6a69e;font-size:13px;line-height:2;margin:0}
#donut-future .df-cta-button{
    display:inline-flex;align-items:center;gap:20px;padding:16px 21px;
    border-radius:40px;background:var(--orange);color:#171816;
    font-size:11px;font-weight:750;transition:transform .3s,box-shadow .3s;
}
#donut-future .df-cta-button:hover{transform:translateY(-4px);box-shadow:0 12px 30px rgba(241,98,36,.25)}

/* REVEAL */
#donut-future .df-reveal{opacity:0;transform:translateY(28px);transition:opacity .8s,transform .8s cubic-bezier(.2,.7,.2,1)}
#donut-future .df-reveal.shown{opacity:1;transform:none}

/* DARK */
#donut-future.df-dark{
    --bg:#141613;--fg:#efeee8;--muted:#9a9c94;
    --line:rgba(239,238,232,.16);--panel:#20221e;
}
#donut-future.df-dark .df-art-object{
    box-shadow:inset -22px -24px 40px rgba(0,0,0,.4),0 25px 90px rgba(241,98,36,.22);
}
#donut-future.df-dark .df-cta{background:#090a09}
/* =========================================================
   DONUT — FINAL CTA / NEW DIRECTION
========================================================= */

#donut-future .df-finale {
    --final-bg: #f2f0e9;
    --final-text: #171815;
    --final-muted: #77786f;
    --final-line: rgba(23, 24, 21, .16);

    position: relative;
    overflow: hidden;
    isolation: isolate;
    padding: clamp(30px, 5vw, 68px) clamp(22px, 6vw, 88px) 24px;
    background: var(--final-bg);
    color: var(--final-text);
    transition: background .45s ease, color .45s ease;
}

#donut-future[data-theme="dark"] .df-finale {
    --final-bg: #171815;
    --final-text: #f4f1e9;
    --final-muted: #92938a;
    --final-line: rgba(244, 241, 233, .17);
}

#donut-future .df-finale__top,
#donut-future .df-finale__bottom {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 20px;
}

#donut-future .df-finale__top {
    padding-bottom: 22px;
    border-bottom: 1px solid var(--final-line);
}

#donut-future .df-finale__eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 10px;
    font-size: 10px;
    font-weight: 700;
    letter-spacing: .13em;
    text-transform: uppercase;
}

#donut-future .df-finale__eyebrow i {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    background: #f16224;
    box-shadow: 0 0 0 5px rgba(241, 98, 36, .12);
}

#donut-future .df-finale__index {
    color: var(--final-muted);
    font-size: 10px;
    letter-spacing: .12em;
}

#donut-future .df-finale__main {
    display: grid;
    grid-template-columns: minmax(0, 1fr) auto;
    align-items: end;
    gap: 40px;
    padding: clamp(65px, 10vw, 135px) 0 clamp(65px, 9vw, 120px);
}

#donut-future .df-finale__copy h2 {
    max-width: 1000px;
    margin: 0;
    font-size: clamp(54px, 9.2vw, 132px);
    line-height: .98;
    letter-spacing: -.075em;
    font-weight: 650;
}

#donut-future[dir="rtl"] .df-finale__copy h2 {
    line-height: 1.35;
    letter-spacing: -.055em;
}

#donut-future .df-finale__copy h2 em {
    color: #f16224;
    font-style: normal;
    display: inline-block;
}

#donut-future .df-finale__copy p {
    max-width: 440px;
    margin: 28px 0 0;
    color: var(--final-muted);
    font-size: clamp(13px, 1.15vw, 15px);
    line-height: 2;
}

#donut-future .df-finale__action {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 34px;
    min-width: 230px;
    padding: 18px 20px;
    border: 1px solid var(--final-line);
    border-radius: 100px;
    color: var(--final-text);
    text-decoration: none;
    overflow: hidden;
    transition: color .35s ease, border-color .35s ease, transform .35s ease;
}

#donut-future .df-finale__action::before {
    content: "";
    position: absolute;
    inset: 0;
    background: #f16224;
    transform: translateY(105%);
    border-radius: inherit;
    transition: transform .45s cubic-bezier(.2,.8,.2,1);
    z-index: -1;
}

#donut-future .df-finale__action:hover {
    color: #fff;
    border-color: #f16224;
    transform: translateY(-5px);
}

#donut-future .df-finale__action:hover::before {
    transform: translateY(0);
}

#donut-future .df-finale__action-text {
    font-size: 13px;
    font-weight: 650;
}

#donut-future .df-finale__action-icon {
    display: grid;
    place-items: center;
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: #f16224;
    color: #fff;
    transition: transform .4s ease, background .3s ease;
}

#donut-future[dir="rtl"] .df-finale__action-icon svg {
    transform: rotate(180deg);
}

#donut-future .df-finale__action:hover .df-finale__action-icon {
    background: rgba(255,255,255,.2);
    transform: rotate(-35deg);
}

#donut-future .df-finale__bottom {
    padding-top: 20px;
    border-top: 1px solid var(--final-line);
    color: var(--final-muted);
    font-size: 9px;
    font-weight: 600;
    letter-spacing: .13em;
}

#donut-future[dir="rtl"] .df-finale__bottom {
    letter-spacing: 0;
}

@media (max-width: 760px) {
    #donut-future .df-finale {
        padding: 28px 20px 20px;
    }

    #donut-future .df-finale__main {
        grid-template-columns: 1fr;
        gap: 36px;
        padding: 75px 0;
    }

    #donut-future .df-finale__copy h2 {
        font-size: clamp(48px, 12vw, 82px);
    }

    #donut-future .df-finale__copy p {
        margin-top: 20px;
    }

    #donut-future .df-finale__action {
        width: 100%;
        min-width: 0;
    }

    #donut-future .df-finale__bottom {
        flex-wrap: wrap;
        font-size: 8px;
    }

    #donut-future .df-finale__bottom span:nth-child(2) {
        display: none;
    }
}

@media (prefers-reduced-motion: reduce) {
    #donut-future .df-finale *,
    #donut-future .df-finale *::before {
        transition-duration: .01ms !important;
    }
}

/* RESPONSIVE */
@media(max-width:900px){
    #donut-future .df-wrap{width:calc(100% - 44px)}
    #donut-future .df-header-nav{display:none}
    #donut-future .df-hero{min-height:690px}
    #donut-future .df-art{inset-inline-end:-2%;opacity:.8}
    #donut-future .df-intro{grid-template-columns:1fr;gap:35px}
    #donut-future .df-method{grid-template-columns:1fr;gap:40px}
    #donut-future .df-services-grid{grid-template-columns:repeat(2,1fr)}
}
@media(max-width:600px){
    #donut-future .df-wrap{width:calc(100% - 34px)}
    #donut-future .df-header{height:68px}
    #donut-future .df-header-cta{padding:10px 12px;font-size:10px}
    #donut-future .df-hero{min-height:650px;padding:48px 0 30px}
    #donut-future .df-hero-meta{align-items:flex-start;gap:15px}
    #donut-future .df-hero-meta>:last-child{max-width:130px;text-align:end}
    #donut-future .df-art{width:280px;top:48%;inset-inline-end:-15%;opacity:.75}
    #donut-future .df-hero-content{margin-top:110px}
    #donut-future .df-title{font-size:clamp(60px,16vw,95px)}
    #donut-future.rtl .df-title{font-size:clamp(55px,13vw,78px)}
    #donut-future .df-title .df-title-last{padding-inline-start:16%}
    #donut-future .df-hero-note{max-width:210px;margin-top:25px}
    #donut-future .df-hero-footer{align-items:flex-start;flex-direction:column}
    #donut-future .df-section{padding:85px 0}
    #donut-future .df-work-heading,#donut-future .df-services-head{align-items:flex-start;flex-direction:column}
    #donut-future .df-work-heading h2{font-size:54px}
    #donut-future .df-work-feature,
    #donut-future .df-work-feature:nth-of-type(even){
        grid-template-columns:1fr;gap:15px;margin-bottom:55px;
    }
    #donut-future .df-work-feature:nth-of-type(even) .df-work-visual{order:0}
    #donut-future .df-work-copy{padding:15px 0}
    #donut-future .df-services-section{padding:80px 0}
    #donut-future .df-services-grid{grid-template-columns:1fr 1fr}
    #donut-future .df-service{min-height:145px;padding:15px}
    #donut-future .df-service h3{font-size:16px}
    #donut-future .df-cta{padding:90px 0 35px}
    #donut-future .df-cta h2{font-size:clamp(60px,16vw,95px)}
    #donut-future .df-cta-bottom{align-items:flex-start;flex-direction:column}
}
@media(prefers-reduced-motion:reduce){
    #donut-future *,#donut-future *::before,#donut-future *::after{
        animation-duration:.01ms!important;transition-duration:.01ms!important;
    }
    #donut-future .df-reveal{opacity:1;transform:none}
}
</style>

<div class="df-wrap">
    <header class="df-header">
        <a class="df-logo" href="<?php echo esc_url(home_url('/')); ?>">
            <span class="df-logo-mark">d.</span>
            <span>DONUT DESIGN</span>
        </a>
        <nav class="df-header-nav">
            <a href="<?php echo esc_url($projects_url); ?>"><?php echo esc_html($t('پروژه‌ها','Work')); ?></a>
            <a href="<?php echo esc_url($services_url); ?>"><?php echo esc_html($t('خدمات','Services')); ?></a>
            <a href="#df-about"><?php echo esc_html($t('درباره ما','About')); ?></a>
        </nav>
        <div class="df-header-actions">
            <button class="df-theme" type="button" aria-label="Toggle theme">◐</button>
            <a class="df-header-cta" href="<?php echo esc_url($contact_url); ?>">
                <?php echo esc_html($t('شروع همکاری','Start a project')); ?> ↗
            </a>
        </div>
    </header>

    <section class="df-hero">
        <div class="df-hero-meta">
            <span class="df-micro"><?php echo esc_html($t('استودیو طراحی مستقل','Independent creative studio')); ?></span>
            <span class="df-status df-micro"><i></i><?php echo esc_html($t('آماده ایده‌های تازه','OPEN TO NEW IDEAS')); ?></span>
        </div>

        <div class="df-art" aria-hidden="true">
            <div class="df-art-halo"></div>
            <div class="df-art-ring"></div>
            <div class="df-art-ring r2"></div>
            <div class="df-art-ring r3"></div>
            <div class="df-art-orbit"></div>
            <div class="df-art-object"></div>
        </div>

        <div class="df-hero-content">
            <h1 class="df-title">
                <?php if ($is_rtl) : ?>
                    <span><?php echo esc_html('فراتر از'); ?></span>
                    <span class="df-title-second"><?php echo esc_html('آنچه'); ?></span>
                    <span class="df-title-last"><?php echo esc_html('می‌بینی.'); ?></span>
                <?php else : ?>
                    <span>BEYOND</span>
                    <span class="df-title-second">WHAT</span>
                    <span class="df-title-last">YOU SEE.</span>
                <?php endif; ?>
            </h1>
            <p class="df-hero-note">
                <strong><?php echo esc_html($t('ما دونات هستیم.','We are Donut.')); ?></strong><br>
                <?php echo esc_html($t(
                    'ایده‌ها را به هویت، محصول و تجربه‌های دیجیتال معنادار تبدیل می‌کنیم.',
                    'Turning ideas into meaningful identities, products and digital experiences.'
                )); ?>
            </p>
        </div>

        <div class="df-hero-footer">
            <p>
                <?php echo esc_html($t(
                    'استراتژی، طراحی و تکنولوژی در یک مسیر؛ برای ساختن چیزهایی که فقط دیده نمی‌شوند، اثر می‌گذارند.',
                    'Strategy, design and technology in one direction — creating work that does more than get noticed.'
                )); ?>
            </p>
            <a class="df-scroll" href="#df-work">
                <?php echo esc_html($t('کاوش پروژه‌ها','EXPLORE THE WORK')); ?><span>↓</span>
            </a>
        </div>
    </section>
</div>

<div class="df-marquee" aria-hidden="true">
    <div class="df-marquee-track">
        <?php for ($i=0; $i<2; $i++) : ?>
            <div class="df-marquee-item">
                <i>✳</i> BRAND IDENTITY <i>✳</i> DIGITAL PRODUCTS
                <i>✳</i> CREATIVE TECHNOLOGY <i>✳</i> ART DIRECTION
                <i>✳</i> DONUT DESIGN
            </div>
        <?php endfor; ?>
    </div>
</div>

<div class="df-wrap">
    <section class="df-section df-intro" id="df-about">
        <div class="df-intro-aside df-reveal">
            <span class="df-micro"><?php echo esc_html($t('باور ما','OUR BELIEF')); ?></span>
            <p class="df-muted"><?php echo esc_html($t('01 / یک نگاه متفاوت','01 / A DIFFERENT PERSPECTIVE')); ?></p>
        </div>
        <div class="df-intro-copy df-reveal">
            <h2>
                <?php echo wp_kses_post($t(
                    'هر چیزی می‌تواند زیباتر باشد. اما مهم‌تر این است که <span>بهتر کار کند.</span>',
                    'Anything can look better. What matters more is that <span>it works better.</span>'
                )); ?>
            </h2>
            <p>
                <?php echo esc_html($t(
                    'ما طراحی را از سطح ظاهر فراتر می‌بریم. با شناخت مسئله، تعریف استراتژی و توجه به جزئیات، تجربه‌هایی می‌سازیم که برای آدم‌ها و کسب‌وکارها ارزش واقعی ایجاد می‌کنند.',
                    'We take design beyond appearance. By understanding the problem, defining strategy and caring about the details, we create experiences that deliver real value for people and businesses.'
                )); ?>
            </p>
        </div>
    </section>

    <section class="df-work" id="df-work">
        <div class="df-work-heading df-reveal">
            <div>
                <span class="df-micro"><?php echo esc_html($t('منتخب کارهای ما','A SELECTION OF OUR WORK')); ?></span>
                <h2><?php echo esc_html($t('ساخته‌شده با فکر.','MADE WITH INTENT.')); ?></h2>
            </div>
            <a href="<?php echo esc_url($projects_url); ?>"><?php echo esc_html($t('مشاهده همه پروژه‌ها','VIEW ALL PROJECTS')); ?> ↗</a>
        </div>

        <?php if ($projects->have_posts()) :
            $index = 0;
            while ($projects->have_posts()) :
                $projects->the_post();
                $index++;
        ?>
            <article class="df-work-feature df-reveal">
                <a class="df-work-visual" href="<?php the_permalink(); ?>">
                    <?php if (has_post_thumbnail()) : ?>
                        <?php the_post_thumbnail('large', ['loading'=>'lazy','decoding'=>'async']); ?>
                    <?php else : ?>
                        <div class="df-work-fallback"><?php echo esc_html(sprintf('%02d',$index)); ?></div>
                    <?php endif; ?>
                </a>
                <div class="df-work-copy">
                    <span class="df-micro">PROJECT / <?php echo esc_html(sprintf('%02d',$index)); ?></span>
                    <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
                    <a class="df-work-link" href="<?php the_permalink(); ?>">
                        <?php echo esc_html($t('مشاهده پروژه','DISCOVER PROJECT')); ?><span>↗</span>
                    </a>
                </div>
            </article>
        <?php endwhile; endif; wp_reset_postdata(); ?>
    </section>
</div>

<section class="df-services-section">
    <div class="df-wrap">
        <div class="df-services-head df-reveal">
            <div>
                <span class="df-micro"><?php echo esc_html($t('آنچه انجام می‌دهیم','WHAT WE DO')); ?></span>
                <h2><?php echo esc_html($t('تخصص‌های ما.','OUR EXPERTISE.')); ?></h2>
            </div>
            <a class="df-heading-link" href="<?php echo esc_url($services_url); ?>">
                <?php echo esc_html($t('تمام خدمات','ALL SERVICES')); ?> ↗
            </a>
        </div>

        <?php if ($services->have_posts()) : ?>
            <div class="df-services-grid">
                <?php
                $index = 0;
                while ($services->have_posts()) :
                    $services->the_post();
                    $index++;
                ?>
                    <a class="df-service df-reveal" href="<?php the_permalink(); ?>">
                        <small><?php echo esc_html(sprintf('%02d',$index)); ?> / SERVICE</small>
                        <h3><?php the_title(); ?></h3>
                        <span>↗</span>
                    </a>
                <?php endwhile; ?>
            </div>
        <?php endif; wp_reset_postdata(); ?>
    </div>
</section>

<div class="df-wrap">
    <section class="df-section df-method">
        <div class="df-method-title df-reveal">
            <span class="df-micro"><?php echo esc_html($t('روش کار ما','OUR APPROACH')); ?></span>
            <h2>
                <?php echo wp_kses_post($t(
                    'از یک سؤال شروع می‌کنیم. به <span>یک راه‌حل</span> می‌رسیم.',
                    'Start with a question. Arrive at <span>a better answer.</span>'
                )); ?>
            </h2>
            <p>
                <?php echo esc_html($t(
                    'ما یک تیم بزرگ و ثابت نیستیم؛ برای هر پروژه، ترکیب مناسبی از تخصص‌ها را شکل می‌دهیم و مسیر را متناسب با نیاز واقعی آن طراحی می‌کنیم.',
                    'We are not a large fixed team. We bring together the right mix of expertise for each project and shape the process around its actual needs.'
                )); ?>
            </p>
        </div>
        <div class="df-method-steps">
            <article class="df-step df-reveal">
                <small>01</small>
                <div>
                    <h3><?php echo esc_html($t('شناخت','Understand')); ?></h3>
                    <p><?php echo esc_html($t('مسئله، مخاطب و فرصت را دقیق می‌شناسیم.','We get to know the challenge, audience and opportunity.')); ?></p>
                </div>
            </article>
            <article class="df-step df-reveal">
                <small>02</small>
                <div>
                    <h3><?php echo esc_html($t('جهت‌دهی','Direct')); ?></h3>
                    <p><?php echo esc_html($t('استراتژی و مسیر مناسب را مشخص می‌کنیم.','We define the right strategy and direction.')); ?></p>
                </div>
            </article>
            <article class="df-step df-reveal">
                <small>03</small>
                <div>
                    <h3><?php echo esc_html($t('ساختن','Create')); ?></h3>
                    <p><?php echo esc_html($t('ایده را با طراحی و تکنولوژی به واقعیت تبدیل می‌کنیم.','We turn the idea into reality through design and technology.')); ?></p>
                </div>
            </article>
            <article class="df-step df-reveal">
                <small>04</small>
                <div>
                    <h3><?php echo esc_html($t('تکامل','Evolve')); ?></h3>
                    <p><?php echo esc_html($t('نتیجه را می‌سنجیم و تجربه را بهتر می‌کنیم.','We measure outcomes and keep improving the experience.')); ?></p>
                </div>
            </article>
        </div>
    </section>
</div>

<!-- FINAL CTA -->
<section class="df-finale" id="contact">
    <div class="df-finale__top">
        <span class="df-finale__eyebrow">
            <i></i>
            <?= esc_html($t('یک شروع تازه', 'A NEW BEGINNING')); ?>
        </span>
        <span class="df-finale__index">04 / 04</span>
    </div>

    <div class="df-finale__main">
        <div class="df-finale__copy">
            <h2>
                <?= wp_kses_post($t(
                    'ایده‌ای در ذهنته؟<br><em>بیا واقعی‌ش کنیم.</em>',
                    'Have something<br><em>in mind?</em>'
                )); ?>
            </h2>

            <p>
                <?= esc_html($t(
                    'از اولین گفت‌وگو تا آخرین جزئیات اجرا، کنار هم جلو می‌ریم.',
                    'From the first conversation to the final detail, let’s make it happen.'
                )); ?>
            </p>
        </div>

        <a class="df-finale__action"
           href="<?= esc_url(function_exists('donut_design_page_url') ? donut_design_page_url('contact') : home_url('/contact/')); ?>">
            <span class="df-finale__action-text">
                <?= esc_html($t('شروع یک پروژه', 'Start a project')); ?>
            </span>
            <span class="df-finale__action-icon">
                <svg viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M5 12h14M13 5l7 7-7 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
            </span>
        </a>
    </div>

    <div class="df-finale__bottom">
        <span>DONUT DESIGN®</span>
        <span><?= esc_html($t('طراحی برای حرکت رو به جلو', 'DESIGNED TO MOVE FORWARD')); ?></span>
        <span>IRAN / WORLDWIDE</span>
    </div>
</section>

</main>

<script>
(function(){
    const root=document.getElementById('donut-future');
    if(!root)return;

    const toggle=root.querySelector('.df-theme');
    let dark=false;

    try{dark=localStorage.getItem('donut-future-theme')==='dark'}catch(e){}

    function updateTheme(){
        root.classList.toggle('df-dark',dark);
        toggle.textContent=dark?'☼':'◐';
        toggle.setAttribute('aria-pressed',dark?'true':'false');
    }
    updateTheme();

    toggle.addEventListener('click',function(){
        dark=!dark;
        updateTheme();
        try{localStorage.setItem('donut-future-theme',dark?'dark':'light')}catch(e){}
    });

    const reveal=root.querySelectorAll('.df-reveal');
    if('IntersectionObserver' in window){
        const observer=new IntersectionObserver(entries=>{
            entries.forEach(entry=>{
                if(entry.isIntersecting){
                    entry.target.classList.add('shown');
                    observer.unobserve(entry.target);
                }
            });
        },{threshold:.12,rootMargin:'0px 0px -35px 0px'});
        reveal.forEach(el=>observer.observe(el));
    }else{
        reveal.forEach(el=>el.classList.add('shown'));
    }

    if(window.matchMedia('(prefers-reduced-motion: reduce)').matches){
        reveal.forEach(el=>el.classList.add('shown'));
    }
})();
</script>

<?php get_footer(); ?>
