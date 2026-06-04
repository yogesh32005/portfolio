<?php

declare(strict_types=1);

namespace Core\Services;

use Core\Repositories\PortfolioModuleRepository;

final class PublicContentModuleService
{
    private PortfolioModuleRepository $repository;

    public function __construct()
    {
        $this->repository = new PortfolioModuleRepository();
    }

    public function home(): array
    {
        return array_merge(
            $this->site(),
            $this->about(),
            $this->skills(),
            $this->projects(),
            $this->certificates(),
            $this->testimonials(),
            $this->posts(),
            $this->services(),
            $this->team(),
            $this->clients(),
            $this->achievements(),
            $this->process(),
            $this->contact(),
            $this->footer(),
            $this->cta()
        );
    }

    public function site(): array
    {
        $content = $this->repository->content();
        $settings = $content->getSiteSettings();
        $profile = $content->getPrimaryProfile();

        return [
            'settings' => $settings,
            'profile' => $profile,
            'social_links' => [
                'github' => $settings['github_url'] ?? ($profile['github_url'] ?? '#'),
                'linkedin' => $settings['linkedin_url'] ?? ($profile['linkedin_url'] ?? '#'),
                'twitter' => $settings['twitter_url'] ?? ($profile['twitter_url'] ?? '#'),
                'instagram' => $settings['instagram_url'] ?? ($profile['instagram_url'] ?? '#'),
            ],
            'resume_url' => is_file(dirname(__DIR__, 2) . '/resume/yogesh_mishra.pdf')
                ? './resume/yogesh_mishra.pdf'
                : './resume/Yogesh_mishra.pdf',
        ];
    }

    public function about(): array
    {
        $content = $this->repository->content();

        return [
            'about_timeline' => $content->getAboutTimeline(),
        ];
    }

    public function skills(): array
    {
        return [
            'skills' => $this->repository->content()->getSkillsByCategory(),
        ];
    }

    public function projects(int $limit = 6, bool $featuredOnly = false): array
    {
        return [
            'projects' => $this->repository->content()->getPublicProjects($limit, $featuredOnly),
        ];
    }

    public function certificates(int $limit = 8, bool $featuredOnly = false): array
    {
        return [
            'certificates' => $this->repository->content()->getPublicCertificates($limit, $featuredOnly),
        ];
    }

    public function testimonials(int $limit = 4, bool $featuredOnly = false): array
    {
        return [
            'testimonials' => $this->repository->content()->getPublicTestimonials($limit, $featuredOnly),
        ];
    }

    public function posts(int $limit = 4): array
    {
        return [
            'posts' => $this->repository->content()->getPublicPosts($limit),
        ];
    }

    public function services(): array
    {
        return [
            'services' => $this->repository->content()->getServices(),
        ];
    }

    public function team(): array
    {
        return [
            'team_members' => $this->repository->content()->getTeamMembers(),
        ];
    }

    public function clients(): array
    {
        return [
            'clients' => $this->repository->content()->getClients(),
        ];
    }

    public function achievements(): array
    {
        return [
            'achievements' => $this->repository->content()->getAchievements(),
        ];
    }

    public function process(): array
    {
        return [
            'process_steps' => $this->repository->content()->getProcessSteps(),
        ];
    }

    public function contact(): array
    {
        $site = $this->site();
        $content = $this->repository->content();

        return $site + [
            'contact_subjects' => $content->getContactSubjects(),
        ];
    }

    public function footer(): array
    {
        $site = $this->site();
        $content = $this->repository->content();

        return $site + [
            'footer_links' => [
                'quick_links' => $content->getFooterLinks('quick_links'),
                'legal_links' => $content->getFooterLinks('legal_links'),
            ],
        ];
    }

    public function cta(): array
    {
        return [
            'settings' => $this->repository->content()->getSiteSettings(),
        ];
    }

    public function storeContact(array $payload): array
    {
        $this->enforceContactRateLimit();

        $name = $this->cleanText($payload['name'] ?? '', 120);
        $email = $this->cleanText($payload['email'] ?? '', 190);
        $subject = $this->cleanText($payload['subject'] ?? '', 160);
        $message = $this->cleanText($payload['message'] ?? '', 5000);
        $phone = $this->cleanText($payload['phone'] ?? '', 40);

        $errors = [];

        if ($name === '') {
            $errors['name'] = 'Name is required.';
        }

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        }

        if ($subject === '') {
            $errors['subject'] = 'Subject is required.';
        }

        if ($message === '') {
            $errors['message'] = 'Message is required.';
        }

        if ($phone !== '' && !preg_match('/^[0-9+().\-\s]{7,40}$/', $phone)) {
            $errors['phone'] = 'Phone number format is invalid.';
        }

        if ($errors !== []) {
            throw new \InvalidArgumentException(json_encode($errors, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: 'Validation failed.');
        }

        $repository = $this->repository->content();
        $id = $repository->createMessage([
            'name' => $name,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'subject' => $subject,
            'message' => $message,
        ]);

        return [
            'id' => $id,
            'name' => $name,
            'email' => $email,
            'phone' => $phone !== '' ? $phone : null,
            'subject' => $subject,
            'message' => $message,
        ];
    }

    private function cleanText(mixed $value, int $maxLength): string
    {
        $value = trim((string) $value);
        $value = preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', $value) ?? '';
        $value = strip_tags($value);

        if (function_exists('mb_substr')) {
            return mb_substr($value, 0, $maxLength);
        }

        return substr($value, 0, $maxLength);
    }

    private function enforceContactRateLimit(): void
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $key = hash('sha256', $ip);
        $directory = dirname(__DIR__, 2) . '/storage';

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return;
        }

        $file = $directory . '/rate_limit_contact_' . $key . '.json';
        $now = time();
        $window = 600;
        $maxAttempts = 5;
        $attempts = [];

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            $attempts = is_array($decoded) ? array_filter($decoded, static fn ($timestamp): bool => is_int($timestamp) && $timestamp > $now - $window) : [];
        }

        if (count($attempts) >= $maxAttempts) {
            throw new \InvalidArgumentException('Too many messages sent. Please try again later.');
        }

        $attempts[] = $now;
        file_put_contents($file, json_encode(array_values($attempts), JSON_UNESCAPED_SLASHES), LOCK_EX);
    }
}
