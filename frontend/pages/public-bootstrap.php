<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap/init.php';
require_once dirname(__DIR__, 2) . '/functions.php';

$pageModel = new \App\Models\PortfolioPageModel();
$publicSiteSettings = $pageModel->settings();
$isPublicModuleEnabled = static fn (string $key, bool $default = true): bool => $pageModel->moduleEnabled($publicSiteSettings, $key, $default);
$frontendAssetBaseUrl = app_url('assets');
$frontendApiBaseUrl = app_url('api');
$frontendAdminUrl = app_url('admin-panel/auth/login.php');
$frontendSiteBaseUrl = app_url();
$frontendDefaultResumeUrl = app_url('resume/Yogesh_mishra.pdf');
