<?php
declare(strict_types=1);

require __DIR__ . '/public-bootstrap.php';
$posts = portfolio_repository()->getPublicPosts(100);
include_once __DIR__ . '/../includes/header.php';
?>
<main class="pt-28">
    <section class="py-14 lg:py-20">
        <div class="container mx-auto px-4 sm:px-6">
            <div class="mb-10 flex flex-col gap-4 lg:flex-row lg:items-end lg:justify-between">
                <div>
                    <p class="text-primary font-semibold">Articles</p>
                    <h1 class="mt-2 text-4xl sm:text-5xl lg:text-6xl font-bold">All <span class="gradient-text">Blog Posts</span></h1>
                    <p class="mt-4 max-w-2xl text-gray-400">Thoughts, tutorials, and updates from my development work.</p>
                </div>
                <a href="<?= htmlspecialchars(app_url('#blog'), ENT_QUOTES, 'UTF-8') ?>" class="btn-secondary inline-flex items-center justify-center"><i class="fas fa-arrow-left mr-2"></i>Back Home</a>
            </div>
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
                <?php if ($posts === []): ?><div class="glass-card p-8 text-center text-gray-400 md:col-span-2 xl:col-span-3">Blog posts will appear here soon.</div><?php endif; ?>
                <?php foreach ($posts as $post): ?>
                    <a href="<?= htmlspecialchars(app_url('blog-detail.php?slug=' . rawurlencode((string) $post['slug'])), ENT_QUOTES, 'UTF-8') ?>" class="glass-card overflow-hidden group">
                        <img src="<?= htmlspecialchars((string) ($post['featured_image'] ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=900&q=80'), ENT_QUOTES, 'UTF-8') ?>" alt="<?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?>" class="h-56 w-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <div class="p-6"><p class="text-sm font-semibold text-primary"><?= htmlspecialchars((string) $post['category'], ENT_QUOTES, 'UTF-8') ?></p><h2 class="mt-2 text-xl font-semibold text-white"><?= htmlspecialchars((string) $post['title'], ENT_QUOTES, 'UTF-8') ?></h2><p class="mt-3 text-sm leading-6 text-gray-400"><?= htmlspecialchars((string) ($post['excerpt'] ?: strip_tags((string) $post['content'])), ENT_QUOTES, 'UTF-8') ?></p></div>
                    </a>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
</main>
<?php include_once __DIR__ . '/../includes/footer.php'; ?>
