<?php
declare(strict_types=1);

use App\Core\Csrf;
use App\Core\Flash;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_settings');
$repository = admin_repository();
$sections = $repository->getAdminContentSections();
$activeSection = (string) ($_GET['section'] ?? array_key_first($sections));
$activeSection = isset($sections[$activeSection]) ? $activeSection : array_key_first($sections);
$activeConfig = $sections[$activeSection];

if (strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    if (!Csrf::validate((string) ($_POST['_token'] ?? ''))) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => 'Security validation failed. Please retry.']);
        header('Location: index.php?section=' . rawurlencode($activeSection), true, 302);
        exit;
    }

    try {
        $section = (string) ($_POST['section'] ?? $activeSection);
        $action = (string) ($_POST['action'] ?? 'save');

        if ($action === 'delete') {
            $repository->deleteAdminContentItem($section, (int) ($_POST['id'] ?? 0));
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Content item deleted successfully.']);
        } else {
            $repository->saveAdminContentItem($section, $_POST);
            Flash::set('admin_flash', ['type' => 'success', 'message' => 'Content item saved successfully.']);
        }

        header('Location: index.php?section=' . rawurlencode($section), true, 302);
        exit;
    } catch (Throwable $exception) {
        Flash::set('admin_flash', ['type' => 'error', 'message' => $exception->getMessage()]);
        header('Location: index.php?section=' . rawurlencode($activeSection), true, 302);
        exit;
    }
}

$items = $repository->getAdminContentItems($activeSection);
$adminNavigationKey = 'content';

include_once dirname(__DIR__, 2) . '/includes/header.php';

$fieldValue = static function (array $item, string $field): string {
    $value = $item[$field] ?? '';
    if (is_array($value)) {
        $isList = array_keys($value) === range(0, count($value) - 1);
        return $isList ? implode(', ', array_map('strval', $value)) : (json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}');
    }

    return (string) $value;
};
$previewText = static function (string $value): string {
    if (function_exists('mb_strimwidth')) {
        return mb_strimwidth($value, 0, 180, '...');
    }

    return strlen($value) > 180 ? substr($value, 0, 177) . '...' : $value;
};
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Homepage Content</h1>
                <p class="text-gray-400">Control About, Services, Team, Clients, Achievements, Process, Footer, and Contact subjects from one place.</p>
            </div>
            <button type="button" id="newContentButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">
                <i class="fas fa-plus mr-2"></i>Add <?= htmlspecialchars((string) $activeConfig['label'], ENT_QUOTES, 'UTF-8') ?>
            </button>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div class="flex gap-3 overflow-x-auto pb-2">
            <?php foreach ($sections as $key => $config): ?>
                <a href="index.php?section=<?= htmlspecialchars(rawurlencode((string) $key), ENT_QUOTES, 'UTF-8') ?>" class="whitespace-nowrap rounded-xl px-4 py-3 text-sm font-medium <?= $key === $activeSection ? 'bg-indigo-600 text-white' : 'bg-gray-800 text-gray-300 hover:bg-gray-700' ?>">
                    <?= htmlspecialchars((string) $config['label'], ENT_QUOTES, 'UTF-8') ?>
                </a>
            <?php endforeach; ?>
        </div>

        <section class="grid grid-cols-1 gap-6 xl:grid-cols-[1fr_460px]">
            <div class="space-y-4">
                <?php if ($items === []): ?>
                    <div class="glass-card rounded-2xl p-10 text-center text-gray-400">No content found for this section yet.</div>
                <?php endif; ?>

                <?php foreach ($items as $item): ?>
                    <article class="glass-card rounded-2xl p-5">
                        <div class="flex flex-col gap-4 lg:flex-row lg:items-start lg:justify-between">
                            <div>
                                <div class="mb-3 flex flex-wrap items-center gap-2">
                                    <span class="rounded-full <?= !empty($item['is_active']) ? 'bg-emerald-500/15 text-emerald-300' : 'bg-gray-700 text-gray-300' ?> px-3 py-1 text-xs font-semibold">
                                        <?= !empty($item['is_active']) ? 'Active' : 'Hidden' ?>
                                    </span>
                                    <span class="rounded-full bg-gray-800 px-3 py-1 text-xs text-gray-400">Order <?= (int) ($item['display_order'] ?? 0) ?></span>
                                </div>
                                <?php foreach (($activeConfig['preview'] ?? []) as $field): ?>
                                    <?php $value = $fieldValue($item, (string) $field); ?>
                                    <?php if ($value !== ''): ?>
                                        <?php if ($field === ($activeConfig['preview'][0] ?? '')): ?>
                                            <h2 class="text-xl font-semibold text-white"><?= htmlspecialchars($value, ENT_QUOTES, 'UTF-8') ?></h2>
                                        <?php else: ?>
                                            <p class="mt-2 text-sm leading-6 text-gray-400"><?= htmlspecialchars($previewText($value), ENT_QUOTES, 'UTF-8') ?></p>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                <?php endforeach; ?>
                            </div>
                            <div class="flex gap-3">
                                <button type="button" class="edit-content rounded-xl bg-blue-600/15 px-4 py-2 text-sm text-blue-300 hover:bg-blue-600/25" data-item='<?= htmlspecialchars(json_encode($item, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}', ENT_QUOTES, 'UTF-8') ?>'>Edit</button>
                                <form method="POST" onsubmit="return confirm('Delete this content item?');">
                                    <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="section" value="<?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?>">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                    <button type="submit" class="rounded-xl bg-red-600/15 px-4 py-2 text-sm text-red-300 hover:bg-red-600/25">Delete</button>
                                </form>
                            </div>
                        </div>
                    </article>
                <?php endforeach; ?>
            </div>

            <aside class="glass-card rounded-2xl p-6 xl:sticky xl:top-6">
                <div class="mb-6 flex items-center justify-between gap-4">
                    <div>
                        <h2 id="contentFormTitle" class="text-xl font-bold text-white">Add <?= htmlspecialchars((string) $activeConfig['label'], ENT_QUOTES, 'UTF-8') ?></h2>
                        <p class="text-sm text-gray-400">Changes publish immediately when the item is active.</p>
                    </div>
                    <button type="button" id="resetContentForm" class="rounded-lg bg-gray-800 px-3 py-2 text-sm text-gray-300 hover:bg-gray-700">Reset</button>
                </div>

                <form id="contentForm" method="POST" class="space-y-4">
                    <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="section" value="<?= htmlspecialchars($activeSection, ENT_QUOTES, 'UTF-8') ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="id" id="contentId" value="">

                    <?php foreach ($activeConfig['fields'] as $field => $meta): ?>
                        <?php $type = (string) ($meta['type'] ?? 'text'); ?>
                        <div>
                            <?php if ($type === 'checkbox'): ?>
                                <label class="flex items-center gap-3 rounded-xl border border-gray-700 bg-gray-800/70 p-4">
                                    <input data-field="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" type="checkbox" name="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" value="1" checked class="rounded border-gray-600 bg-gray-900 text-indigo-500">
                                    <span class="text-sm font-medium text-gray-300"><?= htmlspecialchars((string) $meta['label'], ENT_QUOTES, 'UTF-8') ?></span>
                                </label>
                            <?php else: ?>
                                <label class="mb-2 block text-sm font-medium text-gray-300"><?= htmlspecialchars((string) $meta['label'], ENT_QUOTES, 'UTF-8') ?></label>
                                <?php if ($type === 'textarea' || $type === 'list' || $type === 'json'): ?>
                                    <textarea data-field="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" rows="<?= $type === 'textarea' ? 4 : 3 ?>" <?= !empty($meta['required']) ? 'required' : '' ?> class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
                                <?php elseif ($type === 'select'): ?>
                                    <select data-field="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" name="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" <?= !empty($meta['required']) ? 'required' : '' ?> class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                        <?php foreach (($meta['options'] ?? []) as $value => $label): ?>
                                            <option value="<?= htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8') ?>"><?= htmlspecialchars((string) $label, ENT_QUOTES, 'UTF-8') ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                <?php else: ?>
                                    <input data-field="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" type="<?= $type === 'url' ? 'url' : ($type === 'number' ? 'number' : 'text') ?>" name="<?= htmlspecialchars((string) $field, ENT_QUOTES, 'UTF-8') ?>" <?= !empty($meta['required']) ? 'required' : '' ?> class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                                <?php endif; ?>
                                <?php if ($type === 'list'): ?>
                                    <p class="mt-1 text-xs text-gray-500">Comma separated values, or a JSON array.</p>
                                <?php elseif ($type === 'json'): ?>
                                    <p class="mt-1 text-xs text-gray-500">Valid JSON object. Example: {"github":"https://..."}</p>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    <?php endforeach; ?>

                    <button type="submit" class="w-full rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Save Content</button>
                </form>
            </aside>
        </section>
    </div>
</div>

<script>
const contentForm = document.getElementById('contentForm');
const contentId = document.getElementById('contentId');
const contentFormTitle = document.getElementById('contentFormTitle');
const defaultTitle = contentFormTitle.textContent;

function setFieldValue(field, value) {
    const input = contentForm.querySelector(`[data-field="${CSS.escape(field)}"]`);
    if (!input) {
        return;
    }

    if (input.type === 'checkbox') {
        input.checked = Number(value) === 1 || value === true || value === '1';
        return;
    }

    input.value = Array.isArray(value) ? value.join(', ') : (typeof value === 'object' && value !== null ? JSON.stringify(value) : (value ?? ''));
}

function resetContentForm() {
    contentForm.reset();
    contentId.value = '';
    contentFormTitle.textContent = defaultTitle;
    contentForm.querySelectorAll('input[type="checkbox"][data-field]').forEach((input) => {
        input.checked = true;
    });
}

document.getElementById('newContentButton').addEventListener('click', resetContentForm);
document.getElementById('resetContentForm').addEventListener('click', resetContentForm);

document.querySelectorAll('.edit-content').forEach((button) => {
    button.addEventListener('click', () => {
        const item = JSON.parse(button.dataset.item || '{}');
        resetContentForm();
        contentId.value = item.id || '';
        Object.entries(item).forEach(([field, value]) => setFieldValue(field, value));
        contentFormTitle.textContent = 'Edit Content';
        contentForm.scrollIntoView({ behavior: 'smooth', block: 'start' });
    });
});
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
