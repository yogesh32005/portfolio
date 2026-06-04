<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$post = portfolio_repository()->findPublicPostBySlug((string) ($_GET['slug'] ?? ''));
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <?php if (!$post): ?>
                <div class="glass-card p-10 text-center"><h1 class="text-3xl font-bold text-white">Blog post not found</h1><a href="<?= htmlspecialchars(app_url('blog.php'), ENT_QUOTES, 'UTF-8') ?>" class="btn-primary mt-6 inline-flex">View Blog</a></div>
            <?php else: ?>
                <a href="<?= htmlspecialchars(app_url('blog.php'), ENT_QUOTES, 'UTF-8') ?>" class="mb-8 inline-flex items-center text-primary hover:text-secondary"><i class="fas fa-arrow-left mr-2"></i>All Blog Posts</a>
                <article class="mx-auto max-w-4xl">
                    <img src="<?= htmlspecialchars((string) ($post['featured_image'] ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1400&q=80'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?>" class="mb-8 max-h-[520px] w-full rounded-3xl object-cover">
                    <div class="glass-card p-8 lg:p-10">
                        <p class="font-semibold text-primary"><?= htmlspecialchars((string) $post['category'], ENT_QUOTES, 'UTF-8') ?></p>
                        <h1 class="mt-3 text-4xl font-bold text-white"><?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?></h1>
                        <p class="mt-6 leading-8 text-gray-300"><?= nl2br(htmlspecialchars((string) $post['content'], ENT_QUOTES, 'UTF-8')) ?></p>
                    </div>
                </article>
            <?php endif; ?>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
