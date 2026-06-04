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
$project = portfolio_repository()->findPublicProjectBySlug((string) ($_GET['slug'] ?? ''));

include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$project): ?>
                <div class="glass-card p-10 text-center">
                    <h1 class="text-3xl font-bold text-white">Project not found</h1>
                    <a href="<?= htmlspecialchars(app_url('projects.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View Projects</a>
                </div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('projects.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary">
                    <i class="fas fa-arrow-left mr-2"></i>All Projects
                </a>
                <div class="grid gap-8 lg:grid-cols-[1.15fr_0.85fr] lg:items-start">
                    <div class="overflow-hidden rounded-3xl border border-white/10 bg-white/5">
                        <img src="<?= htmlspecialchars((string) ($project['image_url'] ?: 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1400&q=80'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $project['title'], ENT_QUOTES, 'UTF-8') ?>" class="w-full object-cover max-h-[620px]">
                    </div>
                    <article class="glass-card p-6 lg:p-8">
                        <p class="text-primary font-semibold"><?= htmlspecialchars((string) ($project['category'] ?? 'Project'), ENT_QUOTES, 'UTF-8') ?></p>
                        <h1 class="mt-3 text-3xl sm:text-4xl font-bold text-white"><?= htmlspecialchars((string) $project['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="mt-5 text-gray-300 leading-7"><?= nl2br(htmlspecialchars((string) ($project['full_description'] ?: $project['description']), ENT_QUOTES, 'UTF-8')) ?></p>
                        <?php if (!empty($project['technologies'])): ?>
                            <div class="mt-6 flex flex-wrap gap-2">
                                <?php foreach ($project['technologies'] as $technology): ?>
                                    <span class="rounded-full bg-primary/20 px-3 py-1 text-sm text-primary"><?= htmlspecialchars((string) $technology, ENT_QUOTES, 'UTF-8') ?></span>
                                <?php endforeach; ?>
                            </div>
                        <?php endif; ?>
                        <div class="mt-8 flex flex-wrap gap-3">
                            <?php if (!empty($project['project_url'])): ?>
                                <a href="<?= htmlspecialchars((string) $project['project_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-primary inline-flex items-center">
                                    <i class="fas fa-up-right-from-square mr-2"></i>Live Demo
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($project['github_url'])): ?>
                                <a href="<?= htmlspecialchars((string) $project['github_url'], ENT_QUOTES, 'UTF-8') ?>" target="_blank" rel="noopener noreferrer" class="btn-secondary inline-flex items-center">
                                    <i class="fab fa-github mr-2"></i>Source Code
                                </a>
                            <?php endif; ?>
                        </div>
                    </article>
                </div>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
