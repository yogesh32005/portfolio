<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\PortfolioPageModel;

class HomeController extends Controller
{
    public function index(Request $request): void
    {
        $pageModel = new PortfolioPageModel();
        $publicSiteSettings = $pageModel->settings();

        $this->view('portfolio/home', [
            'publicSiteSettings' => $publicSiteSettings,
            'isPublicModuleEnabled' => static fn (string $key, bool $default = true): bool => $pageModel->moduleEnabled($publicSiteSettings, $key, $default),
            'frontendAssetBaseUrl' => app_url('public/assets/frontend'),
            'frontendApiBaseUrl' => app_url('api'),
            'frontendAdminUrl' => app_url('admin-panel/login'),
            'frontendSiteBaseUrl' => app_url(),
            'frontendDefaultResumeUrl' => app_url('resume/Yogesh_mishra.pdf'),
        ], null);
    }
}
