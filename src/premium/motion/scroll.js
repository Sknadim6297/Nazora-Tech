/**
 * Data-attribute scroll animations (opt-in via data-nz-*).
 */
import { gsap, ScrollTrigger, loadSplitText } from '../gsap-setup.js';
import { MOTION, prefersReducedMotion, isMobileViewport, isLowPowerDevice } from './config.js';
import { withMotionContext, scheduleRefresh } from './engine.js';

function shouldSkip(el) {
  if (!el || el.hasAttribute(MOTION.attr.ignore)) return true;
  if (el.hasAttribute('data-nz-timeline-step')) return true;
  if (el.closest(MOTION.skipSelector)) return true;
  return false;
}

function parseNum(el, name, fallback) {
  const v = el.getAttribute(name);
  if (v == null || v === '') return fallback;
  const n = Number(v);
  return Number.isFinite(n) ? n : fallback;
}

function markDone(el) {
  if (!el) return;
  el.classList.add('nz-motion-done', 'nz-motion-live');
  el.style.opacity = '';
  el.style.visibility = '';
  el.style.willChange = 'auto';
}

function revealVars(type, mobile, lowPower) {
  const d = mobile || lowPower ? MOTION.reveal.y * 0.35 : MOTION.reveal.y;
  const x = mobile || lowPower ? MOTION.reveal.x * 0.35 : MOTION.reveal.x;
  switch (type) {
    case 'fade-down':
      return { y: -d, autoAlpha: 0 };
    case 'fade-left':
      return { x: x * 0.7, autoAlpha: 0 };
    case 'fade-right':
      return { x: -x * 0.7, autoAlpha: 0 };
    case 'scale':
      return { scale: MOTION.reveal.scale, autoAlpha: 0 };
    case 'rise':
      return { y: d * 1.1, autoAlpha: 0, filter: mobile || lowPower ? 'none' : 'blur(3px)' };
    case 'clip':
      return { y: d * 0.45, autoAlpha: 0, clipPath: mobile || lowPower ? 'none' : 'inset(10% 0 0 0)' };
    case 'fade':
      return { autoAlpha: 0 };
    case 'fade-up':
    default:
      return { y: d, autoAlpha: 0 };
  }
}

function revealTo(type, mobile, lowPower) {
  const base = { x: 0, y: 0, scale: 1, autoAlpha: 1, clearProps: 'filter,clipPath,willChange', force3D: !mobile };
  if (type === 'rise' && !mobile && !lowPower) base.filter = 'blur(0px)';
  if (type === 'clip' && !mobile && !lowPower) base.clipPath = 'inset(0% 0 0 0)';
  return base;
}

function bindReveal(el, mobile, lowPower) {
  if (shouldSkip(el) || el.classList.contains('nz-motion-done')) return;
  const type = el.getAttribute(MOTION.attr.animate) || 'fade-up';
  const delay = parseNum(el, 'data-nz-delay', 0);
  const dur = parseNum(
    el,
    'data-nz-duration',
    mobile || lowPower ? MOTION.duration.fast + 0.15 : MOTION.duration.base,
  );
  const start = el.getAttribute('data-nz-start') || (mobile ? 'top 92%' : 'top 88%');

  el.style.willChange = 'transform, opacity';
  gsap.fromTo(el, revealVars(type, mobile, lowPower), {
    ...revealTo(type, mobile, lowPower),
    duration: dur,
    delay,
    ease: MOTION.ease.entrance,
    overwrite: 'auto',
    immediateRender: true,
    scrollTrigger: {
      trigger: el,
      start,
      once: true,
      fastScrollEnd: true,
      toggleClass: { targets: el, className: 'nz-motion-live' },
      onEnter: () => markDone(el),
      onRefresh: (self) => {
        if (self.progress > 0) markDone(el);
      },
    },
    onComplete: () => markDone(el),
  });
}

function bindStagger(root, mobile, lowPower) {
  if (shouldSkip(root)) return;
  const sel = root.getAttribute(MOTION.attr.stagger) || ':scope > *';
  const items = [...root.querySelectorAll(sel)].filter((el) => !shouldSkip(el));
  if (!items.length) return;
  const type = root.getAttribute(MOTION.attr.animate) || 'fade-up';
  gsap.fromTo(items, revealVars(type, mobile, lowPower), {
    ...revealTo(type, mobile, lowPower),
    duration: mobile || lowPower ? 0.32 : MOTION.duration.base,
    ease: MOTION.ease.entrance,
    stagger: parseNum(root, 'data-nz-stagger-each', mobile || lowPower ? MOTION.stagger.tight : MOTION.stagger.base),
    overwrite: 'auto',
    scrollTrigger: {
      trigger: root,
      start: root.getAttribute('data-nz-start') || (mobile ? 'top 92%' : 'top 88%'),
      once: true,
      fastScrollEnd: true,
    },
    onComplete: () => {
      markDone(root);
      items.forEach(markDone);
    },
  });
}

function bindMask(el) {
  if (shouldSkip(el)) return;
  gsap.fromTo(
    el,
    { clipPath: 'inset(0 0 100% 0)' },
    {
      clipPath: 'inset(0 0 0% 0)',
      duration: MOTION.duration.slow,
      ease: MOTION.ease.emphasized,
      scrollTrigger: {
        trigger: el,
        start: 'top 88%',
        once: true,
      },
      onComplete: () => markDone(el),
    },
  );
}

function bindParallax(el, mobile, lowPower) {
  if (shouldSkip(el) || mobile || lowPower) return;
  const speed = Math.min(Math.abs(parseNum(el, MOTION.attr.parallax, 0.12)), 0.22);
  gsap.to(el, {
    yPercent: speed * -12,
    ease: 'none',
    force3D: true,
    scrollTrigger: {
      trigger: el.parentElement || el,
      start: 'top bottom',
      end: 'bottom top',
      scrub: 0.75,
      invalidateOnRefresh: true,
    },
  });
}

function bindPin(el, mobile) {
  // Pinning disabled by default for natural scroll — only if explicitly forced
  if (shouldSkip(el) || mobile || el.getAttribute('data-nz-pin') !== 'force') return;
  ScrollTrigger.create({
    trigger: el,
    start: el.getAttribute('data-nz-pin-start') || 'top top',
    end: el.getAttribute('data-nz-pin-end') || '+=80%',
    pin: true,
    scrub: false,
    anticipatePin: 1,
  });
}

function bindHorizontal(el, mobile) {
  if (shouldSkip(el) || mobile) return;
  const track = el.querySelector('[data-nz-horizontal-track]') || el.firstElementChild;
  if (!track) return;
  const total = () => Math.max(0, track.scrollWidth - el.clientWidth);
  gsap.to(track, {
    x: () => -total(),
    ease: 'none',
    scrollTrigger: {
      trigger: el,
      start: 'top top',
      end: () => `+=${total()}`,
      pin: true,
      scrub: 0.8,
      invalidateOnRefresh: true,
    },
  });
}

function bindCounter(el) {
  if (shouldSkip(el)) return;
  const target = parseNum(el, MOTION.attr.counter, 0);
  const decimals = parseNum(el, 'data-nz-decimals', 0);
  const obj = { val: 0 };
  gsap.to(obj, {
    val: target,
    duration: MOTION.duration.deliberate,
    ease: MOTION.ease.standard,
    scrollTrigger: {
      trigger: el,
      start: 'top 92%',
      once: true,
    },
    onUpdate: () => {
      el.textContent = obj.val.toFixed(decimals);
    },
  });
}

function bindProgress(el) {
  if (shouldSkip(el)) return;
  const bar = el.querySelector('[data-nz-progress-bar]') || el;
  gsap.fromTo(
    bar,
    { scaleX: 0, transformOrigin: 'left center' },
    {
      scaleX: 1,
      ease: 'none',
      scrollTrigger: {
        trigger: el,
        start: 'top 75%',
        end: 'bottom 35%',
        scrub: 0.5,
      },
    },
  );
}

function bindTimeline(el, mobile) {
  if (shouldSkip(el)) return;
  const steps = [...el.querySelectorAll('[data-nz-timeline-step]')];
  if (!steps.length) return;

  // Ensure steps stay readable before/after scrub
  gsap.set(steps, { autoAlpha: 1, clearProps: false });

  if (mobile) {
    gsap.from(steps, {
      y: 18,
      autoAlpha: 0,
      duration: 0.4,
      stagger: 0.08,
      ease: MOTION.ease.entrance,
      scrollTrigger: { trigger: el, start: 'top 85%', once: true },
      onComplete: () => steps.forEach(markDone),
    });
    return;
  }

  const tl = gsap.timeline({
    scrollTrigger: {
      trigger: el,
      start: 'top 70%',
      end: 'bottom 45%',
      scrub: 0.55,
      onLeave: () => steps.forEach((s) => gsap.set(s, { autoAlpha: 1, x: 0 })),
      onLeaveBack: () => {},
    },
  });
  steps.forEach((step, i) => {
    tl.fromTo(
      step,
      { autoAlpha: i === 0 ? 1 : 0.45, y: i === 0 ? 0 : 20 },
      { autoAlpha: 1, y: 0, duration: 0.35, ease: MOTION.ease.soft },
      i * 0.12,
    );
  });
}

function bindDraw(el) {
  if (shouldSkip(el)) return;
  const paths = el.matches('path,line,polyline,circle,rect')
    ? [el]
    : [...el.querySelectorAll('[data-nz-draw], path.nz-hp-draw, path')];
  const targets = paths.length ? paths : [el];
  targets.forEach((path) => {
    let length = 0;
    try {
      length = path.getTotalLength ? path.getTotalLength() : 0;
    } catch (e) {
      length = 0;
    }
    if (!length) return;
    gsap.set(path, { strokeDasharray: length, strokeDashoffset: length });
    gsap.to(path, {
      strokeDashoffset: 0,
      duration: MOTION.duration.deliberate,
      ease: MOTION.ease.standard,
      scrollTrigger: {
        trigger: path.closest('.nz-hp-stage, [data-nz-timeline], section') || path,
        start: 'top 85%',
        once: true,
      },
    });
  });
}

async function bindSplit(el, mobile) {
  if (shouldSkip(el) || prefersReducedMotion()) return;
  if (mobile) {
    gsap.fromTo(el, { y: 20, autoAlpha: 0 }, {
      y: 0,
      autoAlpha: 1,
      duration: 0.4,
      ease: MOTION.ease.entrance,
      scrollTrigger: { trigger: el, start: 'top 90%', once: true },
      onComplete: () => markDone(el),
    });
    return;
  }
  try {
    const SplitText = await loadSplitText();
    const split = new SplitText(el, { type: 'lines,words', linesClass: 'nz-split-line' });
    gsap.from(split.words || split.lines, {
      yPercent: 100,
      autoAlpha: 0,
      duration: MOTION.duration.base,
      ease: MOTION.ease.entrance,
      stagger: MOTION.stagger.tight,
      scrollTrigger: {
        trigger: el,
        start: 'top 88%',
        once: true,
      },
      onComplete: () => markDone(el),
    });
  } catch (e) {
    bindReveal(el, mobile);
  }
}

/**
 * Initialize scroll animations inside a scope (document or section).
 * @param {ParentNode} [scope=document]
 */
export function initScrollAnimations(scope = document) {
  const reduce = prefersReducedMotion();
  const mobile = isMobileViewport();
  const lowPower = isLowPowerDevice();
  const root = scope.querySelectorAll ? scope : document;

  withMotionContext(root.documentElement || root, () => {
    if (reduce) {
      root.querySelectorAll(`[${MOTION.attr.animate}], [${MOTION.attr.stagger}], [data-nz-timeline-step]`).forEach((el) => {
        markDone(el);
        gsap.set(el, { clearProps: 'all' });
      });
      return;
    }

    root.querySelectorAll(`[${MOTION.attr.stagger}]`).forEach((el) => bindStagger(el, mobile, lowPower));
    root.querySelectorAll(`[${MOTION.attr.animate}]`).forEach((el) => {
      if (el.hasAttribute(MOTION.attr.stagger)) return;
      bindReveal(el, mobile, lowPower);
    });
    if (!lowPower) {
      root.querySelectorAll(`[${MOTION.attr.mask}]`).forEach(bindMask);
    } else {
      root.querySelectorAll(`[${MOTION.attr.mask}]`).forEach(markDone);
    }
    root.querySelectorAll(`[${MOTION.attr.parallax}]`).forEach((el) => bindParallax(el, mobile, lowPower));
    root.querySelectorAll(`[${MOTION.attr.pin}]`).forEach((el) => bindPin(el, mobile));
    root.querySelectorAll(`[${MOTION.attr.horizontal}]`).forEach((el) => bindHorizontal(el, mobile || lowPower));
    root.querySelectorAll(`[${MOTION.attr.counter}]`).forEach(bindCounter);
    root.querySelectorAll(`[${MOTION.attr.progress}]`).forEach(bindProgress);
    root.querySelectorAll(`[${MOTION.attr.timeline}]`).forEach((el) => bindTimeline(el, mobile || lowPower));
    root.querySelectorAll(`[${MOTION.attr.draw}], .nz-hp-stage-links`).forEach(bindDraw);
    root.querySelectorAll(`[${MOTION.attr.split}]`).forEach((el) => {
      bindSplit(el, mobile || lowPower);
    });
  });

  // Coalesced refresh after layout settles (also triggered by engine image/font hooks)
  requestAnimationFrame(() => scheduleRefresh(16));
  scheduleRefresh(280);
  scheduleRefresh(900);
}
