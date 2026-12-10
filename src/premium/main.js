/**
 * Premium frontend entry.
 *
 * Eager: GSAP, ScrollTrigger, Lenis, Lucide registry.
 * Lazy: SplitText, Lottie, Swiper, Three, motion init (opt-in).
 */
import { gsap, ScrollTrigger, gsapSupport, loadSplitText } from './gsap-setup.js';
import { Lenis, createLenis, lenisSupport } from './lenis-setup.js';
import {
  createIcons,
  icons,
  iconCategories,
  getIcons,
  hydrateLucideIcons,
  hydrateNazoraIcons,
  lucideSupport,
} from './lucide-setup.js';

const loadLottie = () => import('./lottie-setup.js');
const loadSwiper = () => import('./swiper-setup.js');
const loadThree = () => import('./three-setup.js');
const loadMotion = () => import('./motion/index.js');

let motionModule = null;

async function ensureMotion() {
  if (!motionModule) motionModule = await loadMotion();
  return motionModule;
}

async function initNazoraMotion(options) {
  const motion = await ensureMotion();
  return motion.initNazoraMotion(options);
}

async function destroyNazoraMotion() {
  const motion = await ensureMotion();
  return motion.destroyNazoraMotion();
}

async function refreshScroll() {
  if (window.__nzMotion && typeof window.__nzMotion.refreshScroll === 'function') {
    window.__nzMotion.refreshScroll();
    return;
  }
  const motion = await ensureMotion();
  motion.refreshScroll();
}

function getLenis() {
  if (window.__nzMotion && typeof window.__nzMotion.getLenis === 'function') {
    return window.__nzMotion.getLenis();
  }
  return motionModule ? motionModule.getLenis() : null;
}

const NazoraPremium = Object.freeze({
  phase: '10',
  activated: false,
  smoothScrollEnabled: false,
  animationsEnabled: false,
  iconsActivated: false,
  libraries: Object.freeze({
    gsap: gsapSupport,
    lenis: lenisSupport,
    lucide: lucideSupport,
    lottie: { available: 'lazy' },
    swiper: { available: 'lazy' },
    three: { available: 'lazy' },
    motion: { available: 'lazy' },
  }),
  api: Object.freeze({
    gsap,
    ScrollTrigger,
    Lenis,
    createLenis,
    createIcons,
    icons,
    iconCategories,
    getIcons,
    hydrateLucideIcons,
    hydrateNazoraIcons,
    loadSplitText,
    loadLottie,
    loadSwiper,
    loadThree,
    loadMotion,
    initNazoraMotion,
    destroyNazoraMotion,
    refreshScroll,
    getLenis,
  }),
});

if (typeof window !== 'undefined') {
  window.NazoraPremium = NazoraPremium;
}

export default NazoraPremium;
