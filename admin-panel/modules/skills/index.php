<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_skills');
$skillsData = admin_repository()->getSkillsAdmin();
$adminNavigationKey = 'skills';

include_once dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Skills Module</h1>
                <p class="text-gray-400">Manage technical and soft skills with reusable CRUD controls.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="skillsSearchInput"
                    type="search"
                    placeholder="Search skills..."
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72"
                >
                <select
                    id="skillsCategoryFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Categories</option>
                    <option value="frontend">Frontend</option>
                    <option value="backend">Backend</option>
                    <option value="database">Database</option>
                    <option value="tools">Tools</option>
                    <option value="soft">Soft</option>
                </select>
                <button
                    type="button"
                    id="openSkillsModalButton"
                    class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700"
                >
                    <i class="fas fa-plus mr-2"></i>Add Skill
                </button>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div id="skillsNotification" class="hidden rounded-xl border px-4 py-3 text-sm"></div>
        <div id="skillsStatsGrid" class="grid grid-cols-1 gap-4 md:grid-cols-4"></div>
        <div class="glass-card overflow-hidden rounded-2xl">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800/70">
                        <tr class="text-left text-xs uppercase tracking-wide text-gray-400">
                            <th class="px-6 py-4">Skill</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">Level</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Created</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="skillsTableBody" class="divide-y divide-gray-800"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="skillsModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="glass-card max-h-[90vh] w-full max-w-2xl overflow-auto rounded-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 id="skillsModalTitle" class="text-xl font-bold text-white">Add Skill</h2>
                <p class="text-sm text-gray-400">This module uses the existing `skills` table and maps name/proficiency to skill name/level.</p>
            </div>
            <button type="button" id="closeSkillsModalButton" class="rounded-full bg-gray-700 px-3 py-2 text-white hover:bg-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="skillsForm" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="skill_id" id="skillIdField" value="">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Skill Name</label>
                    <input id="skillName" name="skill_name" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Skill Level</label>
                    <input id="skillLevel" type="number" name="skill_level" min="0" max="100" value="0" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Category</label>
                    <select id="skillCategory" name="category" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="frontend">Frontend</option>
                        <option value="backend">Backend</option>
                        <option value="database">Database</option>
                        <option value="tools">Tools</option>
                        <option value="soft">Soft</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Icon Class</label>
                    <input id="skillIconClass" name="icon_class" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="fab fa-php">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Display Order</label>
                    <input id="skillDisplayOrder" type="number" name="display_order" min="0" value="0" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <label class="flex items-center gap-3">
                <input id="skillIsActive" type="checkbox" name="is_active" value="1" checked class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500">
                <span class="text-sm text-gray-300">Active skill</span>
            </label>

            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                <button type="button" id="cancelSkillsModalButton" class="rounded-xl bg-gray-700 px-5 py-3 text-white hover:bg-gray-600">Cancel</button>
                <button type="submit" id="skillsSubmitButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Create Skill</button>
            </div>
        </form>
    </div>
</div>

<script>
const skillsState = {
    skills: <?= json_encode($skills, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    filters: {
        search: '',
        category: ''
    }
};

const skillsModal = document.getElementById('skillsModal');
const skillsForm = document.getElementById('skillsForm');
const skillsSubmitButton = document.getElementById('skillsSubmitButton');
const skillsNotification = document.getElementById('skillsNotification');

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function showSkillsNotification(message, type = 'success') {
    skillsNotification.className = `rounded-xl border px-4 py-3 text-sm ${
        type === 'error'
            ? 'border-red-500/40 bg-red-500/10 text-red-200'
            : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-200'
    }`;
    skillsNotification.textContent = message;
    skillsNotification.classList.remove('hidden');
}

function filteredSkills() {
    return skillsState.skills.filter((skill) => {
        const haystack = [skill.name, skill.category, skill.icon_class].join(' ').toLowerCase();
        const matchesSearch = haystack.includes(skillsState.filters.search);
        const matchesCategory = skillsState.filters.category === '' || skill.category === skillsState.filters.category;
        return matchesSearch && matchesCategory;
    });
}

function renderSkillsStats() {
    const skills = filteredSkills();
    document.getElementById('skillsStatsGrid').innerHTML = `
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Visible Skills</p>
            <p class="mt-2 text-3xl font-bold text-white">${skills.length}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Active</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">${skills.filter((skill) => Number(skill.is_active) === 1).length}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Frontend</p>
            <p class="mt-2 text-3xl font-bold text-sky-400">${skills.filter((skill) => skill.category === 'frontend').length}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Soft Skills</p>
            <p class="mt-2 text-3xl font-bold text-pink-400">${skills.filter((skill) => skill.category === 'soft').length}</p>
        </div>
    `;
}

function renderSkillsTable() {
    const skills = filteredSkills();
    const tbody = document.getElementById('skillsTableBody');

    if (skills.length === 0) {
        tbody.innerHTML = '<tr><td colspan="6" class="px-6 py-10 text-center text-gray-400">No skills matched your current filters.</td></tr>';
        return;
    }

    tbody.innerHTML = skills.map((skill) => `
        <tr class="hover:bg-gray-800/40">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gray-800 text-indigo-300">
                        <i class="${escapeHtml(skill.icon_class || 'fas fa-code')}"></i>
                    </div>
                    <div>
                        <p class="font-medium text-white">${escapeHtml(skill.name)}</p>
                        <p class="text-xs text-gray-500">Order ${Number(skill.display_order || 0)}</p>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4 text-sm text-gray-300">${escapeHtml(skill.category)}</td>
            <td class="px-6 py-4">
                <div class="w-40">
                    <div class="mb-1 flex justify-between text-xs text-gray-400">
                        <span>Level</span>
                        <span>${Number(skill.proficiency || 0)}%</span>
                    </div>
                    <div class="h-2 rounded-full bg-gray-800">
                        <div class="h-2 rounded-full bg-indigo-500" style="width:${Math.max(0, Math.min(Number(skill.proficiency || 0), 100))}%"></div>
                    </div>
                </div>
            </td>
            <td class="px-6 py-4">
                <span class="rounded-full px-3 py-1 text-xs font-semibold ${Number(skill.is_active) === 1 ? 'bg-emerald-500/15 text-emerald-300' : 'bg-gray-600/40 text-gray-300'}">
                    ${Number(skill.is_active) === 1 ? 'Active' : 'Inactive'}
                </span>
            </td>
            <td class="px-6 py-4 text-sm text-gray-400">${escapeHtml(skill.created_at)}</td>
            <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                    <button type="button" data-action="edit" data-skill-id="${skill.id}" class="rounded-lg bg-blue-600/15 px-3 py-2 text-sm text-blue-300 hover:bg-blue-600/25">Edit</button>
                    <button type="button" data-action="delete" data-skill-id="${skill.id}" class="rounded-lg bg-red-600/15 px-3 py-2 text-sm text-red-300 hover:bg-red-600/25">Delete</button>
                </div>
            </td>
        </tr>
    `).join('');
}

function rerenderSkills() {
    renderSkillsStats();
    renderSkillsTable();
}

function resetSkillsForm() {
    skillsForm.reset();
    document.getElementById('skillIdField').value = '';
    document.getElementById('skillsModalTitle').textContent = 'Add Skill';
    skillsSubmitButton.textContent = 'Create Skill';
    document.getElementById('skillIsActive').checked = true;
}

function openSkillsModal(skill = null) {
    resetSkillsForm();

    if (skill) {
        document.getElementById('skillsModalTitle').textContent = 'Edit Skill';
        document.getElementById('skillIdField').value = skill.id;
        document.getElementById('skillName').value = skill.name ?? '';
        document.getElementById('skillLevel').value = skill.proficiency ?? 0;
        document.getElementById('skillCategory').value = skill.category ?? 'tools';
        document.getElementById('skillIconClass').value = skill.icon_class ?? '';
        document.getElementById('skillDisplayOrder').value = skill.display_order ?? 0;
        document.getElementById('skillIsActive').checked = Number(skill.is_active) === 1;
        skillsSubmitButton.textContent = 'Update Skill';
    }

    skillsModal.classList.remove('hidden');
    skillsModal.classList.add('flex');
}

function closeSkillsModal() {
    skillsModal.classList.add('hidden');
    skillsModal.classList.remove('flex');
    resetSkillsForm();
}

async function refreshSkills() {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/skills/get_skills_data.php'), ENT_QUOTES, 'UTF-8') ?>', {
        headers: {
            'Accept': 'application/json'
        }
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to refresh skills.');
    }

    skillsState.skills = payload.skills;
    rerenderSkills();
}

async function submitSkillsForm(event) {
    event.preventDefault();

    const formData = new FormData(skillsForm);
    const isEdit = formData.get('skill_id') !== '';

    skillsSubmitButton.disabled = true;
    skillsSubmitButton.textContent = isEdit ? 'Updating...' : 'Creating...';

    try {
        const response = await fetch(isEdit ? '<?= htmlspecialchars(app_url('admin-panel/modules/skills/update_skill.php'), ENT_QUOTES, 'UTF-8') ?>' : '<?= htmlspecialchars(app_url('admin-panel/modules/skills/add_skill.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to save skill.');
        }

        await refreshSkills();
        closeSkillsModal();
        showSkillsNotification(payload.message || 'Skill saved successfully.');
    } catch (error) {
        showSkillsNotification(error.message || 'Unable to save skill.', 'error');
    } finally {
        skillsSubmitButton.disabled = false;
        skillsSubmitButton.textContent = isEdit ? 'Update Skill' : 'Create Skill';
    }
}

async function deleteSkill(skillId) {
    const skill = skillsState.skills.find((item) => Number(item.id) === Number(skillId));
    if (!skill) {
        return;
    }

    if (!window.confirm(`Delete "${skill.name}"? This action cannot be undone.`)) {
        return;
    }

    const formData = new FormData();
    formData.append('_token', skillsForm.querySelector('[name="_token"]').value);
    formData.append('skill_id', String(skillId));

    try {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/skills/delete_skill.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to delete skill.');
        }

        await refreshSkills();
        showSkillsNotification(payload.message || 'Skill deleted successfully.');
    } catch (error) {
        showSkillsNotification(error.message || 'Unable to delete skill.', 'error');
    }
}

document.getElementById('skillsSearchInput').addEventListener('input', (event) => {
    skillsState.filters.search = event.target.value.trim().toLowerCase();
    rerenderSkills();
});

document.getElementById('skillsCategoryFilter').addEventListener('change', (event) => {
    skillsState.filters.category = event.target.value;
    rerenderSkills();
});

document.getElementById('openSkillsModalButton').addEventListener('click', () => openSkillsModal());
document.getElementById('closeSkillsModalButton').addEventListener('click', closeSkillsModal);
document.getElementById('cancelSkillsModalButton').addEventListener('click', closeSkillsModal);
skillsForm.addEventListener('submit', submitSkillsForm);

skillsModal.addEventListener('click', (event) => {
    if (event.target === skillsModal) {
        closeSkillsModal();
    }
});

document.getElementById('skillsTableBody').addEventListener('click', (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) {
        return;
    }

    const skillId = Number(button.dataset.skillId);
    const skill = skillsState.skills.find((item) => Number(item.id) === skillId);
    if (!skill) {
        return;
    }

    if (button.dataset.action === 'edit') {
        openSkillsModal(skill);
        return;
    }

    if (button.dataset.action === 'delete') {
        deleteSkill(skillId);
    }
});

rerenderSkills();
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>



