<?php

namespace App\Models\Admin;

class AdminCertificatesModel extends AdminPageModel
{
    public function all(): array
    {
        return $this->repository()->getCertificates();
    }

    public function store(array $payload): int
    {
        return $this->repository()->createCertificate($payload);
    }

    public function update(int $certificateId, array $payload): void
    {
        $this->repository()->updateCertificate($certificateId, $payload);
    }

    public function delete(int $certificateId): void
    {
        $this->repository()->deleteCertificate($certificateId);
    }
}
