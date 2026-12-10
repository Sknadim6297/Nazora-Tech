<?php
/**
 * Vite asset helpers for the premium frontend bundle.
 *
 * Phase 4: header/footer may load the premium entry when assets/dist manifest exists.
 * Entry remains src/premium/main.js; dynamic chunks resolve under assets/dist/js/
 * with Vite base "./" for XAMPP subfolders and Hostinger domain root.
 * Chrome JS does not auto-call initNazoraMotion() (no global Lenis/page motion).
 */

if (!function_exists('vite_manifest')) {
    /**
     * @return array<string, mixed>
     */
    function vite_manifest(): array
    {
        static $manifest;

        if ($manifest !== null) {
            return $manifest;
        }

        $path = dirname(__DIR__) . '/assets/dist/.vite/manifest.json';
        if (!is_readable($path)) {
            $path = dirname(__DIR__) . '/assets/dist/manifest.json';
        }

        if (!is_readable($path)) {
            $manifest = [];

            return $manifest;
        }

        $decoded = json_decode((string) file_get_contents($path), true);
        $manifest = is_array($decoded) ? $decoded : [];

        return $manifest;
    }
}

if (!function_exists('vite_entry')) {
    /**
     * Resolve a built Vite entry relative to the site root (for relative HTML tags).
     *
     * @return array{js:?string,css:array<int,string>}|null
     */
    function vite_entry(string $entry = 'src/premium/main.js'): ?array
    {
        $manifest = vite_manifest();
        if ($manifest === [] || !isset($manifest[$entry]) || !is_array($manifest[$entry])) {
            return null;
        }

        $item = $manifest[$entry];
        $file = isset($item['file']) ? (string) $item['file'] : '';
        if ($file === '') {
            return null;
        }

        $css = [];
        if (!empty($item['css']) && is_array($item['css'])) {
            foreach ($item['css'] as $cssFile) {
                if (is_string($cssFile) && $cssFile !== '') {
                    $css[] = 'assets/dist/' . ltrim($cssFile, '/');
                }
            }
        }

        return [
            'js' => 'assets/dist/' . ltrim($file, '/'),
            'css' => $css,
        ];
    }
}
