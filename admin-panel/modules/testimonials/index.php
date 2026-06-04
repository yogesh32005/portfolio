<?php
declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_testimonials');
$testimonials = admin_repository()->getTestimonials();
$adminNavigationKey = 'testimonials';

include_once dirname(__DIR__, 2) . '/includes/header.php';
$approvedTestimonials = array_filter($testimonials, static fn (array $testimonial): bool => $testimonial['status'] === 'approved');
$pendingTestimonials = array_filter($testimonials, static fn (array $testimonial): bool => $testimonial['status'] === 'pending');
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Testimonials</h1>
                <p class="text-gray-400">Audit client feedback quality, approval state, and project attribution.</p>
            </div>
            <div class="rounded-xl border border-yellow-500/30 bg-yellow-500/10 px-4 py-3 text-sm text-yellow-200">
                Review mode is live. Approval/edit endpoints can be added next if you want moderation actions here.
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Total Testimonials</p>
                <p class="mt-2 text-3xl font-bold text-white"><?= count($testimonials) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Approved</p>
                <p class="mt-2 text-3xl font-bold text-emerald-400"><?= count($approvedTestimonials) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Pending</p>
                <p class="mt-2 text-3xl font-bold text-amber-400"><?= count($pendingTestimonials) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Average Rating</p>
                <p class="mt-2 text-3xl font-bold text-indigo-400">
                    <?php
                    $ratings = array_filter(array_map(static fn (array $testimonial): ?int => $testimonial['rating'] ?? null, $testimonials));
                    echo $ratings === [] ? '0.0' : number_format(array_sum($ratings) / count($ratings), 1);
                    ?>
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 xl:grid-cols-2">
            <?php if ($testimonials === []): ?>
                <div class="glass-card col-span-full rounded-2xl p-10 text-center text-gray-400">No testimonials found in the database.</div>
            <?php endif; ?>

            <?php foreach ($testimonials as $testimonial): ?>
                <?php
                $statusClass = match ($testimonial['status']) {
                    'approved' => 'bg-emerald-500/15 text-emerald-300',
                    'rejected' => 'bg-red-500/15 text-red-300',
                    default => 'bg-amber-500/15 text-amber-300',
                };
                ?>
                <article class="glass-card rounded-2xl p-6">
                    <div class="mb-4 flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-lg font-semibold text-white"><?= htmlspecialchars((string) $testimonial['client_name'], ENT_QUOTES, 'UTF-8') ?></h2>
                            <p class="text-sm text-gray-400">
                                <?= htmlspecialchars((string) ($testimonial['client_position'] ?: 'Client'), ENT_QUOTES, 'UTF-8') ?>
                                <?php if (!empty($testimonial['client_company'])): ?>
                                    at <?= htmlspecialchars((string) $testimonial['client_company'], ENT_QUOTES, 'UTF-8') ?>
                                <?php endif; ?>
                            </p>
                        </div>
                        <span class="rounded-full px-3 py-1 text-xs font-semibold <?= $statusClass ?>">
                            <?= htmlspecialchars((string) ucfirst((string) $testimonial['status']), ENT_QUOTES, 'UTF-8') ?>
                        </span>
                    </div>

                    <div class="mb-4 flex items-center gap-2 text-amber-300">
                        <?php for ($i = 0; $i < (int) ($testimonial['rating'] ?? 0); $i++): ?>
                            <i class="fas fa-star"></i>
                        <?php endfor; ?>
                        <?php if (empty($testimonial['rating'])): ?>
                            <span class="text-sm text-gray-500">No rating submitted</span>
                        <?php endif; ?>
                    </div>

                    <p class="text-sm leading-6 text-gray-300"><?= htmlspecialchars((string) $testimonial['content'], ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="mt-5 grid grid-cols-1 gap-3 text-sm text-gray-400 md:grid-cols-3">
                        <div class="rounded-xl bg-gray-800/70 p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500">Project</p>
                            <p class="mt-2 text-white"><?= htmlspecialchars((string) ($testimonial['project_title'] ?: 'Not linked'), ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="rounded-xl bg-gray-800/70 p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500">Reviewed By</p>
                            <p class="mt-2 text-white"><?= htmlspecialchars((string) ($testimonial['approved_by_name'] ?: 'Pending review'), ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                        <div class="rounded-xl bg-gray-800/70 p-3">
                            <p class="text-xs uppercase tracking-wide text-gray-500">Created</p>
                            <p class="mt-2 text-white"><?= htmlspecialchars((string) $testimonial['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</div>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>



