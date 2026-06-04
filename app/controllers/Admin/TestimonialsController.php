<?php

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Models\PortfolioRepository;

class TestimonialsController extends BaseAdminController
{
    protected string $permission = 'manage_testimonials';

    public function index(Request $request): void
    {
        $this->renderAdmin('admin/modules/testimonials/index', [
            'testimonials' => (new PortfolioRepository())->getTestimonials(),
        ], 'testimonials');
    }
}
