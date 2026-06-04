<?php

declare(strict_types=1);

require_once dirname(__DIR__, 2) . '/bootstrap/init.php';
require_once dirname(__DIR__, 2) . '/functions.php';

if (!function_exists('admin_panel_url')) {
    function admin_panel_url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return $path === '' ? '..' : '../' . $path;
    }
}

if (!function_exists('admin_panel_asset_url')) {
    function admin_panel_asset_url(string $path = ''): string
    {
        $path = ltrim($path, '/');
        return $path === '' ? '../assets' : '../assets/' . $path;
    }
}

if (!function_exists('admin_panel_module_url')) {
    function admin_panel_module_url(string $module, string $path = ''): string
    {
        $module = trim($module, '/');
        $path = ltrim($path, '/');
        return $path === '' ? "../modules/{$module}/index.php" : "../modules/{$module}/{$path}";
    }
}
