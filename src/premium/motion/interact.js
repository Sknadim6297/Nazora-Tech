/**
 * Interactive motion modules — magnetic, tilt, zoom, float, anchors, swiper.
 */
import { gsap } from '../gsap-setup.js';
import { MOTION, prefersReducedMotion, isTouchDevice, isMobileViewport } from './config.js';
import { getLenis } from './engine.js';

function skip(el) {
  return !el || el.hasAttribute(MOTION.attr.ignore) || el.closest(MOTION.skipSelector);
}

export function initMagneticButtons(scope = document) {
  if (prefersReducedMotion() || isTouchDevice()) return;
  scope.querySelectorAll(`[${MOTION.attr.magnetic}]`).forEach((el) => {
    if (skip(el) || el.dataset.nzMagneticBound) return;
    el.dataset.nzMagneticBound = '1';
    const strength = Number(el.getAttribute(MOTION.attr.magnetic)) || 0.35;
    const onMove = (e) => {
      const r = el.getBoundingClientRect();
      const x = e.clientX - (r.left + r.width / 2);
      const y = e.clientY - (r.top + r.height / 2);
      gsap.to(el, { x: x * strength, y: y * strength, duration: 0.35, ease: MOTION.ease.soft });
    };
    const onLeave = () => gsap.to(el, { x: 0, y: 0, duration: 0.5, ease: MOTION.ease.emphasized });
    el.addEventListener('pointermove', onMove);
    el.addEventListener('pointerleave', onLeave);
  });
}

export function initCardTilt(scope = document) {
  if (prefersReducedMotion() || isTouchDevice() || isMobileViewport()) return;
  scope.querySelectorAll(`[${MOTION.attr.tilt}]`).forEach((el) => {
    if (skip(el) || el.dataset.nzTiltBound) return;
    el.dataset.nzTiltBound = '1';
    const max = Number(el.getAttribute(MOTION.attr.tilt)) || 6;
    el.addEventListener('pointermove', (e) => {
      const r = el.getBoundingClientRect();
      const px = (e.clientX - r.left) / r.width - 0.5;
      const py = (e.clientY - r.top) / r.height - 0.5;
      gsap.to(el, {
        rotateY: px * max,
        rotateX: -py * max,
        transformPerspective: 800,
        duration: 0.35,
        ease: MOTION.ease.soft,
      });
    });
    el.addEventListener('pointerleave', () => {
      gsap.to(el, { rotateX: 0, rotateY: 0, duration: 0.5, ease: MOTION.ease.emphasized });
    });
  });
}

export function initImageZoom(scope = document) {
  if (prefersReducedMotion() || isTouchDevice()) return;
  scope.querySelectorAll(`[${MOTION.attr.zoom}]`).forEach((wrap) => {
    if (skip(wrap) || wrap.dataset.nzZoomBound) return;
    wrap.dataset.nzZoomBound = '1';
    const img = wrap.querySelector('img') || wrap;
    wrap.addEventListener('pointerenter', () => {
      gsap.to(img, { scale: 1.05, duration: MOTION.duration.base, ease: MOTION.ease.soft });
    });
    wrap.addEventListener('pointerleave', () => {
      gsap.to(img, { scale: 1, duration: MOTION.duration.base, ease: MOTION.ease.soft });
    });
  });
}

export function initFloaters(scope = document) {
  if (prefersReducedMotion() || isMobileViewport() || isTouchDevice()) return;
  scope.querySelectorAll(`[${MOTION.attr.float}]`).forEach((el) => {
    if (skip(el) || el.dataset.nzFloatBound) return;
    el.dataset.nzFloatBound = '1';
    const amp = Math.min(Number(el.getAttribute(MOTION.attr.float)) || 8, 12);
    const tween = gsap.to(el, {
      y: amp,
      duration: 2.6 + Math.random() * 0.6,
      repeat: -1,
      yoyo: true,
      ease: 'sine.inOut',
      paused: document.hidden,
    });
    const onVis = () => {
      if (document.hidden) tween.pause();
      else tween.resume();
    };
    document.addEventListener('visibilitychange', onVis);
  });
}

export function initIconHover(scope = document) {
  if (prefersReducedMotion() || isTouchDevice()) return;
  scope.querySelectorAll('.nz-icon-box, [data-nz-icon-spin]').forEach((el) => {
    if (skip(el) || el.dataset.nzIconBound) return;
    el.dataset.nzIconBound = '1';
    el.addEventListener('pointerenter', () => {
      gsap.to(el, { scale: 1.06, duration: 0.25, ease: MOTION.ease.soft });
    });
    el.addEventListener('pointerleave', () => {
      gsap.to(el, { scale: 1, duration: 0.3, ease: MOTION.ease.emphasized });
    });
  });
}

export function initSmoothAnchors(scope = document) {
  scope.querySelectorAll('a[href^="#"]').forEach((a) => {
    if (a.dataset.nzAnchorBound) return;
    const id = a.getAttribute('href');
    if (!id || id === '#') return;
    a.dataset.nzAnchorBound = '1';
    a.addEventListener('click', (e) => {
      const target = document.querySelector(id);
      if (!target) return;
      e.preventDefault();
      const lenis = getLenis();
      if (lenis) lenis.scrollTo(target, { offset: -80 });
      else target.scrollIntoView({ behavior: prefersReducedMotion() ? 'auto' : 'smooth' });
      history.pushState(null, '', id);
    });
  });
}

export function initScrollProgress(scope = document) {
  const el = scope.querySelector?.('[data-nz-scroll-progress]') || document.querySelector('[data-nz-scroll-progress]');
  if (!el || el.dataset.nzProgressBound) return;
  el.dataset.nzProgressBound = '1';
  gsap.fromTo(
    el,
    { scaleX: 0, transformOrigin: 'left center' },
    {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: document.documentElement,
        start: 'top top',
        end: 'bottom bottom',
        scrub: 0.3,
      },
    },
  );
}

export async function initSwipers(scope = document) {
  const nodes = [...scope.querySelectorAll(`[${MOTION.attr.swiper}]`)];
  if (!nodes.length) return;
  const { createSwiper } = await import('../swiper-setup.js');
  // CSS side-effect optional — consumers can import swiper CSS when activating
  nodes.forEach((el) => {
    if (el.dataset.nzSwiperBound) return;
    el.dataset.nzSwiperBound = '1';
    let opts = {};
    try {
      opts = JSON.parse(el.getAttribute(MOTION.attr.swiper) || '{}');
    } catch {
      opts = {};
    }
    createSwiper(el, {
      slidesPerView: 1,
      spaceBetween: 24,
      ...opts,
    });
  });
}

/**
 * Optional page fade entrance (opt-in: html[data-nz-page-transition]).
 */
export function initPageEntrance() {
  if (prefersReducedMotion()) return;
  if (!document.documentElement.hasAttribute('data-nz-page-transition')) return;
  gsap.fromTo(
    document.body,
    { autoAlpha: 0 },
    { autoAlpha: 1, duration: MOTION.duration.base, ease: MOTION.ease.entrance },
  );
}

export function initInteractions(scope = document) {
  initMagneticButtons(scope);
  initCardTilt(scope);
  initImageZoom(scope);
  initFloaters(scope);
  initIconHover(scope);
  initSmoothAnchors(scope);
  initScrollProgress(scope);
  initPageEntrance();
  return initSwipers(scope);
}
