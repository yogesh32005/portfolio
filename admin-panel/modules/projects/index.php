<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_projects');
$projectsData = admin_repository()->getProjects();
$adminNavigationKey = 'projects';

include_once dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Projects Management</h1>
                <p class="text-gray-400">Create, edit, filter, and publish portfolio projects from one place.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="projectSearchInput"
                    type="search"
                    placeholder="Search projects..."
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72"
                >
                <select
                    id="projectStatusFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="in_progress">In Progress</option>
                    <option value="draft">Draft</option>
                    <option value="archived">Archived</option>
                </select>
                <button
                    type="button"
                    id="openProjectModalButton"
                    class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700"
                >
                    <i class="fas fa-plus mr-2"></i>Add Project
                </button>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div id="projectNotification" class="hidden rounded-xl border px-4 py-3 text-sm"></div>
        <div id="projectStatsGrid" class="grid grid-cols-1 gap-4 md:grid-cols-4"></div>
        <div id="projectCards" class="grid grid-cols-1 gap-6 xl:grid-cols-2"></div>
    </div>
</div>

<div id="projectModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="glass-card max-h-[92vh] w-full max-w-4xl overflow-auto rounded-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 id="projectModalTitle" class="text-xl font-bold text-white">Add Project</h2>
                <p class="text-sm text-gray-400">Keep portfolio content structured and production-ready.</p>
            </div>
            <button type="button" id="closeProjectModalButton" class="rounded-full bg-gray-700 px-3 py-2 text-white hover:bg-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="projectForm" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="project_id" id="projectIdField" value="">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Title</label>
                    <input id="projectTitle" name="title" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Slug</label>
                    <input id="projectSlug" name="slug" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Optional auto-generated slug">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Status</label>
                    <select id="projectStatus" name="status" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="draft">Draft</option>
                        <option value="in_progress">In Progress</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Category</label>
                    <input id="projectCategory" name="category" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Web Development">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Progress</label>
                    <input id="projectProgress" type="number" name="progress" min="0" max="100" value="0" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Short Description</label>
                <textarea id="projectDescription" name="description" rows="3" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Detailed Description</label>
                <textarea id="projectFullDescription" name="full_description" rows="5" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Demo URL</label>
                    <input id="projectDemoUrl" type="url" name="project_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">GitHub URL</label>
                    <input id="projectGithubUrl" type="url" name="github_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Image URL</label>
                    <input id="projectImageUrl" type="url" name="image_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_220px]">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Upload Project Image</label>
                    <input id="projectImageFile" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p class="mt-2 text-xs text-gray-500">Supported: JPG, PNG, WEBP, GIF up to 5MB. Uploaded image overrides the URL field.</p>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Preview</label>
                    <div class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800/70">
                        <img id="projectImagePreview" src="" alt="Project preview" class="hidden h-40 w-full object-cover">
                        <div id="projectImagePlaceholder" class="flex h-40 items-center justify-center text-sm text-gray-500">No image selected</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Display Order</label>
                    <input id="projectDisplayOrder" type="number" name="display_order" min="0" value="0" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Start Date</label>
                    <input id="projectStartDate" type="date" name="start_date" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">End Date</label>
                    <input id="projectEndDate" type="date" name="end_date" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex items-center gap-3 pt-8">
                    <input id="projectFeatured" type="checkbox" name="featured" value="1" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500">
                    <label for="projectFeatured" class="text-sm text-gray-300">Featured project</label>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Technologies</label>
                <input id="projectTechnologies" name="technologies" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="PHP, MySQL, Tailwind CSS">
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                <button type="button" id="cancelProjectModalButton" class="rounded-xl bg-gray-700 px-5 py-3 text-white hover:bg-gray-600">Cancel</button>
                <button type="submit" id="projectSubmitButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Create Project</button>
            </div>
        </form>
    </div>
</div>

<script>
const projectState = {
    projects: <?= json_encode($projectsData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    filters: {
        search: '',
        status: ''
    }
};

const projectModal = document.getElementById('projectModal');
const projectForm = document.getElementById('projectForm');
const projectSubmitButton = document.getElementById('projectSubmitButton');
const projectNotification = document.getElementById('projectNotification');
const projectImagePreview = document.getElementById('projectImagePreview');
const projectImagePlaceholder = document.getElementById('projectImagePlaceholder');

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function showProjectNotification(message, type = 'success') {
    projectNotification.className = `rounded-xl border px-4 py-3 text-sm ${
        type === 'error'
            ? 'border-red-500/40 bg-red-500/10 text-red-200'
            : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-200'
    }`;
    projectNotification.textContent = message;
    projectNotification.classList.remove('hidden');
}

function filteredProjects() {
    return projectState.projects.filter((project) => {
        const haystack = [
            project.title,
            project.description,
            project.category,
            ...(Array.isArray(project.technologies) ? project.technologies : [])
        ].join(' ').toLowerCase();

        const matchesSearch = haystack.includes(projectState.filters.search);
        const matchesStatus = projectState.filters.status === '' || project.status === projectState.filters.status;
        return matchesSearch && matchesStatus;
    });
}

function renderProjectStats() {
    const projects = filteredProjects();
    const total = projects.length;
    const published = projects.filter((project) => project.status === 'published').length;
    const inProgress = projects.filter((project) => project.status === 'in_progress').length;
    const draft = projects.filter((project) => project.status === 'draft').length;

    document.getElementById('projectStatsGrid').innerHTML = `
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Visible Projects</p>
            <p class="mt-2 text-3xl font-bold text-white">${total}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Published</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">${published}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">In Progress</p>
            <p class="mt-2 text-3xl font-bold text-amber-400">${inProgress}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Drafts</p>
            <p class="mt-2 text-3xl font-bold text-sky-400">${draft}</p>
        </div>
    `;
}

function statusBadge(status) {
    const map = {
        published: 'bg-emerald-500/15 text-emerald-300',
        in_progress: 'bg-amber-500/15 text-amber-300',
        draft: 'bg-sky-500/15 text-sky-300',
        archived: 'bg-gray-600/40 text-gray-300'
    };

    return map[status] || 'bg-gray-600/40 text-gray-300';
}

function renderProjectCards() {
    const projects = filteredProjects();
    const container = document.getElementById('projectCards');

    if (projects.length === 0) {
        container.innerHTML = `
            <div class="glass-card col-span-full rounded-2xl p-10 text-center text-gray-400">
                No projects matched your current filters.
            </div>
        `;
        return;
    }

    container.innerHTML = projects.map((project) => {
        const image = project.image_url || 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=1200&q=80';
        const technologies = Array.isArray(project.technologies) ? project.technologies : [];
        const progress = Number(project.progress || 0);
        const category = project.category || project.category_name || 'General';

        return `
            <article class="glass-card overflow-hidden rounded-2xl">
                <div class="relative">
                    <img src="${escapeHtml(image)}" alt="${escapeHtml(project.title)}" class="h-56 w-full object-cover">
                    <div class="absolute left-4 top-4 flex gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ${statusBadge(project.status)}">${escapeHtml(project.status.replace('_', ' '))}</span>
                        ${Number(project.featured) === 1 ? '<span class="rounded-full bg-indigo-500/20 px-3 py-1 text-xs font-semibold text-indigo-300">Featured</span>' : ''}
                    </div>
                </div>
                <div class="space-y-4 p-6">
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <p class="text-sm text-gray-400">${escapeHtml(category)}</p>
                            <h2 class="text-xl font-semibold text-white">${escapeHtml(project.title)}</h2>
                        </div>
                        <span class="text-sm text-gray-400">${progress}%</span>
                    </div>
                    <p class="text-sm leading-6 text-gray-300">${escapeHtml(project.description || '')}</p>
                    <div class="h-2 w-full rounded-full bg-gray-800">
                        <div class="h-2 rounded-full bg-indigo-500" style="width:${Math.max(0, Math.min(progress, 100))}%"></div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        ${technologies.map((technology) => `<span class="rounded-full bg-gray-800 px-3 py-1 text-xs text-gray-300">${escapeHtml(technology)}</span>`).join('')}
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" data-action="edit" data-project-id="${project.id}" class="rounded-xl bg-blue-600/15 px-4 py-2 text-sm text-blue-300 hover:bg-blue-600/25">Edit</button>
                        <button type="button" data-action="delete" data-project-id="${project.id}" class="rounded-xl bg-red-600/15 px-4 py-2 text-sm text-red-300 hover:bg-red-600/25">Delete</button>
                        ${project.project_url ? `<a href="${escapeHtml(project.project_url)}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-emerald-600/15 px-4 py-2 text-sm text-emerald-300 hover:bg-emerald-600/25">Open Demo</a>` : ''}
                        ${project.github_url ? `<a href="${escapeHtml(project.github_url)}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-gray-600/20 px-4 py-2 text-sm text-gray-300 hover:bg-gray-600/35">View Code</a>` : ''}
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

function rerenderProjects() {
    renderProjectStats();
    renderProjectCards();
}

function resetProjectForm() {
    projectForm.reset();
    document.getElementById('projectIdField').value = '';
    document.getElementById('projectModalTitle').textContent = 'Add Project';
    projectSubmitButton.textContent = 'Create Project';
    document.getElementById('projectProgress').value = '0';
    projectImagePreview.src = '';
    projectImagePreview.classList.add('hidden');
    projectImagePlaceholder.classList.remove('hidden');
}

function openProjectModal(project = null) {
    resetProjectForm();

    if (project) {
        document.getElementById('projectModalTitle').textContent = 'Edit Project';
        document.getElementById('projectIdField').value = project.id;
        document.getElementById('projectTitle').value = project.title ?? '';
        document.getElementById('projectSlug').value = project.slug ?? '';
        document.getElementById('projectStatus').value = project.status ?? 'draft';
        document.getElementById('projectCategory').value = project.category || project.category_name || '';
        document.getElementById('projectProgress').value = project.progress ?? 0;
        document.getElementById('projectDescription').value = project.description ?? '';
        document.getElementById('projectFullDescription').value = project.full_description ?? '';
        document.getElementById('projectDemoUrl').value = project.project_url || project.demo_url || '';
        document.getElementById('projectGithubUrl').value = project.github_url || '';
        document.getElementById('projectImageUrl').value = project.image_url || '';
        document.getElementById('projectDisplayOrder').value = project.display_order ?? 0;
        document.getElementById('projectStartDate').value = project.start_date || '';
        document.getElementById('projectEndDate').value = project.end_date || '';
        document.getElementById('projectFeatured').checked = Number(project.featured) === 1;
        document.getElementById('projectTechnologies').value = Array.isArray(project.technologies)
            ? project.technologies.join(', ')
            : '';
        projectSubmitButton.textContent = 'Update Project';

        if (project.image_url) {
            projectImagePreview.src = project.image_url;
            projectImagePreview.classList.remove('hidden');
            projectImagePlaceholder.classList.add('hidden');
        }
    }

    projectModal.classList.remove('hidden');
    projectModal.classList.add('flex');
}

function closeProjectModal() {
    projectModal.classList.add('hidden');
    projectModal.classList.remove('flex');
    resetProjectForm();
}

async function refreshProjects() {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/projects/get_projects_data.php'), ENT_QUOTES, 'UTF-8') ?>', {
        headers: {
            'Accept': 'application/json'
        }
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to refresh projects.');
    }

    projectState.projects = payload.projects;
    rerenderProjects();
}

async function submitProjectForm(event) {
    event.preventDefault();

    const formData = new FormData(projectForm);
    const isEdit = formData.get('project_id') !== '';

    projectSubmitButton.disabled = true;
    projectSubmitButton.textContent = isEdit ? 'Updating...' : 'Creating...';

    try {
        const response = await fetch(isEdit ? '<?= htmlspecialchars(app_url('admin-panel/modules/projects/update_project.php'), ENT_QUOTES, 'UTF-8') ?>' : '<?= htmlspecialchars(app_url('admin-panel/modules/projects/add_project.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to save project.');
        }

        await refreshProjects();
        closeProjectModal();
        showProjectNotification(payload.message || 'Project saved successfully.');
    } catch (error) {
        showProjectNotification(error.message || 'Unable to save project.', 'error');
    } finally {
        projectSubmitButton.disabled = false;
        projectSubmitButton.textContent = isEdit ? 'Update Project' : 'Create Project';
    }
}

async function deleteProject(projectId) {
    const project = projectState.projects.find((item) => Number(item.id) === Number(projectId));
    if (!project) {
        return;
    }

    if (!window.confirm(`Delete "${project.title}"? This action cannot be undone.`)) {
        return;
    }

    const formData = new FormData();
    formData.append('_token', projectForm.querySelector('[name="_token"]').value);
    formData.append('project_id', projectId);

    try {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/projects/delete_project.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to delete project.');
        }

        await refreshProjects();
        showProjectNotification(payload.message || 'Project deleted successfully.');
    } catch (error) {
        showProjectNotification(error.message || 'Unable to delete project.', 'error');
    }
}

document.getElementById('projectSearchInput').addEventListener('input', (event) => {
    projectState.filters.search = event.target.value.trim().toLowerCase();
    rerenderProjects();
});

document.getElementById('projectStatusFilter').addEventListener('change', (event) => {
    projectState.filters.status = event.target.value;
    rerenderProjects();
});

document.getElementById('openProjectModalButton').addEventListener('click', () => openProjectModal());
document.getElementById('closeProjectModalButton').addEventListener('click', closeProjectModal);
document.getElementById('cancelProjectModalButton').addEventListener('click', closeProjectModal);
projectForm.addEventListener('submit', submitProjectForm);

document.getElementById('projectImageUrl').addEventListener('input', (event) => {
    const value = event.target.value.trim();
    if (value === '') {
        if (!document.getElementById('projectImageFile').files.length) {
            projectImagePreview.src = '';
            projectImagePreview.classList.add('hidden');
            projectImagePlaceholder.classList.remove('hidden');
        }
        return;
    }

    projectImagePreview.src = value;
    projectImagePreview.classList.remove('hidden');
    projectImagePlaceholder.classList.add('hidden');
});

document.getElementById('projectImageFile').addEventListener('change', (event) => {
    const [file] = event.target.files;
    if (!file) {
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        projectImagePreview.src = reader.result;
        projectImagePreview.classList.remove('hidden');
        projectImagePlaceholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
});

projectModal.addEventListener('click', (event) => {
    if (event.target === projectModal) {
        closeProjectModal();
    }
});

document.getElementById('projectCards').addEventListener('click', (event) => {
    const target = event.target.closest('button[data-action]');
    if (!target) {
        return;
    }

    const projectId = Number(target.dataset.projectId);
    const project = projectState.projects.find((item) => Number(item.id) === projectId);
    if (!project) {
        return;
    }

    if (target.dataset.action === 'edit') {
        openProjectModal(project);
        return;
    }

    if (target.dataset.action === 'delete') {
        deleteProject(projectId);
    }
});

rerenderProjects();
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>



