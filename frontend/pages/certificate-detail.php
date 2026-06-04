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
$certificate = portfolio_repository()->findPublicCertificateBySlug((string) ($_GET['slug'] ?? ''));

include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$certificate): ?>
                <div class="glass-card p-10 text-center">
                    <h1 class="text-3xl font-bold text-white">Certificate not found</h1>
                    <a href="<?= htmlspecialchars(app_url('certificates.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View Certificates</a>
                </div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('certificates.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>All Certificates
                </a>
                <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-start">
                    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">
                        <img src="<?= htmlspecialchars((string) ($certificate['image_url'] ?: 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1400&q=80'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $certificate['title'], ENT_QUOTES, 'UTF-8') ?>" class="w-full object-contain bg-gray-950 max-h-[760px]">
                    </div>
                    <article class="glass-card p-6 lg:p-8">
                        <p class="text-primary font-semibold"><?= htmlspecialchars((string) $certificate['issuer'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white"><?= htmlspecialchars((string) $certificate['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="mt-5 text-gray-300 leading-7"><?= nl2br(htmlspecialchars((string) ($certificate['full_description'] ?: $certificate['description']), ENT_QUOTES, 'UTF-8')) ?></p>
                        <dl class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">
                            <div class="rounded-2xl bg-gray-900/70 p-4"><dt class="text-sm text-gray-500">Issued</dt><dd class="text-white"><?= htmlspecialchars((string) ($certificate['issue_date'] ?: 'Not specified'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                            <div class="rounded-2xl bg-gray-900/70 p-4"><dt class="text-sm text-gray-500">Credential ID</dt><dd class="text-white"><?= htmlspecialchars((string) ($certificate['credential_id'] ?: 'Not specified'), ENT_QUOTES, 'UTF-8') ?></dd></div>
                        </dl>
                        <?php if (!empty($certificate['skills'])): ?>
                            <div class="mt-6 flex flex-wrap gap-2">
                                <?php foreach ($certificate['skills'] as $skill): ?>
                                    <span class="rounded-full bg-accent/20 px-3 py-1 text-sm text-accent"><?= htmlspecialchars((string) $skill, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <?php if (!empty($certificate['certificate_url'])): ?>
                            <a href="<?= htmlspecialchars((string) $certificate['certificate_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-primary mt-8 inline-flex items-center">
                                <i class="fas fa-up-right-from-square mr-2"></i>Verify Certificate
                            </a>
                        <?php endif; ?>
                    </article>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
