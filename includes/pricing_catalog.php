<?php
/**
 * Nazora Tech — centralized pricing catalog (single source of truth).
 */

if (!function_exists('nz_pricing_categories')) {
    function nz_pricing_categories(): array
    {
        return [
            'website' => ['label' => 'Website Development', 'icon' => 'globe'],
            'app' => ['label' => 'Mobile App Development', 'icon' => 'smartphone'],
            'software' => ['label' => 'Custom Software', 'icon' => 'database'],
            'marketing' => ['label' => 'SEO & Digital Marketing', 'icon' => 'megaphone'],
            'addons' => ['label' => 'Additional Services', 'icon' => 'wrench'],
        ];
    }
}

if (!function_exists('nz_pricing_packages')) {
    function nz_pricing_packages(): array
    {
        return [
            // Website
            'web-starter' => [
                'id' => 'web-starter', 'category' => 'website', 'name' => 'Starter Website',
                'price' => 3499, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'For individuals and small businesses.',
                'features' => ['Up to 5 website pages', 'Mobile responsive design', 'Modern UI design', 'Contact & WhatsApp integration', 'Basic SEO setup', 'Free SSL certificate', '5 minor website updates'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'web-business' => [
                'id' => 'web-business', 'category' => 'website', 'name' => 'Business Website',
                'price' => 6999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'Popular package for growing businesses.',
                'features' => ['Up to 10 responsive pages', 'Professional UI/UX design', 'Dynamic contact form', 'Interactive image gallery', 'WhatsApp integration', 'On-page SEO setup', '10 minor website updates', 'Google Maps integration'],
                'cta' => 'Request a Quote', 'popular' => true,
            ],
            'web-dynamic' => [
                'id' => 'web-dynamic', 'category' => 'website', 'name' => 'Dynamic Website',
                'price' => 9999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'For content-driven businesses.',
                'features' => ['Up to 15 website pages', 'Dynamic content management', 'Secure admin panel', 'Database integration', 'Custom forms', 'Blog management', 'SEO-friendly URLs', '12 minor website updates'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'web-premium' => [
                'id' => 'web-premium', 'category' => 'website', 'name' => 'Premium Website',
                'price' => 14999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'For professional brands.',
                'features' => ['Up to 20 website pages', 'Custom premium UI/UX', 'Advanced animations', 'Content management system', 'Secure admin dashboard', 'Performance optimization', 'Advanced on-page SEO', 'Analytics integration', '12 minor website updates'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'web-ecommerce' => [
                'id' => 'web-ecommerce', 'category' => 'website', 'name' => 'E-Commerce Website',
                'price' => 29999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Full online storefront with products, payments and orders.',
                'features' => ['Product & category management', 'Customer login & registration', 'Shopping cart & wishlist', 'Online payment integration', 'Cash on delivery', 'Order management', 'Inventory management', 'Coupon & discount system', 'Product search & filters', 'Admin dashboard', 'Responsive storefront', 'SEO-friendly product pages'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            // Apps
            'app-webview' => [
                'id' => 'app-webview', 'category' => 'app', 'name' => 'Website to Android App',
                'price' => 4999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'Turn your website into an Android app.',
                'features' => ['Website to WebView app', 'Custom app icon', 'Splash screen', 'Internet connection handling', 'APK & AAB build', 'Play Store submission assistance'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'app-basic' => [
                'id' => 'app-basic', 'category' => 'app', 'name' => 'Basic Android App',
                'price' => 14999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'Focused Android app for core mobile workflows.',
                'features' => ['Up to 5 app screens', 'Custom mobile UI', 'Login & registration', 'Basic API integration', 'Push notifications', 'Android APK & AAB'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'app-business' => [
                'id' => 'app-business', 'category' => 'app', 'name' => 'Business Mobile App',
                'price' => 29999, 'billing' => 'one_time', 'pricing_type' => 'fixed',
                'blurb' => 'Professional Android app with backend support.',
                'features' => ['Up to 12 app screens', 'Professional UI/UX', 'Backend API development', 'Secure authentication', 'Basic admin panel', 'Database integration', 'Push notifications', 'Android application'],
                'cta' => 'Request a Quote', 'popular' => true,
            ],
            'app-cross' => [
                'id' => 'app-cross', 'category' => 'app', 'name' => 'Android & iOS App',
                'price' => 49999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Cross-platform mobile product for both stores.',
                'features' => ['Cross-platform development', 'Custom UI/UX design', 'Backend API development', 'Admin dashboard', 'Payment integration', 'Push notifications', 'Android & iOS builds', 'App Store submission assistance'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            // Software
            'soft-business' => [
                'id' => 'soft-business', 'category' => 'software', 'name' => 'Business Software',
                'price' => 19999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Custom business solution for teams and operations.',
                'features' => ['Custom business solution', 'Secure admin panel', 'User & role management', 'Database management', 'Reports & analytics', 'Laravel / PHP / React'],
                'cta' => 'Request a Quote', 'popular' => true,
            ],
            'soft-erp' => [
                'id' => 'soft-erp', 'category' => 'software', 'name' => 'ERP & CRM Solutions',
                'price' => 49999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Modular ERP and CRM systems for growing operations.',
                'features' => ['Custom business modules', 'Inventory management', 'Sales & purchase management', 'Role-based permissions', 'Business analytics', 'Workflow automation', 'API integration'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            // Marketing
            'seo-local' => [
                'id' => 'seo-local', 'category' => 'marketing', 'name' => 'Local SEO',
                'price' => 2999, 'billing' => 'month', 'pricing_type' => 'fixed',
                'blurb' => 'Local visibility for nearby customers.',
                'features' => ['Google Business Profile', 'Local keywords'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'seo-standard' => [
                'id' => 'seo-standard', 'category' => 'marketing', 'name' => 'Standard SEO',
                'price' => 25000, 'billing' => 'year', 'pricing_type' => 'fixed',
                'blurb' => 'Focused annual SEO for key search terms.',
                'features' => ['5 target keywords', 'Technical SEO', 'Monthly reports'],
                'cta' => 'Request a Quote', 'popular' => true,
            ],
            'seo-premium' => [
                'id' => 'seo-premium', 'category' => 'marketing', 'name' => 'Premium SEO',
                'price' => 45000, 'billing' => 'year', 'pricing_type' => 'fixed',
                'blurb' => 'Advanced SEO with broader keyword coverage.',
                'features' => ['20 target keywords', 'Competitor analysis', 'Advanced SEO'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'smm' => [
                'id' => 'smm', 'category' => 'marketing', 'name' => 'Social Media Management',
                'price' => 4999, 'billing' => 'month', 'pricing_type' => 'fixed',
                'blurb' => 'Content, posting and monthly reporting.',
                'features' => ['Content design', 'Scheduled posting', 'Reporting'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'ads' => [
                'id' => 'ads', 'category' => 'marketing', 'name' => 'Google & Meta Ads',
                'price' => 4999, 'billing' => 'month', 'pricing_type' => 'fixed',
                'blurb' => 'Campaign setup and management. Advertising budget extra.',
                'features' => ['Campaign setup', 'Campaign management', 'Campaign optimization', 'Advertising budget extra'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            // Addons
            'add-maintenance' => [
                'id' => 'add-maintenance', 'category' => 'addons', 'name' => 'Website Maintenance',
                'price' => 999, 'billing' => 'month', 'pricing_type' => 'starting',
                'blurb' => 'Ongoing care for your live website.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-logo' => [
                'id' => 'add-logo', 'category' => 'addons', 'name' => 'Logo Design',
                'price' => 999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Brand mark design for your business.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-landing' => [
                'id' => 'add-landing', 'category' => 'addons', 'name' => 'Landing Page Design',
                'price' => 1999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Focused conversion page design.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-payment' => [
                'id' => 'add-payment', 'category' => 'addons', 'name' => 'Payment Gateway Integration',
                'price' => 2499, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Connect payments to your product.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-redesign' => [
                'id' => 'add-redesign', 'category' => 'addons', 'name' => 'Website Redesign',
                'price' => 4999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Refresh layout, UX and structure.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-api' => [
                'id' => 'add-api', 'category' => 'addons', 'name' => 'Custom API Development',
                'price' => 4999, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Custom API work for integrations.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-hosting' => [
                'id' => 'add-hosting', 'category' => 'addons', 'name' => 'Hosting & Domain Setup',
                'price' => 1499, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Domain and hosting configuration.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
            'add-bugfix' => [
                'id' => 'add-bugfix', 'category' => 'addons', 'name' => 'Bug Fixing',
                'price' => 499, 'billing' => 'one_time', 'pricing_type' => 'starting',
                'blurb' => 'Targeted fixes for live issues.',
                'features' => ['Starting price'],
                'cta' => 'Request a Quote', 'popular' => false,
            ],
        ];
    }
}

if (!function_exists('nz_pricing_get')) {
    function nz_pricing_get(string $id): ?array
    {
        $all = nz_pricing_packages();
        return $all[$id] ?? null;
    }
}

if (!function_exists('nz_pricing_by_category')) {
    function nz_pricing_by_category(string $category): array
    {
        return array_values(array_filter(
            nz_pricing_packages(),
            static fn(array $p): bool => ($p['category'] ?? '') === $category
        ));
    }
}

if (!function_exists('nz_pricing_format')) {
    function nz_pricing_format(int $amount): string
    {
        return '₹' . number_format($amount, 0, '.', ',');
    }
}

if (!function_exists('nz_pricing_label')) {
    function nz_pricing_label(array $pkg): string
    {
        $price = nz_pricing_format((int) $pkg['price']);
        $suffix = '';
        switch ($pkg['billing'] ?? 'one_time') {
            case 'month':
                $suffix = '/month';
                break;
            case 'year':
                $suffix = '/year';
                break;
            default:
                $suffix = '';
        }
        if (($pkg['pricing_type'] ?? '') === 'starting') {
            return $price . ' onwards' . ($suffix !== '' ? ' ' . trim($suffix, '/') : '');
        }
        return $price . $suffix;
    }
}

if (!function_exists('nz_pricing_display_parts')) {
    /** @return array{amount:string,meta:string} */
    function nz_pricing_display_parts(array $pkg): array
    {
        $amount = nz_pricing_format((int) $pkg['price']);
        $starting = ($pkg['pricing_type'] ?? '') === 'starting';
        switch ($pkg['billing'] ?? 'one_time') {
            case 'month':
                $meta = $starting ? 'onwards / month' : '/month';
                break;
            case 'year':
                $meta = $starting ? 'onwards / year' : '/year';
                break;
            default:
                $meta = $starting ? 'onwards' : 'one-time';
        }
        return ['amount' => $amount, 'meta' => $meta];
    }
}

if (!function_exists('nz_pricing_from')) {
    function nz_pricing_from(string $category): ?array
    {
        $pkgs = nz_pricing_by_category($category);
        if (!$pkgs) {
            return null;
        }
        usort($pkgs, static fn($a, $b) => $a['price'] <=> $b['price']);
        return $pkgs[0];
    }
}

if (!function_exists('nz_pricing_from_text')) {
    function nz_pricing_from_text(string $category): string
    {
        $pkg = nz_pricing_from($category);
        if (!$pkg) {
            return '';
        }
        $parts = nz_pricing_display_parts($pkg);
        if (($pkg['pricing_type'] ?? '') === 'starting' || count(nz_pricing_by_category($category)) > 1) {
            return 'from ' . $parts['amount'] . (str_contains($parts['meta'], 'month') ? '/month' : (str_contains($parts['meta'], 'year') ? '/year' : ''));
        }
        return $parts['amount'] . (str_contains($parts['meta'], '/') ? $parts['meta'] : '');
    }
}

if (!function_exists('nz_pricing_contact_url')) {
    function nz_pricing_contact_url(string $packageId): string
    {
        $pkg = nz_pricing_get($packageId);
        if (!$pkg) {
            return 'contact';
        }
        return 'contact?package=' . rawurlencode($pkg['id']) . '&service=' . rawurlencode($pkg['name']);
    }
}

if (!function_exists('nz_pricing_whatsapp_url')) {
    function nz_pricing_whatsapp_url(string $packageId): string
    {
        $pkg = nz_pricing_get($packageId);
        $phone = defined('SITE_PHONE_E164') ? ltrim(SITE_PHONE_E164, '+') : '';
        if (!$pkg || $phone === '') {
            return function_exists('site_whatsapp_url') ? site_whatsapp_url() : '#';
        }
        $parts = nz_pricing_display_parts($pkg);
        $msg = 'Hi Nazora Tech, I am interested in ' . $pkg['name'] . ' (' . trim($parts['amount'] . ' ' . $parts['meta']) . '). Please share the next steps.';
        return 'https://wa.me/' . $phone . '?text=' . rawurlencode($msg);
    }
}

if (!function_exists('nz_pricing_summary_line')) {
    function nz_pricing_summary_line(): string
    {
        $web = nz_pricing_from('website');
        $app = nz_pricing_from('app');
        $soft = nz_pricing_from('software');
        return sprintf(
            'Websites from %s, apps from %s, and software from %s',
            nz_pricing_format((int) ($web['price'] ?? 0)),
            nz_pricing_format((int) ($app['price'] ?? 0)),
            nz_pricing_format((int) ($soft['price'] ?? 0))
        );
    }
}
