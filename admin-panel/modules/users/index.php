<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_users');
$usersData = admin_repository()->getUsers();
$currentAdminId = (int) ($adminUser['id'] ?? 0);
$adminNavigationKey = 'users';

include_once dirname(__DIR__, 2) . '/includes/header.php';
$usersPayload = array_map(static function (array $user): array {
    unset($user['password_hash']);
    return $user;
}, $usersData);
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Users Management</h1>
                <p class="text-gray-400">Manage admin accounts, profile visibility, and access status.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input
                    id="userSearchInput"
                    type="search"
                    placeholder="Search users..."
                    class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72"
                >
                <select
                    id="userRoleFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Roles</option>
                    <option value="admin">Administrators</option>
                    <option value="moderator">Moderators</option>
                </select>
                <select
                    id="userStatusFilter"
                    class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"
                >
                    <option value="">All Statuses</option>
                    <option value="active">Active</option>
                    <option value="inactive">Inactive</option>
                </select>
                <button
                    type="button"
                    id="openUserModalButton"
                    class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700"
                >
                    <i class="fas fa-plus mr-2"></i>Add User
                </button>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div id="userNotification" class="hidden rounded-xl border px-4 py-3 text-sm"></div>

        <div id="userStatsGrid" class="grid grid-cols-1 gap-4 md:grid-cols-4"></div>

        <div class="glass-card overflow-hidden rounded-2xl">
            <div class="flex items-center justify-between border-b border-gray-700 px-6 py-4">
                <div>
                    <h2 class="text-lg font-semibold text-white">Admin Users</h2>
                    <p id="userTableMeta" class="text-sm text-gray-400"></p>
                </div>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-700">
                    <thead class="bg-gray-800/70">
                        <tr class="text-left text-xs uppercase tracking-wide text-gray-400">
                            <th class="px-6 py-4">User</th>
                            <th class="px-6 py-4">Role</th>
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Visibility</th>
                            <th class="px-6 py-4">Last Login</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="usersTableBody" class="divide-y divide-gray-800"></tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div id="userModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="glass-card max-h-[90vh] w-full max-w-3xl overflow-auto rounded-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 id="userModalTitle" class="text-xl font-bold text-white">Add User</h2>
                <p class="text-sm text-gray-400">Create or update an administrator account.</p>
            </div>
            <button type="button" id="closeUserModalButton" class="rounded-full bg-gray-700 px-3 py-2 text-white hover:bg-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="userForm" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="user_id" id="userIdField" value="">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Full Name</label>
                    <input id="userFullName" name="full_name" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Username</label>
                    <input id="userUsername" name="username" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Email</label>
                    <input id="userEmail" type="email" name="email" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Phone</label>
                    <input id="userPhone" name="phone" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Role</label>
                    <select id="userRole" name="role" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="admin">Administrator</option>
                        <option value="moderator">Moderator</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Status</label>
                    <select id="userStatus" name="is_active" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="1">Active</option>
                        <option value="0">Inactive</option>
                    </select>
                </div>
                <div class="flex items-center gap-3 pt-8">
                    <input id="userPublicProfile" type="checkbox" name="public_profile" value="1" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500">
                    <label for="userPublicProfile" class="text-sm text-gray-300">Show on public profile</label>
                </div>
            </div>

            <div id="userPasswordFields" class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Password</label>
                    <input id="userPassword" type="password" name="password" minlength="8" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Confirm Password</label>
                    <input id="userConfirmPassword" type="password" name="confirm_password" minlength="8" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Bio</label>
                <textarea id="userBio" name="bio" rows="3" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Location</label>
                    <input id="userLocation" name="location" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Website</label>
                    <input id="userWebsite" type="url" name="website" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">GitHub URL</label>
                    <input id="userGithub" type="url" name="github_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">LinkedIn URL</label>
                    <input id="userLinkedin" type="url" name="linkedin_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                <button type="button" id="cancelUserModalButton" class="rounded-xl bg-gray-700 px-5 py-3 text-white hover:bg-gray-600">Cancel</button>
                <button type="submit" id="userSubmitButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Create User</button>
            </div>
        </form>
    </div>
</div>

<script>
const userState = {
    users: <?= json_encode($usersPayload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    currentAdminId: <?= $currentAdminId ?>,
    filters: {
        search: '',
        role: '',
        status: ''
    }
};

const userModal = document.getElementById('userModal');
const userForm = document.getElementById('userForm');
const userSubmitButton = document.getElementById('userSubmitButton');
const userNotification = document.getElementById('userNotification');

function formatDateTime(value) {
    if (!value) {
        return 'Never';
    }

    const parsed = new Date(value.replace(' ', 'T'));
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

function escapeHtml(value) {
    return String(value ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;')
        .replace(/'/g, '&#039;');
}

function showUserNotification(message, type = 'success') {
    userNotification.className = `rounded-xl border px-4 py-3 text-sm ${
        type === 'error'
            ? 'border-red-500/40 bg-red-500/10 text-red-200'
            : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-200'
    }`;
    userNotification.textContent = message;
    userNotification.classList.remove('hidden');
}

function hideUserNotification() {
    userNotification.classList.add('hidden');
}

function filteredUsers() {
    return userState.users.filter((user) => {
        const haystack = [
            user.full_name,
            user.username,
            user.email,
            user.role,
            user.location
        ].join(' ').toLowerCase();

        const matchesSearch = haystack.includes(userState.filters.search);
        const matchesRole = userState.filters.role === '' || user.role === userState.filters.role;
        const expectedStatus = userState.filters.status;
        const actualStatus = user.is_active ? 'active' : 'inactive';
        const matchesStatus = expectedStatus === '' || expectedStatus === actualStatus;

        return matchesSearch && matchesRole && matchesStatus;
    });
}

function renderUserStats() {
    const users = filteredUsers();
    const stats = {
        total: users.length,
        active: users.filter((user) => Number(user.is_active) === 1).length,
        admin: users.filter((user) => user.role === 'admin').length,
        moderator: users.filter((user) => user.role === 'moderator').length
    };

    document.getElementById('userStatsGrid').innerHTML = `
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Visible Users</p>
            <p class="mt-2 text-3xl font-bold text-white">${stats.total}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Active Accounts</p>
            <p class="mt-2 text-3xl font-bold text-emerald-400">${stats.active}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Administrators</p>
            <p class="mt-2 text-3xl font-bold text-indigo-400">${stats.admin}</p>
        </div>
        <div class="glass-card rounded-2xl p-5">
            <p class="text-sm text-gray-400">Moderators</p>
            <p class="mt-2 text-3xl font-bold text-sky-400">${stats.moderator}</p>
        </div>
    `;
}

function renderUsersTable() {
    const users = filteredUsers();
    const tbody = document.getElementById('usersTableBody');
    document.getElementById('userTableMeta').textContent = `${users.length} result${users.length === 1 ? '' : 's'} shown`;

    if (users.length === 0) {
        tbody.innerHTML = `
            <tr>
                <td colspan="6" class="px-6 py-10 text-center text-gray-400">
                    No users matched your current filters.
                </td>
            </tr>
        `;
        return;
    }

    tbody.innerHTML = users.map((user) => {
        const avatar = user.avatar_url || `https://ui-avatars.com/api/?name=${encodeURIComponent(user.full_name)}&background=6366f1&color=fff`;
        const roleBadgeClass = user.role === 'admin'
            ? 'bg-indigo-500/15 text-indigo-300'
            : 'bg-sky-500/15 text-sky-300';
        const statusBadgeClass = Number(user.is_active) === 1
            ? 'bg-emerald-500/15 text-emerald-300'
            : 'bg-red-500/15 text-red-300';
        const visibilityText = Number(user.public_profile) === 1 ? 'Public' : 'Private';
        const visibilityClass = Number(user.public_profile) === 1
            ? 'bg-emerald-500/15 text-emerald-300'
            : 'bg-gray-600/40 text-gray-300';
        const disableDelete = Number(user.id) === userState.currentAdminId
            ? 'disabled opacity-50 cursor-not-allowed'
            : '';

        return `
            <tr class="hover:bg-gray-800/40">
                <td class="px-6 py-4">
                    <div class="flex items-center gap-4">
                        <img src="${escapeHtml(avatar)}" alt="${escapeHtml(user.full_name)}" class="h-11 w-11 rounded-full border border-gray-700 object-cover">
                        <div>
                            <p class="font-medium text-white">${escapeHtml(user.full_name)}</p>
                            <p class="text-sm text-gray-400">${escapeHtml(user.email)}</p>
                            <p class="text-xs text-gray-500">@${escapeHtml(user.username)}</p>
                        </div>
                    </div>
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold ${roleBadgeClass}">${escapeHtml(user.role)}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold ${statusBadgeClass}">${Number(user.is_active) === 1 ? 'Active' : 'Inactive'}</span>
                </td>
                <td class="px-6 py-4">
                    <span class="rounded-full px-3 py-1 text-xs font-semibold ${visibilityClass}">${visibilityText}</span>
                </td>
                <td class="px-6 py-4 text-sm text-gray-300">${escapeHtml(formatDateTime(user.last_login))}</td>
                <td class="px-6 py-4 text-right">
                    <div class="flex justify-end gap-2">
                        <button type="button" data-action="edit" data-user-id="${user.id}" class="rounded-lg bg-blue-600/15 px-3 py-2 text-sm text-blue-300 hover:bg-blue-600/25">Edit</button>
                        <button type="button" data-action="delete" data-user-id="${user.id}" class="rounded-lg bg-red-600/15 px-3 py-2 text-sm text-red-300 hover:bg-red-600/25 ${disableDelete}">Delete</button>
                    </div>
                </td>
            </tr>
        `;
    }).join('');
}

function rerenderUsers() {
    renderUserStats();
    renderUsersTable();
}

function resetUserForm() {
    userForm.reset();
    document.getElementById('userIdField').value = '';
    document.getElementById('userModalTitle').textContent = 'Add User';
    userSubmitButton.textContent = 'Create User';
    document.getElementById('userPasswordFields').classList.remove('hidden');
    document.getElementById('userPassword').required = true;
    document.getElementById('userConfirmPassword').required = true;
    document.getElementById('userPublicProfile').checked = false;
}

function openUserModal(user = null) {
    resetUserForm();

    if (user) {
        document.getElementById('userModalTitle').textContent = 'Edit User';
        document.getElementById('userIdField').value = user.id;
        document.getElementById('userFullName').value = user.full_name ?? '';
        document.getElementById('userUsername').value = user.username ?? '';
        document.getElementById('userEmail').value = user.email ?? '';
        document.getElementById('userPhone').value = user.phone ?? '';
        document.getElementById('userRole').value = user.role ?? 'moderator';
        document.getElementById('userStatus').value = Number(user.is_active) === 1 ? '1' : '0';
        document.getElementById('userBio').value = user.bio ?? '';
        document.getElementById('userLocation').value = user.location ?? '';
        document.getElementById('userWebsite').value = user.website ?? '';
        document.getElementById('userGithub').value = user.github_url ?? '';
        document.getElementById('userLinkedin').value = user.linkedin_url ?? '';
        document.getElementById('userPublicProfile').checked = Number(user.public_profile) === 1;
        document.getElementById('userPasswordFields').classList.add('hidden');
        document.getElementById('userPassword').required = false;
        document.getElementById('userConfirmPassword').required = false;
        userSubmitButton.textContent = 'Update User';
    }

    userModal.classList.remove('hidden');
    userModal.classList.add('flex');
}

function closeUserModal() {
    userModal.classList.add('hidden');
    userModal.classList.remove('flex');
    resetUserForm();
}

async function submitUserForm(event) {
    event.preventDefault();
    hideUserNotification();

    const formData = new FormData(userForm);
    const isEdit = formData.get('user_id') !== '';
    const password = formData.get('password');
    const confirmPassword = formData.get('confirm_password');

    if (!isEdit && password !== confirmPassword) {
        showUserNotification('Password confirmation does not match.', 'error');
        return;
    }

    userSubmitButton.disabled = true;
    userSubmitButton.textContent = isEdit ? 'Updating...' : 'Creating...';

    try {
        const endpoint = isEdit ? '<?= htmlspecialchars(app_url('admin-panel/modules/users/update_user.php'), ENT_QUOTES, 'UTF-8') ?>' : '<?= htmlspecialchars(app_url('admin-panel/modules/users/add_user.php'), ENT_QUOTES, 'UTF-8') ?>';
        const response = await fetch(endpoint, {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to save user.');
        }

        await refreshUsers();
        closeUserModal();
        showUserNotification(payload.message || 'User saved successfully.');
    } catch (error) {
        showUserNotification(error.message || 'Unable to save user.', 'error');
    } finally {
        userSubmitButton.disabled = false;
        userSubmitButton.textContent = isEdit ? 'Update User' : 'Create User';
    }
}

async function refreshUsers() {
    const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/users/get_users_data.php'), ENT_QUOTES, 'UTF-8') ?>', {
        headers: {
            'Accept': 'application/json'
        }
    });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to refresh users.');
    }

    userState.users = payload.users;
    rerenderUsers();
}

async function deleteUser(userId) {
    const user = userState.users.find((item) => Number(item.id) === Number(userId));
    if (!user) {
        return;
    }

    if (!window.confirm(`Delete ${user.full_name}? This action cannot be undone.`)) {
        return;
    }

    const formData = new FormData();
    formData.append('_token', userForm.querySelector('[name="_token"]').value);
    formData.append('user_id', userId);

    try {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/users/delete_user.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to delete user.');
        }

        await refreshUsers();
        showUserNotification(payload.message || 'User deleted successfully.');
    } catch (error) {
        showUserNotification(error.message || 'Unable to delete user.', 'error');
    }
}

document.getElementById('userSearchInput').addEventListener('input', (event) => {
    userState.filters.search = event.target.value.trim().toLowerCase();
    rerenderUsers();
});

document.getElementById('userRoleFilter').addEventListener('change', (event) => {
    userState.filters.role = event.target.value;
    rerenderUsers();
});

document.getElementById('userStatusFilter').addEventListener('change', (event) => {
    userState.filters.status = event.target.value;
    rerenderUsers();
});

document.getElementById('openUserModalButton').addEventListener('click', () => openUserModal());
document.getElementById('closeUserModalButton').addEventListener('click', closeUserModal);
document.getElementById('cancelUserModalButton').addEventListener('click', closeUserModal);
userForm.addEventListener('submit', submitUserForm);

userModal.addEventListener('click', (event) => {
    if (event.target === userModal) {
        closeUserModal();
    }
});

document.getElementById('usersTableBody').addEventListener('click', (event) => {
    const target = event.target.closest('button[data-action]');
    if (!target) {
        return;
    }

    const userId = Number(target.dataset.userId);
    const user = userState.users.find((item) => Number(item.id) === userId);
    if (!user) {
        return;
    }

    if (target.dataset.action === 'edit') {
        openUserModal(user);
        return;
    }

    if (target.dataset.action === 'delete' && !target.disabled) {
        deleteUser(userId);
    }
});

rerenderUsers();
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>



