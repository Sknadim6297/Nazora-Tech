/**
 * Nazora motion API — opt-in via initNazoraMotion().
 *
 * Data attributes (examples):
 *   data-nz-animate="fade-up|fade-down|fade-left|fade-right|fade|scale"
 *   data-nz-stagger="> *" data-nz-stagger-each="0.1"
 *   data-nz-mask data-nz-parallax="0.25" data-nz-pin data-nz-horizontal
 *   data-nz-counter="120" data-nz-split data-nz-timeline data-nz-progress
 *   data-nz-magnetic="0.35" data-nz-tilt="6" data-nz-zoom data-nz-float="10"
 *   data-nz-swiper='{"loop":true}' data-nz-scroll-progress
 *   data-nz-motion-ignore — skip element
 * Skip legacy: [data-aos], .slick-*, .nz-reveal*
 */
import {
  initMotionEngine,
  destroyMotionEngine,
  refreshScroll,
  scheduleRefresh,
  getLenis,
} from './engine.js';
import { initScrollAnimations } from './scroll.js';
import { initInteractions } from './interact.js';
import { MOTION, prefersReducedMotion } from './config.js';

let active = false;
let safetyTimer = null;

function revealAllVisible(scope) {
  const root = scope && scope.querySelectorAll ? scope : document;
  root.querySelectorAll?.(
    '[data-nz-animate], [data-nz-stagger] > *, [data-nz-timeline-step], [data-nz-mask], [data-nz-split]',
  ).forEach((el) => {
    el.classList.add('nz-motion-done', 'nz-motion-live');
    el.style.opacity = '1';
    el.style.visibility = 'visible';
    el.style.transform = 'none';
    el.style.willChange = 'auto';
  });
}

export async function initNazoraMotion(options = {}) {
  if (active) {
    scheduleRefresh(40);
    return { already: true, active: true, lenis: getLenis() };
  }

  const reduce = options.reducedMotion === true || prefersReducedMotion();
  const engine = initMotionEngine({ ...options, reducedMotion: reduce });
  const scope = options.scope || document;

  initScrollAnimations(scope);
  await initInteractions(scope);
  refreshScroll();
  active = true;

  if (typeof window !== 'undefined') {
    window.__nzMotion = {
      getLenis,
      refreshScroll,
      scheduleRefresh,
    };
  }

  // Never leave content invisible if a tween stalls
  if (safetyTimer) clearTimeout(safetyTimer);
  safetyTimer = setTimeout(() => {
    revealAllVisible(scope);
  }, reduce ? 200 : 2800);

  return { ...engine, active: true };
}

export function destroyNazoraMotion() {
  if (safetyTimer) {
    clearTimeout(safetyTimer);
    safetyTimer = null;
  }
  destroyMotionEngine();
  if (typeof window !== 'undefined') delete window.__nzMotion;
  active = false;
}

export function initSectionMotion(section) {
  if (!section) return;
  initScrollAnimations(section);
  scheduleRefresh(60);
  return initInteractions(section);
}

export {
  MOTION,
  initMotionEngine,
  destroyMotionEngine,
  refreshScroll,
  scheduleRefresh,
  getLenis,
  initScrollAnimations,
  initInteractions,
};

export default {
  init: initNazoraMotion,
  destroy: destroyNazoraMotion,
  initSection: initSectionMotion,
};
