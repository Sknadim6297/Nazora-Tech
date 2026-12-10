/**
 * GSAP Core + ScrollTrigger (eager).
 * SplitText is lazy-loaded via loadSplitText() — Phase 1.6.
 */
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

gsap.registerPlugin(ScrollTrigger);

export { gsap, ScrollTrigger };

let splitTextModule = null;

/**
 * Lazy-load and register SplitText only when text-splitting is needed.
 */
export async function loadSplitText() {
  if (splitTextModule) return splitTextModule;
  const mod = await import('gsap/SplitText');
  const SplitText = mod.SplitText;
  gsap.registerPlugin(SplitText);
  splitTextModule = SplitText;
  return SplitText;
}

export const gsapSupport = {
  core: typeof gsap?.to === 'function',
  scrollTrigger: typeof ScrollTrigger?.create === 'function',
  splitText: 'lazy',
  version: gsap.version || null,
};
