/**
 * Lucide setup — re-exports the Phase 2 icon registry (tree-shaken).
 * Hydration stays opt-in; public pages are not auto-scanned.
 */
export {
  createIcons,
  iconRegistry as icons,
  iconCategories,
  getIcons,
  hydrateNazoraIcons,
  hydrateNazoraIcons as hydrateLucideIcons,
  iconSupport as lucideSupport,
} from './icons/registry.js';
