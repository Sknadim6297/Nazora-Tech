import { defineConfig, loadEnv } from 'vite';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));

/**
 * Vite for the existing multi-page PHP site (Phase 1.6).
 *
 * - base `./` keeps relative tags working on XAMPP subdirs + Hostinger root
 * - Core chunk: GSAP + ScrollTrigger + Lenis + Lucide
 * - Lazy chunks: SplitText, Lottie, Swiper, Three (dynamic import from entry)
 */
export default defineConfig(({ mode }) => {
  const env = loadEnv(mode, process.cwd(), '');
  const base = env.VITE_BASE || './';

  return {
    root: process.cwd(),
    base,
    publicDir: false,
    resolve: {
      alias: {
        '@': path.resolve(__dirname, 'src'),
      },
    },
    build: {
      outDir: 'assets/dist',
      emptyOutDir: true,
      manifest: true,
      sourcemap: mode === 'development',
      cssCodeSplit: true,
      modulePreload: false,
      chunkSizeWarningLimit: 700,
      rollupOptions: {
        input: {
          premium: path.resolve(__dirname, 'src/premium/main.js'),
        },
        output: {
          entryFileNames: 'js/[name]-[hash].js',
          chunkFileNames: 'js/[name]-[hash].js',
          assetFileNames: (assetInfo) => {
            const name = assetInfo.name || 'asset';
            if (/\.(css)$/i.test(name)) return 'css/[name]-[hash][extname]';
            if (/\.(woff2?|ttf|otf|eot)$/i.test(name)) return 'fonts/[name]-[hash][extname]';
            if (/\.(png|jpe?g|gif|svg|webp|avif)$/i.test(name)) return 'img/[name]-[hash][extname]';
            return 'misc/[name]-[hash][extname]';
          },
          manualChunks(id) {
            if (!id.includes('node_modules')) return;
            if (id.includes('gsap')) {
              if (id.includes('SplitText')) return 'vendor-gsap-splittext';
              return 'vendor-gsap';
            }
            if (id.includes('lenis')) return 'vendor-lenis';
            if (id.includes('lottie')) return 'vendor-lottie';
            if (id.includes('swiper')) return 'vendor-swiper';
            if (id.includes(`${path.sep}three${path.sep}`) || id.includes('/three/')) {
              return 'vendor-three';
            }
            if (id.includes('lucide')) return 'vendor-lucide';
          },
        },
      },
    },
    server: {
      host: '127.0.0.1',
      port: 5173,
      strictPort: true,
      origin: 'http://127.0.0.1:5173',
    },
  };
});
