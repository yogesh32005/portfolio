<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$item = portfolio_repository()->findAboutTimelineItem((int) ($_GET['id'] ?? 0));
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$item): ?>
                <div class="glass-card p-10 text-center"><h1 class="text-3xl font-bold text-white">About item not found</h1><a href="<?= htmlspecialchars(app_url('about.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View About</a></div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('about.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary"><i class="fas fa-arrow-left mr-2"></i>Full Journey</a>
                <article class="glass-card mx-auto max-w-3xl p-8 lg:p-10">
                    <div class="mb-6 flex h-16 w-16 items-center justify-center rounded-3xl bg-gradient-to-br <?= htmlspecialchars((string) ($item['color_class'] ?: 'from-primary to-secondary'), ENT_QUOTES, 'UTF-8') ?>"><i class="<?= htmlspecialchars((string) ($item['icon_class'] ?: 'fas fa-code'), ENT_QUOTES, 'UTF-8') ?> text-2xl text-white"></i></div>
                    <p class="font-semibold text-primary"><?= htmlspecialchars((string) $item['period_label'], ENT_QUOTES, 'UTF-8') ?></p>
                    <h1 class="mt-3 text-4xl font-bold text-white"><?= htmlspecialchars((string) $item['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                    <p class="mt-6 leading-8 text-gray-300"><?= nl2br(htmlspecialchars((string) $item['description'], ENT_QUOTES, 'UTF-8')) ?></p>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
