<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$skill = portfolio_repository()->findPublicSkill((int) ($_GET['id'] ?? 0));
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$skill): ?>
                <div class="glass-card p-10 text-center"><h1 class="text-3xl font-bold text-white">Skill not found</h1><a href="<?= htmlspecialchars(app_url('skills.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View Skills</a></div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('skills.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary"><i class="fas fa-arrow-left mr-2"></i>All Skills</a>
                <article class="glass-card mx-auto max-w-3xl p-8 lg:p-10 text-center">
                    <div class="mx-auto mb-6 flex h-20 w-20 items-center justify-center rounded-3xl bg-primary/20"><i class="<?= htmlspecialchars((string) ($skill['icon_class'] ?: 'fas fa-code'), ENT_QUOTES, 'UTF-8') ?> text-4xl text-primary"></i></div>
                    <p class="font-semibold text-primary"><?= htmlspecialchars(ucfirst((string) $skill['category']), ENT_QUOTES, 'UTF-8') ?></p>
                    <h1 class="mt-3 text-4xl font-bold text-white"><?= htmlspecialchars((string) $skill['name'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="mt-4 text-gray-300">Current proficiency level: <?= (int) $skill['proficiency'] ?>%</p>
                    <div class="mt-8 h-4 overflow-hidden rounded-full bg-gray-700"><div class="skill-bar h-full" style="width:<?= (int) $skill['proficiency'] ?>%"></div></div>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
