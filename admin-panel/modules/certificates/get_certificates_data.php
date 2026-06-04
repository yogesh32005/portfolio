<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/includes/rbac.php';

require_admin_permission('manage_projects');
$certificates = admin_repository()->getCertificates();
admin_json(true, 'Certificates loaded.', [
    'certificates' => $certificates,
    'stats' => [
        'totalCertificates' => count($certificates),
        'publishedCertificates' => count(array_filter($certificates, static fn (array $certificate): bool => ($certificate['status'] ?? '') === 'published')),
        'draftCertificates' => count(array_filter($certificates, static fn (array $certificate): bool => ($certificate['status'] ?? '') === 'draft')),
        'featuredCertificates' => count(array_filter($certificates, static fn (array $certificate): bool => !empty($certificate['featured']))),
    ],
]);
