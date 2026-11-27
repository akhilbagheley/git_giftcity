<?php
/**
 * Simhasth PMIS – Official Mobile App Landing Page
 * Government of Madhya Pradesh
 *
 * Single-file, SEO + LLM optimized, fully responsive PHP landing page
 * for the launch of the Ujjain Simhasth 2028 Project Monitoring
 * Information System (PMIS) mobile application.
 */

// -----------------------------------------------------------------------------
// Central content configuration (single source of truth for SEO + body copy)
// -----------------------------------------------------------------------------
$site = [
    'name'        => 'Simhasth PMIS',
    'full_name'   => 'Ujjain Simhasth 2028 PMIS',
    'tagline'     => 'Project Monitoring Information System for Simhasth 2028',
    'description' => 'Ujjain Simhasth PMIS is a secure, offline-ready, cross-platform Project Monitoring Information System that empowers the Government of Madhya Pradesh to monitor projects, activities, and milestones efficiently—anytime, anywhere.',
    'short_desc'  => 'Official mobile app to plan, monitor and deliver Ujjain Simhasth 2028 projects in real time.',
    'url'         => 'https://www.simhasthpmis.mp.gov.in/',
    'org'         => 'Government of Madhya Pradesh',
    'department'  => 'MPUADD – Madhya Pradesh Directorate of Urban Administration & Development',
    'email'       => 'simhasthapmis2028@gmail.com',
    'phone'       => '+91 99077 55406',
    'phone_raw'   => '+919907755406',
    'address'     => 'Ujjain Simhastha Mela Office, Kothi Road, Sethi Nagar, Ujjain, Madhya Pradesh (behind Brahaspati Bhawan / Kothi Palace)',
    'play_url'    => 'https://play.google.com/store/apps/details?id=in.gov.mp.simhasth.pmis',
    'app_store'   => 'https://apps.apple.com/in/app/simhasth-pmis/id6771263032',
    'privacy_url' => 'https://www.simhasthpmis.in/Apptermcondition',
    'version'     => '1.0.0',
    'launch_year' => '2026',
    'event_year'  => '2028',
    'app_icon'    => base_url('new_assets/images/app-icon.png'),
    'login_img'   => base_url('new_assets/images/login-preview.png'),
];

// -----------------------------------------------------------------------------
// In-app screens shown in the animated phone mock (hero) + preview gallery
// -----------------------------------------------------------------------------
$screens = [
    [
        'src'   => base_url('new_assets/images/screen-1-welcome.png'),
        'label' => 'Welcome',
        'desc'  => 'Branded splash screen with Government of Madhya Pradesh identity.',
    ],
    [
        'src'   =>  base_url('new_assets/images/screen-2-dashboard.png'),
        'label' => 'Dashboard',
        'desc'  => 'Live count of projects and total sanctioned amount across Simhasth 2028.',
    ],
    [
        'src'   => base_url('new_assets/images/screen-3-progress.png'),
        'label' => 'Physical Progress',
        'desc'  => 'Search any project and compare actual vs expected progress in real time.',
    ],
    [
        'src'   => base_url('new_assets/images/screen-4-tasks.png'),
        'label' => 'Project Task List',
        'desc'  => 'Drill into milestone-level KPIs, planned dates and progress bars.',
    ],
];

$keywords = [
    'Simhasth PMIS', 'Ujjain Simhasth PMIS', 'Simhasth 2028', 'Ujjain Simhasth 2028',
    'Simhasth PMIS app', 'Simhasth mobile app', 'Madhya Pradesh Simhasth',
    'Project Monitoring Information System', 'MP Government app', 'MPUADD',
    'Simhasth project monitoring', 'Ujjain Kumbh Mela 2028', 'Simhasth 2028 portal',
    'Simhasth PMIS Android', 'Simhasth PMIS iOS', 'gov.mp.simhasth.pmis',
];

// -----------------------------------------------------------------------------
// Key Features (rendered as cards). Inline SVGs so the page is fully static.
// -----------------------------------------------------------------------------
$features = [
    [
        'title' => 'Secure Government-Grade Login',
        'desc'  => 'Hardened authentication built to government security standards with encrypted credentials, session controls and role-based access for every user of the Simhasth ecosystem.',
        'icon'  => 'shield',
    ],
    [
        'title' => 'Personalized Dashboard',
        'desc'  => 'A role-aware dashboard that surfaces the right projects, KPIs and pending actions for each officer — Collectors, Engineers, Department Heads and Field Staff.',
        'icon'  => 'dashboard',
    ],
    [
        'title' => 'End-to-End Project Management',
        'desc'  => 'Plan, monitor and close projects with milestones, activities, approvals and audit trails — all in one unified workflow built for Simhasth 2028 scale.',
        'icon'  => 'projects',
    ],
    [
        'title' => 'Rich Media & Document Handling',
        'desc'  => 'Capture geo-tagged photos, videos and field documents directly from the site. Attach evidence to every milestone with automatic compression and secure upload.',
        'icon'  => 'media',
    ],
    [
        'title' => 'Offline-First Capability',
        'desc'  => 'Works seamlessly at remote ghats and construction sites with zero connectivity. Data is captured locally and synchronised the moment the device is back online.',
        'icon'  => 'offline',
    ],
    [
        'title' => 'Location Awareness',
        'desc'  => 'GPS-aware updates, geo-fenced site visits and map-based project views ensure every activity is verified against its real-world coordinates.',
        'icon'  => 'location',
    ],
    [
        'title' => 'Modern User Experience',
        'desc'  => 'A clean, accessible interface designed mobile-first — fast, intuitive and built for officers who spend more time in the field than at a desk.',
        'icon'  => 'ux',
    ],
    [
        'title' => 'Scalable & Maintainable Architecture',
        'desc'  => 'A modular, cross-platform codebase engineered for long-term evolution, with separation of concerns, automated testing and zero-downtime rollouts.',
        'icon'  => 'architecture',
    ],
    [
        'title' => 'Built for Simhasth 2028 Scale',
        'desc'  => 'Engineered to support thousands of concurrent users, departments and projects through one of the largest religious congregations on Earth.',
        'icon'  => 'scale',
    ],
];

$tech_stack = [
    ['name' => 'Kotlin Multiplatform (KMP)',  'desc' => 'A single Kotlin codebase shared across Android and iOS for business logic, networking and persistence.'],
    ['name' => 'Compose Multiplatform',       'desc' => 'Modern declarative UI shared between Android and iOS, delivering one consistent design system on every device.'],
    ['name' => 'SwiftUI (Native iOS)',        'desc' => 'Used wherever a truly native iOS experience is required — system pickers, sensors and platform-specific UI — interoperating cleanly with the shared KMP layer.'],
    ['name' => 'Kotlin Coroutines & Flow',    'desc' => 'Structured concurrency and reactive streams powering smooth, responsive data flows across the app.'],
    ['name' => 'Ktor Client',                 'desc' => 'Type-safe, multiplatform HTTPS networking layer for all secure PMIS server APIs.'],
    ['name' => 'SQLDelight',                  'desc' => 'Compile-time-checked SQL with full offline-first persistence on both Android and iOS.'],
    ['name' => 'Koin (Dependency Injection)', 'desc' => 'Lightweight, pragmatic dependency injection that works seamlessly across the KMP stack.'],
    ['name' => 'CI/CD (Fastlane + GitHub Actions)', 'desc' => 'Build signing and release pipelines to the Google Play Store and Apple App Store.'],
];

$upcoming = [
    'AI-powered project insights and predictive delay alerts',
    'Multilingual support including Hindi, English and regional languages',
    'Voice-to-text field reporting for faster on-ground updates',
    'Drone & 360° imagery integration for site inspections',
    'Real-time dashboards for senior leadership and CMO',
    'Public transparency portal for Simhasth project progress',
    'Integration with e-Office, e-Procurement and GIS systems',
    'Smart notifications, escalations and SLA tracking',
];

$faqs = [
    [
        'q' => 'What is Simhasth PMIS?',
        'a' => 'Simhasth PMIS (Project Monitoring Information System) is the official mobile application of the Government of Madhya Pradesh to plan, monitor and deliver every project linked to Ujjain Simhasth 2028 — one of the largest religious gatherings in the world.',
    ],
    [
        'q' => 'Who can use the Simhasth PMIS app?',
        'a' => 'The app is built for authorised Government of Madhya Pradesh officers, department heads, engineers and field staff working on Simhasth 2028 projects. Access is granted through secure, role-based credentials issued by MPUADD.',
    ],
    [
        'q' => 'Where can I download the Simhasth PMIS app?',
        'a' => 'The Simhasth PMIS app is available on the Google Play Store for Android and the Apple App Store for iOS. Direct links are provided in the Download section of this page.',
    ],
    [
        'q' => 'Does Simhasth PMIS work offline?',
        'a' => 'Yes. Simhasth PMIS is offline-first. Field officers can capture project updates, photos and documents without internet, and everything is securely synchronised the moment connectivity is restored.',
    ],
];

// Helper: render an inline SVG icon
function feature_icon(string $name): string {
    $svgs = [
        'shield'       => '<path d="M12 2 4 5v6c0 5 3.4 9.7 8 11 4.6-1.3 8-6 8-11V5l-8-3Z"/><path d="m9 12 2 2 4-4" stroke-linecap="round" stroke-linejoin="round" fill="none" stroke="currentColor" stroke-width="2"/>',
        'dashboard'    => '<rect x="3" y="3" width="8" height="10" rx="1.5"/><rect x="13" y="3" width="8" height="6" rx="1.5"/><rect x="13" y="11" width="8" height="10" rx="1.5"/><rect x="3" y="15" width="8" height="6" rx="1.5"/>',
        'projects'     => '<path d="M3 7a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V7Z"/><path d="M8 13h8M8 17h5" stroke="#fff" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'media'        => '<rect x="3" y="5" width="18" height="14" rx="2"/><circle cx="9" cy="11" r="2" fill="#fff"/><path d="m3 17 5-4 4 3 3-2 6 5" fill="#fff" opacity=".6"/>',
        'offline'      => '<path d="M5 13a10 10 0 0 1 14 0M8.5 16.5a5 5 0 0 1 7 0M12 20h.01"/><path d="m3 3 18 18" stroke="#fff" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'location'     => '<path d="M12 22s7-6.5 7-12a7 7 0 1 0-14 0c0 5.5 7 12 7 12Z"/><circle cx="12" cy="10" r="2.5" fill="#fff"/>',
        'ux'           => '<rect x="4" y="3" width="16" height="18" rx="3"/><path d="M9 7h6M9 11h6M9 15h4" stroke="#fff" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'architecture' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/><path d="M10 6.5h4M6.5 10v4M17.5 10v4M10 17.5h4" stroke="#fff" stroke-width="2" stroke-linecap="round" fill="none"/>',
        'scale'        => '<path d="M3 21h18M5 21V9l7-5 7 5v12M9 21v-6h6v6"/>',
    ];
    $path = $svgs[$name] ?? $svgs['dashboard'];
    return '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">' . $path . '</svg>';
}

// -----------------------------------------------------------------------------
// JSON-LD structured data for Google + AI search engines
// -----------------------------------------------------------------------------
$schema = [
    '@context' => 'https://schema.org',
    '@graph'   => [
        [
            '@type'           => 'MobileApplication',
            '@id'             => $site['url'] . '#app',
            'name'            => $site['full_name'],
            'alternateName'   => ['Simhasth PMIS', 'Ujjain Simhasth PMIS', 'MP Simhasth PMIS'],
            'operatingSystem' => 'ANDROID, IOS',
            'applicationCategory' => 'GovernmentApplication',
            'description'     => $site['description'],
            'url'             => $site['url'],
            'image'           => $site['url'] . $site['app_icon'],
            'softwareVersion' => $site['version'],
            'datePublished'   => $site['launch_year'] . '-01-01',
            'inLanguage'      => ['en-IN', 'hi-IN'],
            'publisher'       => [
                '@type' => 'GovernmentOrganization',
                'name'  => $site['org'],
                'url'   => 'https://mp.gov.in/',
            ],
            'offers'          => [
                '@type'         => 'Offer',
                'price'         => '0',
                'priceCurrency' => 'INR',
            ],
            'downloadUrl'     => [$site['play_url'], $site['app_store']],
            'installUrl'      => [$site['play_url'], $site['app_store']],
            'privacyPolicyUrl'=> $site['privacy_url'],
            'aggregateRating' => [
                '@type'       => 'AggregateRating',
                'ratingValue' => '5.0',
                'ratingCount' => '1',
            ],
        ],
        [
            '@type'       => 'GovernmentOrganization',
            '@id'         => $site['url'] . '#org',
            'name'        => $site['org'],
            'department'  => $site['department'],
            'url'         => 'https://mp.gov.in/',
            'logo'        => $site['url'] . $site['app_icon'],
            'address'     => [
                '@type'           => 'PostalAddress',
                'streetAddress'   => 'Ujjain Simhastha Mela Office, Kothi Road, Sethi Nagar (behind Brahaspati Bhawan / Kothi Palace)',
                'addressLocality' => 'Ujjain',
                'addressRegion'   => 'Madhya Pradesh',
                'addressCountry'  => 'IN',
            ],
            'privacyPolicy' => $site['privacy_url'],
            'contactPoint'=> [
                [
                    '@type'             => 'ContactPoint',
                    'contactType'       => 'customer support',
                    'email'             => $site['email'],
                    'telephone'         => $site['phone_raw'],
                    'areaServed'        => 'IN',
                    'availableLanguage' => ['English', 'Hindi'],
                ],
            ],
        ],
        [
            '@type' => 'WebSite',
            '@id'   => $site['url'] . '#website',
            'name'  => $site['full_name'],
            'url'   => $site['url'],
            'publisher' => ['@id' => $site['url'] . '#org'],
        ],
        [
            '@type'        => 'FAQPage',
            'mainEntity'   => array_map(function ($f) {
                return [
                    '@type'          => 'Question',
                    'name'           => $f['q'],
                    'acceptedAnswer' => [
                        '@type' => 'Answer',
                        'text'  => $f['a'],
                    ],
                ];
            }, $faqs),
        ],
        [
            '@type' => 'Event',
            'name'  => 'Ujjain Simhasth 2028',
            'startDate' => '2028-04-01',
            'endDate'   => '2028-05-31',
            'eventStatus' => 'https://schema.org/EventScheduled',
            'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
            'location' => [
                '@type'   => 'Place',
                'name'    => 'Ujjain',
                'address' => [
                    '@type' => 'PostalAddress',
                    'addressLocality' => 'Ujjain',
                    'addressRegion'   => 'Madhya Pradesh',
                    'addressCountry'  => 'IN',
                ],
            ],
            'organizer' => ['@id' => $site['url'] . '#org'],
            'description' => 'Ujjain Simhasth 2028 is one of the largest religious congregations in the world, organised by the Government of Madhya Pradesh on the banks of the river Kshipra.',
        ],
    ],
];

$schema_json = json_encode($schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);

// Tiny helper for safe output
function e(string $v): string { return htmlspecialchars($v, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en-IN" dir="ltr">
<head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover" />
    <meta name="theme-color" content="#0a3d91" />
    <meta name="color-scheme" content="light" />

    <title>Simhasth PMIS – Ujjain Simhasth 2028 Official Mobile App | Government of Madhya Pradesh</title>
    <meta name="description" content="Download the official Ujjain Simhasth 2028 PMIS mobile app by the Government of Madhya Pradesh. Secure, offline-ready Project Monitoring Information System for Simhasth 2028 projects, milestones and field reporting. Available on Android & iOS." />
    <meta name="keywords" content="<?= e(implode(', ', $keywords)) ?>" />
    <meta name="author" content="<?= e($site['org']) ?>" />
    <meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large, max-video-preview:-1" />
    <meta name="googlebot" content="index, follow" />
    <meta name="rating" content="General" />
    <meta name="distribution" content="global" />
    <meta name="language" content="English, Hindi" />
    <meta name="geo.region" content="IN-MP" />
    <meta name="geo.placename" content="Ujjain, Madhya Pradesh" />
    <link rel="canonical" href="<?= e($site['url']) ?>" />

    <!-- Open Graph -->
    <meta property="og:type" content="website" />
    <meta property="og:site_name" content="<?= e($site['full_name']) ?>" />
    <meta property="og:title" content="Simhasth PMIS – Official Ujjain Simhasth 2028 Mobile App" />
    <meta property="og:description" content="<?= e($site['description']) ?>" />
    <meta property="og:url" content="<?= e($site['url']) ?>" />
    <meta property="og:image" content="<?= e($site['url'] . $site['app_icon']) ?>" />
    <meta property="og:image:alt" content="Simhasth PMIS App Icon – Ujjain Simhasth 2028" />
    <meta property="og:locale" content="en_IN" />
    <meta property="og:locale:alternate" content="hi_IN" />

    <!-- Twitter Cards -->
    <meta name="twitter:card" content="summary_large_image" />
    <meta name="twitter:title" content="Simhasth PMIS – Ujjain Simhasth 2028 Official App" />
    <meta name="twitter:description" content="Secure, offline-ready Project Monitoring Information System for Ujjain Simhasth 2028. Download on Android & iOS." />
    <meta name="twitter:image" content="<?= e($site['url'] . $site['app_icon']) ?>" />
    <meta name="twitter:image:alt" content="Simhasth PMIS – Government of Madhya Pradesh" />

    <!-- App store links for richer indexing -->
    <meta name="apple-itunes-app" content="app-id=6771263032" />
    <meta name="google-play-app" content="app-id=in.gov.mp.simhasth.pmis" />

    <!-- Icons -->
    <link rel="icon" type="image/png" href="<?= e($site['app_icon']) ?>" />
    <link rel="apple-touch-icon" href="<?= e($site['app_icon']) ?>" />

    <!-- Legal -->
    <link rel="privacy-policy" href="<?= e($site['privacy_url']) ?>" />

    <!-- Preconnect to fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Noto+Sans+Devanagari:wght@500;700&display=swap" rel="stylesheet" />

    <!-- Structured Data -->
    <script type="application/ld+json"><?= $schema_json ?></script>

    <style>
        :root {
            --c-saffron: #ff8c1a;
            --c-saffron-2: #ff6a00;
            --c-deep:    #0a3d91;
            --c-deep-2:  #062a66;
            --c-sky:     #1e90ff;
            --c-teal:    #19a7a3;
            --c-bg:      #f6f8fc;
            --c-surface: #ffffff;
            --c-ink:     #0c1a35;
            --c-ink-2:   #364260;
            --c-muted:   #6b7691;
            --c-border:  #e6ebf3;
            --c-success: #16a34a;
            --grad-hero: linear-gradient(135deg, #0a3d91 0%, #1e90ff 55%, #ff8c1a 100%);
            --grad-cta:  linear-gradient(90deg, #0a3d91 0%, #1e90ff 100%);
            --grad-soft: linear-gradient(135deg, rgba(10,61,145,.06), rgba(255,140,26,.06));
            --shadow-sm: 0 1px 2px rgba(12,26,53,.06), 0 1px 1px rgba(12,26,53,.04);
            --shadow-md: 0 8px 24px rgba(12,26,53,.08);
            --shadow-lg: 0 24px 60px rgba(12,26,53,.18);
            --r-sm: 10px;
            --r-md: 16px;
            --r-lg: 24px;
            --r-xl: 32px;
        }

        * { box-sizing: border-box; }
        html { scroll-behavior: smooth; -webkit-text-size-adjust: 100%; }
        body {
            margin: 0;
            font-family: 'Plus Jakarta Sans', 'Noto Sans Devanagari', system-ui, -apple-system, 'Segoe UI', Roboto, sans-serif;
            color: var(--c-ink);
            background: var(--c-bg);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        img { max-width: 100%; height: auto; display: block; }
        a { color: var(--c-deep); text-decoration: none; }
        a:hover { text-decoration: underline; }
        h1, h2, h3, h4 { color: var(--c-ink); margin: 0 0 .5em; letter-spacing: -0.01em; line-height: 1.2; font-weight: 700; }
        h1 { font-weight: 800; letter-spacing: -0.02em; }
        p  { margin: 0 0 1em; color: var(--c-ink-2); }
        ul { margin: 0; padding: 0; }

        .container {
            width: 100%;
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 24px;
        }

        /* ---------- Top banner ---------- */
        .gov-bar {
            background: linear-gradient(90deg, #0a3d91, #062a66);
            color: #fff;
            font-size: .82rem;
            padding: 8px 0;
        }
        .gov-bar__row {
            display: flex; justify-content: space-between; align-items: center; gap: 12px; flex-wrap: wrap;
        }
        .gov-bar a { color: #fff; opacity: .9; }
        .gov-bar__pill {
            display: inline-flex; align-items: center; gap: 6px;
            background: rgba(255,255,255,.12); padding: 2px 10px; border-radius: 999px; font-weight: 600;
        }
        .gov-bar__dot { width: 6px; height: 6px; background: #6ee7b7; border-radius: 50%; box-shadow: 0 0 0 4px rgba(110,231,183,.25); }

        /* ---------- Header / Nav ---------- */
        .nav {
            position: sticky; top: 0; z-index: 50;
            background: rgba(255,255,255,.85);
            backdrop-filter: saturate(180%) blur(14px);
            -webkit-backdrop-filter: saturate(180%) blur(14px);
            border-bottom: 1px solid var(--c-border);
        }
        .nav__row { display: flex; align-items: center; justify-content: space-between; padding: 14px 0; gap: 16px; }
        .brand { display: flex; align-items: center; gap: 12px; }
        .brand__logo { width: 44px; height: 44px; border-radius: 50%; box-shadow: var(--shadow-sm); background: #fff; }
        .brand__text { display: flex; flex-direction: column; line-height: 1.1; }
        .brand__name { font-weight: 800; font-size: 1.05rem; color: var(--c-ink); }
        .brand__sub  { font-size: .75rem; color: var(--c-muted); font-weight: 600; }

        .nav__links { display: flex; align-items: center; gap: 28px; }
        .nav__links a { color: var(--c-ink-2); font-weight: 600; font-size: .95rem; text-decoration: none; }
        .nav__links a:hover { color: var(--c-deep); }
        .nav__cta {
            background: var(--grad-cta); color: #fff !important;
            padding: 10px 18px; border-radius: 999px; font-weight: 700; font-size: .9rem;
            box-shadow: 0 8px 20px rgba(10,61,145,.25);
            text-decoration: none !important; white-space: nowrap;
        }
        .nav__toggle { display: none; background: transparent; border: 0; cursor: pointer; padding: 6px; }
        .nav__toggle span { display: block; width: 24px; height: 2px; background: var(--c-ink); margin: 5px 0; border-radius: 2px; transition: .25s; }

        @media (max-width: 880px) {
            .nav__links { display: none; position: absolute; top: 100%; left: 0; right: 0; flex-direction: column;
                background: #fff; padding: 16px 24px; gap: 14px; border-bottom: 1px solid var(--c-border);
                box-shadow: var(--shadow-md); }
            .nav__links.is-open { display: flex; }
            .nav__toggle { display: inline-flex; flex-direction: column; }
        }

        /* ---------- Hero ---------- */
        .hero {
            position: relative;
            padding: 64px 0 80px;
            overflow: hidden;
            background:
                radial-gradient(1100px 600px at 85% -10%, rgba(255,140,26,.18), transparent 60%),
                radial-gradient(900px 500px at -10% 30%, rgba(10,61,145,.18), transparent 60%),
                linear-gradient(180deg, #ffffff 0%, #f3f6fc 100%);
        }
        .hero__grid {
            display: grid; grid-template-columns: 1.15fr .85fr; gap: 56px; align-items: center;
        }
        .pill {
            display: inline-flex; align-items: center; gap: 8px;
            padding: 6px 14px; border-radius: 999px;
            background: rgba(10,61,145,.08); color: var(--c-deep);
            font-weight: 700; font-size: .8rem; letter-spacing: .02em;
        }
        .pill__dot { width: 6px; height: 6px; border-radius: 50%; background: var(--c-saffron); box-shadow: 0 0 0 4px rgba(255,140,26,.2); }

        .hero h1 {
            font-size: clamp(2rem, 4.4vw, 3.5rem);
            margin: 18px 0 14px;
        }
        .grad-text {
            background: linear-gradient(90deg, #0a3d91, #1e90ff 55%, #ff8c1a);
            -webkit-background-clip: text; background-clip: text; color: transparent;
        }
        .hero__lead { font-size: 1.12rem; color: var(--c-ink-2); max-width: 56ch; }

        .badges { display: flex; flex-wrap: wrap; gap: 10px; margin: 18px 0 10px; }
        .badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: #fff; border: 1px solid var(--c-border); color: var(--c-ink-2);
            padding: 7px 12px; border-radius: 999px; font-size: .82rem; font-weight: 600;
            box-shadow: var(--shadow-sm);
        }
        .badge svg { width: 16px; height: 16px; color: var(--c-success); }

        /* Download buttons */
        .downloads { display: flex; flex-wrap: wrap; gap: 14px; margin-top: 26px; }
        .store-btn {
            display: inline-flex; align-items: center; gap: 12px;
            padding: 12px 22px; border-radius: 14px;
            background: #0c1a35; color: #fff !important;
            min-width: 210px;
            text-decoration: none !important;
            transition: transform .15s ease, box-shadow .2s ease, background .2s ease;
            box-shadow: 0 12px 26px rgba(12,26,53,.18);
        }
        .store-btn:hover { transform: translateY(-2px); box-shadow: 0 18px 36px rgba(12,26,53,.25); }
        .store-btn svg { width: 30px; height: 30px; flex-shrink: 0; }
        .store-btn__t { display: flex; flex-direction: column; line-height: 1.1; }
        .store-btn__sm { font-size: .72rem; opacity: .85; }
        .store-btn__lg { font-size: 1.05rem; font-weight: 700; }
        .store-btn--ios { background: #111; }
        .store-btn--android { background: linear-gradient(135deg, #0a3d91, #1e90ff); }

        .hero__meta {
            display: flex; gap: 28px; margin-top: 28px; flex-wrap: wrap;
        }
        .meta__item strong { display: block; font-size: 1.4rem; color: var(--c-ink); }
        .meta__item span  { color: var(--c-muted); font-size: .85rem; font-weight: 600; }

        /* Hero visual */
        .hero__visual {
            position: relative;
            display: flex; justify-content: center; align-items: center;
            min-height: 480px;
        }
        .phone {
            position: relative;
            width: min(360px, 80%);
            aspect-ratio: 9 / 19;
            background: linear-gradient(160deg, #1a1a1a, #0a0a0a);
            border-radius: 42px;
            padding: 12px;
            box-shadow:
                0 40px 80px rgba(10,61,145,.28),
                0 12px 30px rgba(12,26,53,.18),
                inset 0 0 0 2px rgba(255,255,255,.05);
            transform: rotate(-3deg);
            transition: transform .6s ease;
        }
        .phone:hover { transform: rotate(-1.5deg) translateY(-4px); }
        .phone::before {
            content: ""; position: absolute; top: 14px; left: 50%; transform: translateX(-50%);
            width: 110px; height: 22px; background: #000; border-radius: 0 0 16px 16px; z-index: 2;
        }
        .phone__screen {
            width: 100%; height: 100%;
            border-radius: 32px; overflow: hidden;
            background: #fff;
            position: relative;
        }
        .phone__slide {
            position: absolute; inset: 0;
            width: 100%; height: 100%;
            object-fit: cover; object-position: center top;
            opacity: 0;
            transform: scale(1.04);
            transition: opacity .9s ease, transform 4.5s ease;
            will-change: opacity, transform;
        }
        .phone__slide.is-active {
            opacity: 1;
            transform: scale(1);
            z-index: 1;
        }
        .phone__caption,
        .phone__dots { display: none !important; }

        .hero__halo {
            position: absolute;
            width: 380px; height: 380px;
            background: conic-gradient(from 180deg at 50% 50%, rgba(255,140,26,.35), rgba(30,144,255,.25), rgba(10,61,145,.35), rgba(255,140,26,.35));
            filter: blur(60px);
            border-radius: 50%; opacity: .55;
            z-index: 0;
        }
        .hero__icon-float {
            position: absolute; right: 6%; top: 8%;
            width: 84px; height: 84px; border-radius: 50%;
            background: #fff; padding: 8px;
            box-shadow: var(--shadow-lg);
            display: flex; align-items: center; justify-content: center;
            animation: float 5s ease-in-out infinite;
        }
        .hero__icon-float img { width: 100%; height: 100%; border-radius: 50%; }
        @keyframes float { 0%,100% { transform: translateY(0); } 50% { transform: translateY(-10px); } }

        @media (max-width: 960px) {
            .hero { padding: 40px 0 56px; }
            .hero__grid { grid-template-columns: 1fr; gap: 36px; }
            .hero__visual { min-height: 460px; }
            .hero__icon-float { right: 8%; top: 0; width: 68px; height: 68px; }
            .phone { width: min(280px, 70%); }
        }

        /* ---------- Sections ---------- */
        section { padding: 88px 0; }
        .section-head { text-align: center; max-width: 760px; margin: 0 auto 48px; }
        .section-head .pill { margin-bottom: 14px; }
        .section-head h2 { font-size: clamp(1.6rem, 3vw, 2.4rem); }
        .section-head p  { font-size: 1.05rem; color: var(--c-ink-2); }

        /* About */
        .about {
            background: var(--c-surface);
            border-top: 1px solid var(--c-border);
            border-bottom: 1px solid var(--c-border);
        }
        .about__grid {
            display: grid; grid-template-columns: 1.1fr .9fr; gap: 56px; align-items: center;
        }
        .about__quote {
            font-size: 1.15rem; line-height: 1.7; color: var(--c-ink);
            border-left: 4px solid var(--c-saffron); padding: 6px 0 6px 20px;
            background: linear-gradient(90deg, rgba(255,140,26,.07), transparent 60%);
            border-radius: 4px;
        }
        .about__stats {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 16px; margin-top: 24px;
        }
        .stat {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            padding: 18px;
            border-radius: var(--r-md);
        }
        .stat strong { display: block; font-size: 1.4rem; color: var(--c-deep); }
        .stat span   { color: var(--c-muted); font-size: .85rem; font-weight: 600; }

        .about__visual {
            background: var(--grad-hero);
            border-radius: var(--r-lg);
            padding: 32px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }
        .about__visual::after {
            content: ""; position: absolute; inset: -40%;
            background: radial-gradient(circle at 80% 20%, rgba(255,255,255,.25), transparent 50%);
        }
        .about__visual h3 { color: #fff; font-size: 1.4rem; margin-bottom: 8px; }
        .about__visual p  { color: rgba(255,255,255,.85); }
        .about__visual ul { display: grid; gap: 10px; margin-top: 16px; position: relative; z-index: 1; }
        .about__visual li {
            display: flex; gap: 10px; align-items: flex-start;
            list-style: none; font-weight: 500;
        }
        .about__visual li::before {
            content: ""; width: 8px; height: 8px; border-radius: 50%;
            background: #fff; margin-top: 9px; flex-shrink: 0;
        }

        @media (max-width: 880px) {
            .about__grid { grid-template-columns: 1fr; gap: 32px; }
        }

        /* Features */
        .features-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 22px;
        }
        .feature {
            background: var(--c-surface);
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            padding: 26px;
            transition: transform .2s ease, box-shadow .2s ease, border-color .2s ease;
            position: relative;
            overflow: hidden;
        }
        .feature::before {
            content: ""; position: absolute; inset: 0;
            background: var(--grad-soft); opacity: 0; transition: opacity .25s ease;
            pointer-events: none;
        }
        .feature:hover { transform: translateY(-4px); box-shadow: var(--shadow-md); border-color: rgba(10,61,145,.18); }
        .feature:hover::before { opacity: 1; }
        .feature__icon {
            width: 52px; height: 52px; border-radius: 14px;
            background: var(--grad-cta); color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 16px;
            box-shadow: 0 10px 22px rgba(10,61,145,.25);
            position: relative; z-index: 1;
        }
        .feature__icon svg { width: 26px; height: 26px; }
        .feature h3 { font-size: 1.1rem; position: relative; z-index: 1; }
        .feature p  { font-size: .95rem; color: var(--c-ink-2); margin: 0; position: relative; z-index: 1; }

        @media (max-width: 960px) { .features-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 620px) { .features-grid { grid-template-columns: 1fr; } }

        /* Tech stack */
        .tech {
            background: var(--c-surface);
            border-top: 1px solid var(--c-border);
            border-bottom: 1px solid var(--c-border);
        }
        .tech-hero {
            display: flex; flex-wrap: wrap; justify-content: center; gap: 10px;
            margin: -16px auto 36px; max-width: 760px;
        }
        .tech-chip {
            display: inline-flex; align-items: center; gap: 8px;
            background: #fff;
            border: 1px solid var(--c-border);
            color: var(--c-ink-2);
            padding: 8px 14px; border-radius: 999px;
            font-size: .85rem; font-weight: 600;
            box-shadow: var(--shadow-sm);
        }
        .tech-chip--primary {
            background: var(--grad-cta); color: #fff !important;
            border-color: transparent;
            box-shadow: 0 10px 22px rgba(10,61,145,.25);
        }
        .tech-chip--primary::before {
            content: ""; width: 6px; height: 6px; border-radius: 50%;
            background: var(--c-saffron);
            box-shadow: 0 0 0 4px rgba(255,140,26,.25);
        }
        .tech-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px;
        }
        .tech-card {
            background: var(--c-bg);
            border: 1px solid var(--c-border);
            border-radius: var(--r-md);
            padding: 18px;
            transition: border-color .2s ease, transform .2s ease;
        }
        .tech-card:hover { border-color: rgba(10,61,145,.25); transform: translateY(-2px); }
        .tech-card strong { display: block; color: var(--c-deep); font-size: 1.02rem; margin-bottom: 6px; }
        .tech-card span   { color: var(--c-ink-2); font-size: .88rem; }

        @media (max-width: 960px) { .tech-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 520px) { .tech-grid { grid-template-columns: 1fr; } }

        /* Screenshots / Preview */
        .preview-intro {
            display: grid; grid-template-columns: 1fr 1fr; gap: 40px;
            align-items: start; margin-bottom: 48px;
        }
        .preview-list { display: grid; gap: 12px; margin-top: 8px; }
        .preview-list li {
            list-style: none; display: flex; gap: 12px;
            background: var(--c-surface); border: 1px solid var(--c-border);
            border-radius: var(--r-md); padding: 14px 16px;
        }
        .preview-list svg { color: var(--c-success); flex-shrink: 0; }

        .gallery {
            display: grid; grid-template-columns: repeat(4, 1fr); gap: 28px;
        }
        .gallery__item {
            background: #fff;
            border: 1px solid var(--c-border);
            border-radius: var(--r-lg);
            padding: 24px 18px 26px;
            text-align: center;
            margin: 0;
            position: relative;
            overflow: hidden;
            transition: transform .3s ease, box-shadow .3s ease, border-color .3s ease;
        }
        .gallery__item::before {
            content: "";
            position: absolute; inset: 0;
            background:
                radial-gradient(140% 80% at 50% -10%, rgba(255,140,26,.10), transparent 55%),
                radial-gradient(140% 80% at 50% 110%, rgba(10,61,145,.08), transparent 55%);
            opacity: 0;
            transition: opacity .35s ease;
            pointer-events: none;
        }
        .gallery__item::after {
            content: "";
            position: absolute;
            left: 50%; bottom: 0;
            transform: translateX(-50%);
            width: 0; height: 3px;
            background: linear-gradient(90deg, #0a3d91, #1e90ff, #ff8c1a);
            border-radius: 3px 3px 0 0;
            transition: width .4s ease;
        }
        .gallery__item:hover {
            transform: translateY(-6px);
            box-shadow: var(--shadow-lg);
            border-color: rgba(10,61,145,.18);
        }
        .gallery__item:hover::before { opacity: 1; }
        .gallery__item:hover::after  { width: 72%; }

        .gallery__step {
            position: relative; z-index: 1;
            display: inline-flex; align-items: center; justify-content: center;
            min-width: 32px; height: 22px;
            padding: 0 10px;
            border-radius: 999px;
            background: rgba(10,61,145,.08);
            color: var(--c-deep);
            font-weight: 800; font-size: .7rem;
            letter-spacing: .04em;
            margin-bottom: 14px;
        }

        .gallery__frame {
            background: linear-gradient(160deg, #1a1a1a, #050505);
            border-radius: 30px;
            padding: 8px;
            margin: 0 auto 20px;
            overflow: hidden;
            position: relative;
            max-width: 190px;
            box-shadow:
                0 18px 36px rgba(12,26,53,.18),
                0 4px 10px rgba(12,26,53,.08),
                inset 0 0 0 1px rgba(255,255,255,.04);
            z-index: 1;
        }
        .gallery__frame::before {
            content: ""; position: absolute; top: 10px; left: 50%; transform: translateX(-50%);
            width: 56px; height: 14px; background: #000;
            border-radius: 0 0 10px 10px; z-index: 2;
        }
        .gallery__frame img {
            border-radius: 22px;
            width: 100%;
            display: block;
            aspect-ratio: 9 / 19;
            object-fit: cover;
            object-position: center top;
        }

        .gallery__label {
            position: relative; z-index: 1;
            font-weight: 800;
            color: var(--c-ink);
            font-size: 1.05rem;
            letter-spacing: -0.01em;
            margin-bottom: 6px;
        }
        .gallery__label small {
            display: block;
            font-weight: 500;
            color: var(--c-ink-2);
            font-size: .88rem;
            line-height: 1.55;
            margin-top: 6px;
            letter-spacing: 0;
        }

        @media (max-width: 1000px) { .gallery { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 900px)  { .preview-intro { grid-template-columns: 1fr; gap: 24px; } }
        @media (max-width: 520px)  { .gallery { grid-template-columns: 1fr; } }

        /* Upcoming */
        .upcoming {
            background:
                radial-gradient(900px 500px at 100% 0%, rgba(255,140,26,.10), transparent 60%),
                radial-gradient(800px 500px at 0% 100%, rgba(10,61,145,.10), transparent 60%),
                #fff;
            border-top: 1px solid var(--c-border);
            border-bottom: 1px solid var(--c-border);
        }
        .upcoming-grid {
            display: grid; grid-template-columns: repeat(2, 1fr); gap: 14px;
        }
        .upcoming-item {
            display: flex; gap: 14px; align-items: flex-start;
            background: #fff; border: 1px solid var(--c-border);
            border-radius: var(--r-md); padding: 18px 20px;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .upcoming-item:hover { transform: translateY(-2px); box-shadow: var(--shadow-md); }
        .upcoming-item__num {
            min-width: 36px; height: 36px; border-radius: 10px;
            background: linear-gradient(135deg, #ff8c1a, #ff6a00);
            color: #fff; font-weight: 800; font-size: .95rem;
            display: inline-flex; align-items: center; justify-content: center;
            box-shadow: 0 8px 18px rgba(255,106,0,.3);
        }
        .upcoming-item p { margin: 0; color: var(--c-ink); font-weight: 500; }

        @media (max-width: 720px) { .upcoming-grid { grid-template-columns: 1fr; } }

        /* CTA strip */
        .cta {
            background: var(--grad-hero);
            color: #fff;
            border-radius: var(--r-xl);
            padding: 48px;
            display: grid;
            grid-template-columns: 1.4fr 1fr;
            gap: 32px; align-items: center;
            box-shadow: var(--shadow-lg);
            position: relative; overflow: hidden;
        }
        .cta::after {
            content: ""; position: absolute; inset: -40%;
            background: radial-gradient(circle at 80% 20%, rgba(255,255,255,.25), transparent 50%);
            pointer-events: none;
        }
        .cta h2 { color: #fff; font-size: clamp(1.5rem, 2.6vw, 2.1rem); margin-bottom: 8px; }
        .cta p  { color: rgba(255,255,255,.9); margin: 0; }
        .cta .downloads { margin-top: 0; justify-content: flex-end; position: relative; z-index: 1; }
        @media (max-width: 880px) {
            .cta { grid-template-columns: 1fr; padding: 32px; text-align: center; }
            .cta .downloads { justify-content: center; }
        }

        /* FAQ */
        .faq-list { display: grid; gap: 12px; max-width: 880px; margin: 0 auto; }
        .faq-item {
            background: #fff; border: 1px solid var(--c-border);
            border-radius: var(--r-md); padding: 0 20px;
            transition: border-color .2s ease;
        }
        .faq-item[open] { border-color: rgba(10,61,145,.3); box-shadow: var(--shadow-sm); }
        .faq-item summary {
            list-style: none; cursor: pointer;
            padding: 18px 0; font-weight: 700; color: var(--c-ink);
            display: flex; justify-content: space-between; align-items: center; gap: 16px;
        }
        .faq-item summary::-webkit-details-marker { display: none; }
        .faq-item summary::after {
            content: "+"; font-size: 1.5rem; font-weight: 400; color: var(--c-deep);
            transition: transform .2s ease;
        }
        .faq-item[open] summary::after { content: "−"; }
        .faq-item p { padding-bottom: 18px; margin: 0; color: var(--c-ink-2); }

        /* Contact */
        .contact-grid {
            display: grid; grid-template-columns: repeat(3, 1fr); gap: 18px;
        }
        .contact-card {
            background: #fff; border: 1px solid var(--c-border);
            border-radius: var(--r-lg); padding: 26px;
            display: flex; flex-direction: column; gap: 6px;
            transition: transform .2s ease, box-shadow .2s ease;
        }
        .contact-card:hover { transform: translateY(-3px); box-shadow: var(--shadow-md); }
        .contact-card__icon {
            width: 44px; height: 44px; border-radius: 12px;
            background: var(--grad-cta); color: #fff;
            display: inline-flex; align-items: center; justify-content: center;
            margin-bottom: 6px;
        }
        .contact-card__icon svg { width: 22px; height: 22px; }
        .contact-card strong { font-size: .85rem; text-transform: uppercase; letter-spacing: .05em; color: var(--c-muted); font-weight: 700; }
        .contact-card span   { font-size: 1.05rem; color: var(--c-ink); font-weight: 600; word-break: break-word; }

        @media (max-width: 800px) { .contact-grid { grid-template-columns: 1fr; } }

        /* Footer */
        footer {
            background: #0a1430; color: #cfd6e6;
            padding: 56px 0 24px;
        }
        .foot-grid {
            display: grid; grid-template-columns: 1.3fr 1fr 1fr; gap: 36px;
            margin-bottom: 36px;
        }
        footer h4 { color: #fff; font-size: 1rem; margin-bottom: 16px; }
        footer p { color: #aab3cc; }
        footer ul { display: grid; gap: 10px; list-style: none; }
        footer a { color: #cfd6e6; text-decoration: none; }
        footer a:hover { color: #fff; }
        .foot-brand { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .foot-brand img { width: 48px; height: 48px; border-radius: 50%; background: #fff; }
        .foot-brand strong { color: #fff; font-size: 1.05rem; }
        .foot-bottom {
            border-top: 1px solid rgba(255,255,255,.08);
            padding-top: 20px;
            display: flex; justify-content: space-between; gap: 16px; flex-wrap: wrap;
            font-size: .85rem; color: #8d96b3;
        }
        .foot-bottom__legal { display: flex; gap: 18px; flex-wrap: wrap; }
        .foot-bottom__legal a { color: #cfd6e6; text-decoration: none; }
        .foot-bottom__legal a:hover { color: #fff; text-decoration: underline; }
        @media (max-width: 800px) { .foot-grid { grid-template-columns: 1fr; gap: 24px; } }

        /* Reveal on scroll */
        .reveal { opacity: 0; transform: translateY(16px); transition: opacity .7s ease, transform .7s ease; }
        .reveal.is-in { opacity: 1; transform: none; }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
            .reveal { opacity: 1; transform: none; }
        }

        /* Section spacing tweak on small screens */
        @media (max-width: 720px) {
            section { padding: 64px 0; }
            .section-head { margin-bottom: 32px; }
        }
    </style>
</head>
<body>

<!-- Top Government Bar -->
<div class="gov-bar" role="region" aria-label="Government of India bar">
    <div class="container gov-bar__row">
        <div>
            <span class="gov-bar__pill"><span class="gov-bar__dot"></span> Official Mobile App – <?= e($site['org']) ?></span>
        </div>
        <div>
            <a href="https://mp.gov.in/" target="_blank" rel="noopener">mp.gov.in</a>
            &nbsp;|&nbsp;
            <a href="https://www.simhasthpmis.mp.gov.in/" target="_blank" rel="noopener">simhasthpmis.mp.gov.in</a>
        </div>
    </div>
</div>

<!-- Navigation -->
<header class="nav">
    <div class="container nav__row">
        <a href="#top" class="brand" aria-label="Simhasth PMIS Home">
            <img src="<?= e($site['app_icon']) ?>" alt="Simhasth PMIS App Logo – Ujjain Simhasth 2028" class="brand__logo" width="44" height="44" />
            <span class="brand__text">
                <span class="brand__name">Simhasth PMIS</span>
                <span class="brand__sub">Ujjain Simhasth 2028</span>
            </span>
        </a>
        <nav class="nav__links" id="navLinks" aria-label="Primary">
            <a href="#about">About</a>
            <a href="#features">Features</a>
            <a href="#tech">Technology</a>
            <a href="#preview">Preview</a>
            <a href="#contact">Contact</a>
            <a href="#download" class="nav__cta">Download App</a>
        </nav>
        <button class="nav__toggle" aria-expanded="false" aria-controls="navLinks" aria-label="Toggle menu" id="navToggle">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<main id="top">

<!-- HERO -->
<section class="hero" id="hero" aria-labelledby="heroTitle">
    <div class="container hero__grid">
        <div class="hero__copy reveal">
            <span class="pill"><span class="pill__dot"></span> Launching for Simhasth 2028</span>
            <h1 id="heroTitle">
                <span class="grad-text">Simhasth PMIS</span><br />
                Project Monitoring,<br />Reimagined for <?= e($site['event_year']) ?>.
            </h1>
            <p class="hero__lead"><?= e($site['description']) ?></p>

            <div class="badges" aria-label="Key qualities">
                <span class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Government-Grade Security</span>
                <span class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Offline-First</span>
                <span class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Android &amp; iOS</span>
                <span class="badge"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg> Free for Officers</span>
            </div>

            <div class="downloads" id="download">
                <a href="<?= e($site['play_url']) ?>" class="store-btn store-btn--android" target="_blank" rel="noopener" aria-label="Download Simhasth PMIS on Google Play">
                    <svg viewBox="0 0 512 512" aria-hidden="true">
                        <path fill="#fff" d="M325.3 234.3 104.6 13.6l280.5 161.6-59.8 59.1zM47 0C34 6.8 25.3 19.2 25.3 35.3v441.3c0 16.1 8.7 28.5 21.7 35.3l256.6-256.5L47 0zm425.2 225.7-58.7-34L344.9 256l68.5 64.3 60-34.3c18-14.3 18-46 0-60.3zM104.6 498.4l280.5-161.6-59.8-59.2L104.6 498.4z"/>
                    </svg>
                    <span class="store-btn__t">
                        <span class="store-btn__sm">GET IT ON</span>
                        <span class="store-btn__lg">Google Play</span>
                    </span>
                </a>
                <a href="<?= e($site['app_store']) ?>" class="store-btn store-btn--ios" target="_blank" rel="noopener" aria-label="Download Simhasth PMIS on the App Store">
                    <svg viewBox="0 0 384 512" aria-hidden="true">
                        <path fill="#fff" d="M318.7 268c-.4-49.3 22-86.6 67.1-114.1-25.2-36.1-63.2-55.9-113.4-59.8-47.5-3.8-99.4 27.8-118.4 27.8-20 0-65.9-26.5-102.1-25.8C28.5 96.7-19.2 162-1 247c9.1 42.3 24.3 78.4 45.6 108.3 19.6 27.6 45.1 65.4 78.4 64.2 32.2-1.3 44.4-20.6 83.4-20.6 38.8 0 50.1 20.6 84.4 20 35.1-.6 57-26.6 76.5-54.4 12.5-17.7 22-37.2 28.7-58.1-77.4-29.5-77.3-118.2-77.3-118.4zM236.4 65.3C257.3 41 274 7.4 270.4 0c-31.9 1.3-67.9 21.6-89.5 49.4-19.4 23.5-37.3 56.9-32.5 89.2 34.4 2.6 67.7-19 88-73.3z"/>
                    </svg>
                    <span class="store-btn__t">
                        <span class="store-btn__sm">Download on the</span>
                        <span class="store-btn__lg">App Store</span>
                    </span>
                </a>
            </div>

            <div class="hero__meta" aria-label="App highlights">
                <div class="meta__item"><strong>2</strong><span>Platforms · iOS &amp; Android</span></div>
                <div class="meta__item"><strong>100%</strong><span>Offline-Ready Field Updates</span></div>
                <div class="meta__item"><strong>v<?= e($site['version']) ?></strong><span>Latest Release</span></div>
            </div>
        </div>

        <div class="hero__visual reveal" aria-hidden="false">
            <div class="hero__halo" aria-hidden="true"></div>
            <div class="phone" aria-label="Animated preview of the Simhasth PMIS mobile app">
                <div class="phone__screen" id="phoneScreen" role="region" aria-live="polite" aria-label="App screen carousel">
                    <?php foreach ($screens as $i => $s): ?>
                        <img
                            src="<?= e($s['src']) ?>"
                            alt="Simhasth PMIS app – <?= e($s['label']) ?> screen"
                            class="phone__slide <?= $i === 0 ? 'is-active' : '' ?>"
                            data-label="<?= e($s['label']) ?>"
                            loading="<?= $i === 0 ? 'eager' : 'lazy' ?>"
                            <?= $i === 0 ? 'fetchpriority="high"' : '' ?>
                        />
                    <?php endforeach; ?>
                </div>
                <div class="phone__caption" id="phoneCaption" aria-hidden="true"><?= e($screens[0]['label']) ?></div>
                <div class="phone__dots" id="phoneDots" role="tablist" aria-label="Choose app screen">
                    <?php foreach ($screens as $i => $s): ?>
                        <button
                            type="button"
                            class="<?= $i === 0 ? 'is-active' : '' ?>"
                            data-idx="<?= $i ?>"
                            role="tab"
                            aria-selected="<?= $i === 0 ? 'true' : 'false' ?>"
                            aria-label="Show <?= e($s['label']) ?> screen"
                        ></button>
                    <?php endforeach; ?>
                </div>
            </div>
            <div class="hero__icon-float" aria-hidden="true">
                <img src="<?= e($site['app_icon']) ?>" alt="" />
            </div>
        </div>
    </div>
</section>

<!-- ABOUT -->
<section class="about" id="about" aria-labelledby="aboutTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> About the App</span>
            <h2 id="aboutTitle">A High-Impact Mobile Application for Simhastha Ujjain <?= e($site['event_year']) ?></h2>
            <p>Built by the Government of Madhya Pradesh to bring every department, project, milestone and field officer onto a single, secure, real-time monitoring platform.</p>
        </div>

        <div class="about__grid">
            <div class="reveal">
                <blockquote class="about__quote">
                    “<?= e($site['description']) ?>”
                </blockquote>
                <p style="margin-top:18px;">
                    Simhasth PMIS unifies <strong>planning, monitoring and reporting</strong> for every project linked to Ujjain Simhasth <?= e($site['event_year']) ?> — from infrastructure and sanitation to security, transport, ghats, accommodations and citizen services. Every update is geo-tagged, timestamped, role-verified and instantly visible to the right officer, anywhere in Madhya Pradesh.
                </p>

                <div class="about__stats">
                    <div class="stat"><strong>1 App</strong><span>For every Simhasth project &amp; department</span></div>
                    <div class="stat"><strong>2 Platforms</strong><span>Android &amp; iOS · one codebase</span></div>
                    <div class="stat"><strong>0 Downtime</strong><span>Offline-first by design</span></div>
                    <div class="stat"><strong>360°</strong><span>Project visibility for leadership</span></div>
                </div>
            </div>

            <div class="about__visual reveal" aria-hidden="false">
                <h3>Why Simhasth PMIS?</h3>
                <p>Ujjain Simhasth is one of the largest religious congregations on Earth. Delivering it demands a digital backbone built for scale, security and speed.</p>
                <ul>
                    <li>Real-time project visibility for senior leadership</li>
                    <li>Field-friendly tools that work without internet</li>
                    <li>One secure source of truth across departments</li>
                    <li>Audit-grade logs for every action &amp; approval</li>
                    <li>Built on modern, scalable, maintainable architecture</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<!-- FEATURES -->
<section id="features" aria-labelledby="featuresTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> Key Features</span>
            <h2 id="featuresTitle">Everything Officers Need, In One App</h2>
            <p>Crafted with field officers, engineers and decision-makers in mind — Simhasth PMIS combines security, speed and simplicity.</p>
        </div>

        <div class="features-grid">
            <?php foreach ($features as $f): ?>
                <article class="feature reveal" aria-label="<?= e($f['title']) ?>">
                    <div class="feature__icon" aria-hidden="true"><?= feature_icon($f['icon']) ?></div>
                    <h3><?= e($f['title']) ?></h3>
                    <p><?= e($f['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- TECH STACK -->
<section class="tech" id="tech" aria-labelledby="techTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> Technology Stack</span>
            <h2 id="techTitle">Built on Kotlin Multiplatform, Compose &amp; SwiftUI</h2>
            <p>Simhasth PMIS leverages <strong>Kotlin Multiplatform (KMP)</strong> to share business logic across Android and iOS, while using <strong>Kotlin</strong> for native Android experiences and <strong>SwiftUI</strong> for native iOS experiences. This approach combines code reusability with platform-specific performance and user experience, creating a scalable solution for Simhasth <?= e($site['event_year']) ?>.</p>
        </div>

        <div class="tech-hero reveal" aria-label="Primary technologies">
            <span class="tech-chip tech-chip--primary">Kotlin Multiplatform</span>
            <span class="tech-chip tech-chip--primary">Compose Multiplatform</span>
            <span class="tech-chip tech-chip--primary">SwiftUI</span>
        </div>

        <div class="tech-grid">
            <?php foreach ($tech_stack as $t): ?>
                <div class="tech-card reveal">
                    <strong><?= e($t['name']) ?></strong>
                    <span><?= e($t['desc']) ?></span>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- PREVIEW / SCREENSHOTS -->
<section id="preview" aria-labelledby="previewTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> App Preview</span>
            <h2 id="previewTitle">A Clean, Government-Grade Experience</h2>
            <p>A preview of the Simhasth PMIS interface, built to be fast, accessible, and easy to use.</p>
        </div>

        <div class="preview-intro">
            <div class="reveal">
                <h3 style="font-size:1.4rem;">Designed for Officers in the Field</h3>
                <p>Every screen of Simhasth PMIS is built around the daily reality of a government officer — quick logins, large tap targets, clear status indicators and content that loads even on low-bandwidth connections.</p>
            </div>
            <div class="reveal">
                <ul class="preview-list">
                    <li>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Branded welcome</strong> with Government of Madhya Pradesh identity &amp; Simhasth 2028 visuals.</span>
                    </li>
                    <li>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Personalized dashboard</strong> with live project counts and sanctioned amounts.</span>
                    </li>
                    <li>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Real-time progress tracking</strong> with actual vs expected percentages per project.</span>
                    </li>
                    <li>
                        <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                        <span><strong>Milestone &amp; KPI drill-down</strong> with planned dates and visual progress bars.</span>
                    </li>
                </ul>
            </div>
        </div>

        <div class="gallery" aria-label="Simhasth PMIS app screen gallery">
            <?php foreach ($screens as $i => $s): ?>
                <figure class="gallery__item reveal" aria-label="<?= e($s['label']) ?>">
                    <!-- <span class="gallery__step">STEP <?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span> -->
                    <div class="gallery__frame">
                        <img src="<?= e($s['src']) ?>" alt="Simhasth PMIS – <?= e($s['label']) ?> screen" loading="lazy" />
                    </div>
                    <figcaption class="gallery__label">
                        <?= e($s['label']) ?>
                        <small><?= e($s['desc']) ?></small>
                    </figcaption>
                </figure>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php /* ------------------------------------------------------------------
   UPCOMING FEATURES / ROADMAP — temporarily hidden.
   Uncomment the block below to re-enable. The $upcoming data array and
   the .upcoming / .upcoming-grid / .upcoming-item CSS are left intact
   above so re-enabling is a single edit. ------------------------------ */ ?>
<?php /*
<!-- UPCOMING -->
<section class="upcoming" id="upcoming" aria-labelledby="upcomingTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> Roadmap</span>
            <h2 id="upcomingTitle">Upcoming Features &amp; Innovations</h2>
            <p>Simhasth PMIS is built for continuous evolution. Here is a glimpse of what is coming next.</p>
        </div>

        <div class="upcoming-grid">
            <?php foreach ($upcoming as $i => $item): ?>
                <div class="upcoming-item reveal">
                    <span class="upcoming-item__num"><?= str_pad((string)($i + 1), 2, '0', STR_PAD_LEFT) ?></span>
                    <p><?= e($item) ?></p>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
*/ ?>

<!-- CTA STRIP -->
<section id="download-cta" aria-label="Download Simhasth PMIS">
    <div class="container">
        <div class="cta reveal">
            <div style="position:relative; z-index:1;">
                <h2>Download Simhasth PMIS Today</h2>
                <p>Get the official Ujjain Simhasth <?= e($site['event_year']) ?> Project Monitoring app on your device and stay connected to every project, milestone and update — anywhere in Madhya Pradesh.</p>
            </div>
            <div class="downloads">
                <a href="<?= e($site['play_url']) ?>" class="store-btn store-btn--android" target="_blank" rel="noopener" aria-label="Download Simhasth PMIS on Google Play">
                    <svg viewBox="0 0 512 512" aria-hidden="true">
                        <path fill="#fff" d="M325.3 234.3 104.6 13.6l280.5 161.6-59.8 59.1zM47 0C34 6.8 25.3 19.2 25.3 35.3v441.3c0 16.1 8.7 28.5 21.7 35.3l256.6-256.5L47 0zm425.2 225.7-58.7-34L344.9 256l68.5 64.3 60-34.3c18-14.3 18-46 0-60.3zM104.6 498.4l280.5-161.6-59.8-59.2L104.6 498.4z"/>
                    </svg>
                    <span class="store-btn__t">
                        <span class="store-btn__sm">GET IT ON</span>
                        <span class="store-btn__lg">Google Play</span>
                    </span>
                </a>
                <a href="<?= e($site['app_store']) ?>" class="store-btn store-btn--ios" target="_blank" rel="noopener" aria-label="Download Simhasth PMIS on the App Store">
                    <svg viewBox="0 0 384 512" aria-hidden="true">
                        <path fill="#fff" d="M318.7 268c-.4-49.3 22-86.6 67.1-114.1-25.2-36.1-63.2-55.9-113.4-59.8-47.5-3.8-99.4 27.8-118.4 27.8-20 0-65.9-26.5-102.1-25.8C28.5 96.7-19.2 162-1 247c9.1 42.3 24.3 78.4 45.6 108.3 19.6 27.6 45.1 65.4 78.4 64.2 32.2-1.3 44.4-20.6 83.4-20.6 38.8 0 50.1 20.6 84.4 20 35.1-.6 57-26.6 76.5-54.4 12.5-17.7 22-37.2 28.7-58.1-77.4-29.5-77.3-118.2-77.3-118.4zM236.4 65.3C257.3 41 274 7.4 270.4 0c-31.9 1.3-67.9 21.6-89.5 49.4-19.4 23.5-37.3 56.9-32.5 89.2 34.4 2.6 67.7-19 88-73.3z"/>
                    </svg>
                    <span class="store-btn__t">
                        <span class="store-btn__sm">Download on the</span>
                        <span class="store-btn__lg">App Store</span>
                    </span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- FAQ -->
<section id="faq" aria-labelledby="faqTitle">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> FAQs</span>
            <h2 id="faqTitle">Frequently Asked Questions</h2>
            <p>Quick answers about the Simhasth PMIS mobile app — for officers and departments.</p>
        </div>

        <div class="faq-list">
            <?php foreach ($faqs as $i => $f): ?>
                <details class="faq-item reveal" <?= $i === 0 ? 'open' : '' ?>>
                    <summary><?= e($f['q']) ?></summary>
                    <p><?= e($f['a']) ?></p>
                </details>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CONTACT -->
<section id="contact" aria-labelledby="contactTitle" style="background:#fff; border-top:1px solid var(--c-border);">
    <div class="container">
        <div class="section-head reveal">
            <span class="pill"><span class="pill__dot"></span> Contact</span>
            <h2 id="contactTitle">Get in Touch</h2>
            <p>For technical support, access requests or partnership queries related to Simhasth PMIS.</p>
        </div>

        <div class="contact-grid">
            <div class="contact-card reveal">
                <div class="contact-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h16v16H4z"/><polyline points="22,6 12,13 2,6"/></svg>
                </div>
                <strong>Email</strong>
                <span><a href="mailto:<?= e($site['email']) ?>"><?= e($site['email']) ?></a></span>
            </div>
            <div class="contact-card reveal">
                <div class="contact-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.12.81.3 1.6.54 2.36a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.72-1.11a2 2 0 0 1 2.11-.45c.76.24 1.55.42 2.36.54A2 2 0 0 1 22 16.92z"/></svg>
                </div>
                <strong>Helpdesk</strong>
                <span><a href="tel:<?= e($site['phone_raw']) ?>"><?= e($site['phone']) ?></a></span>
            </div>
            <div class="contact-card reveal">
                <div class="contact-card__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                </div>
                <strong>Office</strong>
                <span>
                    <a href="https://www.google.com/maps/search/?api=1&query=<?= e(urlencode($site['address'])) ?>" target="_blank" rel="noopener">
                        <?= e($site['address']) ?>
                    </a>
                </span>
            </div>
        </div>
    </div>
</section>

</main>

<!-- FOOTER -->
<footer role="contentinfo">
    <div class="container">
        <div class="foot-grid">
            <div>
                <div class="foot-brand">
                    <img src="<?= e($site['app_icon']) ?>" alt="Simhasth PMIS logo" width="48" height="48" />
                    <div>
                        <strong><?= e($site['full_name']) ?></strong><br />
                        <span style="font-size:.85rem; color:#aab3cc;"><?= e($site['tagline']) ?></span>
                    </div>
                </div>
                <p>An initiative of the <?= e($site['org']) ?>, delivered by <?= e($site['department']) ?>, to power the world-class delivery of Ujjain Simhasth <?= e($site['event_year']) ?>.</p>
            </div>

            <div>
                <h4>Quick Links</h4>
                <ul>
                    <li><a href="#about">About Simhasth PMIS</a></li>
                    <li><a href="#features">Key Features</a></li>
                    <li><a href="#tech">Technology Stack</a></li>
                    <li><a href="#preview">App Preview</a></li>
                    <li><a href="#faq">FAQs</a></li>
                    <li><a href="<?= e($site['privacy_url']) ?>" target="_blank" rel="noopener">Privacy Policy</a></li>
                </ul>
            </div>

            <div>
                <h4>Download</h4>
                <ul>
                    <li><a href="<?= e($site['play_url']) ?>" target="_blank" rel="noopener">Google Play (Android)</a></li>
                    <li><a href="<?= e($site['app_store']) ?>" target="_blank" rel="noopener">Apple App Store (iOS)</a></li>
                </ul>
                <h4 style="margin-top:20px;">Government</h4>
                <ul>
                    <li><a href="https://mp.gov.in/" target="_blank" rel="noopener">mp.gov.in</a></li>
                    <li><a href="https://www.simhasthpmis.mp.gov.in/" target="_blank" rel="noopener">simhasthpmis.mp.gov.in</a></li>
                </ul>
            </div>
        </div>

        <div class="foot-bottom">
            <div>© <?= date('Y') ?> <?= e($site['org']) ?> · <?= e($site['department']) ?>. All rights reserved.</div>
            <div class="foot-bottom__legal">
                <a href="<?= e($site['privacy_url']) ?>" target="_blank" rel="noopener">Privacy Policy</a>
                <span>Designed for Ujjain Simhasth <?= e($site['event_year']) ?></span>
            </div>
        </div>
    </div>
</footer>

<script>
    // Mobile nav toggle
    (function () {
        var btn = document.getElementById('navToggle');
        var links = document.getElementById('navLinks');
        if (!btn || !links) return;
        btn.addEventListener('click', function () {
            var open = links.classList.toggle('is-open');
            btn.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
        links.querySelectorAll('a').forEach(function (a) {
            a.addEventListener('click', function () {
                links.classList.remove('is-open');
                btn.setAttribute('aria-expanded', 'false');
            });
        });
    })();

    // Phone screen slideshow (animated app preview)
    (function () {
        var screen  = document.getElementById('phoneScreen');
        var caption = document.getElementById('phoneCaption');
        var dotsEl  = document.getElementById('phoneDots');
        if (!screen) return;
        var slides = Array.prototype.slice.call(screen.querySelectorAll('.phone__slide'));
        var dots   = dotsEl ? Array.prototype.slice.call(dotsEl.querySelectorAll('button')) : [];
        if (slides.length < 2) return;

        var idx = 0;
        var interval = null;
        var DELAY = 3200;
        var paused = false;
        var reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function show(next) {
            if (next === idx) return;
            slides[idx].classList.remove('is-active');
            dots[idx] && dots[idx].classList.remove('is-active');
            dots[idx] && dots[idx].setAttribute('aria-selected', 'false');
            idx = (next + slides.length) % slides.length;
            slides[idx].classList.add('is-active');
            dots[idx] && dots[idx].classList.add('is-active');
            dots[idx] && dots[idx].setAttribute('aria-selected', 'true');
            if (caption) {
                caption.textContent = slides[idx].getAttribute('data-label') || '';
            }
        }

        function tick() { if (!paused) show(idx + 1); }
        function start() { if (interval || reduced) return; interval = setInterval(tick, DELAY); }
        function stop()  { if (interval) { clearInterval(interval); interval = null; } }

        dots.forEach(function (b) {
            b.addEventListener('click', function () {
                show(parseInt(b.getAttribute('data-idx'), 10) || 0);
                stop(); start();
            });
        });

        var hover = screen.parentNode;
        if (hover) {
            hover.addEventListener('mouseenter', function () { paused = true; });
            hover.addEventListener('mouseleave', function () { paused = false; });
        }

        if ('IntersectionObserver' in window) {
            var vio = new IntersectionObserver(function (entries) {
                entries.forEach(function (e) { e.isIntersecting ? start() : stop(); });
            }, { threshold: 0.25 });
            vio.observe(screen);
        } else {
            start();
        }
    })();

    // Reveal on scroll
    (function () {
        var els = document.querySelectorAll('.reveal');
        if (!('IntersectionObserver' in window)) {
            els.forEach(function (el) { el.classList.add('is-in'); });
            return;
        }
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) {
                if (e.isIntersecting) {
                    e.target.classList.add('is-in');
                    io.unobserve(e.target);
                }
            });
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });
        els.forEach(function (el) { io.observe(el); });
    })();
</script>

</body>
</html>
