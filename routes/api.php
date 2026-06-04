<?php

use App\Controllers\Api\AuthApiController;
use App\Controllers\Api\OrderApiController;
use App\Controllers\Api\PortfolioContentController;
use App\Controllers\Api\ProductApiController;
use App\Middleware\AuthMiddleware;
use App\Middleware\PermissionMiddleware;

$router->post('/api/auth/login', [AuthApiController::class, 'login']);
$router->post('/api/auth/register', [AuthApiController::class, 'register']);
$router->post('/api/auth/refresh-token', [AuthApiController::class, 'refresh']);
$router->post('/api/auth/logout', [AuthApiController::class, 'logout']);
$router->get('/api/products', [ProductApiController::class, 'index']);
$router->get('/api/products/{slug}', [ProductApiController::class, 'show']);
$router->get('/api/orders', [OrderApiController::class, 'index'], [AuthMiddleware::class]);
$router->post('/api/orders', [OrderApiController::class, 'store'], [AuthMiddleware::class]);
$router->get('/api/admin/products', [ProductApiController::class, 'adminIndex'], [AuthMiddleware::class, PermissionMiddleware::class]);
$router->post('/api/admin/products', [ProductApiController::class, 'adminStore'], [AuthMiddleware::class, PermissionMiddleware::class]);
$router->post('/api/admin/products/{id}', [ProductApiController::class, 'adminUpdate'], [AuthMiddleware::class, PermissionMiddleware::class]);
$router->post('/api/admin/products/{id}/delete', [ProductApiController::class, 'adminDelete'], [AuthMiddleware::class, PermissionMiddleware::class]);

$router->get('/api/public/site', [PortfolioContentController::class, 'site']);
$router->get('/api/public/about', [PortfolioContentController::class, 'about']);
$router->get('/api/public/skills', [PortfolioContentController::class, 'skills']);
$router->get('/api/public/projects', [PortfolioContentController::class, 'projects']);
$router->get('/api/public/certificates', [PortfolioContentController::class, 'certificates']);
$router->get('/api/public/testimonials', [PortfolioContentController::class, 'testimonials']);
$router->get('/api/public/posts', [PortfolioContentController::class, 'posts']);
$router->get('/api/public/services', [PortfolioContentController::class, 'services']);
$router->get('/api/public/team', [PortfolioContentController::class, 'team']);
$router->get('/api/public/clients', [PortfolioContentController::class, 'clients']);
$router->get('/api/public/achievements', [PortfolioContentController::class, 'achievements']);
$router->get('/api/public/process', [PortfolioContentController::class, 'process']);
$router->get('/api/public/contact', [PortfolioContentController::class, 'contact']);
$router->get('/api/public/footer', [PortfolioContentController::class, 'footer']);
$router->get('/api/public/cta', [PortfolioContentController::class, 'cta']);
$router->post('/api/public/contact-messages', [PortfolioContentController::class, 'storeContact']);
$router->post('/api/contacts', [PortfolioContentController::class, 'storeContact']);
$router->post('/api/messages', [PortfolioContentController::class, 'storeContact']);
