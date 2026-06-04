<?php

namespace App\Controllers\Api;

use App\Core\Controller;
use App\Core\Request;
use App\Models\PortfolioRepository;
use InvalidArgumentException;

class PortfolioContentController extends Controller
{
    private PortfolioRepository $repository;

    public function __construct()
    {
        $this->repository = new PortfolioRepository();
    }

    public function site(Request $request): void
    {
        $settings = $this->repository->getSiteSettings();
        $profile = $this->repository->getPrimaryProfile();

        $this->json(true, 'Site content fetched successfully.', [
            'settings' => $settings,
            'profile' => $profile,
            'social_links' => [
                'github' => $settings['github_url'] ?? ($profile['github_url'] ?? '#'),
                'linkedin' => $settings['linkedin_url'] ?? ($profile['linkedin_url'] ?? '#'),
                'twitter' => $settings['twitter_url'] ?? ($profile['twitter_url'] ?? '#'),
                'instagram' => $settings['instagram_url'] ?? ($profile['instagram_url'] ?? '#'),
            ],
            'resume_url' => app_url('resume/Yogesh_mishra.pdf'),
        ]);
    }

    public function about(Request $request): void
    {
        $this->json(true, 'About content fetched successfully.', [
            'about_timeline' => $this->repository->getAboutTimeline(),
        ]);
    }

    public function skills(Request $request): void
    {
        $this->json(true, 'Skills fetched successfully.', [
            'skills' => $this->repository->getSkillsByCategory(),
        ]);
    }

    public function projects(Request $request): void
    {
        $limit = $this->positiveInt($request->input('limit', 6), 1, 24);
        $featuredOnly = $this->boolean($request->input('featured', false));

        $this->json(true, 'Projects fetched successfully.', [
            'projects' => $this->repository->getPublicProjects($limit, $featuredOnly),
        ]);
    }

    public function certificates(Request $request): void
    {
        $limit = $this->positiveInt($request->input('limit', 8), 1, 24);
        $featuredOnly = $this->boolean($request->input('featured', false));

        $this->json(true, 'Certificates fetched successfully.', [
            'certificates' => $this->repository->getPublicCertificates($limit, $featuredOnly),
        ]);
    }

    public function testimonials(Request $request): void
    {
        $limit = $this->positiveInt($request->input('limit', 4), 1, 12);
        $featuredOnly = $this->boolean($request->input('featured', false));

        $this->json(true, 'Testimonials fetched successfully.', [
            'testimonials' => $this->repository->getPublicTestimonials($limit, $featuredOnly),
        ]);
    }

    public function posts(Request $request): void
    {
        $limit = $this->positiveInt($request->input('limit', 4), 1, 12);
        $this->json(true, 'Blog posts fetched successfully.', [
            'posts' => $this->repository->getPublicPosts($limit),
        ]);
    }

    public function services(Request $request): void
    {
        $this->json(true, 'Services fetched successfully.', ['services' => $this->repository->getServices()]);
    }

    public function team(Request $request): void
    {
        $this->json(true, 'Team members fetched successfully.', ['team_members' => $this->repository->getTeamMembers()]);
    }

    public function clients(Request $request): void
    {
        $this->json(true, 'Clients fetched successfully.', ['clients' => $this->repository->getClients()]);
    }

    public function achievements(Request $request): void
    {
        $this->json(true, 'Achievements fetched successfully.', ['achievements' => $this->repository->getAchievements()]);
    }

    public function process(Request $request): void
    {
        $this->json(true, 'Process steps fetched successfully.', ['process_steps' => $this->repository->getProcessSteps()]);
    }

    public function contact(Request $request): void
    {
        $settings = $this->repository->getSiteSettings();
        $profile = $this->repository->getPrimaryProfile();

        $this->json(true, 'Contact content fetched successfully.', [
            'settings' => $settings,
            'profile' => $profile,
            'social_links' => [
                'github' => $settings['github_url'] ?? ($profile['github_url'] ?? '#'),
                'linkedin' => $settings['linkedin_url'] ?? ($profile['linkedin_url'] ?? '#'),
                'twitter' => $settings['twitter_url'] ?? ($profile['twitter_url'] ?? '#'),
                'instagram' => $settings['instagram_url'] ?? ($profile['instagram_url'] ?? '#'),
            ],
            'contact_subjects' => $this->repository->getContactSubjects(),
        ]);
    }

    public function footer(Request $request): void
    {
        $settings = $this->repository->getSiteSettings();
        $profile = $this->repository->getPrimaryProfile();

        $this->json(true, 'Footer content fetched successfully.', [
            'settings' => $settings,
            'profile' => $profile,
            'social_links' => [
                'github' => $settings['github_url'] ?? ($profile['github_url'] ?? '#'),
                'linkedin' => $settings['linkedin_url'] ?? ($profile['linkedin_url'] ?? '#'),
                'twitter' => $settings['twitter_url'] ?? ($profile['twitter_url'] ?? '#'),
                'instagram' => $settings['instagram_url'] ?? ($profile['instagram_url'] ?? '#'),
            ],
            'footer_links' => [
                'quick_links' => $this->repository->getFooterLinks('quick_links'),
                'legal_links' => $this->repository->getFooterLinks('legal_links'),
            ],
            'services' => $this->repository->getServices(),
        ]);
    }

    public function cta(Request $request): void
    {
        $this->json(true, 'CTA content fetched successfully.', [
            'settings' => $this->repository->getSiteSettings(),
        ]);
    }

    public function storeContact(Request $request): void
    {
        $payload = [
            'name' => $this->cleanText($request->input('name', ''), 120),
            'email' => $this->cleanText($request->input('email', ''), 190),
            'phone' => $this->cleanText($request->input('phone', ''), 40),
            'subject' => $this->cleanText($request->input('subject', ''), 160),
            'message' => $this->cleanText($request->input('message', ''), 5000),
        ];

        $errors = [];

        if ($payload['name'] === '') {
            $errors['name'] = 'Name is required.';
        }

        if ($payload['email'] === '' || !filter_var($payload['email'], FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'A valid email address is required.';
        }

        if ($payload['subject'] === '') {
            $errors['subject'] = 'Subject is required.';
        }

        if ($payload['message'] === '') {
            $errors['message'] = 'Message is required.';
        }

        if ($payload['phone'] !== '' && !preg_match('/^[0-9+().\-\s]{7,40}$/', $payload['phone'])) {
            $errors['phone'] = 'Phone number format is invalid.';
        }

        if ($errors !== []) {
            $this->json(false, 'Please correct the highlighted fields and try again.', ['errors' => $errors], 422);
        }

        $this->enforceContactRateLimit();

        $id = $this->repository->createMessage($payload);
        $emailSent = $this->sendContactNotification($payload, $id);

        $this->json(true, 'Message sent successfully.', ['id' => $id, 'email_sent' => $emailSent] + $payload, 201);
    }

    private function positiveInt(mixed $value, int $min, int $max): int
    {
        if (filter_var($value, FILTER_VALIDATE_INT) === false) {
            throw new InvalidArgumentException('Value must be an integer.');
        }

        $number = (int) $value;
        if ($number < $min || $number > $max) {
            throw new InvalidArgumentException(sprintf('Value must be between %d and %d.', $min, $max));
        }

        return $number;
    }

    private function boolean(mixed $value): bool
    {
        if (is_bool($value)) {
            return $value;
        }

        return in_array(strtolower(trim((string) $value)), ['1', 'true', 'yes', 'on'], true);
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

    private function sendContactNotification(array $payload, int $messageId): bool
    {
        $settings = $this->repository->getSiteSettings();
        $recipient = trim((string) env('MAIL_TO', $settings['contact_email'] ?? ''));

        if ($recipient === '' || !filter_var($recipient, FILTER_VALIDATE_EMAIL) || !function_exists('mail')) {
            return false;
        }

        $from = trim((string) config('app.mail.from', 'no-reply@example.com'));
        $fromName = trim((string) config('app.mail.name', config('app.name', 'Portfolio')));
        $subject = sprintf('New portfolio contact message #%d', $messageId);
        $body = implode("\n", [
            'A new contact form message was submitted.',
            '',
            'Name: ' . $payload['name'],
            'Email: ' . $payload['email'],
            'Phone: ' . ($payload['phone'] !== '' ? $payload['phone'] : 'Not provided'),
            'Subject: ' . $payload['subject'],
            '',
            'Message:',
            $payload['message'],
        ]);

        $headers = [
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'From: ' . $this->sanitizeMailHeader($fromName) . ' <' . $from . '>',
            'Reply-To: ' . $this->sanitizeMailHeader($payload['name']) . ' <' . $payload['email'] . '>',
        ];

        $sent = @mail($recipient, $subject, $body, implode("\r\n", $headers));

        if (!$sent) {
            error_log(sprintf('Contact message #%d was saved, but email notification could not be sent.', $messageId));
        }

        return $sent;
    }

    private function sanitizeMailHeader(string $value): string
    {
        return trim((string) preg_replace('/[\r\n]+/', ' ', $value));
    }

    private function enforceContactRateLimit(): void
    {
        $ip = (string) ($_SERVER['REMOTE_ADDR'] ?? 'unknown');
        $directory = dirname(__DIR__, 3) . '/storage';

        if (!is_dir($directory) && !mkdir($directory, 0775, true) && !is_dir($directory)) {
            return;
        }

        $file = $directory . '/rate_limit_contact_' . hash('sha256', $ip) . '.json';
        $now = time();
        $attempts = [];

        if (is_file($file)) {
            $decoded = json_decode((string) file_get_contents($file), true);
            $attempts = is_array($decoded)
                ? array_filter($decoded, static fn ($timestamp): bool => is_int($timestamp) && $timestamp > $now - 600)
                : [];
        }

        if (count($attempts) >= 5) {
            throw new InvalidArgumentException('Too many messages sent. Please try again later.');
        }

        $attempts[] = $now;
        file_put_contents($file, json_encode(array_values($attempts), JSON_UNESCAPED_SLASHES), LOCK_EX);
    }
}
