<?php

declare(strict_types=1);

use App\Models\PortfolioRepository;

if (!function_exists('portfolio_repository')) {
    function portfolio_repository(): PortfolioRepository
    {
        static $repository = null;

        if (!$repository instanceof PortfolioRepository) {
            $repository = new PortfolioRepository();
        }

        return $repository;
    }
}
