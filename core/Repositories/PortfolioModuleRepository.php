<?php

declare(strict_types=1);

namespace Core\Repositories;

use App\Models\PortfolioRepository;

final class PortfolioModuleRepository
{
    private PortfolioRepository $repository;

    public function __construct()
    {
        $this->repository = new PortfolioRepository();
    }

    public function content(): PortfolioRepository
    {
        return $this->repository;
    }
}
