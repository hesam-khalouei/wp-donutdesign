import '../css/main.css';

const $ = (selector, scope = document) => scope.querySelector(selector);
const $$ = (selector, scope = document) => [...scope.querySelectorAll(selector)];

function applyTheme(theme) {
  const resolved = theme === 'system'
    ? (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light')
    : theme;
  document.documentElement.dataset.theme = theme;
  document.documentElement.style.colorScheme = resolved;
  const toggle = $('[data-theme-toggle]');
  if (toggle) {
    const switchToLight = document.body.dataset.themeSwitchLightLabel || 'Switch to light theme';
    const switchToDark = document.body.dataset.themeSwitchDarkLabel || 'Switch to dark theme';
    toggle.setAttribute('aria-label', resolved === 'dark' ? switchToLight : switchToDark);
    toggle.setAttribute('aria-pressed', String(resolved === 'dark'));
  }
}

function initTheme() {
  const root = document.documentElement;
  const cookie = document.cookie.split('; ').find((item) => item.startsWith('donut_theme='));
  const saved = cookie ? decodeURIComponent(cookie.split('=').slice(1).join('=')) : null;
  const initial = ['light', 'dark'].includes(saved) ? saved : 'system';
  applyTheme(initial);
  $('[data-theme-toggle]')?.addEventListener('click', () => {
    const currentlyDark = root.dataset.theme === 'dark'
      || (root.dataset.theme === 'system' && window.matchMedia('(prefers-color-scheme: dark)').matches);
    const next = currentlyDark ? 'light' : 'dark';
    document.cookie = `donut_theme=${next}; path=/; max-age=31536000; SameSite=Lax`;
    applyTheme(next);
  });
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener?.('change', () => {
    if (!document.cookie.split('; ').some((item) => item.startsWith('donut_theme='))) applyTheme('system');
  });
}

function initNavigation() {
  $$('.dd-language-switcher a').forEach((link) => link.addEventListener('click', () => {
    document.cookie = 'donut_lang_choice=manual; path=/; max-age=31536000; SameSite=Lax';
  }));
  const toggle = $('[data-menu-toggle]');
  const nav = $('[data-navigation]');
  if (!toggle || !nav) return;
  const setOpen = (open, restoreFocus = false) => {
    nav.classList.toggle('is-open', open);
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? toggle.dataset.closeLabel : toggle.dataset.openLabel);
    if (!open && restoreFocus) toggle.focus();
  };
  toggle.addEventListener('click', () => {
    setOpen(toggle.getAttribute('aria-expanded') !== 'true');
  });
  $$('.dd-navigation a', nav).forEach((link) => link.addEventListener('click', () => setOpen(false)));
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && toggle.getAttribute('aria-expanded') === 'true') {
      setOpen(false, true);
    }
  });
  document.addEventListener('click', (event) => {
    if (!nav.contains(event.target) && !toggle.contains(event.target)) setOpen(false);
  });
}

function initProjectWizard() {
  const form = $('[data-project-wizard]');
  if (!form) return;
  const steps = $$('[data-wizard-step]', form);
  const indicators = $$('[data-step-indicators] [role="listitem"]');
  if (!steps.length) return;
  let current = 0;
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  const showStep = (index, moveFocus = true, shouldScroll = true) => {
    current = Math.max(0, Math.min(index, steps.length - 1));
    steps.forEach((step, i) => {
      const active = i === current;
      step.classList.toggle('is-active', active);
      step.setAttribute('aria-hidden', String(!active));
      step.inert = !active;
    });
    indicators.forEach((item, i) => {
      const active = i === current;
      item.classList.toggle('is-current', active);
      if (active) item.setAttribute('aria-current', 'step');
      else item.removeAttribute('aria-current');
    });
    if (moveFocus) steps[current].querySelector('h2')?.focus({ preventScroll: true });
    if (shouldScroll) form.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
  };
  showStep(0, false, false);
  form.addEventListener('click', (event) => {
    if (event.target.closest('[data-wizard-next]')) {
      if (current === 0 && !form.querySelector('input[name="project_type"]:checked')) {
        form.querySelector('input[name="project_type"]')?.focus();
        return;
      }
      showStep(current + 1);
    }
    if (event.target.closest('[data-wizard-prev]')) showStep(current - 1);
  });
  form.addEventListener('submit', (event) => {
    if (current === 0 && !form.querySelector('input[name="project_type"]:checked')) {
      event.preventDefault();
      form.querySelector('input[name="project_type"]')?.focus();
      return;
    }
    if (current < steps.length - 1) {
      event.preventDefault();
      showStep(current + 1);
      return;
    }
    const required = $('[required]', steps[current]);
    const invalid = required.find((field) => !field.checkValidity());
    if (invalid) {
      event.preventDefault();
      invalid.reportValidity();
    }
  });
}
function initLightbox() {
  const page = $('.single-project-page');
  const explicitTriggers = $$('[data-lightbox-src]');
  const hasProjectImages = page && page.querySelector(
    '.project-cover img, .project-story-block__image img, .project-editorial-content img'
  );
  if (!explicitTriggers.length && !hasProjectImages) return;

  const overlay = document.createElement('div');
  overlay.className = 'lightbox';
  overlay.setAttribute('role', 'dialog');
  overlay.setAttribute('aria-modal', 'true');
  const previewLabel = document.body.dataset.imagePreviewLabel || 'Image preview';
  const closeLabel = document.body.dataset.lightboxCloseLabel || 'Close image preview';
  overlay.setAttribute('aria-label', previewLabel);
  overlay.setAttribute('aria-hidden', 'true');
  overlay.setAttribute('tabindex', '-1');
  overlay.innerHTML = '<button class="dd-icon-button lightbox-close" type="button">×</button><img alt="">';
  document.body.append(overlay);

  const image = $('img', overlay);
  const closeButton = $('.lightbox-close', overlay);
  closeButton.setAttribute('aria-label', closeLabel);
  let returnFocus = null;
  let previousOverflow = '';

  const open = (src, alt, trigger) => {
    if (!src) return;
    returnFocus = trigger || document.activeElement;
    previousOverflow = document.body.style.overflow;
    image.src = src;
    image.alt = alt || 'Project image';
    overlay.setAttribute('aria-label', image.alt ? previewLabel + ': ' + image.alt : previewLabel);
    overlay.setAttribute('aria-hidden', 'false');
    overlay.classList.add('is-open');
    document.body.style.overflow = 'hidden';
    closeButton.focus();
  };

  const close = () => {
    if (!overlay.classList.contains('is-open')) return;
    overlay.classList.remove('is-open');
    overlay.setAttribute('aria-hidden', 'true');
    image.removeAttribute('src');
    image.alt = '';
    document.body.style.overflow = previousOverflow;
    returnFocus?.focus();
    returnFocus = null;
  };

  // Existing gallery buttons keep their explicit full-size image URLs.
  // Other editorial images on the case-study page open using their own source.
  document.addEventListener('click', (event) => {
    const explicit = event.target.closest('[data-lightbox-src]');
    if (explicit) {
      event.preventDefault();
      open(
        explicit.dataset.lightboxSrc,
        explicit.dataset.lightboxAlt || explicit.querySelector('img')?.alt,
        explicit
      );
      return;
    }

    const clickedImage = event.target.closest(
      '.single-project-page .project-cover img, ' +
      '.single-project-page .project-story-block__image img, ' +
      '.single-project-page .project-editorial-content img'
    );
    if (!clickedImage || clickedImage.closest('a, button')) return;
    event.preventDefault();
    open(clickedImage.currentSrc || clickedImage.src, clickedImage.alt, clickedImage);
  });

  // Make standalone case-study images keyboard accessible as well.
  if (page) {
    $$('.project-cover img, .project-story-block__image img, .project-editorial-content img', page)
      .forEach((item) => {
        item.tabIndex = 0;
        item.setAttribute('role', 'button');
        item.setAttribute('aria-label', item.alt || previewLabel);
      });
    page.addEventListener('keydown', (event) => {
      const item = event.target.closest(
        '.project-cover img, .project-story-block__image img, .project-editorial-content img'
      );
      if (!item || (event.key !== 'Enter' && event.key !== ' ')) return;
      event.preventDefault();
      open(item.currentSrc || item.src, item.alt, item);
    });
  }

  closeButton.addEventListener('click', close);
  overlay.addEventListener('click', (event) => {
    if (event.target === overlay) close();
  });
  overlay.addEventListener('keydown', (event) => {
    if (event.key === 'Tab') {
      event.preventDefault();
      closeButton.focus();
    }
  });
  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape' && overlay.classList.contains('is-open')) close();
  });
}
function initReveal() {
  const items = $$('.reveal');
  if (!('IntersectionObserver' in window) || window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    items.forEach((item) => item.classList.add('is-visible'));
    return;
  }
  const observer = new IntersectionObserver((entries, currentObserver) => {
    entries.forEach((entry) => {
      if (entry.isIntersecting) {
        entry.target.classList.add('is-visible');
        currentObserver.unobserve(entry.target);
      }
    });
  }, { threshold: 0.12, rootMargin: '0px 0px -35px 0px' });
  items.forEach((item) => observer.observe(item));
}

document.addEventListener('DOMContentLoaded', () => {
  document.documentElement.classList.add('js-ready');
  initTheme();
  initNavigation();
  initProjectWizard();
  initLightbox();
  initReveal();
});

import './pages/home.js';
