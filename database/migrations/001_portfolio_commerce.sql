CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

CREATE TABLE IF NOT EXISTS users (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password_hash VARCHAR(255) NOT NULL,
    full_name VARCHAR(100) NOT NULL,
    role ENUM('admin', 'moderator') NOT NULL DEFAULT 'admin',
    avatar_url VARCHAR(255) DEFAULT NULL,
    last_login TIMESTAMP NULL DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    phone VARCHAR(20) DEFAULT NULL,
    bio TEXT DEFAULT NULL,
    location VARCHAR(100) DEFAULT NULL,
    website VARCHAR(255) DEFAULT NULL,
    github_url VARCHAR(255) DEFAULT NULL,
    linkedin_url VARCHAR(255) DEFAULT NULL,
    twitter_url VARCHAR(255) DEFAULT NULL,
    instagram_url VARCHAR(255) DEFAULT NULL,
    date_of_birth DATE DEFAULT NULL,
    hireable TINYINT(1) NOT NULL DEFAULT 1,
    public_profile TINYINT(1) NOT NULL DEFAULT 1,
    UNIQUE KEY uniq_users_username (username),
    UNIQUE KEY uniq_users_email (email),
    KEY idx_users_role (role),
    KEY idx_users_public_profile (public_profile, is_active)
);

CREATE TABLE IF NOT EXISTS admin_sessions (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    session_token CHAR(64) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    last_activity_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    expires_at TIMESTAMP NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_admin_sessions_token (session_token),
    KEY idx_admin_sessions_user (user_id),
    CONSTRAINT fk_admin_sessions_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS auth_refresh_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    jti CHAR(32) NOT NULL,
    token_hash VARCHAR(255) NOT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    last_used_at TIMESTAMP NULL DEFAULT NULL,
    expires_at DATETIME NOT NULL,
    revoked_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_auth_refresh_tokens_jti (jti),
    KEY idx_auth_refresh_tokens_user (user_id),
    KEY idx_auth_refresh_tokens_expires (expires_at),
    CONSTRAINT fk_auth_refresh_tokens_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE IF NOT EXISTS activity_logs (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED DEFAULT NULL,
    action VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    ip_address VARCHAR(45) DEFAULT NULL,
    user_agent TEXT DEFAULT NULL,
    resource_type VARCHAR(50) DEFAULT NULL,
    resource_id INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_activity_logs_user (user_id),
    KEY idx_activity_logs_action (action),
    KEY idx_activity_logs_created_at (created_at),
    CONSTRAINT fk_activity_logs_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_categories_slug (slug),
    UNIQUE KEY uniq_categories_name (name)
);

CREATE TABLE IF NOT EXISTS projects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED DEFAULT NULL,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    description TEXT DEFAULT NULL,
    full_description LONGTEXT DEFAULT NULL,
    image_url VARCHAR(500) DEFAULT NULL,
    demo_url VARCHAR(500) DEFAULT NULL,
    github_url VARCHAR(500) DEFAULT NULL,
    technologies JSON DEFAULT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('published', 'draft', 'archived') NOT NULL DEFAULT 'draft',
    view_count INT UNSIGNED NOT NULL DEFAULT 0,
    like_count INT UNSIGNED NOT NULL DEFAULT 0,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    start_date DATE DEFAULT NULL,
    end_date DATE DEFAULT NULL,
    progress TINYINT UNSIGNED NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_projects_slug (slug),
    KEY idx_projects_status (status),
    KEY idx_projects_featured (featured),
    KEY idx_projects_category (category_id),
    KEY idx_projects_display_order (display_order),
    CONSTRAINT chk_projects_progress CHECK (progress BETWEEN 0 AND 100),
    CONSTRAINT chk_projects_dates CHECK (end_date IS NULL OR start_date IS NULL OR end_date >= start_date),
    CONSTRAINT chk_projects_technologies CHECK (technologies IS NULL OR JSON_VALID(technologies)),
    CONSTRAINT fk_projects_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS posts (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL,
    excerpt TEXT DEFAULT NULL,
    content LONGTEXT NOT NULL,
    featured_image VARCHAR(500) DEFAULT NULL,
    category VARCHAR(100) NOT NULL,
    tags JSON DEFAULT NULL,
    status ENUM('published', 'draft', 'scheduled') NOT NULL DEFAULT 'draft',
    views INT UNSIGNED NOT NULL DEFAULT 0,
    seo_title VARCHAR(255) DEFAULT NULL,
    meta_description TEXT DEFAULT NULL,
    scheduled_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_posts_slug (slug),
    KEY idx_posts_status_created_at (status, created_at),
    CONSTRAINT chk_posts_tags CHECK (tags IS NULL OR JSON_VALID(tags))
);

CREATE TABLE IF NOT EXISTS messages (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) NOT NULL,
    phone VARCHAR(20) DEFAULT NULL,
    subject VARCHAR(255) DEFAULT NULL,
    message TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    is_archived TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_messages_email (email),
    KEY idx_messages_state (is_read, is_archived, created_at)
);

CREATE TABLE IF NOT EXISTS skills (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    category ENUM('frontend', 'backend', 'database', 'tools', 'soft') NOT NULL,
    proficiency TINYINT UNSIGNED DEFAULT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_skills_category (category, is_active),
    KEY idx_skills_display_order (display_order),
    CONSTRAINT chk_skills_proficiency CHECK (proficiency IS NULL OR proficiency BETWEEN 1 AND 100)
);

CREATE TABLE IF NOT EXISTS testimonials (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    project_id INT UNSIGNED DEFAULT NULL,
    approved_by INT UNSIGNED DEFAULT NULL,
    client_name VARCHAR(100) NOT NULL,
    client_company VARCHAR(100) DEFAULT NULL,
    client_position VARCHAR(100) DEFAULT NULL,
    client_avatar VARCHAR(500) DEFAULT NULL,
    content TEXT NOT NULL,
    rating TINYINT UNSIGNED DEFAULT NULL,
    featured TINYINT(1) NOT NULL DEFAULT 0,
    status ENUM('pending', 'approved', 'rejected') NOT NULL DEFAULT 'pending',
    approved_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_testimonials_status (status, featured, created_at),
    KEY idx_testimonials_project (project_id),
    KEY idx_testimonials_approved_by (approved_by),
    CONSTRAINT chk_testimonials_rating CHECK (rating IS NULL OR rating BETWEEN 1 AND 5),
    CONSTRAINT fk_testimonials_project FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE SET NULL,
    CONSTRAINT fk_testimonials_approved_by FOREIGN KEY (approved_by) REFERENCES users(id) ON DELETE SET NULL
);

CREATE TABLE IF NOT EXISTS site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT DEFAULT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_site_settings_key (setting_key)
);

INSERT INTO users (
    username, email, password_hash, full_name, role, avatar_url, phone, bio, location, website,
    github_url, linkedin_url, twitter_url, instagram_url, public_profile
)
SELECT
    'admin',
    'admin@yogeshmishra.com',
    '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi',
    'Yogesh Mishra',
    'admin',
    'https://ui-avatars.com/api/?name=Yogesh+Mishra&background=6366f1&color=fff',
    '+91 98765 43210',
    'Full-stack developer passionate about building clean, scalable web experiences.',
    'Prayagraj, India',
    'https://yogeshmishra.com',
    'https://github.com/yogesh32005',
    'https://www.linkedin.com/in/yogeshmishra37005',
    NULL,
    'https://www.instagram.com/yogeshmishra_01/',
    1
WHERE NOT EXISTS (SELECT 1 FROM users WHERE email = 'admin@yogeshmishra.com');

INSERT INTO categories (name, slug, description)
SELECT 'Web Development', 'web-development', 'Portfolio web application projects'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug = 'web-development');

INSERT INTO categories (name, slug, description)
SELECT 'Mobile Development', 'mobile-development', 'Cross-platform and native mobile work'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug = 'mobile-development');

INSERT INTO categories (name, slug, description)
SELECT 'UI/UX Design', 'ui-ux-design', 'Interface and user experience case studies'
WHERE NOT EXISTS (SELECT 1 FROM categories WHERE slug = 'ui-ux-design');

INSERT INTO projects (
    category_id, title, slug, description, full_description, image_url, demo_url, github_url, technologies,
    featured, status, display_order, progress
)
SELECT c.id, 'Portfolio Website', 'portfolio-website', 'Modern responsive portfolio website.',
       'A production-ready personal portfolio with admin workflows, dynamic content, and secure forms.',
       'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
       'https://example.com/portfolio', 'https://github.com/example/portfolio',
       JSON_ARRAY('PHP', 'MySQL', 'Tailwind CSS', 'JavaScript'), 1, 'published', 1, 100
FROM categories c
WHERE c.slug = 'web-development'
  AND NOT EXISTS (SELECT 1 FROM projects WHERE slug = 'portfolio-website');

INSERT INTO posts (title, slug, excerpt, content, featured_image, category, tags, status)
SELECT 'Top Web Development Trends to Watch', 'web-development-trends', 'A concise look at the trends shaping modern web engineering.',
       'Production teams are investing in faster delivery pipelines, stronger observability, and cleaner platform boundaries.',
       'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
       'Web Development', JSON_ARRAY('Web Development', 'Architecture'), 'published'
WHERE NOT EXISTS (SELECT 1 FROM posts WHERE slug = 'web-development-trends');

INSERT INTO skills (name, category, proficiency, icon_class, display_order)
SELECT 'PHP', 'backend', 85, 'fab fa-php', 1
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE name = 'PHP');

INSERT INTO skills (name, category, proficiency, icon_class, display_order)
SELECT 'MySQL', 'database', 82, 'fas fa-database', 2
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE name = 'MySQL');

INSERT INTO skills (name, category, proficiency, icon_class, display_order)
SELECT 'Communication', 'soft', 90, 'fas fa-comments', 3
WHERE NOT EXISTS (SELECT 1 FROM skills WHERE name = 'Communication');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'site_title', 'Yogesh Mishra - Web Developer Portfolio', 'string', 'Website title'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'site_title');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'contact_email', 'admin@yogeshmishra.com', 'string', 'Contact mailbox'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'contact_email');
