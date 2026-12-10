/**
 * Lottie Web helper.
 * Phase 0: no autoplay / no DOM mounts.
 *
 * lottie-web ships as CJS; Vite resolves it for the browser bundle.
 */
import lottieImport from 'lottie-web';

const lottie = lottieImport?.default ?? lottieImport;

export { lottie };

/**
 * Create a Lottie animation when Phase 1+ supplies a container + animation data.
 * @param {import('lottie-web').AnimationConfigWithPath | import('lottie-web').AnimationConfigWithData} options
 */
export function createLottie(options) {
  if (!lottie || typeof lottie.loadAnimation !== 'function') {
    throw new Error('lottie-web is unavailable in this runtime');
  }
  return lottie.loadAnimation(options);
}

export const lottieSupport = {
  available: typeof lottie?.loadAnimation === 'function',
};
