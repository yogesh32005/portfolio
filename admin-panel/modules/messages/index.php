<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_messages');
$messages = admin_repository()->getMessages();
$adminNavigationKey = 'messages';

include_once dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Messages</h1>
                <p class="text-gray-400">Track contact form conversations and clear unread inquiries quickly.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="messageSearchInput"
                    type="search"
                    placeholder="Search messages..."
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72"
                >
                <select
                    id="messageStatusFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Messages</option>
                    <option value="unread">Unread</option>
                    <option value="read">Read</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Inbox</p>
                <p class="mt-2 text-3xl font-bold text-white"><?= count($messages) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Unread</p>
                <p class="mt-2 text-3xl font-bold text-amber-400"><?= count(array_filter($messages, static fn (array $message): bool => empty($message['is_read']) && empty($message['is_archived']))) ?></p>
            </div>
            <div class="glass-card rounded-2xl p-5">
                <p class="text-sm text-gray-400">Archived</p>
                <p class="mt-2 text-3xl font-bold text-sky-400"><?= count(array_filter($messages, static fn (array $message): bool => !empty($message['is_archived']))) ?></p>
            </div>
        </div>

        <div id="messagesList" class="space-y-4">
            <?php foreach ($messages as $message): ?>
                <article
                    class="message-card rounded-2xl border-l-4 bg-gray-800 p-6 <?= !empty($message['is_read']) ? 'border-blue-500' : 'border-yellow-500' ?>"
                    data-search="<?= htmlspecialchars(strtolower(implode(' ', [$message['name'], $message['email'], $message['subject'], $message['message']])), ENT_QUOTES, 'UTF-8') ?>"
                    data-status="<?= !empty($message['is_archived']) ? 'archived' : (!empty($message['is_read']) ? 'read' : 'unread') ?>"
                >
                    <div class="mb-3 flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                        <div class="flex items-center gap-3">
                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-indigo-500/20 text-indigo-300">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <h2 class="font-semibold text-white"><?= htmlspecialchars((string) $message['name'], ENT_QUOTES, 'UTF-8') ?></h2>
                                <p class="text-sm text-gray-400"><?= htmlspecialchars((string) $message['email'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php if (!empty($message['phone'])): ?>
                                    <p class="text-xs text-gray-500"><?= htmlspecialchars((string) $message['phone'], ENT_QUOTES, 'UTF-8') ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        <div class="text-right">
                            <span class="rounded-full px-3 py-1 text-xs font-semibold <?= !empty($message['is_archived']) ? 'bg-gray-600/30 text-gray-300' : (!empty($message['is_read']) ? 'bg-blue-500/15 text-blue-300' : 'bg-yellow-500/15 text-yellow-300') ?>">
                                <?= !empty($message['is_archived']) ? 'Archived' : (!empty($message['is_read']) ? 'Read' : 'Unread') ?>
                            </span>
                            <p class="mt-2 text-sm text-gray-500"><?= htmlspecialchars((string) $message['created_at'], ENT_QUOTES, 'UTF-8') ?></p>
                        </div>
                    </div>

                    <p class="mb-2 text-sm font-medium text-white"><?= htmlspecialchars((string) ($message['subject'] ?: 'General inquiry'), ENT_QUOTES, 'UTF-8') ?></p>
                    <p class="mb-4 whitespace-pre-line text-sm leading-6 text-gray-300"><?= htmlspecialchars((string) $message['message'], ENT_QUOTES, 'UTF-8') ?></p>

                    <div class="flex flex-wrap gap-2">
                        <a href="mailto:<?= htmlspecialchars((string) $message['email'], ENT_QUOTES, 'UTF-8') ?>?subject=<?= rawurlencode((string) ($message['subject'] ?: 'Reply from portfolio admin')) ?>" class="rounded-lg bg-emerald-600/15 px-4 py-2 text-sm text-emerald-300 hover:bg-emerald-600/25">
                            <i class="fas fa-reply mr-2"></i>Reply
                        </a>
                        <?php if (empty($message['is_read'])): ?>
                        <form action="<?= htmlspecialchars(app_url('admin-panel/modules/messages/message_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" class="inline">
                                <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                <input type="hidden" name="message_id" value="<?= (int) $message['id'] ?>">
                                <input type="hidden" name="action" value="mark_read">
                                <button type="submit" class="rounded-lg bg-blue-600/15 px-4 py-2 text-sm text-blue-300 hover:bg-blue-600/25">
                                    <i class="fas fa-eye mr-2"></i>Mark Read
                                </button>
                            </form>
                        <?php endif; ?>
                        <form action="<?= htmlspecialchars(app_url('admin-panel/modules/messages/message_action.php'), ENT_QUOTES, 'UTF-8') ?>" method="POST" class="inline" onsubmit="return confirm('Delete this message?');">
                            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                            <input type="hidden" name="message_id" value="<?= (int) $message['id'] ?>">
                            <input type="hidden" name="action" value="delete">
                            <button type="submit" class="rounded-lg bg-red-600/15 px-4 py-2 text-sm text-red-300 hover:bg-red-600/25">
                                <i class="fas fa-trash mr-2"></i>Delete
                            </button>
                        </form>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>

        <div id="messagesEmptyState" class="hidden rounded-2xl border border-gray-700 bg-gray-800/60 p-10 text-center text-gray-400">
            No messages matched your current filters.
        </div>
    </div>
</div>

<script>
const messageCards = Array.from(document.querySelectorAll('.message-card'));
const messageSearchInput = document.getElementById('messageSearchInput');
const messageStatusFilter = document.getElementById('messageStatusFilter');
const messagesEmptyState = document.getElementById('messagesEmptyState');

function renderMessageFilters() {
    const search = messageSearchInput.value.trim().toLowerCase();
    const status = messageStatusFilter.value;
    let visibleCount = 0;

    messageCards.forEach((card) => {
        const matchesSearch = card.dataset.search.includes(search);
        const matchesStatus = status === '' || card.dataset.status === status;
        const visible = matchesSearch && matchesStatus;
        card.classList.toggle('hidden', !visible);
        if (visible) {
            visibleCount += 1;
        }
    });

    messagesEmptyState.classList.toggle('hidden', visibleCount !== 0);
}

messageSearchInput.addEventListener('input', renderMessageFilters);
messageStatusFilter.addEventListener('change', renderMessageFilters);
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>



