<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$skills = portfolio_repository()->getSkillsByCategory();
$allSkills = array_merge($skills['technical'] ?? [], $skills['soft'] ?? []);
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-primary font-semibold">Capabilities</p>
                    <h1 class="mt-2 text-4xl sm:text-5xl lg:text-6xl font-bold">All <span class="gradient-text">Skills</span></h1>
                    <p class="mt-4 max-w-2xl text-gray-400">A complete view of the technologies and professional strengths I work with.</p>
                </div>
                <a href="<?= htmlspecialchars(app_url('#skills'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center"><i class="fas fa-arrow-left mr-2"></i>Back Home</a>
            </div>
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <?php foreach ($allSkills as $skill): ?>
                    <a href="<?= htmlspecialchars(app_url('skill-detail.php?id=' . (int) $skill['id']), ENT_QUOTES, 'UTF-8') ?>" class="glass-card p-6">
                        <div class="mb-5 flex items-center justify-between">
                            <span class="flex items-center font-semibold text-white"><i class="<?= htmlspecialchars((string) ($skill['icon_class'] ?: 'fas fa-code'), ENT_QUOTES, 'UTF-8') ?> mr-3 text-primary"></i><?= htmlspecialchars((string) $skill['name'], ENT_QUOTES, 'UTF-8') ?></span>
                            <span class="text-primary font-semibold"><?= (int) $skill['proficiency'] ?>%</span>
                        </div>
                        <div class="h-3 overflow-hidden rounded-full bg-gray-700"><div class="skill-bar h-full" style="width:<?= (int) $skill['proficiency'] ?>%"></div></div>
                        <p class="mt-4 text-sm text-gray-400"><?= htmlspecialchars(ucfirst((string) $skill['category']), ENT_QUOTES, 'UTF-8') ?></p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
