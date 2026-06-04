<?php

namespace App\Models;

use App\Core\Rbac;
use App\Core\Model;
use InvalidArgumentException;
use PDO;

class PortfolioRepository extends Model
{
    private const PROJECT_STATUS_MAP = [
        'published' => 'published',
        'draft' => 'draft',
        'archived' => 'archived',
        'in_progress' => 'in_progress',
        'in-progress' => 'in_progress',
    ];

    private const CERTIFICATE_STATUS_MAP = [
        'published' => 'published',
        'draft' => 'draft',
        'archived' => 'archived',
    ];

    public function getSiteSettings(): array
    {
        $statement = $this->db->query('SELECT setting_key, setting_value FROM site_settings ORDER BY id ASC');
        $settings = [];

        foreach ($statement->fetchAll() as $row) {
            $settings[$row['setting_key']] = $row['setting_value'];
        }

        return $settings;
    }

    public function getPrimaryProfile(): array
    {
        $statement = $this->db->query("
            SELECT id, username, email, full_name, role, avatar_url, last_login, is_active, created_at, updated_at,
                   phone, bio, location, website, github_url, linkedin_url, twitter_url, instagram_url,
                   date_of_birth, hireable, public_profile
            FROM users
            WHERE public_profile = 1 AND is_active = 1
            ORDER BY CASE WHEN role = 'admin' THEN 0 ELSE 1 END, id ASC
            LIMIT 1
        ");

        return $statement->fetch() ?: [];
    }

    public function getSkillsByCategory(): array
    {
        $statement = $this->db->query("
            SELECT id, name, category, proficiency, icon_class, display_order
            FROM skills
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        $grouped = [
            'technical' => [],
            'soft' => [],
        ];

        foreach ($statement->fetchAll() as $row) {
            if ($row['category'] === 'soft') {
                $grouped['soft'][] = $row;
                continue;
            }

            $grouped['technical'][] = $row;
        }

        return $grouped;
    }

    public function findPublicSkill(int $id): ?array
    {
        $statement = $this->db->prepare("
            SELECT id, name, category, proficiency, icon_class, display_order
            FROM skills
            WHERE id = :id AND is_active = 1
            LIMIT 1
        ");
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function getFeaturedProjects(int $limit = 3): array
    {
        $statement = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug
            FROM projects p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published'
            ORDER BY p.featured DESC, p.display_order ASC, p.created_at DESC
            LIMIT :limit
        ");
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $project) => $this->transformProject($project), $statement->fetchAll());
    }

    public function getPublicProjects(int $limit = 6, bool $featuredOnly = false): array
    {
        $sql = "
            SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   COALESCE(c.name, 'Other') AS category,
                   p.demo_url AS project_url
            FROM projects p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.status = 'published'
        ";

        if ($featuredOnly) {
            $sql .= " AND p.featured = 1";
        }

        $sql .= "
            ORDER BY p.featured DESC, p.display_order ASC, p.created_at DESC
            LIMIT :limit
        ";

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $project) => $this->transformProject($project), $statement->fetchAll());
    }

    public function getPublicCertificates(int $limit = 12, bool $featuredOnly = false): array
    {
        $this->ensureCertificatesTable();

        $sql = "
            SELECT *
            FROM certificates
            WHERE status = 'published'
        ";

        if ($featuredOnly) {
            $sql .= " AND featured = 1";
        }

        $sql .= "
            ORDER BY featured DESC, display_order ASC, issue_date DESC, created_at DESC
            LIMIT :limit
        ";

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $certificate) => $this->transformCertificate($certificate), $statement->fetchAll());
    }

    public function getCertificates(): array
    {
        $this->ensureCertificatesTable();

        $statement = $this->db->query("
            SELECT *
            FROM certificates
            ORDER BY created_at DESC, id DESC
        ");

        return array_map(fn (array $certificate) => $this->transformCertificate($certificate), $statement->fetchAll());
    }

    public function findCertificate(int $id): ?array
    {
        $this->ensureCertificatesTable();

        $statement = $this->db->prepare('SELECT * FROM certificates WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);
        $certificate = $statement->fetch();

        return $certificate ? $this->transformCertificate($certificate) : null;
    }

    public function findPublicCertificateBySlug(string $slug): ?array
    {
        $this->ensureCertificatesTable();

        $statement = $this->db->prepare("SELECT * FROM certificates WHERE slug = :slug AND status = 'published' LIMIT 1");
        $statement->execute(['slug' => trim($slug)]);
        $certificate = $statement->fetch();

        return $certificate ? $this->transformCertificate($certificate) : null;
    }

    public function createCertificate(array $payload): int
    {
        $this->ensureCertificatesTable();
        $data = $this->buildCertificatePayload($payload);

        $statement = $this->db->prepare("
            INSERT INTO certificates (
                title, slug, issuer, description, full_description, image_url, certificate_url, credential_id,
                skills, featured, status, display_order, issue_date, expiry_date, created_at, updated_at
            ) VALUES (
                :title, :slug, :issuer, :description, :full_description, :image_url, :certificate_url, :credential_id,
                :skills, :featured, :status, :display_order, :issue_date, :expiry_date, NOW(), NOW()
            )
        ");
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updateCertificate(int $certificateId, array $payload): void
    {
        $this->ensureCertificatesTable();
        $existing = $this->findCertificate($certificateId);

        if (!$existing) {
            throw new InvalidArgumentException('Certificate not found.');
        }

        $data = $this->buildCertificatePayload($payload, $existing);
        $data['id'] = $certificateId;

        $statement = $this->db->prepare("
            UPDATE certificates
            SET title = :title,
                slug = :slug,
                issuer = :issuer,
                description = :description,
                full_description = :full_description,
                image_url = :image_url,
                certificate_url = :certificate_url,
                credential_id = :credential_id,
                skills = :skills,
                featured = :featured,
                status = :status,
                display_order = :display_order,
                issue_date = :issue_date,
                expiry_date = :expiry_date,
                updated_at = NOW()
            WHERE id = :id
        ");
        $statement->execute($data);
    }

    public function deleteCertificate(int $certificateId): void
    {
        $this->ensureCertificatesTable();

        if (!$this->findCertificate($certificateId)) {
            throw new InvalidArgumentException('Certificate not found.');
        }

        $statement = $this->db->prepare('DELETE FROM certificates WHERE id = :id');
        $statement->execute(['id' => $certificateId]);
    }

    public function getPublishedPosts(int $limit = 4): array
    {
        $statement = $this->db->prepare("
            SELECT id, title, slug, excerpt, content, featured_image, category, tags, views, created_at
            FROM posts
            WHERE status = 'published'
            ORDER BY created_at DESC
            LIMIT :limit
        ");
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $post) => $this->transformPost($post), $statement->fetchAll());
    }

    public function getPublicPosts(int $limit = 4): array
    {
        return $this->getPublishedPosts($limit);
    }

    public function findPublicPostBySlug(string $slug): ?array
    {
        $statement = $this->db->prepare("
            SELECT id, title, slug, excerpt, content, featured_image, category, tags, views, created_at
            FROM posts
            WHERE slug = :slug AND status = 'published'
            LIMIT 1
        ");
        $statement->execute(['slug' => trim($slug)]);
        $post = $statement->fetch();

        return $post ? $this->transformPost($post) : null;
    }

    public function getFeaturedTestimonials(int $limit = 4): array
    {
        $statement = $this->db->prepare("
            SELECT t.*, p.title AS project_title
            FROM testimonials t
            LEFT JOIN projects p ON p.id = t.project_id
            WHERE t.status = 'approved'
            ORDER BY t.featured DESC, t.created_at DESC
            LIMIT :limit
        ");
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $testimonial) => $this->transformTestimonial($testimonial), $statement->fetchAll());
    }

    public function getPublicTestimonials(int $limit = 4, bool $featuredOnly = false): array
    {
        $sql = "
            SELECT t.*, p.title AS project_title
            FROM testimonials t
            LEFT JOIN projects p ON p.id = t.project_id
            WHERE t.status = 'approved'
        ";

        if ($featuredOnly) {
            $sql .= " AND t.featured = 1";
        }

        $sql .= "
            ORDER BY t.featured DESC, t.created_at DESC
            LIMIT :limit
        ";

        $statement = $this->db->prepare($sql);
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return array_map(fn (array $testimonial) => $this->transformTestimonial($testimonial), $statement->fetchAll());
    }

    public function findPublicTestimonial(int $id): ?array
    {
        $statement = $this->db->prepare("
            SELECT t.*, p.title AS project_title
            FROM testimonials t
            LEFT JOIN projects p ON p.id = t.project_id
            WHERE t.id = :id AND t.status = 'approved'
            LIMIT 1
        ");
        $statement->execute(['id' => $id]);
        $testimonial = $statement->fetch();

        return $testimonial ? $this->transformTestimonial($testimonial) : null;
    }

    public function getAboutTimeline(): array
    {
        $statement = $this->db->query("
            SELECT id, title, period_label, description, icon_class, color_class, display_order
            FROM about_timeline_items
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function findAboutTimelineItem(int $id): ?array
    {
        $statement = $this->db->prepare("
            SELECT id, title, period_label, description, icon_class, color_class, display_order
            FROM about_timeline_items
            WHERE id = :id AND is_active = 1
            LIMIT 1
        ");
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function getServices(): array
    {
        $statement = $this->db->query("
            SELECT id, title, description, icon_class, color_class, check_icon_class, features, display_order
            FROM services
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return array_map(fn (array $service) => $this->transformService($service), $statement->fetchAll());
    }

    public function getTeamMembers(): array
    {
        $statement = $this->db->query("
            SELECT id, name, role, bio, image_url, accent_color_class, accent_text_class, border_hover_class,
                   status_color_class, skills, social_links, display_order
            FROM team_members
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return array_map(fn (array $member) => $this->transformTeamMember($member), $statement->fetchAll());
    }

    public function getClients(): array
    {
        $statement = $this->db->query("
            SELECT id, name, website_url, text_color_class, display_order
            FROM client_logos
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function getAchievements(): array
    {
        $statement = $this->db->query("
            SELECT id, title, meta_label, description, icon_class, color_class, display_order
            FROM achievements
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function getProcessSteps(): array
    {
        $statement = $this->db->query("
            SELECT id, step_number, title, description, color_class, display_order
            FROM process_steps
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function getFooterLinks(string $group): array
    {
        $statement = $this->db->prepare("
            SELECT id, label, url, icon_class, display_order
            FROM footer_links
            WHERE link_group = :link_group AND is_active = 1
            ORDER BY display_order ASC, id ASC
        ");
        $statement->execute(['link_group' => $group]);

        return $statement->fetchAll();
    }

    public function getContactSubjects(): array
    {
        $statement = $this->db->query("
            SELECT id, subject_value, subject_label, display_order
            FROM contact_subjects
            WHERE is_active = 1
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function getAdminContentSections(): array
    {
        return [
            'about_timeline' => [
                'label' => 'About Journey',
                'table' => 'about_timeline_items',
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                    'period_label' => ['label' => 'Period Label', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'icon_class' => ['label' => 'Icon Class', 'type' => 'text'],
                    'color_class' => ['label' => 'Color Class', 'type' => 'text'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['title', 'period_label', 'description'],
            ],
            'services' => [
                'label' => 'Services',
                'table' => 'services',
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'icon_class' => ['label' => 'Icon Class', 'type' => 'text'],
                    'color_class' => ['label' => 'Color Class', 'type' => 'text'],
                    'check_icon_class' => ['label' => 'Check Icon Class', 'type' => 'text'],
                    'features' => ['label' => 'Features', 'type' => 'list'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['title', 'description'],
            ],
            'team' => [
                'label' => 'Team',
                'table' => 'team_members',
                'fields' => [
                    'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                    'role' => ['label' => 'Role', 'type' => 'text', 'required' => true],
                    'bio' => ['label' => 'Bio', 'type' => 'textarea', 'required' => true],
                    'image_url' => ['label' => 'Image URL', 'type' => 'url'],
                    'accent_color_class' => ['label' => 'Accent Color Class', 'type' => 'text'],
                    'accent_text_class' => ['label' => 'Accent Text Class', 'type' => 'text'],
                    'border_hover_class' => ['label' => 'Border Hover Class', 'type' => 'text'],
                    'status_color_class' => ['label' => 'Status Color Class', 'type' => 'text'],
                    'skills' => ['label' => 'Skills', 'type' => 'list'],
                    'social_links' => ['label' => 'Social Links JSON', 'type' => 'json'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['name', 'role', 'bio'],
            ],
            'clients' => [
                'label' => 'Clients',
                'table' => 'client_logos',
                'fields' => [
                    'name' => ['label' => 'Name', 'type' => 'text', 'required' => true],
                    'website_url' => ['label' => 'Website URL', 'type' => 'url'],
                    'text_color_class' => ['label' => 'Text Color Class', 'type' => 'text'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['name', 'website_url'],
            ],
            'achievements' => [
                'label' => 'Achievements',
                'table' => 'achievements',
                'fields' => [
                    'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                    'meta_label' => ['label' => 'Meta Label', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'icon_class' => ['label' => 'Icon Class', 'type' => 'text'],
                    'color_class' => ['label' => 'Color Class', 'type' => 'text'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['title', 'meta_label', 'description'],
            ],
            'process' => [
                'label' => 'Process',
                'table' => 'process_steps',
                'fields' => [
                    'step_number' => ['label' => 'Step Number', 'type' => 'number', 'required' => true],
                    'title' => ['label' => 'Title', 'type' => 'text', 'required' => true],
                    'description' => ['label' => 'Description', 'type' => 'textarea', 'required' => true],
                    'color_class' => ['label' => 'Color Class', 'type' => 'text'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['step_number', 'title', 'description'],
            ],
            'footer_links' => [
                'label' => 'Footer Links',
                'table' => 'footer_links',
                'fields' => [
                    'link_group' => ['label' => 'Link Group', 'type' => 'select', 'required' => true, 'options' => ['quick_links' => 'Quick Links', 'legal_links' => 'Legal Links']],
                    'label' => ['label' => 'Label', 'type' => 'text', 'required' => true],
                    'url' => ['label' => 'URL', 'type' => 'text', 'required' => true],
                    'icon_class' => ['label' => 'Icon Class', 'type' => 'text'],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['link_group', 'label', 'url'],
            ],
            'contact_subjects' => [
                'label' => 'Contact Subjects',
                'table' => 'contact_subjects',
                'fields' => [
                    'subject_value' => ['label' => 'Subject Value', 'type' => 'text', 'required' => true],
                    'subject_label' => ['label' => 'Subject Label', 'type' => 'text', 'required' => true],
                    'display_order' => ['label' => 'Display Order', 'type' => 'number'],
                    'is_active' => ['label' => 'Active', 'type' => 'checkbox'],
                ],
                'preview' => ['subject_value', 'subject_label'],
            ],
        ];
    }

    public function getAdminContentItems(string $section): array
    {
        $config = $this->adminContentConfig($section);
        $columns = implode(', ', array_merge(['id'], array_keys($config['fields']), ['created_at', 'updated_at']));
        $statement = $this->db->query(sprintf(
            'SELECT %s FROM %s ORDER BY display_order ASC, id ASC',
            $columns,
            $config['table']
        ));

        return array_map(fn (array $item): array => $this->transformAdminContentItem($item, $config), $statement->fetchAll());
    }

    public function saveAdminContentItem(string $section, array $payload): int
    {
        $config = $this->adminContentConfig($section);
        $fields = array_keys($config['fields']);
        $id = max(0, (int) ($payload['id'] ?? 0));
        $data = $this->buildAdminContentPayload($payload, $config);

        if ($id > 0) {
            $assignments = array_map(static fn (string $field): string => "{$field} = :{$field}", $fields);
            $data['id'] = $id;
            $statement = $this->db->prepare(sprintf(
                'UPDATE %s SET %s, updated_at = NOW() WHERE id = :id',
                $config['table'],
                implode(', ', $assignments)
            ));
            $statement->execute($data);

            return $id;
        }

        $statement = $this->db->prepare(sprintf(
            'INSERT INTO %s (%s, created_at, updated_at) VALUES (%s, NOW(), NOW())',
            $config['table'],
            implode(', ', $fields),
            implode(', ', array_map(static fn (string $field): string => ":{$field}", $fields))
        ));
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function deleteAdminContentItem(string $section, int $id): void
    {
        $config = $this->adminContentConfig($section);
        $statement = $this->db->prepare(sprintf('DELETE FROM %s WHERE id = :id', $config['table']));
        $statement->execute(['id' => max(1, $id)]);
    }

    public function createMessage(array $payload): int
    {
        $statement = $this->db->prepare("
            INSERT INTO messages (name, email, phone, subject, message, is_read, is_archived, created_at, updated_at)
            VALUES (:name, :email, :phone, :subject, :message, 0, 0, NOW(), NOW())
        ");
        $statement->execute([
            'name' => $payload['name'],
            'email' => $payload['email'],
            'phone' => $payload['phone'] ?: null,
            'subject' => $payload['subject'] ?: null,
            'message' => $payload['message'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getDashboardStats(): array
    {
        $this->ensureCertificatesTable();

        return [
            'projects' => (int) $this->db->query("SELECT COUNT(*) FROM projects")->fetchColumn(),
            'published_projects' => (int) $this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'published'")->fetchColumn(),
            'in_progress_projects' => (int) $this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'in_progress'")->fetchColumn(),
            'draft_projects' => (int) $this->db->query("SELECT COUNT(*) FROM projects WHERE status = 'draft'")->fetchColumn(),
            'certificates' => (int) $this->db->query("SELECT COUNT(*) FROM certificates")->fetchColumn(),
            'published_certificates' => (int) $this->db->query("SELECT COUNT(*) FROM certificates WHERE status = 'published'")->fetchColumn(),
            'draft_certificates' => (int) $this->db->query("SELECT COUNT(*) FROM certificates WHERE status = 'draft'")->fetchColumn(),
            'messages' => (int) $this->db->query("SELECT COUNT(*) FROM messages WHERE is_archived = 0")->fetchColumn(),
            'unread_messages' => (int) $this->db->query("SELECT COUNT(*) FROM messages WHERE is_read = 0 AND is_archived = 0")->fetchColumn(),
            'users' => (int) $this->db->query("SELECT COUNT(*) FROM users")->fetchColumn(),
            'testimonials' => (int) $this->db->query("SELECT COUNT(*) FROM testimonials WHERE status = 'approved'")->fetchColumn(),
        ];
    }

    public function getProjects(): array
    {
        $statement = $this->db->query("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   COALESCE(c.name, 'Other') AS category,
                   p.demo_url AS project_url
            FROM projects p
            LEFT JOIN categories c ON c.id = p.category_id
            ORDER BY p.created_at DESC, p.id DESC
        ");

        return array_map(fn (array $project) => $this->transformProject($project), $statement->fetchAll());
    }

    public function findProject(int $id): ?array
    {
        $statement = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   COALESCE(c.name, 'Other') AS category,
                   p.demo_url AS project_url
            FROM projects p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.id = :id
            LIMIT 1
        ");
        $statement->execute(['id' => $id]);

        $project = $statement->fetch();

        return $project ? $this->transformProject($project) : null;
    }

    public function findPublicProjectBySlug(string $slug): ?array
    {
        $statement = $this->db->prepare("
            SELECT p.*, c.name AS category_name, c.slug AS category_slug,
                   COALESCE(c.name, 'Other') AS category,
                   p.demo_url AS project_url
            FROM projects p
            LEFT JOIN categories c ON c.id = p.category_id
            WHERE p.slug = :slug AND p.status = 'published'
            LIMIT 1
        ");
        $statement->execute(['slug' => trim($slug)]);
        $project = $statement->fetch();

        return $project ? $this->transformProject($project) : null;
    }

    public function createProject(array $payload): int
    {
        $statement = $this->db->prepare("
            INSERT INTO projects (
                title, slug, description, full_description, image_url, demo_url, github_url, technologies,
                featured, status, view_count, like_count, display_order, start_date, end_date, created_at, updated_at,
                category_id, progress
            ) VALUES (
                :title, :slug, :description, :full_description, :image_url, :demo_url, :github_url, :technologies,
                :featured, :status, 0, 0, :display_order, :start_date, :end_date, NOW(), NOW(), :category_id, :progress
            )
        ");

        $statement->execute($this->buildProjectPayload($payload));

        return (int) $this->db->lastInsertId();
    }

    public function updateProject(int $projectId, array $payload): void
    {
        $existing = $this->findProject($projectId);

        if (!$existing) {
            throw new InvalidArgumentException('Project not found.');
        }

        $projectData = $this->buildProjectPayload($payload, $existing);
        $projectData['id'] = $projectId;

        $statement = $this->db->prepare("
            UPDATE projects
            SET title = :title,
                slug = :slug,
                description = :description,
                full_description = :full_description,
                image_url = :image_url,
                demo_url = :demo_url,
                github_url = :github_url,
                technologies = :technologies,
                featured = :featured,
                status = :status,
                display_order = :display_order,
                start_date = :start_date,
                end_date = :end_date,
                category_id = :category_id,
                progress = :progress,
                updated_at = NOW()
            WHERE id = :id
        ");

        $statement->execute($projectData);
    }

    public function deleteProject(int $projectId): void
    {
        if (!$this->findProject($projectId)) {
            throw new InvalidArgumentException('Project not found.');
        }

        $statement = $this->db->prepare('DELETE FROM projects WHERE id = :id');
        $statement->execute(['id' => $projectId]);
    }

    public function getUsers(): array
    {
        $statement = $this->db->query("
            SELECT id, username, email, full_name, role, is_active, avatar_url, phone, bio, location,
                   website, github_url, linkedin_url, twitter_url, instagram_url, last_login, created_at, updated_at
            FROM users
            ORDER BY created_at DESC, id DESC
        ");

        return $statement->fetchAll();
    }

    public function findUser(int $id): ?array
    {
        $statement = $this->db->prepare('SELECT * FROM users WHERE id = :id LIMIT 1');
        $statement->execute(['id' => $id]);

        return $statement->fetch() ?: null;
    }

    public function findAdminByIdentity(string $identity): ?array
    {
        $statement = $this->db->prepare("
            SELECT *
            FROM users
            WHERE is_active = 1
              AND (email = :email_identity OR username = :username_identity)
            LIMIT 1
        ");
        $identity = trim($identity);
        $statement->execute([
            'email_identity' => $identity,
            'username_identity' => $identity,
        ]);
        

        return $statement->fetch() ?: null;
    }

    public function updateLastLogin(int $userId): void
    {
        $statement = $this->db->prepare('UPDATE users SET last_login = NOW(), updated_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $userId]);
    }

    public function createUser(array $payload): int
    {
        $fullName = trim((string) ($payload['full_name'] ?? ''));
        $username = trim((string) ($payload['username'] ?? ''));
        $email = trim((string) ($payload['email'] ?? ''));
        $password = (string) ($payload['password'] ?? '');

        if ($fullName === '' || $username === '' || $email === '' || $password === '') {
            throw new InvalidArgumentException('Full name, username, email, and password are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid email address is required.');
        }

        if (strlen($password) < 8) {
            throw new InvalidArgumentException('Password must be at least 8 characters long.');
        }

        $this->assertUniqueUser($email, $username);

        $statement = $this->db->prepare("
            INSERT INTO users (
                username, email, password_hash, full_name, role, avatar_url, last_login, is_active, created_at, updated_at,
                phone, bio, location, website, github_url, linkedin_url, twitter_url, instagram_url, date_of_birth, hireable, public_profile
            ) VALUES (
                :username, :email, :password_hash, :full_name, :role, :avatar_url, NULL, :is_active, NOW(), NOW(),
                :phone, :bio, :location, :website, :github_url, :linkedin_url, :twitter_url, :instagram_url, NULL, 1, :public_profile
            )
        ");

        $role = $this->normalizeUserRole((string) ($payload['role'] ?? 'moderator'));

        $statement->execute([
            'username' => $username,
            'email' => $email,
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'full_name' => $fullName,
            'role' => $role,
            'avatar_url' => trim((string) ($payload['avatar_url'] ?? '')) ?: $this->defaultAvatarUrl($fullName),
            'is_active' => !empty($payload['is_active']) ? 1 : 0,
            'phone' => $this->nullableString($payload['phone'] ?? null),
            'bio' => $this->nullableString($payload['bio'] ?? null),
            'location' => $this->nullableString($payload['location'] ?? null),
            'website' => $this->nullableUrl($payload['website'] ?? null),
            'github_url' => $this->nullableUrl($payload['github_url'] ?? null),
            'linkedin_url' => $this->nullableUrl($payload['linkedin_url'] ?? null),
            'twitter_url' => $this->nullableUrl($payload['twitter_url'] ?? null),
            'instagram_url' => $this->nullableUrl($payload['instagram_url'] ?? null),
            'public_profile' => !empty($payload['public_profile']) ? 1 : 0,
        ]);

        $userId = (int) $this->db->lastInsertId();
        $this->syncLegacyRoleAssignment($userId, $role);

        return $userId;
    }

    public function updateUser(int $userId, array $payload): void
    {
        $existing = $this->findUser($userId);

        if (!$existing) {
            throw new InvalidArgumentException('User not found.');
        }

        $fullName = trim((string) ($payload['full_name'] ?? $existing['full_name']));
        $username = trim((string) ($payload['username'] ?? $existing['username']));
        $email = trim((string) ($payload['email'] ?? $existing['email']));

        if ($fullName === '' || $username === '' || $email === '') {
            throw new InvalidArgumentException('Full name, username, and email are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid email address is required.');
        }

        $this->assertUniqueUser($email, $username, $userId);

        $role = $this->normalizeUserRole((string) ($payload['role'] ?? $existing['role']));

        $fields = [
            'full_name = :full_name',
            'username = :username',
            'email = :email',
            'role = :role',
            'is_active = :is_active',
            'phone = :phone',
            'bio = :bio',
            'location = :location',
            'website = :website',
            'github_url = :github_url',
            'linkedin_url = :linkedin_url',
            'twitter_url = :twitter_url',
            'instagram_url = :instagram_url',
            'public_profile = :public_profile',
            'updated_at = NOW()',
        ];

        $params = [
            'id' => $userId,
            'full_name' => $fullName,
            'username' => $username,
            'email' => $email,
            'role' => $role,
            'is_active' => !empty($payload['is_active']) ? 1 : 0,
            'phone' => $this->nullableString($payload['phone'] ?? $existing['phone']),
            'bio' => $this->nullableString($payload['bio'] ?? $existing['bio']),
            'location' => $this->nullableString($payload['location'] ?? $existing['location']),
            'website' => $this->nullableUrl($payload['website'] ?? $existing['website']),
            'github_url' => $this->nullableUrl($payload['github_url'] ?? $existing['github_url']),
            'linkedin_url' => $this->nullableUrl($payload['linkedin_url'] ?? $existing['linkedin_url']),
            'twitter_url' => $this->nullableUrl($payload['twitter_url'] ?? $existing['twitter_url']),
            'instagram_url' => $this->nullableUrl($payload['instagram_url'] ?? $existing['instagram_url']),
            'public_profile' => array_key_exists('public_profile', $payload) ? (!empty($payload['public_profile']) ? 1 : 0) : (int) $existing['public_profile'],
        ];

        $password = (string) ($payload['password'] ?? '');
        if ($password !== '') {
            if (strlen($password) < 8) {
                throw new InvalidArgumentException('Password must be at least 8 characters long.');
            }

            $fields[] = 'password_hash = :password_hash';
            $params['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $statement = $this->db->prepare('UPDATE users SET ' . implode(', ', $fields) . ' WHERE id = :id');
        $statement->execute($params);
        $this->syncLegacyRoleAssignment($userId, $role);
    }

    public function deleteUser(int $userId): void
    {
        $user = $this->findUser($userId);

        if (!$user) {
            throw new InvalidArgumentException('User not found.');
        }

        if (Rbac::hasPermission($userId, 'access_admin_panel') && $this->countUsersWithPermissionExcluding('access_admin_panel', $userId) < 1) {
            throw new InvalidArgumentException('Cannot delete the last user with admin panel access.');
        }

        $delete = $this->db->prepare('DELETE FROM users WHERE id = :id');
        $delete->execute(['id' => $userId]);
    }

    public function getMessages(): array
    {
        $statement = $this->db->query("
            SELECT id, name, email, phone, subject, message, is_read, is_archived, created_at, updated_at
            FROM messages
            ORDER BY created_at DESC, id DESC
        ");

        return $statement->fetchAll();
    }

    public function getPosts(): array
    {
        $statement = $this->db->query("
            SELECT id, title, slug, excerpt, content, featured_image, category, tags, status, views, scheduled_at, created_at, updated_at
            FROM posts
            ORDER BY created_at DESC, id DESC
        ");

        return array_map(fn (array $post) => $this->transformPost($post), $statement->fetchAll());
    }

    public function findPost(int $postId): ?array
    {
        $statement = $this->db->prepare("
            SELECT id, title, slug, excerpt, content, featured_image, category, tags, status, views, scheduled_at, created_at, updated_at
            FROM posts
            WHERE id = :id
            LIMIT 1
        ");
        $statement->execute(['id' => $postId]);

        $post = $statement->fetch();

        return $post ? $this->transformPost($post) : null;
    }

    public function createPost(array $payload): int
    {
        $data = $this->buildPostPayload($payload);

        $statement = $this->db->prepare("
            INSERT INTO posts (
                title, slug, excerpt, content, featured_image, category, tags, status, views, seo_title, meta_description, scheduled_at, created_at, updated_at
            ) VALUES (
                :title, :slug, :excerpt, :content, :featured_image, :category, :tags, :status, 0, NULL, NULL, :scheduled_at, NOW(), NOW()
            )
        ");
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updatePost(int $postId, array $payload): void
    {
        $existing = $this->findPost($postId);

        if (!$existing) {
            throw new InvalidArgumentException('Blog post not found.');
        }

        $data = $this->buildPostPayload($payload, $existing);
        $data['id'] = $postId;

        $statement = $this->db->prepare("
            UPDATE posts
            SET title = :title,
                slug = :slug,
                excerpt = :excerpt,
                content = :content,
                featured_image = :featured_image,
                category = :category,
                tags = :tags,
                status = :status,
                scheduled_at = :scheduled_at,
                updated_at = NOW()
            WHERE id = :id
        ");
        $statement->execute($data);
    }

    public function deletePost(int $postId): void
    {
        if (!$this->findPost($postId)) {
            throw new InvalidArgumentException('Blog post not found.');
        }

        $statement = $this->db->prepare('DELETE FROM posts WHERE id = :id');
        $statement->execute(['id' => $postId]);
    }

    public function getTestimonials(): array
    {
        $statement = $this->db->query("
            SELECT t.*, p.title AS project_title, u.full_name AS approved_by_name
            FROM testimonials t
            LEFT JOIN projects p ON p.id = t.project_id
            LEFT JOIN users u ON u.id = t.approved_by
            ORDER BY t.created_at DESC, t.id DESC
        ");

        return array_map(fn (array $testimonial) => $this->transformTestimonial($testimonial), $statement->fetchAll());
    }

    public function updateSiteSettings(array $settings): void
    {
        $statement = $this->db->prepare("
            INSERT INTO site_settings (setting_key, setting_value, setting_type, description, created_at, updated_at)
            VALUES (:setting_key, :setting_value, 'string', NULL, NOW(), NOW())
            ON DUPLICATE KEY UPDATE
                setting_value = VALUES(setting_value),
                updated_at = NOW()
        ");

        foreach ($settings as $key => $value) {
            $statement->execute([
                'setting_key' => $key,
                'setting_value' => $this->nullableString($value) ?? '',
            ]);
        }
    }

    public function updateAdminProfile(int $userId, array $payload): void
    {
        $user = $this->findUser($userId);

        if (!$user) {
            throw new InvalidArgumentException('User not found.');
        }

        $fullName = trim((string) ($payload['full_name'] ?? $user['full_name']));
        $email = trim((string) ($payload['email'] ?? $user['email']));

        if ($fullName === '' || $email === '') {
            throw new InvalidArgumentException('Full name and email are required.');
        }

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException('A valid email address is required.');
        }

        $this->assertUniqueUser($email, (string) $user['username'], $userId);

        $password = (string) ($payload['password'] ?? '');
        $passwordConfirmation = (string) ($payload['password_confirmation'] ?? $password);

        $this->db->beginTransaction();

        try {
            $statement = $this->db->prepare("
                UPDATE users
                SET full_name = :full_name,
                    email = :email,
                    bio = :bio,
                    phone = :phone,
                    location = :location,
                    website = :website,
                    avatar_url = :avatar_url,
                    github_url = :github_url,
                    linkedin_url = :linkedin_url,
                    twitter_url = :twitter_url,
                    instagram_url = :instagram_url,
                    updated_at = NOW()
                WHERE id = :id
            ");

            $statement->execute([
                'id' => $userId,
                'full_name' => $fullName,
                'email' => $email,
                'bio' => $this->nullableString($payload['bio'] ?? $user['bio']),
                'phone' => $this->nullableString($payload['phone'] ?? $user['phone']),
                'location' => $this->nullableString($payload['location'] ?? $user['location']),
                'website' => $this->nullableUrl($payload['website'] ?? $user['website']),
                'avatar_url' => $this->nullableUrl($payload['avatar_url'] ?? $user['avatar_url']) ?: $this->defaultAvatarUrl($fullName),
                'github_url' => $this->nullableUrl($payload['github_url'] ?? $user['github_url']),
                'linkedin_url' => $this->nullableUrl($payload['linkedin_url'] ?? $user['linkedin_url']),
                'twitter_url' => $this->nullableUrl($payload['twitter_url'] ?? $user['twitter_url']),
                'instagram_url' => $this->nullableUrl($payload['instagram_url'] ?? $user['instagram_url']),
            ]);

            if ($password !== '') {
                if ($password !== $passwordConfirmation) {
                    throw new InvalidArgumentException('New password confirmation does not match.');
                }

                $currentPassword = (string) ($payload['current_password'] ?? '');

                if ($currentPassword === '' || !password_verify($currentPassword, (string) $user['password_hash'])) {
                    throw new InvalidArgumentException('Current password is incorrect.');
                }

                if (strlen($password) < 8) {
                    throw new InvalidArgumentException('New password must be at least 8 characters long.');
                }

                $passwordStatement = $this->db->prepare('UPDATE users SET password_hash = :password_hash, updated_at = NOW() WHERE id = :id');
                $passwordStatement->execute([
                    'id' => $userId,
                    'password_hash' => password_hash($password, PASSWORD_DEFAULT),
                ]);
            }

            $this->db->commit();
        } catch (\Throwable $exception) {
            if ($this->db->inTransaction()) {
                $this->db->rollBack();
            }

            throw $exception;
        }
    }

    public function getSkillsAdmin(): array
    {
        $statement = $this->db->query("
            SELECT id, name, category, proficiency, icon_class, display_order, is_active, created_at
            FROM skills
            ORDER BY display_order ASC, id ASC
        ");

        return $statement->fetchAll();
    }

    public function findSkill(int $skillId): ?array
    {
        $statement = $this->db->prepare("
            SELECT id, name, category, proficiency, icon_class, display_order, is_active, created_at
            FROM skills
            WHERE id = :id
            LIMIT 1
        ");
        $statement->execute(['id' => $skillId]);

        return $statement->fetch() ?: null;
    }

    public function createSkill(array $payload): int
    {
        $data = $this->buildSkillPayload($payload);

        $statement = $this->db->prepare("
            INSERT INTO skills (name, category, proficiency, icon_class, display_order, is_active, created_at)
            VALUES (:name, :category, :proficiency, :icon_class, :display_order, :is_active, NOW())
        ");
        $statement->execute($data);

        return (int) $this->db->lastInsertId();
    }

    public function updateSkill(int $skillId, array $payload): void
    {
        $existing = $this->findSkill($skillId);

        if (!$existing) {
            throw new InvalidArgumentException('Skill not found.');
        }

        $data = $this->buildSkillPayload($payload, $existing);
        $data['id'] = $skillId;

        $statement = $this->db->prepare("
            UPDATE skills
            SET name = :name,
                category = :category,
                proficiency = :proficiency,
                icon_class = :icon_class,
                display_order = :display_order,
                is_active = :is_active
            WHERE id = :id
        ");
        $statement->execute($data);
    }

    public function deleteSkill(int $skillId): void
    {
        if (!$this->findSkill($skillId)) {
            throw new InvalidArgumentException('Skill not found.');
        }

        $statement = $this->db->prepare('DELETE FROM skills WHERE id = :id');
        $statement->execute(['id' => $skillId]);
    }

    public function getNotificationsForUser(int $userId, int $limit = 8): array
    {
        $statement = $this->db->prepare("
            SELECT id, title, body, is_read, created_at
            FROM notifications
            WHERE user_id = :user_id
            ORDER BY created_at DESC, id DESC
            LIMIT :limit
        ");
        $statement->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $statement->bindValue(':limit', max(1, $limit), PDO::PARAM_INT);
        $statement->execute();

        return $statement->fetchAll();
    }

    public function getUnreadNotificationCount(int $userId): int
    {
        $statement = $this->db->prepare('SELECT COUNT(*) FROM notifications WHERE user_id = :user_id AND is_read = 0');
        $statement->execute(['user_id' => $userId]);

        return (int) $statement->fetchColumn();
    }

    public function markNotificationRead(int $notificationId, int $userId): void
    {
        $statement = $this->db->prepare("
            UPDATE notifications
            SET is_read = 1
            WHERE id = :id AND user_id = :user_id
        ");
        $statement->execute([
            'id' => $notificationId,
            'user_id' => $userId,
        ]);
    }

    public function seedNotificationForUser(int $userId, string $title, string $body): void
    {
        $statement = $this->db->prepare("
            INSERT INTO notifications (user_id, title, body, is_read, created_at)
            SELECT :user_id, :title, :body, 0, NOW()
            WHERE NOT EXISTS (
                SELECT 1 FROM notifications
                WHERE user_id = :user_id_check
                  AND title = :title_check
                  AND body = :body_check
            )
        ");
        $statement->execute([
            'user_id' => $userId,
            'title' => $title,
            'body' => $body,
            'user_id_check' => $userId,
            'title_check' => $title,
            'body_check' => $body,
        ]);
    }

    public function markMessageAsRead(int $messageId): void
    {
        $statement = $this->db->prepare('UPDATE messages SET is_read = 1, updated_at = NOW() WHERE id = :id');
        $statement->execute(['id' => $messageId]);
    }

    public function deleteMessage(int $messageId): void
    {
        $statement = $this->db->prepare('DELETE FROM messages WHERE id = :id');
        $statement->execute(['id' => $messageId]);
    }

    private function normalizeProjectStatus(string $status): string
    {
        $status = strtolower(trim($status));
        return self::PROJECT_STATUS_MAP[$status] ?? 'draft';
    }

    private function decodeJsonColumn(mixed $value, array $fallback = []): array
    {
        if (is_array($value)) {
            return $value;
        }

        if (!is_string($value) || trim($value) === '') {
            return $fallback;
        }

        $decoded = json_decode($value, true);
        return is_array($decoded) ? $decoded : $fallback;
    }

    private function transformProject(array $project): array
    {
        $project['technologies'] = $this->decodeJsonColumn($project['technologies'] ?? []);
        return $project;
    }

    private function transformCertificate(array $certificate): array
    {
        $certificate['skills'] = $this->decodeJsonColumn($certificate['skills'] ?? []);
        return $certificate;
    }

    private function transformPost(array $post): array
    {
        $post['tags'] = $this->decodeJsonColumn($post['tags'] ?? []);
        return $post;
    }

    private function transformTestimonial(array $testimonial): array
    {
        if (isset($testimonial['rating'])) {
            $testimonial['rating'] = $testimonial['rating'] !== null ? (int) $testimonial['rating'] : null;
        }

        return $testimonial;
    }

    private function transformService(array $service): array
    {
        $service['features'] = $this->decodeJsonColumn($service['features'] ?? []);
        return $service;
    }

    private function transformTeamMember(array $member): array
    {
        $member['skills'] = $this->decodeJsonColumn($member['skills'] ?? []);
        $member['social_links'] = $this->decodeJsonColumn($member['social_links'] ?? []);
        return $member;
    }

    private function transformAdminContentItem(array $item, array $config): array
    {
        foreach ($config['fields'] as $field => $meta) {
            if (($meta['type'] ?? '') === 'list') {
                $item[$field] = $this->decodeJsonColumn($item[$field] ?? []);
            }

            if (($meta['type'] ?? '') === 'json') {
                $decoded = $this->decodeJsonColumn($item[$field] ?? []);
                $item[$field] = $decoded === [] ? (string) ($item[$field] ?? '') : $decoded;
            }
        }

        return $item;
    }

    private function normalizeUserRole(string $role): string
    {
        $role = strtolower(trim($role));
        return in_array($role, ['admin', 'moderator'], true) ? $role : 'moderator';
    }

    private function syncLegacyRoleAssignment(int $userId, string $roleSlug): void
    {
        Rbac::syncCorePermissions();

        $role = $this->db->prepare('SELECT id FROM roles WHERE slug = :slug LIMIT 1');
        $role->execute(['slug' => $roleSlug]);
        $roleId = (int) ($role->fetchColumn() ?: 0);

        if ($roleId < 1) {
            return;
        }

        $this->db->prepare('DELETE FROM user_roles WHERE user_id = :user_id')->execute(['user_id' => $userId]);
        $insert = $this->db->prepare('INSERT IGNORE INTO user_roles (user_id, role_id) VALUES (:user_id, :role_id)');
        $insert->execute([
            'user_id' => $userId,
            'role_id' => $roleId,
        ]);
    }

    private function countUsersWithPermissionExcluding(string $permissionSlug, int $excludedUserId): int
    {
        $statement = $this->db->prepare("
            SELECT COUNT(DISTINCT u.id)
            FROM users u
            WHERE u.id <> :excluded_user_id
              AND u.is_active = 1
              AND NOT EXISTS (
                  SELECT 1
                  FROM user_permissions denied
                  INNER JOIN permissions denied_permission ON denied_permission.id = denied.permission_id
                  WHERE denied.user_id = u.id
                    AND denied_permission.slug = :denied_permission
                    AND denied.is_allowed = 0
              )
              AND (
                  EXISTS (
                      SELECT 1
                      FROM user_permissions allowed
                      INNER JOIN permissions allowed_permission ON allowed_permission.id = allowed.permission_id
                      WHERE allowed.user_id = u.id
                        AND allowed_permission.slug = :allowed_permission
                        AND allowed.is_allowed = 1
                  )
                  OR EXISTS (
                      SELECT 1
                      FROM user_roles ur
                      INNER JOIN role_permissions rp ON rp.role_id = ur.role_id
                      INNER JOIN permissions p ON p.id = rp.permission_id
                      WHERE ur.user_id = u.id
                        AND p.slug = :role_permission
                  )
              )
        ");
        $statement->execute([
            'excluded_user_id' => $excludedUserId,
            'denied_permission' => $permissionSlug,
            'allowed_permission' => $permissionSlug,
            'role_permission' => $permissionSlug,
        ]);

        return (int) $statement->fetchColumn();
    }

    private function normalizePostStatus(string $status): string
    {
        $status = strtolower(trim($status));
        return in_array($status, ['published', 'draft', 'scheduled'], true) ? $status : 'draft';
    }

    private function normalizeSkillCategory(string $category): string
    {
        $category = strtolower(trim($category));
        return in_array($category, ['frontend', 'backend', 'database', 'tools', 'soft'], true) ? $category : 'tools';
    }

    private function normalizeJsonArray(mixed $value): string
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (is_array($decoded)) {
                $value = $decoded;
            } else {
                $value = preg_split('/\s*,\s*/', trim($value), -1, PREG_SPLIT_NO_EMPTY) ?: [];
            }
        }

        if (!is_array($value)) {
            $value = [];
        }

        $items = array_values(array_unique(array_filter(array_map(
            static fn ($item) => trim((string) $item),
            $value
        ))));

        return json_encode($items, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '[]';
    }

    private function normalizeJsonObject(mixed $value): string
    {
        if (is_array($value)) {
            return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        }

        $value = trim((string) ($value ?? ''));
        if ($value === '') {
            return '{}';
        }

        $decoded = json_decode($value, true);
        if (is_array($decoded)) {
            return json_encode($decoded, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) ?: '{}';
        }

        throw new InvalidArgumentException('JSON field must contain valid JSON.');
    }

    private function adminContentConfig(string $section): array
    {
        $sections = $this->getAdminContentSections();
        if (!isset($sections[$section])) {
            throw new InvalidArgumentException('Unknown content section.');
        }

        return $sections[$section];
    }

    private function buildAdminContentPayload(array $payload, array $config): array
    {
        $data = [];

        foreach ($config['fields'] as $field => $meta) {
            $type = (string) ($meta['type'] ?? 'text');
            $required = !empty($meta['required']);
            $value = $payload[$field] ?? null;

            if ($type === 'checkbox') {
                $data[$field] = !empty($value) ? 1 : 0;
                continue;
            }

            if ($type === 'number') {
                $data[$field] = max(0, (int) ($value ?? 0));
                continue;
            }

            if ($type === 'list') {
                $data[$field] = $this->normalizeJsonArray($value ?? []);
                continue;
            }

            if ($type === 'json') {
                $data[$field] = $this->normalizeJsonObject($value ?? []);
                continue;
            }

            if ($type === 'select') {
                $value = trim((string) ($value ?? ''));
                $options = $meta['options'] ?? [];
                if (!array_key_exists($value, $options)) {
                    throw new InvalidArgumentException(sprintf('%s is invalid.', (string) ($meta['label'] ?? $field)));
                }
                $data[$field] = $value;
                continue;
            }

            $value = trim((string) ($value ?? ''));
            if ($required && $value === '') {
                throw new InvalidArgumentException(sprintf('%s is required.', (string) ($meta['label'] ?? $field)));
            }

            $data[$field] = $value;
        }

        return $data;
    }

    private function nullableString(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));
        return $value === '' ? null : $value;
    }

    private function nullableUrl(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        return filter_var($value, FILTER_VALIDATE_URL) ? $value : null;
    }

    private function nullableDate(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        $timestamp = strtotime($value);
        return $timestamp ? date('Y-m-d', $timestamp) : null;
    }

    private function nullableDateTime(mixed $value): ?string
    {
        $value = trim((string) ($value ?? ''));

        if ($value === '') {
            return null;
        }

        $timestamp = strtotime($value);
        return $timestamp ? date('Y-m-d H:i:s', $timestamp) : null;
    }

    private function nullableCategoryId(mixed $categoryId, mixed $categoryName = null): ?int
    {
        if ($categoryId !== null && $categoryId !== '') {
            $resolvedId = max(1, (int) $categoryId);
            $select = $this->db->prepare('SELECT id FROM categories WHERE id = :id LIMIT 1');
            $select->execute(['id' => $resolvedId]);

            return $select->fetchColumn() ? $resolvedId : null;
        }

        $name = trim((string) ($categoryName ?? ''));
        if ($name === '') {
            return null;
        }

        $slug = strtolower(trim(preg_replace('/[^a-z0-9]+/i', '-', $name), '-'));

        $select = $this->db->prepare('SELECT id FROM categories WHERE slug = :slug LIMIT 1');
        $select->execute(['slug' => $slug]);
        $existing = $select->fetchColumn();

        if ($existing) {
            return (int) $existing;
        }

        $insert = $this->db->prepare('INSERT INTO categories (name, slug, description, created_at) VALUES (:name, :slug, NULL, NOW())');
        $insert->execute([
            'name' => $name,
            'slug' => $slug,
        ]);

        return (int) $this->db->lastInsertId();
    }

    private function generateUniqueSlug(string $table, string $candidate, string $fallback): string
    {
        $base = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $candidate !== '' ? $candidate : $fallback), '-'));
        $base = $base !== '' ? $base : 'item';
        $slug = $base;
        $index = 1;

        while (true) {
            $statement = $this->db->prepare("SELECT COUNT(*) FROM {$table} WHERE slug = :slug");
            $statement->execute(['slug' => $slug]);

            if ((int) $statement->fetchColumn() === 0) {
                return $slug;
            }

            $index++;
            $slug = $base . '-' . $index;
        }
    }

    private function assertUniqueUser(string $email, string $username, ?int $ignoreId = null): void
    {
        $sql = 'SELECT id FROM users WHERE (email = :email OR username = :username)';
        $params = [
            'email' => $email,
            'username' => $username,
        ];

        if ($ignoreId !== null) {
            $sql .= ' AND id <> :id';
            $params['id'] = $ignoreId;
        }

        $statement = $this->db->prepare($sql . ' LIMIT 1');
        $statement->execute($params);

        if ($statement->fetch()) {
            throw new InvalidArgumentException('Username or email already exists.');
        }
    }

    private function defaultAvatarUrl(string $fullName): string
    {
        return 'https://ui-avatars.com/api/?name=' . rawurlencode($fullName) . '&background=6366f1&color=fff';
    }

    private function buildProjectPayload(array $payload, ?array $existing = null): array
    {
        $title = trim((string) ($payload['title'] ?? ($existing['title'] ?? '')));
        $description = trim((string) ($payload['description'] ?? ($existing['description'] ?? '')));

        if ($title === '' || $description === '') {
            throw new InvalidArgumentException('Title and description are required.');
        }

        $status = $this->normalizeProjectStatus((string) ($payload['status'] ?? ($existing['status'] ?? 'draft')));
        $progress = max(0, min(100, (int) ($payload['progress'] ?? ($existing['progress'] ?? 0))));
        if ($status === 'published' && $progress === 0) {
            $progress = 100;
        }

        $slug = $this->generateProjectSlug(
            (string) ($payload['slug'] ?? ($existing['slug'] ?? '')),
            $title,
            $existing ? (int) $existing['id'] : null
        );

        return [
            'title' => $title,
            'slug' => $slug,
            'description' => $description,
            'full_description' => trim((string) ($payload['full_description'] ?? ($existing['full_description'] ?? ''))) ?: null,
            'image_url' => $this->nullableUrl($payload['image_url'] ?? ($existing['image_url'] ?? null)),
            'demo_url' => $this->nullableUrl($payload['project_url'] ?? ($payload['demo_url'] ?? ($existing['project_url'] ?? ($existing['demo_url'] ?? null)))),
            'github_url' => $this->nullableUrl($payload['github_url'] ?? ($existing['github_url'] ?? null)),
            'technologies' => $this->normalizeJsonArray($payload['technologies'] ?? ($existing['technologies'] ?? [])),
            'featured' => array_key_exists('featured', $payload) ? (!empty($payload['featured']) ? 1 : 0) : (int) ($existing['featured'] ?? 0),
            'status' => $status,
            'display_order' => max(0, (int) ($payload['display_order'] ?? ($existing['display_order'] ?? 0))),
            'start_date' => $this->nullableDate($payload['start_date'] ?? ($existing['start_date'] ?? null)),
            'end_date' => $this->nullableDate($payload['end_date'] ?? ($existing['end_date'] ?? null)),
            'category_id' => $this->nullableCategoryId($payload['category_id'] ?? ($existing['category_id'] ?? null), $payload['category'] ?? ($existing['category'] ?? $existing['category_name'] ?? null)),
            'progress' => $progress,
        ];
    }

    private function buildPostPayload(array $payload, ?array $existing = null): array
    {
        $title = trim((string) ($payload['title'] ?? ($existing['title'] ?? '')));
        $content = trim((string) ($payload['content'] ?? ($existing['content'] ?? '')));
        $category = trim((string) ($payload['category'] ?? ($existing['category'] ?? '')));

        if ($title === '' || $content === '' || $category === '') {
            throw new InvalidArgumentException('Title, category, and content are required.');
        }

        $status = $this->normalizePostStatus((string) ($payload['status'] ?? ($existing['status'] ?? 'draft')));

        return [
            'title' => $title,
            'slug' => $this->generatePostSlug(
                (string) ($payload['slug'] ?? ($existing['slug'] ?? '')),
                $title,
                $existing ? (int) $existing['id'] : null
            ),
            'excerpt' => trim((string) ($payload['excerpt'] ?? ($existing['excerpt'] ?? ''))) ?: null,
            'content' => $content,
            'featured_image' => $this->nullableUrl($payload['featured_image'] ?? ($existing['featured_image'] ?? null)),
            'category' => $category,
            'tags' => $this->normalizeJsonArray($payload['tags'] ?? ($existing['tags'] ?? [])),
            'status' => $status,
            'scheduled_at' => $status === 'scheduled'
                ? $this->nullableDateTime($payload['scheduled_at'] ?? ($existing['scheduled_at'] ?? null))
                : null,
        ];
    }

    private function buildSkillPayload(array $payload, ?array $existing = null): array
    {
        $name = trim((string) ($payload['skill_name'] ?? ($payload['name'] ?? ($existing['name'] ?? ''))));

        if ($name === '') {
            throw new InvalidArgumentException('Skill name is required.');
        }

        $level = $payload['skill_level'] ?? ($payload['proficiency'] ?? ($existing['proficiency'] ?? 0));

        return [
            'name' => $name,
            'category' => $this->normalizeSkillCategory((string) ($payload['category'] ?? ($existing['category'] ?? 'tools'))),
            'proficiency' => max(0, min(100, (int) $level)),
            'icon_class' => $this->nullableString($payload['icon_class'] ?? ($existing['icon_class'] ?? null)),
            'display_order' => max(0, (int) ($payload['display_order'] ?? ($existing['display_order'] ?? 0))),
            'is_active' => array_key_exists('is_active', $payload) ? (!empty($payload['is_active']) ? 1 : 0) : (int) ($existing['is_active'] ?? 1),
        ];
    }

    private function buildCertificatePayload(array $payload, ?array $existing = null): array
    {
        $title = trim((string) ($payload['title'] ?? ($existing['title'] ?? '')));
        $issuer = trim((string) ($payload['issuer'] ?? ($existing['issuer'] ?? '')));
        $description = trim((string) ($payload['description'] ?? ($existing['description'] ?? '')));

        if ($title === '' || $issuer === '' || $description === '') {
            throw new InvalidArgumentException('Title, issuer, and description are required.');
        }

        return [
            'title' => $title,
            'slug' => $this->generateCertificateSlug(
                (string) ($payload['slug'] ?? ($existing['slug'] ?? '')),
                $title,
                $existing ? (int) $existing['id'] : null
            ),
            'issuer' => $issuer,
            'description' => $description,
            'full_description' => trim((string) ($payload['full_description'] ?? ($existing['full_description'] ?? ''))) ?: null,
            'image_url' => $this->nullableUrl($payload['image_url'] ?? ($existing['image_url'] ?? null)),
            'certificate_url' => $this->nullableUrl($payload['certificate_url'] ?? ($existing['certificate_url'] ?? null)),
            'credential_id' => $this->nullableString($payload['credential_id'] ?? ($existing['credential_id'] ?? null)),
            'skills' => $this->normalizeJsonArray($payload['skills'] ?? ($existing['skills'] ?? [])),
            'featured' => array_key_exists('featured', $payload) ? (!empty($payload['featured']) ? 1 : 0) : (int) ($existing['featured'] ?? 0),
            'status' => $this->normalizeCertificateStatus((string) ($payload['status'] ?? ($existing['status'] ?? 'draft'))),
            'display_order' => max(0, (int) ($payload['display_order'] ?? ($existing['display_order'] ?? 0))),
            'issue_date' => $this->nullableDate($payload['issue_date'] ?? ($existing['issue_date'] ?? null)),
            'expiry_date' => $this->nullableDate($payload['expiry_date'] ?? ($existing['expiry_date'] ?? null)),
        ];
    }

    private function normalizeCertificateStatus(string $status): string
    {
        $status = strtolower(trim($status));
        return self::CERTIFICATE_STATUS_MAP[$status] ?? 'draft';
    }

    private function generateProjectSlug(string $candidate, string $fallback, ?int $ignoreId = null): string
    {
        $base = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $candidate !== '' ? $candidate : $fallback), '-'));
        $base = $base !== '' ? $base : 'project';
        $slug = $base;
        $index = 1;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM projects WHERE slug = :slug';
            $params = ['slug' => $slug];

            if ($ignoreId !== null) {
                $sql .= ' AND id <> :id';
                $params['id'] = $ignoreId;
            }

            $statement = $this->db->prepare($sql);
            $statement->execute($params);

            if ((int) $statement->fetchColumn() === 0) {
                return $slug;
            }

            $index++;
            $slug = $base . '-' . $index;
        }
    }

    private function generatePostSlug(string $candidate, string $fallback, ?int $ignoreId = null): string
    {
        $base = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $candidate !== '' ? $candidate : $fallback), '-'));
        $base = $base !== '' ? $base : 'post';
        $slug = $base;
        $index = 1;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM posts WHERE slug = :slug';
            $params = ['slug' => $slug];

            if ($ignoreId !== null) {
                $sql .= ' AND id <> :id';
                $params['id'] = $ignoreId;
            }

            $statement = $this->db->prepare($sql);
            $statement->execute($params);

            if ((int) $statement->fetchColumn() === 0) {
                return $slug;
            }

            $index++;
            $slug = $base . '-' . $index;
        }
    }

    private function generateCertificateSlug(string $candidate, string $fallback, ?int $ignoreId = null): string
    {
        $base = strtolower(trim((string) preg_replace('/[^a-z0-9]+/i', '-', $candidate !== '' ? $candidate : $fallback), '-'));
        $base = $base !== '' ? $base : 'certificate';
        $slug = $base;
        $index = 1;

        while (true) {
            $sql = 'SELECT COUNT(*) FROM certificates WHERE slug = :slug';
            $params = ['slug' => $slug];

            if ($ignoreId !== null) {
                $sql .= ' AND id <> :id';
                $params['id'] = $ignoreId;
            }

            $statement = $this->db->prepare($sql);
            $statement->execute($params);

            if ((int) $statement->fetchColumn() === 0) {
                return $slug;
            }

            $index++;
            $slug = $base . '-' . $index;
        }
    }

    private function ensureCertificatesTable(): void
    {
        static $ready = false;

        if ($ready) {
            return;
        }

        $this->db->exec("
            CREATE TABLE IF NOT EXISTS certificates (
                id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
                title VARCHAR(255) NOT NULL,
                slug VARCHAR(255) NOT NULL,
                issuer VARCHAR(190) NOT NULL,
                description TEXT NOT NULL,
                full_description LONGTEXT DEFAULT NULL,
                image_url VARCHAR(500) DEFAULT NULL,
                certificate_url VARCHAR(500) DEFAULT NULL,
                credential_id VARCHAR(190) DEFAULT NULL,
                skills JSON DEFAULT NULL,
                featured TINYINT(1) NOT NULL DEFAULT 0,
                status ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'draft',
                display_order INT UNSIGNED NOT NULL DEFAULT 0,
                issue_date DATE DEFAULT NULL,
                expiry_date DATE DEFAULT NULL,
                created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
                updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                UNIQUE KEY uniq_certificates_slug (slug),
                KEY idx_certificates_status (status),
                KEY idx_certificates_featured (featured),
                KEY idx_certificates_display_order (display_order)
            )
        ");

        $ready = true;
    }
}
