/**
 * Singleton motion engine — Lenis ↔ GSAP ticker ↔ ScrollTrigger.
 * Opt-in via initMotionEngine(); prevents duplicate loops/listeners.
 */
import { gsap, ScrollTrigger } from '../gsap-setup.js';
import { createLenis, lenisSupport } from '../lenis-setup.js';
import {
  MOTION,
  prefersReducedMotion,
  isTouchDevice,
  isMobileViewport,
} from './config.js';

let started = false;
let lenis = null;
let tickerFn = null;
let resizeFn = null;
let visibilityFn = null;
let rootContext = null;
let refreshTimer = null;
let imageObserver = null;
const sectionContexts = new Map();

export function getLenis() {
  return lenis;
}

export function getRootContext() {
  return rootContext;
}

/**
 * Create or reuse a gsap.context for a scope element.
 * @param {Element|string} scope
 * @param {() => void} fn
 */
export function withMotionContext(scope, fn) {
  const el = typeof scope === 'string' ? document.querySelector(scope) : scope;
  if (!el) return null;
  if (sectionContexts.has(el)) {
    sectionContexts.get(el).revert();
    sectionContexts.delete(el);
  }
  const ctx = gsap.context(fn, el);
  sectionContexts.set(el, ctx);
  return ctx;
}

export function revertMotionContext(scope) {
  const el = typeof scope === 'string' ? document.querySelector(scope) : scope;
  const ctx = sectionContexts.get(el);
  if (ctx) {
    ctx.revert();
    sectionContexts.delete(el);
  }
}

function debounceRefresh(ms = 120) {
  if (refreshTimer) clearTimeout(refreshTimer);
  refreshTimer = setTimeout(() => {
    refreshTimer = null;
    refreshScroll();
  }, ms);
}

/**
 * Coalesce ScrollTrigger refreshes after layout / image / font changes.
 * @param {number} [ms=80]
 */
export function scheduleRefresh(ms = 80) {
  debounceRefresh(ms);
}

function bindImageRefresh(scope) {
  if (typeof MutationObserver === 'undefined' || imageObserver) return;
  const root = scope && scope.querySelectorAll ? scope : document;
  const watch = (img) => {
    if (!img || img.dataset.nzStBound) return;
    img.dataset.nzStBound = '1';
    if (img.complete) return;
    const done = () => scheduleRefresh(100);
    img.addEventListener('load', done, { once: true });
    img.addEventListener('error', done, { once: true });
  };
  root.querySelectorAll?.('img').forEach(watch);
  imageObserver = new MutationObserver((records) => {
    records.forEach((rec) => {
      rec.addedNodes.forEach((node) => {
        if (node.nodeType !== 1) return;
        if (node.matches?.('img')) watch(node);
        node.querySelectorAll?.('img').forEach(watch);
      });
    });
  });
  const observeTarget = root.body || root;
  if (observeTarget instanceof Node) {
    imageObserver.observe(observeTarget, { childList: true, subtree: true });
  }
}

export function initMotionEngine(options = {}) {
  if (started) return { lenis, gsap, ScrollTrigger, already: true };

  const reduce = options.reducedMotion === true || prefersReducedMotion();
  const mobile = isMobileViewport();
  const touch = isTouchDevice();
  const allowSmooth =
    !reduce
    && options.smoothScroll !== false
    && !mobile
    && !touch
    && window.innerWidth >= MOTION.breakpoints.tabletMax + 1;

  document.documentElement.classList.add('nz-motion-on');
  if (reduce) document.documentElement.classList.add('nz-motion-reduced');

  ScrollTrigger.config({
    ignoreMobileResize: true,
    autoRefreshEvents: 'visibilitychange,DOMContentLoaded,load',
  });
  ScrollTrigger.defaults({
    toggleActions: 'play none none none',
    anticipatePin: 0,
  });

  rootContext = gsap.context(() => {}, document.documentElement);

  if (allowSmooth) {
    lenis = createLenis({
      duration: 0.85,
      smoothWheel: true,
      syncTouch: false,
      touchMultiplier: 1.2,
      wheelMultiplier: 0.92,
      autoRaf: false,
      ...options.lenis,
    });
    lenisSupport.activated = true;
    document.documentElement.classList.add('nz-lenis');

    tickerFn = (time) => {
      if (document.hidden) return;
      lenis.raf(time * 1000);
    };
    gsap.ticker.add(tickerFn);
    gsap.ticker.lagSmoothing(500, 33);

    lenis.on('scroll', ScrollTrigger.update);
  } else {
    // Native scroll — keep ScrollTrigger in sync without hijacking touch.
    document.documentElement.classList.remove('nz-lenis');
    gsap.ticker.lagSmoothing(1000, 16);
  }

  resizeFn = () => scheduleRefresh(160);
  window.addEventListener('resize', resizeFn, { passive: true });

  visibilityFn = () => {
    if (document.hidden) {
      gsap.globalTimeline.pause();
    } else {
      gsap.globalTimeline.resume();
      scheduleRefresh(50);
    }
  };
  document.addEventListener('visibilitychange', visibilityFn);

  bindImageRefresh(options.scope || document);

  if (document.fonts && document.fonts.ready) {
    document.fonts.ready.then(() => scheduleRefresh(60)).catch(() => {});
  }

  window.addEventListener('load', () => scheduleRefresh(80), { once: true, passive: true });

  started = true;
  return { lenis, gsap, ScrollTrigger, already: false, reduced: reduce, smooth: !!lenis };
}

export function destroyMotionEngine() {
  if (!started) return;

  sectionContexts.forEach((ctx) => ctx.revert());
  sectionContexts.clear();

  if (rootContext) {
    rootContext.revert();
    rootContext = null;
  }

  if (tickerFn) {
    gsap.ticker.remove(tickerFn);
    tickerFn = null;
  }

  if (lenis) {
    lenis.destroy();
    lenis = null;
    lenisSupport.activated = false;
  }

  if (resizeFn) {
    window.removeEventListener('resize', resizeFn);
    resizeFn = null;
  }

  if (visibilityFn) {
    document.removeEventListener('visibilitychange', visibilityFn);
    visibilityFn = null;
  }

  if (imageObserver) {
    imageObserver.disconnect();
    imageObserver = null;
  }

  if (refreshTimer) {
    clearTimeout(refreshTimer);
    refreshTimer = null;
  }

  ScrollTrigger.getAll().forEach((t) => t.kill());
  document.documentElement.classList.remove('nz-motion-on', 'nz-motion-reduced', 'nz-lenis');
  started = false;
}

export function refreshScroll() {
  if (lenis && typeof lenis.resize === 'function') lenis.resize();
  ScrollTrigger.refresh();
}

export { gsap, ScrollTrigger, MOTION };
