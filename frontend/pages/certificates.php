<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap/init.php';
require_once dirname(__DIR__, 2) . '/functions.php';

$pageModel = new \App\Models\PortfolioPageModel();
$publicSiteSettings = $pageModel->settings();
$isPublicModuleEnabled = static fn (string $key, bool $default = true): bool => $pageModel->moduleEnabled($publicSiteSettings, $key, $default);
$frontendAssetBaseUrl = app_url('assets');
$frontendApiBaseUrl = app_url('api');
$frontendAdminUrl = app_url('admin-panel/auth/login.php');
$frontendSiteBaseUrl = app_url();
$frontendDefaultResumeUrl = app_url('resume/Yogesh_mishra.pdf');
$certificates = portfolio_repository()->getPublicCertificates(100);

include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-primary font-semibold">Credentials</p>
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold mt-2">All <span class="gradient-text">Certificates</span></h1>
                    <p class="text-gray-400 mt-4 max-w-2xl">A complete list of certificates, courses, and verified achievements.</p>
                </div>
                <a href="<?= htmlspecialchars(app_url('#certificates'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center">
                    <i class="fas fa-arrow-left mr-2"></i>Back Home
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                <?php if ($certificates === []): ?>
                    <div class="glass-card p-8 text-center text-gray-400 md:col-span-2 xl:col-span-3">Certificates will appear here once they are published.</div>
                <?php endif; ?>
                <?php foreach ($certificates as $certificate): ?>
                    <a href="<?= htmlspecialchars(app_url('certificate-detail.php?slug=' . rawurlencode((string) $certificate['slug'])), ENT_QUOTES, 'UTF-8') ?>" class="glass-card overflow-hidden group">
                        <img src="<?= htmlspecialchars((string) ($certificate['image_url'] ?: 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=900&q=80'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $certificate['title'], ENT_QUOTES, 'UTF-8') ?>" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="p-6">
                            <p class="text-primary text-sm font-semibold"><?= htmlspecialchars((string) $certificate['issuer'], ENT_QUOTES, 'UTF-8') ?></p>
                            <h2 class="mt-2 text-xl font-semibold text-white"><?= htmlspecialchars((string) $certificate['title'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="mt-3 text-sm leading-6 text-gray-400"><?= htmlspecialchars((string) $certificate['description'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
