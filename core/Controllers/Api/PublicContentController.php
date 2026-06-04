<?php

declare(strict_types=1);

namespace Core\Controllers\Api;

use Core\Services\PublicContentModuleService;
use Core\Support\ApiResponse;
use InvalidArgumentException;

final class PublicContentController
{
    private PublicContentModuleService $service;

    public function __construct()
    {
        $this->service = new PublicContentModuleService();
    }

    public function home(array $request): never
    {
        ApiResponse::success('Homepage content fetched successfully.', $this->service->home());
    }

    public function site(array $request): never
    {
        ApiResponse::success('Site content fetched successfully.', $this->service->site());
    }

    public function about(array $request): never
    {
        ApiResponse::success('About content fetched successfully.', $this->service->about());
    }

    public function skills(array $request): never
    {
        ApiResponse::success('Skills fetched successfully.', $this->service->skills());
    }

    public function projects(array $request): never
    {
        $query = $request['query'] ?? [];
        $limit = $this->positiveInt($query['limit'] ?? 6, 'limit', 1, 24);
        $featuredOnly = $this->boolean($query['featured'] ?? false);

        ApiResponse::success(
            'Projects fetched successfully.',
            $this->service->projects($limit, $featuredOnly)
        );
    }

    public function certificates(array $request): never
    {
        $query = $request['query'] ?? [];
        $limit = $this->positiveInt($query['limit'] ?? 8, 'limit', 1, 24);
        $featuredOnly = $this->boolean($query['featured'] ?? false);

        ApiResponse::success(
            'Certificates fetched successfully.',
            $this->service->certificates($limit, $featuredOnly)
        );
    }

    public function testimonials(array $request): never
    {
        $query = $request['query'] ?? [];
        $limit = $this->positiveInt($query['limit'] ?? 4, 'limit', 1, 12);
        $featuredOnly = $this->boolean($query['featured'] ?? false);

        ApiResponse::success(
            'Testimonials fetched successfully.',
            $this->service->testimonials($limit, $featuredOnly)
        );
    }

    public function posts(array $request): never
    {
        $query = $request['query'] ?? [];
        $limit = $this->positiveInt($query['limit'] ?? 4, 'limit', 1, 12);

        ApiResponse::success('Blog posts fetched successfully.', $this->service->posts($limit));
    }

    public function services(array $request): never
    {
        ApiResponse::success('Services fetched successfully.', $this->service->services());
    }

    public function team(array $request): never
    {
        ApiResponse::success('Team members fetched successfully.', $this->service->team());
    }

    public function clients(array $request): never
    {
        ApiResponse::success('Clients fetched successfully.', $this->service->clients());
    }

    public function achievements(array $request): never
    {
        ApiResponse::success('Achievements fetched successfully.', $this->service->achievements());
    }

    public function process(array $request): never
    {
        ApiResponse::success('Process steps fetched successfully.', $this->service->process());
    }

    public function contact(array $request): never
    {
        ApiResponse::success('Contact content fetched successfully.', $this->service->contact());
    }

    public function footer(array $request): never
    {
        ApiResponse::success('Footer content fetched successfully.', $this->service->footer());
    }

    public function cta(array $request): never
    {
        ApiResponse::success('CTA content fetched successfully.', $this->service->cta());
    }

    public function storeContact(array $request): never
    {
        $payload = $request['body'] ?? [];
        ApiResponse::success('Message sent successfully.', $this->service->storeContact($payload), 201);
    }

    private function positiveInt(mixed $value, string $field, int $min, int $max): int
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException(sprintf('%s must be an integer.', $field));
        }

        $number = (int) $value;
        if ($number < $min || $number > $max) {
            throw new InvalidArgumentException(sprintf('%s must be between %d and %d.', $field, $min, $max));
        }

        return $number;
    }

    private function boolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        $normalized = strtolower(trim((string) $value));
        return in_array($normalized, ['1', 'true', 'yes', 'on'], true);
    }
}
