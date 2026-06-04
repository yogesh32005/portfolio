<?php


declare(strict_types=1);

use Core\Controllers\Api\PublicContentController;

return [
    ['method' => 'GET', 'path' => '/public/home', 'handler' => [PublicContentController::class, 'home']],
    ['method' => 'GET', 'path' => '/public/site', 'handler' => [PublicContentController::class, 'site']],
    ['method' => 'GET', 'path' => '/public/about', 'handler' => [PublicContentController::class, 'about']],
    ['method' => 'GET', 'path' => '/public/skills', 'handler' => [PublicContentController::class, 'skills']],
    ['method' => 'GET', 'path' => '/public/projects', 'handler' => [PublicContentController::class, 'projects']],
    ['method' => 'GET', 'path' => '/public/certificates', 'handler' => [PublicContentController::class, 'certificates']],
    ['method' => 'GET', 'path' => '/public/testimonials', 'handler' => [PublicContentController::class, 'testimonials']],
    ['method' => 'GET', 'path' => '/public/posts', 'handler' => [PublicContentController::class, 'posts']],
    ['method' => 'GET', 'path' => '/public/services', 'handler' => [PublicContentController::class, 'services']],
    ['method' => 'GET', 'path' => '/public/team', 'handler' => [PublicContentController::class, 'team']],
    ['method' => 'GET', 'path' => '/public/clients', 'handler' => [PublicContentController::class, 'clients']],
    ['method' => 'GET', 'path' => '/public/achievements', 'handler' => [PublicContentController::class, 'achievements']],
    ['method' => 'GET', 'path' => '/public/process', 'handler' => [PublicContentController::class, 'process']],
    ['method' => 'GET', 'path' => '/public/contact', 'handler' => [PublicContentController::class, 'contact']],
    ['method' => 'GET', 'path' => '/public/footer', 'handler' => [PublicContentController::class, 'footer']],
    ['method' => 'GET', 'path' => '/public/cta', 'handler' => [PublicContentController::class, 'cta']],
    ['method' => 'POST', 'path' => '/public/contact-messages', 'handler' => [PublicContentController::class, 'storeContact']],
    ['method' => 'POST', 'path' => '/contacts', 'handler' => [PublicContentController::class, 'storeContact']],
    ['method' => 'POST', 'path' => '/messages', 'handler' => [PublicContentController::class, 'storeContact']],
];
