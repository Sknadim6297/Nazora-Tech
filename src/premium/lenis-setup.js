/**
 * Lenis smooth-scroll factory.
 * Ticker sync with GSAP happens in motion/engine.js when initNazoraMotion runs.
 */
import Lenis from 'lenis';

export { Lenis };

/**
 * @param {ConstructorParameters<typeof Lenis>[0]} [options]
 */
export function createLenis(options = {}) {
  return new Lenis(options);
}

export const lenisSupport = {
  available: typeof Lenis === 'function',
  activated: false,
};
