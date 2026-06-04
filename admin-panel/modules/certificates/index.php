<?php
declare(strict_types=1);

use App\Core\Csrf;

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

$adminUser = require_admin_permission('manage_projects');
$certificatesData = admin_repository()->getCertificates();
$adminNavigationKey = 'certificates';

include_once dirname(__DIR__, 2) . '/includes/header.php';
?>
<div class="flex-1 flex flex-col overflow-hidden">
    <header class="glass-card border-b border-gray-700 p-6">
        <div class="flex flex-col gap-4 xl:flex-row xl:items-center xl:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-white">Certificates Management</h1>
                <p class="text-gray-400">Add certificates, publish them, and keep proof images ready for the portfolio.</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                <input id="certificateSearchInput" type="search" placeholder="Search certificates..." class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500 sm:w-72">
                <select id="certificateStatusFilter" class="rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <option value="">All Statuses</option>
                    <option value="published">Published</option>
                    <option value="draft">Draft</option>
                    <option value="archived">Archived</option>
                </select>
                <button type="button" id="openCertificateModalButton" class="rounded-xl bg-indigo-600 px-4 py-3 font-medium text-white transition-colors hover:bg-indigo-700">
                    <i class="fas fa-plus mr-2"></i>Add Certificate
                </button>
            </div>
        </div>
    </header>

    <div class="flex-1 overflow-auto p-6 space-y-6">
        <div id="certificateNotification" class="hidden rounded-xl border px-4 py-3 text-sm"></div>
        <div id="certificateStatsGrid" class="grid grid-cols-1 gap-4 md:grid-cols-4"></div>
        <div id="certificateCards" class="grid grid-cols-1 gap-6 xl:grid-cols-2"></div>
    </div>
</div>

<div id="certificateModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/60 p-4">
    <div class="glass-card max-h-[92vh] w-full max-w-4xl overflow-auto rounded-2xl p-6">
        <div class="mb-6 flex items-center justify-between">
            <div>
                <h2 id="certificateModalTitle" class="text-xl font-bold text-white">Add Certificate</h2>
                <p class="text-sm text-gray-400">Use a clear certificate image for the public detail page.</p>
            </div>
            <button type="button" id="closeCertificateModalButton" class="rounded-full bg-gray-700 px-3 py-2 text-white hover:bg-gray-600">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <form id="certificateForm" class="space-y-4">
            <input type="hidden" name="_token" value="<?= htmlspecialchars(Csrf::token(), ENT_QUOTES, 'UTF-8') ?>">
            <input type="hidden" name="certificate_id" id="certificateIdField" value="">

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Title</label>
                    <input id="certificateTitle" name="title" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Slug</label>
                    <input id="certificateSlug" name="slug" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="Optional auto-generated slug">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Issuer</label>
                    <input id="certificateIssuer" name="issuer" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Status</label>
                    <select id="certificateStatus" name="status" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                        <option value="archived">Archived</option>
                    </select>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Credential ID</label>
                    <input id="certificateCredentialId" name="credential_id" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Short Description</label>
                <textarea id="certificateDescription" name="description" rows="3" required class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Detailed Content</label>
                <textarea id="certificateFullDescription" name="full_description" rows="5" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500"></textarea>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Certificate URL</label>
                    <input id="certificateUrl" type="url" name="certificate_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Image URL</label>
                    <input id="certificateImageUrl" type="url" name="image_url" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-[1fr_220px]">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Upload Certificate Image</label>
                    <input id="certificateImageFile" type="file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif" class="w-full rounded-xl border border-dashed border-gray-600 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <p class="mt-2 text-xs text-gray-500">Supported: JPG, PNG, WEBP, GIF up to 5MB.</p>
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Preview</label>
                    <div class="overflow-hidden rounded-2xl border border-gray-700 bg-gray-800/70">
                        <img id="certificateImagePreview" src="" alt="Certificate preview" class="hidden h-40 w-full object-cover">
                        <div id="certificateImagePlaceholder" class="flex h-40 items-center justify-center text-sm text-gray-500">No image selected</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-4">
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Display Order</label>
                    <input id="certificateDisplayOrder" type="number" name="display_order" min="0" value="0" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Issue Date</label>
                    <input id="certificateIssueDate" type="date" name="issue_date" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div>
                    <label class="mb-2 block text-sm font-medium text-gray-300">Expiry Date</label>
                    <input id="certificateExpiryDate" type="date" name="expiry_date" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500">
                </div>
                <div class="flex items-center gap-3 pt-8">
                    <input id="certificateFeatured" type="checkbox" name="featured" value="1" class="h-4 w-4 rounded border-gray-600 bg-gray-800 text-indigo-500 focus:ring-indigo-500">
                    <label for="certificateFeatured" class="text-sm text-gray-300">Featured</label>
                </div>
            </div>

            <div>
                <label class="mb-2 block text-sm font-medium text-gray-300">Skills / Topics</label>
                <input id="certificateSkills" name="skills" class="w-full rounded-xl border border-gray-700 bg-gray-800 px-4 py-3 text-white focus:outline-none focus:ring-2 focus:ring-indigo-500" placeholder="PHP, MySQL, Web Development">
            </div>

            <div class="flex justify-end gap-3 border-t border-gray-700 pt-4">
                <button type="button" id="cancelCertificateModalButton" class="rounded-xl bg-gray-700 px-5 py-3 text-white hover:bg-gray-600">Cancel</button>
                <button type="submit" id="certificateSubmitButton" class="rounded-xl bg-indigo-600 px-5 py-3 font-medium text-white hover:bg-indigo-700">Create Certificate</button>
            </div>
        </form>
    </div>
</div>

<script>
const certificateState = {
    certificates: <?= json_encode($certificatesData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?>,
    filters: { search: '', status: '' }
};

const certificateModal = document.getElementById('certificateModal');
const certificateForm = document.getElementById('certificateForm');
const certificateSubmitButton = document.getElementById('certificateSubmitButton');
const certificateNotification = document.getElementById('certificateNotification');
const certificateImagePreview = document.getElementById('certificateImagePreview');
const certificateImagePlaceholder = document.getElementById('certificateImagePlaceholder');

function escapeHtml(value) {
    return String(value ?? '').replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;').replace(/"/g, '&quot;').replace(/'/g, '&#039;');
}

function showCertificateNotification(message, type = 'success') {
    certificateNotification.className = `rounded-xl border px-4 py-3 text-sm ${type === 'error' ? 'border-red-500/40 bg-red-500/10 text-red-200' : 'border-emerald-500/40 bg-emerald-500/10 text-emerald-200'}`;
    certificateNotification.textContent = message;
    certificateNotification.classList.remove('hidden');
}

function filteredCertificates() {
    return certificateState.certificates.filter((certificate) => {
        const haystack = [certificate.title, certificate.issuer, certificate.description, ...(Array.isArray(certificate.skills) ? certificate.skills : [])].join(' ').toLowerCase();
        return haystack.includes(certificateState.filters.search) && (certificateState.filters.status === '' || certificate.status === certificateState.filters.status);
    });
}

function statusBadge(status) {
    return {
        published: 'bg-emerald-500/15 text-emerald-300',
        draft: 'bg-sky-500/15 text-sky-300',
        archived: 'bg-gray-600/40 text-gray-300'
    }[status] || 'bg-gray-600/40 text-gray-300';
}

function renderCertificateStats() {
    const certificates = filteredCertificates();
    document.getElementById('certificateStatsGrid').innerHTML = `
        <div class="glass-card rounded-2xl p-5"><p class="text-sm text-gray-400">Visible Certificates</p><p class="mt-2 text-3xl font-bold text-white">${certificates.length}</p></div>
        <div class="glass-card rounded-2xl p-5"><p class="text-sm text-gray-400">Published</p><p class="mt-2 text-3xl font-bold text-emerald-400">${certificates.filter((item) => item.status === 'published').length}</p></div>
        <div class="glass-card rounded-2xl p-5"><p class="text-sm text-gray-400">Featured</p><p class="mt-2 text-3xl font-bold text-amber-400">${certificates.filter((item) => Number(item.featured) === 1).length}</p></div>
        <div class="glass-card rounded-2xl p-5"><p class="text-sm text-gray-400">Drafts</p><p class="mt-2 text-3xl font-bold text-sky-400">${certificates.filter((item) => item.status === 'draft').length}</p></div>
    `;
}

function renderCertificateCards() {
    const certificates = filteredCertificates();
    const container = document.getElementById('certificateCards');

    if (certificates.length === 0) {
        container.innerHTML = '<div class="glass-card col-span-full rounded-2xl p-10 text-center text-gray-400">No certificates matched your current filters.</div>';
        return;
    }

    container.innerHTML = certificates.map((certificate) => {
        const image = certificate.image_url || 'https://images.unsplash.com/photo-1523580494863-6f3031224c94?auto=format&fit=crop&w=1200&q=80';
        const skills = Array.isArray(certificate.skills) ? certificate.skills : [];

        return `
            <article class="glass-card overflow-hidden rounded-2xl">
                <div class="relative">
                    <img src="${escapeHtml(image)}" alt="${escapeHtml(certificate.title)}" class="h-56 w-full object-cover">
                    <div class="absolute left-4 top-4 flex gap-2">
                        <span class="rounded-full px-3 py-1 text-xs font-semibold ${statusBadge(certificate.status)}">${escapeHtml(certificate.status)}</span>
                        ${Number(certificate.featured) === 1 ? '<span class="rounded-full bg-amber-500/20 px-3 py-1 text-xs font-semibold text-amber-300">Featured</span>' : ''}
                    </div>
                </div>
                <div class="space-y-4 p-6">
                    <div>
                        <p class="text-sm text-gray-400">${escapeHtml(certificate.issuer || 'Issuer')}</p>
                        <h2 class="text-xl font-semibold text-white">${escapeHtml(certificate.title)}</h2>
                    </div>
                    <p class="text-sm leading-6 text-gray-300">${escapeHtml(certificate.description || '')}</p>
                    <div class="flex flex-wrap gap-2">${skills.map((skill) => `<span class="rounded-full bg-gray-800 px-3 py-1 text-xs text-gray-300">${escapeHtml(skill)}</span>`).join('')}</div>
                    <div class="flex flex-wrap gap-3">
                        <button type="button" data-action="edit" data-certificate-id="${certificate.id}" class="rounded-xl bg-blue-600/15 px-4 py-2 text-sm text-blue-300 hover:bg-blue-600/25">Edit</button>
                        <button type="button" data-action="delete" data-certificate-id="${certificate.id}" class="rounded-xl bg-red-600/15 px-4 py-2 text-sm text-red-300 hover:bg-red-600/25">Delete</button>
                        ${certificate.certificate_url ? `<a href="${escapeHtml(certificate.certificate_url)}" target="_blank" rel="noopener noreferrer" class="rounded-xl bg-emerald-600/15 px-4 py-2 text-sm text-emerald-300 hover:bg-emerald-600/25">Verify</a>` : ''}
                    </div>
                </div>
            </article>
        `;
    }).join('');
}

function rerenderCertificates() {
    renderCertificateStats();
    renderCertificateCards();
}

function resetCertificateForm() {
    certificateForm.reset();
    document.getElementById('certificateIdField').value = '';
    document.getElementById('certificateModalTitle').textContent = 'Add Certificate';
    certificateSubmitButton.textContent = 'Create Certificate';
    document.getElementById('certificateDisplayOrder').value = '0';
    certificateImagePreview.src = '';
    certificateImagePreview.classList.add('hidden');
    certificateImagePlaceholder.classList.remove('hidden');
}

function openCertificateModal(certificate = null) {
    resetCertificateForm();

    if (certificate) {
        document.getElementById('certificateModalTitle').textContent = 'Edit Certificate';
        document.getElementById('certificateIdField').value = certificate.id;
        document.getElementById('certificateTitle').value = certificate.title ?? '';
        document.getElementById('certificateSlug').value = certificate.slug ?? '';
        document.getElementById('certificateIssuer').value = certificate.issuer ?? '';
        document.getElementById('certificateStatus').value = certificate.status ?? 'draft';
        document.getElementById('certificateCredentialId').value = certificate.credential_id ?? '';
        document.getElementById('certificateDescription').value = certificate.description ?? '';
        document.getElementById('certificateFullDescription').value = certificate.full_description ?? '';
        document.getElementById('certificateUrl').value = certificate.certificate_url || '';
        document.getElementById('certificateImageUrl').value = certificate.image_url || '';
        document.getElementById('certificateDisplayOrder').value = certificate.display_order ?? 0;
        document.getElementById('certificateIssueDate').value = certificate.issue_date || '';
        document.getElementById('certificateExpiryDate').value = certificate.expiry_date || '';
        document.getElementById('certificateFeatured').checked = Number(certificate.featured) === 1;
        document.getElementById('certificateSkills').value = Array.isArray(certificate.skills) ? certificate.skills.join(', ') : '';
        certificateSubmitButton.textContent = 'Update Certificate';

        if (certificate.image_url) {
            certificateImagePreview.src = certificate.image_url;
            certificateImagePreview.classList.remove('hidden');
            certificateImagePlaceholder.classList.add('hidden');
        }
    }

    certificateModal.classList.remove('hidden');
    certificateModal.classList.add('flex');
}

function closeCertificateModal() {
    certificateModal.classList.add('hidden');
    certificateModal.classList.remove('flex');
    resetCertificateForm();
}

async function refreshCertificates() {
    const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/certificates/get_certificates_data.php'), ENT_QUOTES, 'UTF-8') ?>', { headers: { 'Accept': 'application/json' } });
    const payload = await response.json();

    if (!response.ok || !payload.success) {
        throw new Error(payload.message || 'Unable to refresh certificates.');
    }

    certificateState.certificates = payload.certificates;
    rerenderCertificates();
}

async function submitCertificateForm(event) {
    event.preventDefault();

    const formData = new FormData(certificateForm);
    const isEdit = formData.get('certificate_id') !== '';
    certificateSubmitButton.disabled = true;
    certificateSubmitButton.textContent = isEdit ? 'Updating...' : 'Creating...';

    try {
        const response = await fetch(isEdit ? '<?= htmlspecialchars(app_url('admin-panel/modules/certificates/update_certificate.php'), ENT_QUOTES, 'UTF-8') ?>' : '<?= htmlspecialchars(app_url('admin-panel/modules/certificates/add_certificate.php'), ENT_QUOTES, 'UTF-8') ?>', {
            method: 'POST',
            body: formData
        });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to save certificate.');
        }

        await refreshCertificates();
        closeCertificateModal();
        showCertificateNotification(payload.message || 'Certificate saved successfully.');
    } catch (error) {
        showCertificateNotification(error.message || 'Unable to save certificate.', 'error');
    } finally {
        certificateSubmitButton.disabled = false;
        certificateSubmitButton.textContent = isEdit ? 'Update Certificate' : 'Create Certificate';
    }
}

async function deleteCertificate(certificateId) {
    const certificate = certificateState.certificates.find((item) => Number(item.id) === Number(certificateId));
    if (!certificate || !window.confirm(`Delete "${certificate.title}"? This action cannot be undone.`)) {
        return;
    }

    const formData = new FormData();
    formData.append('_token', certificateForm.querySelector('[name="_token"]').value);
    formData.append('certificate_id', certificateId);

    try {
        const response = await fetch('<?= htmlspecialchars(app_url('admin-panel/modules/certificates/delete_certificate.php'), ENT_QUOTES, 'UTF-8') ?>', { method: 'POST', body: formData });
        const payload = await response.json();

        if (!response.ok || !payload.success) {
            throw new Error(payload.message || 'Unable to delete certificate.');
        }

        await refreshCertificates();
        showCertificateNotification(payload.message || 'Certificate deleted successfully.');
    } catch (error) {
        showCertificateNotification(error.message || 'Unable to delete certificate.', 'error');
    }
}

document.getElementById('certificateSearchInput').addEventListener('input', (event) => {
    certificateState.filters.search = event.target.value.trim().toLowerCase();
    rerenderCertificates();
});

document.getElementById('certificateStatusFilter').addEventListener('change', (event) => {
    certificateState.filters.status = event.target.value;
    rerenderCertificates();
});

document.getElementById('openCertificateModalButton').addEventListener('click', () => openCertificateModal());
document.getElementById('closeCertificateModalButton').addEventListener('click', closeCertificateModal);
document.getElementById('cancelCertificateModalButton').addEventListener('click', closeCertificateModal);
certificateForm.addEventListener('submit', submitCertificateForm);

document.getElementById('certificateImageUrl').addEventListener('input', (event) => {
    const value = event.target.value.trim();
    if (value === '') {
        if (!document.getElementById('certificateImageFile').files.length) {
            certificateImagePreview.src = '';
            certificateImagePreview.classList.add('hidden');
            certificateImagePlaceholder.classList.remove('hidden');
        }
        return;
    }

    certificateImagePreview.src = value;
    certificateImagePreview.classList.remove('hidden');
    certificateImagePlaceholder.classList.add('hidden');
});

document.getElementById('certificateImageFile').addEventListener('change', (event) => {
    const [file] = event.target.files;
    if (!file) {
        return;
    }

    const reader = new FileReader();
    reader.onload = () => {
        certificateImagePreview.src = reader.result;
        certificateImagePreview.classList.remove('hidden');
        certificateImagePlaceholder.classList.add('hidden');
    };
    reader.readAsDataURL(file);
});

certificateModal.addEventListener('click', (event) => {
    if (event.target === certificateModal) {
        closeCertificateModal();
    }
});

document.getElementById('certificateCards').addEventListener('click', (event) => {
    const target = event.target.closest('button[data-action]');
    if (!target) {
        return;
    }

    const certificateId = Number(target.dataset.certificateId);
    const certificate = certificateState.certificates.find((item) => Number(item.id) === certificateId);
    if (!certificate) {
        return;
    }

    if (target.dataset.action === 'edit') {
        openCertificateModal(certificate);
        return;
    }

    if (target.dataset.action === 'delete') {
        deleteCertificate(certificateId);
    }
});

rerenderCertificates();
</script>
<?php include_once dirname(__DIR__, 2) . '/includes/footer.php'; ?>
