/**
 * Three.js helper.
 * Phase 0: import only — no WebGL scene creation or canvas injection.
 */
import * as THREE from 'three';

export { THREE };

/**
 * Minimal scene factory for Phase 1+ feature work.
 */
export function createThreeBasics() {
  const scene = new THREE.Scene();
  const camera = new THREE.PerspectiveCamera(50, 1, 0.1, 1000);
  const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true });
  return { scene, camera, renderer, THREE };
}

export const threeSupport = {
  available: typeof THREE?.Scene === 'function',
  revision: THREE.REVISION || null,
};
