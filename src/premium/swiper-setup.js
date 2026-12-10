/**
 * Swiper.js helper.
 * Phase 0: import only — no slider instantiation, no CSS injection into PHP pages.
 */
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, A11y } from 'swiper/modules';

export { Swiper, Navigation, Pagination, Autoplay, A11y };

/**
 * Create a Swiper instance when Phase 1+ opts in.
 * @param {string | HTMLElement} el
 * @param {import('swiper/types').SwiperOptions} [options]
 */
export function createSwiper(el, options = {}) {
  return new Swiper(el, {
    modules: [Navigation, Pagination, Autoplay, A11y],
    ...options,
  });
}

export const swiperSupport = {
  available: typeof Swiper === 'function',
};
