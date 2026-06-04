<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Product;

class ProductApiController extends Controller
{
    public function index(Request $request): void
    {
        $page = max(1, (int) ($request->input('page', 1)));
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'category' => trim((string) $request->input('category', '')),
        ];

        $this->json(true, 'Products fetched successfully.', (new Product())->paginate($page, 12, $filters));
    }

    public function show(Request $request, string $slug): void
    {
        $product = (new Product())->findBySlug($slug);
        if (!$product) {
            $this->json(false, 'Product not found.', null, 404);
        }

        $this->json(true, 'Product fetched successfully.', $product);
    }

    public function adminIndex(Request $request): void
    {
        $this->json(true, 'Admin product list fetched successfully.', (new Product())->adminList());
    }

    public function adminStore(Request $request): void
    {
        $productId = (new Product())->create([
            'category_id' => $request->input('category_id'),
            'name' => trim((string) $request->input('name', '')),
            'slug' => trim((string) $request->input('slug', '')),
            'sku' => trim((string) $request->input('sku', '')),
            'description' => trim((string) $request->input('description', '')),
            'price' => $request->input('price', 0),
            'stock_quantity' => $request->input('stock_quantity', 0),
            'image_url' => trim((string) $request->input('image_url', '')),
            'is_active' => $request->input('is_active', 0),
        ]);

        $this->json(true, 'Product created successfully.', ['id' => $productId], 201);
    }

    public function adminUpdate(Request $request, string $id): void
    {
        (new Product())->update((int) $id, [
            'category_id' => $request->input('category_id'),
            'name' => trim((string) $request->input('name', '')),
            'slug' => trim((string) $request->input('slug', '')),
            'sku' => trim((string) $request->input('sku', '')),
            'description' => trim((string) $request->input('description', '')),
            'price' => $request->input('price', 0),
            'stock_quantity' => $request->input('stock_quantity', 0),
            'image_url' => trim((string) $request->input('image_url', '')),
            'is_active' => $request->input('is_active', 0),
        ]);

        $this->json(true, 'Product updated successfully.');
    }

    public function adminDelete(Request $request, string $id): void
    {
        (new Product())->delete((int) $id);
        $this->json(true, 'Product deleted successfully.');
    }
}
