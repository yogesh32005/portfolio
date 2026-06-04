<?php

namespace App\Models;

class PortfolioPageModel
{
    private PortfolioRepository $repository;

    public function __construct()
    {
        $this->repository = new PortfolioRepository();
    }

    public function settings(): array
    {
        return $this->repository->getSiteSettings();
    }

    public function moduleEnabled(array $settings, string $key, bool $default = true): bool
    {
        if (!array_key_exists($key, $settings)) {
            return $default;
        }

        return in_array(strtolower(trim((string) $settings[$key])), ['1', 'true', 'yes', 'on'], true);
    }
}
