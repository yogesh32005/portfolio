<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_blog');
$postsData = admin_repository()->getPosts();
$adminNavigationKey = 'blog';

include_once dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Blog Management</h1>
                <p class="text-gray-400">Create, schedule, publish, and maintain blog content from one place.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="blogSearchInput"
                    type="search"
                    placeholder="Search posts..."
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72"
                >
                <select
                    id="blogStatusFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="scheduled">Scheduled</option>
                </select>
                <button
                    type="button"
                    id="openBlogModalButton"
                    class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700"
                >
                    <i class="fas fa-plus mr-2"></i>Create New Blog
                </button>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div id="blogNotification" class="hidden rounded-xl border px-4 py-3 text-sm"></div>
        <div id="blogStatsGrid" class="grid grid-cols-1 gap-4 md:grid-cols-4"></div>
        <div id="blogCards" class="grid grid-cols-1 gap-6 xl:grid-cols-2"></div>
    </div>
</div>

<div id="blogModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="glass-card max-h-[92vh] w-full max-w-4xl overflow-auto rounded-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 id="blogModalTitle" class="text-xl font-bold text-white">Create Blog Post</h2>
                <p class="text-sm text-gray-400">Write structured content with optional scheduling and image upload.</p>
            </div>
            <button type="button" id="closeBlogModalButton" class="rounded-full bg-gray-700 px-3 py-2 text-white hover:bg-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="blogForm" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="post_id" id="blogPostIdField" value="">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Title</label>
                    <input id="blogTitle" name="title" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Slug</label>
                    <input id="blogSlug" name="slug" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Optional auto-generated slug">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Category</label>
                    <input id="blogCategory" name="category" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Web Development">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Status</label>
                    <select id="blogStatus" name="status" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="scheduled">Scheduled</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Schedule Time</label>
                    <input id="blogScheduledAt" type="datetime-local" name="scheduled_at" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Excerpt</label>
                <textarea id="blogExcerpt" name="excerpt" rows="3" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Content</label>
                <textarea id="blogContent" name="content" rows="10" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Tags</label>
                    <input id="blogTags" name="tags" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="PHP, MVC, MySQL">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Featured Image URL</label>
                    <input id="blogImageUrl" type="url" name="featured_image" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_220px]">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Upload Featured Image</label>
                    <input id="blogImageFile" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p class="mt-2 text-xs text-gray-500">Supported: JPG, PNG, WEBP, GIF up to 5MB.</p>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Preview</label>
                    <div class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800/70">
                        <img id="blogImagePreview" src="" alt="Blog preview" class="hidden h-40 w-full object-cover">
                        <div id="blogImagePlaceholder" class="flex h-40 items-center justify-center text-sm text-gray-500">No image selected</div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                <button type="button" id="cancelBlogModalButton" class="rounded-xl bg-gray-700 px-5 py-3 text-white hover:bg-gray-600">Cancel</button>
                <button type="submit" id="blogSubmitButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Create Post</button>
            </div>
        </form>
    </div>
</div>

<script>
const blogState = {
    posts: <?= json_encode($postsData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    filters: {
        search: '',
        status: ''
    }
};

const blogModal = document.getElementById('blogModal');
const blogForm = document.getElementById('blogForm');
const blogSubmitButton = document.getElementById('blogSubmitButton');
const blogNotification = document.getElementById('blogNotification');
const blogImagePreview = document.getElementById('blogImagePreview');
const blogImagePlaceholder = document.getElementById('blogImagePlaceholder');

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function formatDateTime(value) {
    if (!value) {
        return 'Not scheduled';
    }

    const parsed = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(parsed.getTime())) {
        return value;
    }

    return parsed.toLocaleString('en-IN', {
        day: '2-digit',
        month: 'short',
        year: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    });
}

function showBlogNotification(message, type = 'success') {
    blogNotification.className = `rounded-xl border px-4 py-3 text-sm ${
        type === 'error'
            ? 'border-red-500/40 bg-red-500/10 text-red-200'
            : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-200'
    }`;
    blogNotification.textContent = message;
    blogNotification.classList.remove('hidden');
}

function filteredPosts() {
    return blogState.posts.filter((post) => {
        const haystack = [
            post.title,
            post.category,
            post.excerpt,
            ...(Array.isArray(post.tags) ? post.tags : [])
        ].join(' ').toLowerCase();

        const matchesSearch = haystack.includes(blogState.filters.search);
        const matchesStatus = blogState.filters.status === '' || post.status === blogState.filters.status;

        return matchesSearch && matchesStatus;
    });
}

function renderBlogStats() {
    const posts = filteredPosts();
    const stats = {
        total: posts.length,
        published: posts.filter((post) => post.status === 'published').length,
        draft: posts.filter((post) => post.status === 'draft').length,
        scheduled: posts.filter((post) => post.status === 'scheduled').length
    };

    document.getElementById('blogStatsGrid').innerHTML = `
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Visible Posts</p>
            <p class="mt-2 text-3xl font-bold text-white">${stats.total}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Published</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">${stats.published}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Draft</p>
            <p class="mt-2 text-3xl font-bold text-sky-400">${stats.draft}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Scheduled</p>
            <p class="mt-2 text-3xl font-bold text-amber-400">${stats.scheduled}</p>
        </div>
    `;
}

function statusClass(status) {
    switch (status) {
        case 'published':
            return 'bg-emerald-500/15 text-emerald-300';
        case 'scheduled':
            return 'bg-amber-500/15 text-amber-300';
        default:
            return 'bg-sky-500/15 text-sky-300';
    }
}

function renderBlogCards() {
    const posts = filteredPosts();
    const container = document.getElementById('blogCards');

    if (posts.length === 0) {
        container.innerHTML = '<div class="glass-card col-span-full rounded-2xl p-10 text-center text-gray-400">No blog posts matched your current filters.</div>';
        return;
    }

    container.innerHTML = posts.map((post) => {
        const image = post.featured_image || 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1200&q=80';
        const tags = Array.isArray(post.tags) ? post.tags : [];
        return `
            <article class="glass-card overflow-hidden rounded-2xl">
                <img src="${escapeHtml(image)}" alt="${escapeHtml(post.title)}" class="h-56 w-full object-cover">
                <div class="space-y-4 p-6">
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ${statusClass(post.status)}">${escapeHtml(post.status)}</span>
                        <span class="text-sm text-gray-400">${escapeHtml(post.category)}</span>
                        <span class="text-sm text-gray-500">${escapeHtml(formatDateTime(post.created_at))}</span>
                    </div>
                    <div>
                        <h2 class="text-xl font-semibold text-white">${escapeHtml(post.title)}</h2>
                        <p class="mt-2 text-sm leading-6 text-gray-300">${escapeHtml(post.excerpt || '')}</p>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        ${tags.map((tag) => `<span class="rounded-full bg-gray-800 px-3 py-1 text-xs text-gray-300">${escapeHtml(tag)}</span>`).join('')}
                    </div>
                    <div class="rounded-2xl bg-gray-800/70 p-4 text-sm text-gray-400">
                        <p><span class="text-gray-500">Views:</span> <span class="text-white">${Number(post.views || 0)}</span></p>
                        <p class="mt-2"><span class="text-gray-500">Schedule:</span> <span class="text-white">${escapeHtml(formatDateTime(post.scheduled_at))}</span></p>
                    </div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" data-action="edit" data-post-id="${post.id}" class="rounded-xl bg-blue-600/15 px-4 py-2 text-sm text-blue-300 hover:bg-blue-600/25">Edit</button>
                        <button type="button" data-action="delete" data-post-id="${post.id}" class="rounded-xl bg-red-600/15 px-4 py-2 text-sm text-red-300 hover:bg-red-600/25">Delete</button>
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

function rerenderBlog() {
    renderBlogStats();
    renderBlogCards();
}

function resetBlogForm() {
    blogForm.reset();
    document.getElementById('blogPostIdField').value = '';
    document.getElementById('blogModalTitle').textContent = 'Create Blog Post';
    blogSubmitButton.textContent = 'Create Post';
    blogImagePreview.src = '';
    blogImagePreview.classList.add('hidden');
    blogImagePlaceholder.classList.remove('hidden');
}

function toDatetimeLocal(value) {
    if (!value) {
        return '';
    }

    const parsed = new Date(String(value).replace(' ', 'T'));
    if (Number.isNaN(parsed.getTime())) {
        return '';
    }

    const year = parsed.getFullYear();
    const month = String(parsed.getMonth() + 1).padStart(2, '0');
    const day = String(parsed.getDate()).padStart(2, '0');
    const hour = String(parsed.getHours()).padStart(2, '0');
    const minute = String(parsed.getMinutes()).padStart(2, '0');
    return `${year}-${month}-${day}T${hour}:${minute}`;
}

function openBlogModal(post = null) {
    resetBlogForm();

    if (post) {
        document.getElementById('blogModalTitle').textContent = 'Edit Blog Post';
        document.getElementById('blogPostIdField').value = post.id;
        document.getElementById('blogTitle').value = post.title ?? '';
        document.getElementById('blogSlug').value = post.slug ?? '';
        document.getElementById('blogCategory').value = post.category ?? '';
        document.getElementById('blogStatus').value = post.status ?? 'draft';
        document.getElementById('blogScheduledAt').value = toDatetimeLocal(post.scheduled_at);
        document.getElementById('blogExcerpt').value = post.excerpt ?? '';
        document.getElementById('blogContent').value = post.content ?? '';
        document.getElementById('blogTags').value = Array.isArray(post.tags) ? post.tags.join(', ') : '';
        document.getElementById('blogImageUrl').value = post.featured_image ?? '';
        blogSubmitButton.textContent = 'Update Post';

        if (post.featured_image) {
            blogImagePreview.src = post.featured_image;
            blogImagePreview.classList.remove('hidden');
            blogImagePlaceholder.classList.add('hidden');
        }
    }

    blogModal.classList.remove('hidden');
    blogModal.classList.add('flex');
}

function closeBlogModal() {
    blogModal.classList.add('hidden');
    blogModal.classList.remove('flex');
    resetBlogForm();
}

async function refreshBlogPosts() {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/blog/get_posts_data.php'), ENT_QUOTES, 'UTF-8') ?>', {
        headers: {
            'Accept': 'application/json'
        }
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to refresh blog posts.');
    }

    blogState.posts = payload.posts;
    rerenderBlog();
}

async function submitBlogForm(event) {
    event.preventDefault();

    const formData = new FormData(blogForm);
    const isEdit = formData.get('post_id') !== '';

    blogSubmitButton.disabled = true;
    blogSubmitButton.textContent = isEdit ? 'Updating...' : 'Creating...';

    try {
        const response = await fetch(isEdit ? '<?= htmlspecialchars(app_url('admin-panel/modules/blog/update_post.php'), ENT_QUOTES, 'UTF-8') ?>' : '<?= htmlspecialchars(app_url('admin-panel/modules/blog/add_post.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to save blog post.');
        }

        await refreshBlogPosts();
        closeBlogModal();
        showBlogNotification(payload.message || 'Blog post saved successfully.');
    } catch (error) {
        showBlogNotification(error.message || 'Unable to save blog post.', 'error');
    } finally {
        blogSubmitButton.disabled = false;
        blogSubmitButton.textContent = isEdit ? 'Update Post' : 'Create Post';
    }
}

async function deleteBlogPost(postId) {
    const post = blogState.posts.find((item) => Number(item.id) === Number(postId));
    if (!post) {
        return;
    }

    if (!window.confirm(`Delete "${post.title}"? This action cannot be undone.`)) {
        return;
    }

    const formData = new FormData();
    formData.append('_token', blogForm.querySelector('[name="_token"]').value);
    formData.append('post_id', String(postId));

    try {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/blog/delete_post.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to delete blog post.');
        }

        await refreshBlogPosts();
        showBlogNotification(payload.message || 'Blog post deleted successfully.');
    } catch (error) {
        showBlogNotification(error.message || 'Unable to delete blog post.', 'error');
    }
}

document.getElementById('blogSearchInput').addEventListener('input', (event) => {
    blogState.filters.search = event.target.value.trim().toLowerCase();
    rerenderBlog();
});

document.getElementById('blogStatusFilter').addEventListener('change', (event) => {
    blogState.filters.status = event.target.value;
    rerenderBlog();
});

document.getElementById('openBlogModalButton').addEventListener('click', () => openBlogModal());
document.getElementById('closeBlogModalButton').addEventListener('click', closeBlogModal);
document.getElementById('cancelBlogModalButton').addEventListener('click', closeBlogModal);
blogForm.addEventListener('submit', submitBlogForm);

document.getElementById('blogImageUrl').addEventListener('input', (event) => {
    const value = event.target.value.trim();
    if (value === '') {
        if (!document.getElementById('blogImageFile').files.length) {
            blogImagePreview.src = '';
            blogImagePreview.classList.add('hidden');
            blogImagePlaceholder.classList.remove('hidden');
        }
        return;
    }

    blogImagePreview.src = value;
    blogImagePreview.classList.remove('hidden');
    blogImagePlaceholder.classList.add('hidden');
});

document.getElementById('blogImageFile').addEventListener('change', (event) => {
    const [file] = event.target.files;
    if (!file) {
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        blogImagePreview.src = reader.result;
        blogImagePreview.classList.remove('hidden');
        blogImagePlaceholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
});

blogModal.addEventListener('click', (event) => {
    if (event.target === blogModal) {
        closeBlogModal();
    }
});

document.getElementById('blogCards').addEventListener('click', (event) => {
    const button = event.target.closest('button[data-action]');
    if (!button) {
        return;
    }

    const postId = Number(button.dataset.postId);
    const post = blogState.posts.find((item) => Number(item.id) === postId);
    if (!post) {
        return;
    }

    if (button.dataset.action === 'edit') {
        openBlogModal(post);
        return;
    }

    if (button.dataset.action === 'delete') {
        deleteBlogPost(postId);
    }
});

rerenderBlog();
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>


