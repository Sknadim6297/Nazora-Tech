/**
 * Shared motion config — mirrors design-token durations/easings.
 */
export const MOTION = Object.freeze({
  duration: {
    fast: 0.15,
    base: 0.45,
    slow: 0.7,
    deliberate: 1.0,
  },
  ease: {
    standard: 'power2.out',
    emphasized: 'power3.out',
    entrance: 'power3.out',
    exit: 'power2.in',
    soft: 'sine.out',
  },
  stagger: {
    tight: 0.06,
    base: 0.1,
    loose: 0.16,
  },
  reveal: {
    y: 28,
    x: 28,
    scale: 0.97,
  },
  breakpoints: {
    mobileMax: 767,
    tabletMax: 991,
  },
  /** Skip legacy animation systems */
  skipSelector:
    '[data-aos], [data-aos] *, .slick-slider, .slick-list, .slick-track, .slick-slide, .nz-reveal, .nz-reveal-done',
  attr: {
    animate: 'data-nz-animate',
    stagger: 'data-nz-stagger',
    parallax: 'data-nz-parallax',
    pin: 'data-nz-pin',
    horizontal: 'data-nz-horizontal',
    counter: 'data-nz-counter',
    split: 'data-nz-split',
    progress: 'data-nz-progress',
    magnetic: 'data-nz-magnetic',
    tilt: 'data-nz-tilt',
    zoom: 'data-nz-zoom',
    float: 'data-nz-float',
    mask: 'data-nz-mask',
    timeline: 'data-nz-timeline',
    draw: 'data-nz-draw',
    swiper: 'data-nz-swiper',
    ignore: 'data-nz-motion-ignore',
  },
});

export function prefersReducedMotion() {
  return typeof window !== 'undefined'
    && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function isTouchDevice() {
  return typeof window !== 'undefined'
    && ('ontouchstart' in window || navigator.maxTouchPoints > 0);
}

export function isMobileViewport() {
  return typeof window !== 'undefined'
    && window.matchMedia(`(max-width: ${MOTION.breakpoints.mobileMax}px)`).matches;
}

/** Heuristic for low-power / save-data devices — reduce expensive effects. */
export function isLowPowerDevice() {
  if (typeof navigator === 'undefined') return false;
  const conn = navigator.connection || navigator.mozConnection || navigator.webkitConnection;
  if (conn && (conn.saveData || /2g/i.test(String(conn.effectiveType || '')))) return true;
  if (typeof navigator.hardwareConcurrency === 'number' && navigator.hardwareConcurrency > 0 && navigator.hardwareConcurrency <= 4) {
    return isMobileViewport();
  }
  return false;
}
