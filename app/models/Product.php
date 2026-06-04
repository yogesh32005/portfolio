<?php

namespace App\Models;

use App\Core\Model;
use PDO;

class Product extends Model
{
    public function paginate(int $page = 1, int $perPage = 9, array $filters = []): array
    {
        $offset = max(0, ($page - 1) * $perPage);
        $conditions = ['p.is_active = 1'];
        $bindings = [];

        if (!empty($filters['search'])) {
            $conditions[] = '(p.name LIKE :search OR p.description LIKE :search OR p.sku LIKE :search)';
            $bindings['search'] = '%' . $filters['search'] . '%';
        }

        if (!empty($filters['category'])) {
            $conditions[] = 'c.slug = :category';
            $bindings['category'] = $filters['category'];
        }

        $where = implode(' AND ', $conditions);
        $countSql = "SELECT COUNT(*) FROM products p LEFT JOIN categories c ON c.id = p.category_id WHERE {$where}";
        $countStatement = $this->db->prepare($countSql);
        $countStatement->execute($bindings);
        $total = (int) $countStatement->fetchColumn();

        $sql = "SELECT
                    p.id,
                    p.name,
                    p.slug,
                    p.description,
                    p.sku,
                    p.price,
                    p.stock_quantity,
                    p.image_url,
                    p.is_active,
                    p.category_id,
                    c.name AS category_name,
                    c.slug AS category_slug,
                    p.created_at,
                    p.updated_at
                FROM products p
                LEFT JOIN categories c ON c.id = p.category_id
                WHERE {$where}
                ORDER BY p.created_at DESC
                LIMIT :limit OFFSET :offset";

        $statement = $this->db->prepare($sql);
        foreach ($bindings as $key => $value) {
            $statement->bindValue(':' . $key, $value);
        }
        $statement->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $statement->bindValue(':offset', $offset, PDO::PARAM_INT);
        $statement->execute();

        return [
            'items' => $statement->fetchAll(),
            'total' => $total,
            'page' => $page,
            'per_page' => $perPage,
            'pages' => (int) ceil(max(1, $total) / $perPage),
        ];
    }

    public function findBySlug(string $slug): ?array
    {
        $statement = $this->db->prepare(
            'SELECT
                p.id,
                p.name,
                p.slug,
                p.description,
                p.sku,
                p.price,
                p.stock_quantity,
                p.image_url,
                p.is_active,
                p.category_id,
                c.name AS category_name,
                c.slug AS category_slug,
                p.created_at,
                p.updated_at
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.slug = :slug AND p.is_active = 1
             LIMIT 1'
        );
        $statement->execute(['slug' => $slug]);
        return $statement->fetch() ?: null;
    }

    public function adminList(): array
    {
        $statement = $this->db->query("
            SELECT
                id,
                category_id,
                name,
                slug,
                sku,
                description,
                price,
                stock_quantity,
                image_url,
                is_active,
                created_at,
                updated_at
            FROM products
            ORDER BY created_at DESC, id DESC
        ");
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT p.*, c.name AS category_name, c.slug AS category_slug
             FROM products p
             LEFT JOIN categories c ON c.id = p.category_id
             WHERE p.id = :id
             LIMIT 1'
        );
        $statement->execute(['id' => $id]);
        return $statement->fetch() ?: null;
    }

    public function create(array $data): int
    {
        $payload = $this->normalizePayload($data);

        $statement = $this->db->prepare(
            'INSERT INTO products (category_id, name, slug, sku, description, price, stock_quantity, image_url, is_active, created_at, updated_at)
             VALUES (:category_id, :name, :slug, :sku, :description, :price, :stock_quantity, :image_url, :is_active, NOW(), NOW())'
        );
        $statement->execute($payload);

        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $data): void
    {
        $existing = $this->find($id);
        if (!$existing) {
            throw new \InvalidArgumentException('Product not found.');
        }

        $payload = $this->normalizePayload($data, $existing);
        $payload['id'] = $id;

        $statement = $this->db->prepare(
            'UPDATE products
             SET category_id = :category_id,
                 name = :name,
                 slug = :slug,
                 sku = :sku,
                 description = :description,
                 price = :price,
                 stock_quantity = :stock_quantity,
                 image_url = :image_url,
                 is_active = :is_active,
                 updated_at = NOW()
             WHERE id = :id'
        );
        $statement->execute($payload);
    }

    public function delete(int $id): void
    {
        $statement = $this->db->prepare('DELETE FROM products WHERE id = :id');
        $statement->execute(['id' => $id]);
    }

    public function categories(): array
    {
        $statement = $this->db->query('SELECT id, name, slug FROM categories ORDER BY name ASC');
        return $statement->fetchAll();
    }

    private function normalizePayload(array $data, ?array $existing = null): array
    {
        $name = trim((string) ($data['name'] ?? ($existing['name'] ?? '')));
        $sku = trim((string) ($data['sku'] ?? ($existing['sku'] ?? '')));

        if ($name === '' || $sku === '') {
            throw new \InvalidArgumentException('Name and SKU are required.');
        }

        $categoryId = $data['category_id'] ?? ($existing['category_id'] ?? null);
        $categoryId = ($categoryId === null || $categoryId === '') ? null : max(1, (int) $categoryId);

        $slug = $this->uniqueSlug(
            trim((string) ($data['slug'] ?? ($existing['slug'] ?? ''))),
            $name,
            $existing['id'] ?? null
        );

        $this->assertUniqueSku($sku, $existing['id'] ?? null);

        return [
            'category_id' => $categoryId,
            'name' => $name,
            'slug' => $slug,
            'sku' => $sku,
            'description' => trim((string) ($data['description'] ?? ($existing['description'] ?? ''))) ?: null,
            'price' => max(0, (float) ($data['price'] ?? ($existing['price'] ?? 0))),
            'stock_quantity' => max(0, (int) ($data['stock_quantity'] ?? ($existing['stock_quantity'] ?? 0))),
            'image_url' => $this->normalizeImageUrl($data['image_url'] ?? ($existing['image_url'] ?? null)),
            'is_active' => !empty($data['is_active']) ? 1 : 0,
        ];
    }

    private function normalizeImageUrl(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }

    private function uniqueSlug(string $candidate, string $fallback, mixed $ignoreId = null): string
    {
        $base = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $candidate !== '' ? $candidate : $fallback), '-'));
        $base = $base !== '' ? $base : 'product';
        $slug = $base;
        $counter = 1;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM products WHERE slug = :slug';
            $params = ['slug' => $slug];

            if ($ignoreId) {
                $sql .= ' AND id <> :id';
                $params['id'] = (int) $ignoreId;
            }

            $statement = $this->db->prepare($sql);
            $statement->execute($params);

            if ((int) $statement->fetchColumn() === 0) {
                return $slug;
            }

            $counter++;
            $slug = $base . '-' . $counter;
        }
    }

    private function assertUniqueSku(string $sku, mixed $ignoreId = null): void
    {
        $sql = 'SELECT id FROM products WHERE sku = :sku';
        $params = ['sku' => $sku];

        if ($ignoreId) {
            $sql .= ' AND id <> :id';
            $params['id'] = (int) $ignoreId;
        }

        $statement = $this->db->prepare($sql . ' LIMIT 1');
        $statement->execute($params);

        if ($statement->fetch()) {
            throw new \InvalidArgumentException('SKU already exists.');
        }
    }
}
