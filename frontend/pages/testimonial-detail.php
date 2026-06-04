<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$testimonial = portfolio_repository()->findPublicTestimonial((int) ($_GET['id'] ?? 0));
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$testimonial): ?>
                <div class="glass-card p-10 text-center"><h1 class="text-3xl font-bold text-white">Testimonial not found</h1><a href="<?= htmlspecialchars(app_url('testimonials.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View Testimonials</a></div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('testimonials.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary"><i class="fas fa-arrow-left mr-2"></i>All Testimonials</a>
                <article class="glass-card mx-auto max-w-3xl p-8 lg:p-10">
                    <div class="mb-8 flex items-center gap-5"><img src="<?= htmlspecialchars((string) ($testimonial['client_avatar'] ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80'), ENT_QUOTES, 'UTF-8') ?>" class="h-20 w-20 rounded-full object-cover" alt="<?= htmlspecialchars((string) $testimonial['client_name'], ENT_QUOTES, 'UTF-8') ?>"><div><h1 class="text-3xl font-bold text-white"><?= htmlspecialchars((string) $testimonial['client_name'], ENT_QUOTES, 'UTF-8') ?></h1><p class="text-primary"><?= htmlspecialchars(trim((string) (($testimonial['client_position'] ?? '') . ' ' . ($testimonial['client_company'] ?? ''))), ENT_QUOTES, 'UTF-8') ?></p></div></div>
                    <p class="text-xl italic leading-9 text-gray-300">"<?= htmlspecialchars((string) $testimonial['content'], ENT_QUOTES, 'UTF-8') ?>"</p>
                    <p class="mt-6 text-sm text-gray-500">Project: <?= htmlspecialchars((string) ($testimonial['project_title'] ?: 'Client Project'), ENT_QUOTES, 'UTF-8') ?></p>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
