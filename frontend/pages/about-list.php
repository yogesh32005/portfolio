<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$repository = portfolio_repository();
$settings = $repository->getSiteSettings();
$profile = $repository->getPrimaryProfile();
$timeline = $repository->getAboutTimeline();
$skills = $repository->getSkillsByCategory();
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-primary font-semibold">About Me</p>
                    <h1 class="mt-2 text-4xl sm:text-5xl lg:text-6xl font-bold">My <span class="gradient-text">Journey</span></h1>
                    <p class="mt-4 max-w-3xl text-gray-300"><?= htmlspecialchars((string) ($settings['about_text'] ?? $profile['bio'] ?? 'I build practical, polished web experiences.'), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mt-3 max-w-3xl text-gray-400"><?= htmlspecialchars((string) ($settings['about_secondary_text'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p>
                </div>
                <a href="<?= htmlspecialchars(app_url('#about'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center"><i class="fas fa-arrow-left mr-2"></i>Back Home</a>
            </div>
            <div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="space-y-5">
                    <?php foreach ($timeline as $item): ?>
                        <a href="<?= htmlspecialchars(app_url('about-detail.php?id=' . (int) $item['id']), ENT_QUOTES, 'UTF-8') ?>" class="glass-card block p-6"><p class="text-sm text-primary"><?= htmlspecialchars((string) $item['period_label'], ENT_QUOTES, 'UTF-8') ?></p><h2 class="mt-2 text-xl font-semibold text-white"><?= htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8') ?></h2><p class="mt-3 leading-7 text-gray-300"><?= htmlspecialchars((string) $item['description'], ENT_QUOTES, 'UTF-8') ?></p></a>
                    <?php endforeach; ?>
                </div>
                <div class="glass-card p-6">
                    <h2 class="mb-5 text-2xl font-bold gradient-text">Tech Snapshot</h2>
                    <div class="grid grid-cols-2 gap-4">
                        <?php foreach (array_slice($skills['technical'] ?? [], 0, 8) as $skill): ?>
                            <a href="<?= htmlspecialchars(app_url('skill-detail.php?id=' . (int) $skill['id']), ENT_QUOTES, 'UTF-8') ?>" class="rounded-2xl bg-gray-900/70 p-4 text-center"><i class="<?= htmlspecialchars((string) ($skill['icon_class'] ?: 'fas fa-code'), ENT_QUOTES, 'UTF-8') ?> text-2xl text-primary"></i><p class="mt-2 text-sm text-gray-300"><?= htmlspecialchars((string) $skill['name'], ENT_QUOTES, 'UTF-8') ?></p></a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
