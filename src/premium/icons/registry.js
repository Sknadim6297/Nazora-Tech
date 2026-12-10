/**
 * Nazora Lucide icon registry (Phase 2 — dormant).
 * Tree-shaken named imports only. Legacy Remix / Font Awesome stay until page migration.
 */
import {
  createIcons,
  ArrowRight,
  ArrowUpRight,
  Bot,
  Briefcase,
  Check,
  ChevronDown,
  ChevronRight,
  Cloud,
  Code2,
  Cpu,
  Database,
  ExternalLink,
  FileText,
  GitBranch,
  Globe,
  Home,
  Layout,
  Link2,
  Mail,
  MapPin,
  Megaphone,
  Menu,
  MessageCircle,
  Phone,
  Plus,
  Rocket,
  Search,
  Server,
  Share2,
  Shield,
  ShieldCheck,
  Smartphone,
  Star,
  Terminal,
  User,
  Users,
  Video,
  Wallet,
  Wrench,
  X,
  Zap,
} from 'lucide';

/** Flat map for createIcons / data-lucide hydration */
export const iconRegistry = {
  ArrowRight,
  ArrowUpRight,
  Bot,
  Briefcase,
  Check,
  ChevronDown,
  ChevronRight,
  Cloud,
  Code2,
  Cpu,
  Database,
  ExternalLink,
  FileText,
  GitBranch,
  Globe,
  Home,
  Layout,
  Link2,
  Mail,
  MapPin,
  Megaphone,
  Menu,
  MessageCircle,
  Phone,
  Plus,
  Rocket,
  Search,
  Server,
  Share2,
  Shield,
  ShieldCheck,
  Smartphone,
  Star,
  Terminal,
  User,
  Users,
  Video,
  Wallet,
  Wrench,
  X,
  Zap,
};

/** Grouped catalog for feature-scoped hydration */
export const iconCategories = Object.freeze({
  service: Object.freeze({
    Globe,
    Smartphone,
    Database,
    Megaphone,
    Bot,
    Wrench,
    Layout,
    Code2,
    Server,
    Cloud,
  }),
  navigation: Object.freeze({
    Menu,
    X,
    Home,
    Search,
    ChevronRight,
    ChevronDown,
    ArrowRight,
    ArrowUpRight,
  }),
  social: Object.freeze({
    Phone,
    Mail,
    MessageCircle,
    Share2,
    Link2,
    Video,
  }),
  technology: Object.freeze({
    Cpu,
    Terminal,
    GitBranch,
    Shield,
    Zap,
    Code2,
    Cloud,
    Server,
  }),
  ui: Object.freeze({
    Check,
    Plus,
    ExternalLink,
    MapPin,
    Users,
    Briefcase,
    Star,
    FileText,
    ShieldCheck,
    Rocket,
    User,
    Wallet,
  }),
});

export { createIcons };

/**
 * @param {keyof typeof iconCategories | 'all'} [category='all']
 */
export function getIcons(category = 'all') {
  if (category === 'all') return iconRegistry;
  return iconCategories[category] || {};
}

/**
 * Hydrate Lucide icons in a scoped root. Opt-in only — not auto-run on public pages.
 * @param {ParentNode} [root=document]
 * @param {{ category?: keyof typeof iconCategories | 'all', attrs?: Record<string, unknown> }} [options]
 */
export function hydrateNazoraIcons(root = document, options = {}) {
  const { category = 'all', attrs = {} } = options;
  createIcons({
    icons: getIcons(category),
    root,
    attrs: {
      'stroke-width': 1.75,
      ...attrs,
    },
  });
}

export const iconSupport = {
  available: typeof createIcons === 'function',
  iconCount: Object.keys(iconRegistry).length,
  categories: Object.keys(iconCategories),
  treeShaken: true,
  activated: false,
};
