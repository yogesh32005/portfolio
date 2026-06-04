<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Request;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;

class ProductController extends Controller
{
    public function index(Request $request): void
    {
        $page = max(1, (int) ($request->input('page', 1)));
        $filters = [
            'search' => trim((string) $request->input('search', '')),
            'category' => trim((string) $request->input('category', '')),
        ];

        $this->view('products/index', [
            'result' => (new Product())->paginate($page, 9, $filters),
            'categories' => (new Category())->all(),
            'filters' => $filters,
        ]);
    }

    public function show(Request $request, string $slug): void
    {
        $product = (new Product())->findBySlug($slug);
        if (!$product) {
            http_response_code(404);
            $this->view('errors/404');
            return;
        }

        $this->view('products/show', [
            'product' => $product,
            'reviews' => (new Review())->forProduct((int) $product['id']),
        ]);
    }
}
