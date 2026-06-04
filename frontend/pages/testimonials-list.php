<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$testimonials = portfolio_repository()->getPublicTestimonials(100);
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-primary font-semibold">Social Proof</p>
                    <h1 class="mt-2 text-4xl sm:text-5xl lg:text-6xl font-bold">All <span class="gradient-text">Testimonials</span></h1>
                    <p class="mt-4 max-w-2xl text-gray-400">Client feedback and project experience in one place.</p>
                </div>
                <a href="<?= htmlspecialchars(app_url('#testimonials'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center"><i class="fas fa-arrow-left mr-2"></i>Back Home</a>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2">
                <?php if ($testimonials === []): ?><div class="glass-card p-8 text-center text-gray-400 md:col-span-2">Testimonials will appear here after approvals.</div><?php endif; ?>
                <?php foreach ($testimonials as $testimonial): ?>
                    <a href="<?= htmlspecialchars(app_url('testimonial-detail.php?id=' . (int) $testimonial['id']), ENT_QUOTES, 'UTF-8') ?>" class="glass-card p-6">
                        <div class="mb-5 flex items-center gap-4"><img src="<?= htmlspecialchars((string) ($testimonial['client_avatar'] ?: 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80'), ENT_QUOTES, 'UTF-8') ?>" class="h-14 w-14 rounded-full object-cover" alt="<?= htmlspecialchars((string) $testimonial['client_name'], ENT_QUOTES, 'UTF-8') ?>"><div><h2 class="font-semibold text-white"><?= htmlspecialchars((string) $testimonial['client_name'], ENT_QUOTES, 'UTF-8') ?></h2><p class="text-sm text-primary"><?= htmlspecialchars((string) ($testimonial['client_company'] ?? ''), ENT_QUOTES, 'UTF-8') ?></p></div></div>
                        <p class="italic leading-7 text-gray-300">"<?= htmlspecialchars((string) $testimonial['content'], ENT_QUOTES, 'UTF-8') ?>"</p>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
