/**
 * Phase 0 dependency / import verification (Node).
 * Does not touch PHP pages or activate browser animations.
 */
import { createRequire } from 'node:module';
import { accessSync, constants as fsConstants } from 'node:fs';
import path from 'node:path';
import { fileURLToPath } from 'node:url';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';
import { SplitText } from 'gsap/SplitText';
import Lenis from 'lenis';
import { createIcons, icons } from 'lucide';
import Swiper from 'swiper';
import { Navigation, Pagination, Autoplay, A11y } from 'swiper/modules';
import * as THREE from 'three';

const require = createRequire(import.meta.url);
const root = path.dirname(fileURLToPath(import.meta.url));
const results = [];

function check(label, ok, detail = '') {
  results.push({ label, ok: !!ok, detail });
  const mark = ok ? 'PASS' : 'FAIL';
  console.log(`${mark}  ${label}${detail ? ` — ${detail}` : ''}`);
}

gsap.registerPlugin(ScrollTrigger, SplitText);

check('gsap core', typeof gsap.to === 'function', `v${gsap.version}`);
check('ScrollTrigger', typeof ScrollTrigger.create === 'function');
check('SplitText', typeof SplitText === 'function');
check('Lenis', typeof Lenis === 'function');
check('lucide createIcons', typeof createIcons === 'function');
check('lucide icons map', !!icons && Object.keys(icons).length > 0, `${Object.keys(icons).length} icons`);

// lottie-web expects browser globals; Node require yields an empty object.
// Phase 0 verifies package presence + that Vite already bundled the entry successfully.
let lottieOk = false;
let lottieDetail = '';
try {
  const lottiePkg = path.dirname(require.resolve('lottie-web/package.json'));
  const player = path.join(lottiePkg, 'build/player/lottie.js');
  accessSync(player, fsConstants.R_OK);
  lottieOk = true;
  lottieDetail = 'package + player file present (browser runtime)';
} catch (err) {
  lottieDetail = err instanceof Error ? err.message : String(err);
}
check('lottie-web', lottieOk, lottieDetail);

check('Swiper', typeof Swiper === 'function');
check('Swiper modules', !!(Navigation && Pagination && Autoplay && A11y));
check('three.js', typeof THREE.Scene === 'function', `r${THREE.REVISION}`);

const distEntry = path.resolve(root, '../assets/dist/.vite/manifest.json');
let manifestOk = false;
try {
  accessSync(distEntry, fsConstants.R_OK);
  manifestOk = true;
} catch {
  try {
    accessSync(path.resolve(root, '../assets/dist/manifest.json'), fsConstants.R_OK);
    manifestOk = true;
  } catch {
    manifestOk = false;
  }
}
check('vite build manifest', manifestOk, 'assets/dist/.vite/manifest.json');

const failed = results.filter((r) => !r.ok);
if (failed.length) {
  console.error(`\nVerification failed: ${failed.length} check(s).`);
  process.exit(1);
}

console.log('\nAll premium dependency imports verified.');
