<?php

namespace App\Models\Admin;

use App\Models\PortfolioRepository;

class AdminPageModel
{
    protected PortfolioRepository $repository;

    public function __construct()
    {
        $this->repository = new PortfolioRepository();
    }

    public function repository(): PortfolioRepository
    {
        return $this->repository;
    }

    public function dashboardStats(): array
    {
        return $this->repository->getDashboardStats();
    }

    public function postCount(): int
    {
        return count($this->repository->getPosts());
    }
}
