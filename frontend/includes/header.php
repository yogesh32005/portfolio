<?php

declare(strict_types=1);

$headerSettings = isset($publicSiteSettings) && is_array($publicSiteSettings) ? $publicSiteSettings : [];
$brandName = trim((string) ($headerSettings['brand_name'] ?? 'Yogesh Mishra'));
$siteTitle = trim((string) ($headerSettings['site_title'] ?? ($brandName . ' - Web Developer Portfolio')));
$metaDescription = trim((string) ($headerSettings['meta_description'] ?? 'Portfolio website and admin dashboard.'));
$metaKeywords = trim((string) ($headerSettings['meta_keywords'] ?? 'portfolio, php, mysql, web developer'));
$logoUrl = trim((string) ($headerSettings['logo_url'] ?? ''));
$faviconUrl = trim((string) ($headerSettings['favicon_url'] ?? ''));
$brandInitial = strtoupper((function_exists('mb_substr') ? mb_substr($brandName, 0, 1) : substr($brandName, 0, 1)) ?: 'Y');
$moduleEnabled = $isPublicModuleEnabled ?? static fn(string $key, bool $default = true): bool => $default;
$frontendAssetBaseUrl = $frontendAssetBaseUrl ?? './assets';
$frontendApiBaseUrl = rtrim((string) ($frontendApiBaseUrl ?? '../api'), '/');
$frontendAdminUrl = $frontendAdminUrl ?? '../admin-panel/auth/login.php';
$frontendSiteBaseUrl = $frontendSiteBaseUrl ?? '..';
$frontendDefaultResumeUrl = $frontendDefaultResumeUrl ?? '../resume/Yogesh_mishra.pdf';
$sectionHrefPrefix = !empty($frontendIsHomePage) ? '' : rtrim((string) $frontendSiteBaseUrl, '/') . '/';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title><?= htmlspecialchars($siteTitle, ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="<?= htmlspecialchars($metaDescription, ENT_QUOTES, 'UTF-8') ?>">
    <meta name="keywords" content="<?= htmlspecialchars($metaKeywords, ENT_QUOTES, 'UTF-8') ?>">
    <?php if ($faviconUrl !== ''): ?>
        <link rel="icon" href="<?= htmlspecialchars($faviconUrl, ENT_QUOTES, 'UTF-8') ?>">
    <?php endif; ?>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700;800&display=swap"
        rel="stylesheet" />
    <script>
        window.PORTFOLIO_API_BASE = <?= json_encode($frontendApiBaseUrl, JSON_UNESCAPED_SLASHES) ?>;
        window.PORTFOLIO_ASSET_BASE = <?= json_encode($frontendAssetBaseUrl, JSON_UNESCAPED_SLASHES) ?>;
        window.PORTFOLIO_SITE_BASE = <?= json_encode($frontendSiteBaseUrl, JSON_UNESCAPED_SLASHES) ?>;
        window.PORTFOLIO_DEFAULT_RESUME_URL = <?= json_encode($frontendDefaultResumeUrl, JSON_UNESCAPED_SLASHES) ?>;
        window.PORTFOLIO_DEFAULT_HERO_IMAGE = <?= json_encode($frontendAssetBaseUrl . '/images/hero-image.jpg', JSON_UNESCAPED_SLASHES) ?>;

        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: '#14b8a6',
                        secondary: '#6366f1',
                        accent: '#f59e0b',
                        dark: '#07111f',
                        light: '#f8fafc'
                    }
                }
            }
        }
    </script>
    <link rel="stylesheet" href="<?= htmlspecialchars($frontendAssetBaseUrl, ENT_QUOTES, 'UTF-8') ?>/css/style.css">
</head>

<body class="font-sans antialiased">
    <nav id="navbar" class="navbar fixed top-0 w-full z-50 py-4">
        <div class="container mx-auto px-6">
            <div class="flex justify-between items-center">
                <div class="flex items-center space-x-3">
                    <?php if ($logoUrl !== ''): ?>
                        <img src="<?= htmlspecialchars($logoUrl, ENT_QUOTES, 'UTF-8') ?>"
                            alt="<?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?>"
                            class="h-10 w-10 rounded-full object-cover ring-2 ring-primary/40">
                    <?php else: ?>
                        <div
                            class="w-10 h-10 bg-gradient-to-br from-primary to-secondary rounded-full flex items-center justify-center">
                            <span id="brand-initial"
                                class="text-white font-bold text-lg"><?= htmlspecialchars($brandInitial, ENT_QUOTES, 'UTF-8') ?></span>
                        </div>
                    <?php endif; ?>
                    <h1 id="brand-name" class="logo-name text-2xl font-bold gradient-text">
                        <?= htmlspecialchars($brandName, ENT_QUOTES, 'UTF-8') ?></h1>
                </div>

                <ul class="hidden lg:flex items-center space-x-1">
                    <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#home', ENT_QUOTES, 'UTF-8') ?>" class="nav-link active">Home</a></li>
                    <?php if ($moduleEnabled('enable_about_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#about', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">About</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_skills_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#skills', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Skills</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_projects_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#projects', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Projects</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_certificates_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#certificates', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Certificates</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_testimonials_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#testimonials', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Testimonials</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_blog_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#blog', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Blog</a></li>
                    <?php endif; ?>
                    <?php if ($moduleEnabled('enable_contact_module')): ?>
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#contact', ENT_QUOTES, 'UTF-8') ?>" class="nav-link">Contact</a></li>
                    <?php endif; ?>
                    <!-- <li><a href="<?= htmlspecialchars($frontendAdminUrl, ENT_QUOTES, 'UTF-8') ?>"
                            class="nav-link bg-accent text-white ml-4">Admin</a></li> -->
                </ul>

                <button id="menu-toggle" class="lg:hidden text-2xl focus:outline-none">
                    <div class="w-6 h-6 flex flex-col justify-center space-y-1">
                        <span class="w-full h-0.5 bg-white transition-all duration-300" id="bar1"></span>
                        <span class="w-full h-0.5 bg-white transition-all duration-300" id="bar2"></span>
                        <span class="w-full h-0.5 bg-white transition-all duration-300" id="bar3"></span>
                    </div>
                </button>
            </div>

            <div id="mobile-menu" class="lg:hidden mt-4 hidden">
                <div class="glass-card p-6 rounded-2xl">
                    <ul class="space-y-4">
                        <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#home', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center active">Home</a></li>
                        <?php if ($moduleEnabled('enable_about_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#about', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">About</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_skills_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#skills', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Skills</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_projects_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#projects', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Projects</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_certificates_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#certificates', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Certificates</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_testimonials_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#testimonials', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Testimonials</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_blog_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#blog', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Blog</a></li>
                        <?php endif; ?>
                        <?php if ($moduleEnabled('enable_contact_module')): ?>
                            <li><a href="<?= htmlspecialchars($sectionHrefPrefix . '#contact', ENT_QUOTES, 'UTF-8') ?>" class="nav-link block text-center">Contact</a></li>
                        <?php endif; ?>
                        <!-- <li><a href="<?= htmlspecialchars($frontendAdminUrl, ENT_QUOTES, 'UTF-8') ?>"
                                class="nav-link block text-center bg-accent text-white">Admin</a></li> -->
                    </ul>
                </div>
            </div>
        </div>
    </nav>
