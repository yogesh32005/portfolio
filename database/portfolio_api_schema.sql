-- Combined API-ready schema

CREATE DATABASE IF NOT EXISTS portfolio_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE portfolio_db;

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS wishlists;
DROP TABLE IF EXISTS reviews;
DROP TABLE IF EXISTS payments;
DROP TABLE IF EXISTS order_items;
DROP TABLE IF EXISTS orders;
DROP TABLE IF EXISTS notifications;
DROP TABLE IF EXISTS password_resets;
DROP TABLE IF EXISTS cart_items;
DROP TABLE IF EXISTS coupons;
DROP TABLE IF EXISTS products;
DROP TABLE IF EXISTS auth_refresh_tokens;
DROP TABLE IF EXISTS admin_sessions;
DROP TABLE IF EXISTS activity_logs;
DROP TABLE IF EXISTS testimonials;
DROP TABLE IF EXISTS skills;
DROP TABLE IF EXISTS posts;
DROP TABLE IF EXISTS messages;
DROP TABLE IF EXISTS projects;
DROP TABLE IF EXISTS categories;
DROP TABLE IF EXISTS site_settings;
DROP TABLE IF EXISTS users;

SET FOREIGN_KEY_CHECKS = 1;

CREATE TABLE users (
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

CREATE TABLE admin_sessions (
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

CREATE TABLE auth_refresh_tokens (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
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

CREATE TABLE activity_logs (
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

CREATE TABLE categories (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    slug VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_categories_slug (slug),
    UNIQUE KEY uniq_categories_name (name)
);

CREATE TABLE projects (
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
    status ENUM('published', 'draft', 'archived', 'in_progress') NOT NULL DEFAULT 'draft',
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

CREATE TABLE posts (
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

CREATE TABLE messages (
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

CREATE TABLE skills (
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

CREATE TABLE testimonials (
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

CREATE TABLE site_settings (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL,
    setting_value TEXT DEFAULT NULL,
    setting_type ENUM('string', 'number', 'boolean', 'json') NOT NULL DEFAULT 'string',
    description TEXT DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_site_settings_key (setting_key)
);

CREATE TABLE products (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    category_id INT UNSIGNED DEFAULT NULL,
    name VARCHAR(160) NOT NULL,
    slug VARCHAR(180) NOT NULL,
    sku VARCHAR(100) NOT NULL,
    description TEXT DEFAULT NULL,
    price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    stock_quantity INT NOT NULL DEFAULT 0,
    image_url VARCHAR(255) DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_products_slug (slug),
    UNIQUE KEY uniq_products_sku (sku),
    KEY idx_products_active (is_active),
    KEY idx_products_category (category_id),
    KEY idx_products_stock (stock_quantity),
    CONSTRAINT fk_products_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL
);

CREATE TABLE coupons (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    code VARCHAR(50) NOT NULL,
    discount_amount DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    max_uses INT DEFAULT NULL,
    used_count INT NOT NULL DEFAULT 0,
    expires_at DATETIME DEFAULT NULL,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_coupons_code (code)
);

CREATE TABLE cart_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    quantity INT NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_cart_user_product (user_id, product_id),
    KEY idx_cart_product (product_id),
    CONSTRAINT fk_cart_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_cart_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE orders (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    order_number VARCHAR(40) NOT NULL,
    subtotal DECIMAL(10,2) NOT NULL,
    discount_total DECIMAL(10,2) NOT NULL DEFAULT 0.00,
    total DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'paid', 'processing', 'completed', 'cancelled') NOT NULL DEFAULT 'pending',
    payment_status ENUM('pending', 'paid', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_orders_order_number (order_number),
    KEY idx_orders_user (user_id),
    KEY idx_orders_status (status),
    CONSTRAINT fk_orders_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE order_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    product_name VARCHAR(160) NOT NULL,
    unit_price DECIMAL(10,2) NOT NULL,
    quantity INT NOT NULL,
    line_total DECIMAL(10,2) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_order_items_order (order_id),
    KEY idx_order_items_product (product_id),
    CONSTRAINT fk_order_items_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE,
    CONSTRAINT fk_order_items_product FOREIGN KEY (product_id) REFERENCES products(id)
);

CREATE TABLE payments (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    order_id INT UNSIGNED NOT NULL,
    gateway ENUM('stripe', 'razorpay') NOT NULL,
    gateway_reference VARCHAR(120) DEFAULT NULL,
    amount DECIMAL(10,2) NOT NULL,
    currency CHAR(3) NOT NULL DEFAULT 'INR',
    status ENUM('pending', 'captured', 'failed', 'refunded') NOT NULL DEFAULT 'pending',
    payload JSON DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_payments_order (order_id),
    CONSTRAINT chk_payments_payload CHECK (payload IS NULL OR JSON_VALID(payload)),
    CONSTRAINT fk_payments_order FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
);

CREATE TABLE reviews (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    rating TINYINT NOT NULL,
    title VARCHAR(150) DEFAULT NULL,
    comment TEXT DEFAULT NULL,
    is_approved TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_reviews_user (user_id),
    KEY idx_reviews_product (product_id),
    CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
    CONSTRAINT fk_reviews_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_reviews_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE wishlists (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    product_id INT UNSIGNED NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_wishlist_user_product (user_id, product_id),
    KEY idx_wishlist_product (product_id),
    CONSTRAINT fk_wishlist_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    CONSTRAINT fk_wishlist_product FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
);

CREATE TABLE notifications (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    title VARCHAR(160) NOT NULL,
    body TEXT NOT NULL,
    is_read TINYINT(1) NOT NULL DEFAULT 0,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_notifications_user (user_id),
    CONSTRAINT fk_notifications_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

CREATE TABLE password_resets (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id INT UNSIGNED NOT NULL,
    token CHAR(64) NOT NULL,
    expires_at DATETIME NOT NULL,
    used_at DATETIME DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_password_resets_token (token),
    KEY idx_password_resets_user (user_id),
    CONSTRAINT fk_password_resets_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);

INSERT INTO users (
    username, email, password_hash, full_name, role, avatar_url, phone, bio, location, website,
    github_url, linkedin_url, twitter_url, instagram_url, public_profile
) VALUES (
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
);

INSERT INTO categories (name, slug, description) VALUES
('Web Development', 'web-development', 'Portfolio web application projects'),
('Mobile Development', 'mobile-development', 'Cross-platform and native mobile work'),
('UI/UX Design', 'ui-ux-design', 'Interface and user experience case studies'),
('Commerce', 'commerce', 'Digital products and storefront items');

INSERT INTO projects (
    category_id, title, slug, description, full_description, image_url, demo_url, github_url, technologies,
    featured, status, display_order, progress
) VALUES
(
    1, 'Portfolio Website', 'portfolio-website', 'Modern responsive portfolio website.',
    'A production-ready personal portfolio with admin workflows, dynamic content, and secure forms.',
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
    'https://example.com/portfolio', 'https://github.com/example/portfolio',
    JSON_ARRAY('PHP', 'MySQL', 'Tailwind CSS', 'JavaScript'), 1, 'published', 1, 100
),
(
    1, 'Analytics Dashboard', 'analytics-dashboard', 'Real-time analytics dashboard with charts.',
    'Interactive dashboard with filtering, summaries, and reporting flows.',
    'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80',
    'https://example.com/analytics', 'https://github.com/example/analytics',
    JSON_ARRAY('PHP', 'Chart.js', 'MySQL'), 1, 'in_progress', 2, 72
);

INSERT INTO posts (title, slug, excerpt, content, featured_image, category, tags, status) VALUES
(
    'Top Web Development Trends to Watch',
    'web-development-trends',
    'A concise look at the trends shaping modern web engineering.',
    'Production teams are investing in faster delivery pipelines, stronger observability, and cleaner platform boundaries.',
    'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80',
    'Web Development',
    JSON_ARRAY('Web Development', 'Architecture'),
    'published'
),
(
    'React Best Practices for Scalable Applications',
    'react-best-practices',
    'Learn how to keep large frontend codebases understandable.',
    'Focus on predictable state, small components, and clean boundaries between UI and data fetching.',
    'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=800&q=80',
    'Frontend',
    JSON_ARRAY('React', 'JavaScript'),
    'published'
);

INSERT INTO skills (name, category, proficiency, icon_class, display_order) VALUES
('HTML5', 'frontend', 90, 'fab fa-html5', 1),
('CSS3 & Tailwind', 'frontend', 88, 'fab fa-css3-alt', 2),
('JavaScript', 'frontend', 85, 'fab fa-js', 3),
('React.js', 'frontend', 82, 'fab fa-react', 4),
('Node.js', 'backend', 80, 'fab fa-node-js', 5),
('PHP', 'backend', 85, 'fab fa-php', 6),
('MySQL', 'database', 82, 'fas fa-database', 7),
('Communication', 'soft', 90, 'fas fa-comments', 8),
('Problem Solving', 'soft', 88, 'fas fa-lightbulb', 9);

INSERT INTO testimonials (
    project_id, approved_by, client_name, client_company, client_position, client_avatar, content, rating, featured, status
) VALUES
(
    1, 1, 'Rajesh Kumar', 'TechInnovate Solutions', 'CEO',
    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80',
    'Working with Yogesh was an absolute pleasure. Delivery was fast and the quality exceeded expectations.',
    5, 1, 'approved'
),
(
    1, 1, 'Priya Sharma', 'CreativeMinds', 'Founder',
    'https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=100&q=80',
    'The final result captured our brand perfectly and gave us a polished digital presence.',
    5, 1, 'approved'
);

INSERT INTO site_settings (setting_key, setting_value, setting_type, description) VALUES
('site_title', 'Yogesh Mishra - Web Developer Portfolio', 'string', 'Website title'),
('contact_email', 'admin@yogeshmishra.com', 'string', 'Contact mailbox'),
('phone_number', '+91 98765 43210', 'string', 'Primary contact phone'),
('address', 'Prayagraj, India', 'string', 'Primary location'),
('github_url', 'https://github.com/yogesh32005', 'string', 'GitHub profile'),
('linkedin_url', 'https://www.linkedin.com/in/yogeshmishra37005', 'string', 'LinkedIn profile'),
('twitter_url', '#', 'string', 'Twitter profile'),
('instagram_url', 'https://www.instagram.com/yogeshmishra_01/', 'string', 'Instagram profile'),
('hero_title', 'Hi, I''m Yogesh Mishra', 'string', 'Hero heading'),
('hero_description', 'I craft digital experiences that blend innovation with functionality.', 'string', 'Hero description'),
('about_text', 'I''m Yogesh Mishra, a dedicated full-stack developer focused on clean code and practical problem solving.', 'string', 'About section copy'),
('about_secondary_text', 'When I''m not coding, I''m exploring new tools, improving systems, and helping teams ship confidently.', 'string', 'Secondary about paragraph'),
('projects_done_count', '120+', 'string', 'About/testimonial stat'),
('happy_clients_count', '50+', 'string', 'About/testimonial stat'),
('client_satisfaction_rate', '95%', 'string', 'About/testimonial stat'),
('years_experience', '4+', 'string', 'About stat'),
('support_label', '24/7', 'string', 'Support stat');

INSERT INTO products (category_id, name, slug, sku, description, price, stock_quantity, image_url, is_active) VALUES
(4, 'Headless Commerce Starter', 'headless-commerce-starter', 'PCS-001', 'Starter kit for scalable PHP commerce projects.', 24999.00, 12, NULL, 1),
(4, 'Design System Pack', 'design-system-pack', 'PCS-002', 'Reusable storefront components and responsive templates.', 7999.00, 30, NULL, 1);

INSERT INTO coupons (code, discount_amount, max_uses, used_count, expires_at, is_active) VALUES
('WELCOME500', 500.00, 200, 0, '2027-04-13 21:57:27', 1);

-- Homepage content tables and seed data

USE portfolio_db;

ALTER TABLE projects
    MODIFY status ENUM('published', 'draft', 'archived', 'in_progress') NOT NULL DEFAULT 'draft';

CREATE TABLE IF NOT EXISTS about_timeline_items (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    period_label VARCHAR(80) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    color_class VARCHAR(120) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_about_timeline_active (is_active, display_order)
);

CREATE TABLE IF NOT EXISTS services (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    color_class VARCHAR(160) DEFAULT NULL,
    check_icon_class VARCHAR(50) DEFAULT NULL,
    features JSON DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_services_active (is_active, display_order),
    CONSTRAINT chk_services_features CHECK (features IS NULL OR JSON_VALID(features))
);

CREATE TABLE IF NOT EXISTS team_members (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    role VARCHAR(120) NOT NULL,
    bio TEXT NOT NULL,
    image_url VARCHAR(500) NOT NULL,
    accent_color_class VARCHAR(120) DEFAULT NULL,
    accent_text_class VARCHAR(60) DEFAULT NULL,
    border_hover_class VARCHAR(60) DEFAULT NULL,
    status_color_class VARCHAR(60) DEFAULT NULL,
    skills JSON DEFAULT NULL,
    social_links JSON DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_team_members_active (is_active, display_order),
    CONSTRAINT chk_team_members_skills CHECK (skills IS NULL OR JSON_VALID(skills)),
    CONSTRAINT chk_team_members_social_links CHECK (social_links IS NULL OR JSON_VALID(social_links))
);

CREATE TABLE IF NOT EXISTS client_logos (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    website_url VARCHAR(500) DEFAULT NULL,
    text_color_class VARCHAR(60) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_client_logos_active (is_active, display_order)
);

CREATE TABLE IF NOT EXISTS achievements (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(150) NOT NULL,
    meta_label VARCHAR(150) NOT NULL,
    description TEXT NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    color_class VARCHAR(120) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_achievements_active (is_active, display_order)
);

CREATE TABLE IF NOT EXISTS process_steps (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    step_number TINYINT UNSIGNED NOT NULL,
    title VARCHAR(120) NOT NULL,
    description TEXT NOT NULL,
    color_class VARCHAR(120) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_process_steps_active (is_active, display_order)
);

CREATE TABLE IF NOT EXISTS footer_links (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    link_group ENUM('quick_links', 'legal_links') NOT NULL,
    label VARCHAR(120) NOT NULL,
    url VARCHAR(255) NOT NULL,
    icon_class VARCHAR(100) DEFAULT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    KEY idx_footer_links_group (link_group, is_active, display_order)
);

CREATE TABLE IF NOT EXISTS contact_subjects (
    id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    subject_value VARCHAR(120) NOT NULL,
    subject_label VARCHAR(120) NOT NULL,
    display_order INT UNSIGNED NOT NULL DEFAULT 0,
    is_active TINYINT(1) NOT NULL DEFAULT 1,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    UNIQUE KEY uniq_contact_subjects_value (subject_value),
    KEY idx_contact_subjects_active (is_active, display_order)
);

INSERT INTO about_timeline_items (title, period_label, description, icon_class, color_class, display_order)
SELECT 'Computer Science Degree', '2018-2022', 'Graduated with honors, specializing in web technologies and software engineering.', 'fas fa-graduation-cap', 'from-primary to-secondary', 1
WHERE NOT EXISTS (SELECT 1 FROM about_timeline_items WHERE title = 'Computer Science Degree');

INSERT INTO about_timeline_items (title, period_label, description, icon_class, color_class, display_order)
SELECT 'Frontend Developer', '2022-2023', 'Worked on cutting-edge React applications and modern UI/UX designs.', 'fas fa-briefcase', 'from-accent to-orange-500', 2
WHERE NOT EXISTS (SELECT 1 FROM about_timeline_items WHERE title = 'Frontend Developer');

INSERT INTO about_timeline_items (title, period_label, description, icon_class, color_class, display_order)
SELECT 'Full Stack Developer', '2023-Present', 'Leading full-stack projects with modern technologies and best practices.', 'fas fa-code', 'from-green-500 to-emerald-500', 3
WHERE NOT EXISTS (SELECT 1 FROM about_timeline_items WHERE title = 'Full Stack Developer');

INSERT INTO services (title, description, icon_class, color_class, check_icon_class, features, display_order)
SELECT 'Web Development', 'Custom websites and web applications built with modern technologies and best practices.', 'fas fa-code', 'bg-primary/20 text-primary group-hover:bg-primary/30', 'text-primary', JSON_ARRAY('Responsive Design', 'SEO Optimization', 'Performance Focused'), 1
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title = 'Web Development');

INSERT INTO services (title, description, icon_class, color_class, check_icon_class, features, display_order)
SELECT 'App Development', 'Cross-platform mobile applications that provide seamless user experiences.', 'fas fa-mobile-alt', 'bg-secondary/20 text-secondary group-hover:bg-secondary/30', 'text-secondary', JSON_ARRAY('React Native', 'Flutter', 'Native Apps'), 2
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title = 'App Development');

INSERT INTO services (title, description, icon_class, color_class, check_icon_class, features, display_order)
SELECT 'UI/UX Design', 'Beautiful and intuitive user interfaces that enhance user engagement and satisfaction.', 'fas fa-paint-brush', 'bg-accent/20 text-accent group-hover:bg-accent/30', 'text-accent', JSON_ARRAY('User Research', 'Prototyping', 'Design Systems'), 3
WHERE NOT EXISTS (SELECT 1 FROM services WHERE title = 'UI/UX Design');

INSERT INTO team_members (name, role, bio, image_url, accent_color_class, accent_text_class, border_hover_class, status_color_class, skills, social_links, display_order)
SELECT
    'Yogesh Mishra',
    'Full Stack Developer',
    'Passionate about creating scalable web applications with modern technologies and best practices.',
    'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    'from-primary to-secondary',
    'text-primary',
    'group-hover:border-primary',
    'bg-green-500',
    JSON_ARRAY(
        JSON_OBJECT('label', 'React', 'badge_class', 'bg-primary/20 text-primary'),
        JSON_OBJECT('label', 'Node.js', 'badge_class', 'bg-secondary/20 text-secondary'),
        JSON_OBJECT('label', 'PHP', 'badge_class', 'bg-accent/20 text-accent')
    ),
    JSON_ARRAY(
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-linkedin-in', 'button_class', 'hover:bg-primary'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-twitter', 'button_class', 'hover:bg-blue-400'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-github', 'button_class', 'hover:bg-gray-800')
    ),
    1
WHERE NOT EXISTS (SELECT 1 FROM team_members WHERE name = 'Yogesh Mishra');

INSERT INTO team_members (name, role, bio, image_url, accent_color_class, accent_text_class, border_hover_class, status_color_class, skills, social_links, display_order)
SELECT
    'Priya Sharma',
    'UI/UX Designer',
    'Creating beautiful and intuitive user experiences that delight users and drive business results.',
    'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    'from-purple-500 to-pink-500',
    'text-purple-400',
    'group-hover:border-purple-500',
    'bg-green-500',
    JSON_ARRAY(
        JSON_OBJECT('label', 'Figma', 'badge_class', 'bg-purple-500/20 text-purple-400'),
        JSON_OBJECT('label', 'Adobe XD', 'badge_class', 'bg-pink-500/20 text-pink-400'),
        JSON_OBJECT('label', 'Prototyping', 'badge_class', 'bg-blue-500/20 text-blue-400')
    ),
    JSON_ARRAY(
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-linkedin-in', 'button_class', 'hover:bg-purple-500'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-dribbble', 'button_class', 'hover:bg-pink-500'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-behance', 'button_class', 'hover:bg-blue-500')
    ),
    2
WHERE NOT EXISTS (SELECT 1 FROM team_members WHERE name = 'Priya Sharma');

INSERT INTO team_members (name, role, bio, image_url, accent_color_class, accent_text_class, border_hover_class, status_color_class, skills, social_links, display_order)
SELECT
    'Amit Kumar',
    'Backend Developer',
    'Building robust and scalable server-side systems with focus on performance and security.',
    'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    'from-green-500 to-emerald-500',
    'text-green-400',
    'group-hover:border-green-500',
    'bg-yellow-500',
    JSON_ARRAY(
        JSON_OBJECT('label', 'Python', 'badge_class', 'bg-green-500/20 text-green-400'),
        JSON_OBJECT('label', 'Django', 'badge_class', 'bg-blue-500/20 text-blue-400'),
        JSON_OBJECT('label', 'PostgreSQL', 'badge_class', 'bg-red-500/20 text-red-400')
    ),
    JSON_ARRAY(
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-linkedin-in', 'button_class', 'hover:bg-green-500'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-github', 'button_class', 'hover:bg-gray-800'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-stack-overflow', 'button_class', 'hover:bg-red-500')
    ),
    3
WHERE NOT EXISTS (SELECT 1 FROM team_members WHERE name = 'Amit Kumar');

INSERT INTO team_members (name, role, bio, image_url, accent_color_class, accent_text_class, border_hover_class, status_color_class, skills, social_links, display_order)
SELECT
    'Neha Singh',
    'Mobile Developer',
    'Crafting seamless mobile experiences with React Native and Flutter for cross-platform excellence.',
    'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80',
    'from-orange-500 to-red-500',
    'text-orange-400',
    'group-hover:border-orange-500',
    'bg-green-500',
    JSON_ARRAY(
        JSON_OBJECT('label', 'React Native', 'badge_class', 'bg-blue-500/20 text-blue-400'),
        JSON_OBJECT('label', 'Flutter', 'badge_class', 'bg-teal-500/20 text-teal-400'),
        JSON_OBJECT('label', 'Firebase', 'badge_class', 'bg-purple-500/20 text-purple-400')
    ),
    JSON_ARRAY(
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-linkedin-in', 'button_class', 'hover:bg-blue-500'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-github', 'button_class', 'hover:bg-gray-800'),
        JSON_OBJECT('url', '#', 'icon_class', 'fab fa-google-play', 'button_class', 'hover:bg-red-500')
    ),
    4
WHERE NOT EXISTS (SELECT 1 FROM team_members WHERE name = 'Neha Singh');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'TECHCO', '#', 'group-hover:text-primary', 1
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'TECHCO');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'INNOVA', '#', 'group-hover:text-secondary', 2
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'INNOVA');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'GLOBEX', '#', 'group-hover:text-accent', 3
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'GLOBEX');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'NEXUS', '#', 'group-hover:text-primary', 4
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'NEXUS');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'ZENITH', '#', 'group-hover:text-secondary', 5
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'ZENITH');

INSERT INTO client_logos (name, website_url, text_color_class, display_order)
SELECT 'AURORA', '#', 'group-hover:text-accent', 6
WHERE NOT EXISTS (SELECT 1 FROM client_logos WHERE name = 'AURORA');

INSERT INTO achievements (title, meta_label, description, icon_class, color_class, display_order)
SELECT 'Google Developer Expert', 'Web Technologies • 2024', 'Recognized for contributions to web development community', 'fas fa-trophy', 'bg-yellow-500/20 text-yellow-500', 1
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Google Developer Expert');

INSERT INTO achievements (title, meta_label, description, icon_class, color_class, display_order)
SELECT 'Azure Developer Associate', 'Microsoft • 2023', 'Certified in cloud development and deployment', 'fab fa-microsoft', 'bg-blue-500/20 text-blue-500', 2
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'Azure Developer Associate');

INSERT INTO achievements (title, meta_label, description, icon_class, color_class, display_order)
SELECT 'AWS Solutions Architect', 'Amazon Web Services • 2023', 'Architecting distributed systems on AWS', 'fab fa-aws', 'bg-green-500/20 text-green-500', 3
WHERE NOT EXISTS (SELECT 1 FROM achievements WHERE title = 'AWS Solutions Architect');

INSERT INTO process_steps (step_number, title, description, color_class, display_order)
SELECT 1, 'Discovery', 'Understanding your requirements and project goals', 'bg-primary/20 text-primary', 1
WHERE NOT EXISTS (SELECT 1 FROM process_steps WHERE step_number = 1);

INSERT INTO process_steps (step_number, title, description, color_class, display_order)
SELECT 2, 'Design', 'Creating wireframes and visual designs', 'bg-secondary/20 text-secondary', 2
WHERE NOT EXISTS (SELECT 1 FROM process_steps WHERE step_number = 2);

INSERT INTO process_steps (step_number, title, description, color_class, display_order)
SELECT 3, 'Development', 'Building with clean, maintainable code', 'bg-accent/20 text-accent', 3
WHERE NOT EXISTS (SELECT 1 FROM process_steps WHERE step_number = 3);

INSERT INTO process_steps (step_number, title, description, color_class, display_order)
SELECT 4, 'Delivery', 'Testing, deployment, and ongoing support', 'bg-green-500/20 text-green-500', 4
WHERE NOT EXISTS (SELECT 1 FROM process_steps WHERE step_number = 4);

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'quick_links', 'Home', '#home', 'fas fa-chevron-right', 1
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'quick_links' AND label = 'Home');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'quick_links', 'About', '#about', 'fas fa-chevron-right', 2
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'quick_links' AND label = 'About');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'quick_links', 'Services', '#services', 'fas fa-chevron-right', 3
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'quick_links' AND label = 'Services');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'quick_links', 'Projects', '#projects', 'fas fa-chevron-right', 4
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'quick_links' AND label = 'Projects');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'quick_links', 'Contact', '#contact', 'fas fa-chevron-right', 5
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'quick_links' AND label = 'Contact');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'legal_links', 'Privacy Policy', '#', NULL, 1
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'legal_links' AND label = 'Privacy Policy');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'legal_links', 'Terms of Service', '#', NULL, 2
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'legal_links' AND label = 'Terms of Service');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'legal_links', 'Cookie Policy', '#', NULL, 3
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'legal_links' AND label = 'Cookie Policy');

INSERT INTO footer_links (link_group, label, url, icon_class, display_order)
SELECT 'legal_links', 'Sitemap', '#', NULL, 4
WHERE NOT EXISTS (SELECT 1 FROM footer_links WHERE link_group = 'legal_links' AND label = 'Sitemap');

INSERT INTO contact_subjects (subject_value, subject_label, display_order)
SELECT 'web-development', 'Web Development', 1
WHERE NOT EXISTS (SELECT 1 FROM contact_subjects WHERE subject_value = 'web-development');

INSERT INTO contact_subjects (subject_value, subject_label, display_order)
SELECT 'app-development', 'App Development', 2
WHERE NOT EXISTS (SELECT 1 FROM contact_subjects WHERE subject_value = 'app-development');

INSERT INTO contact_subjects (subject_value, subject_label, display_order)
SELECT 'ui-ux-design', 'UI/UX Design', 3
WHERE NOT EXISTS (SELECT 1 FROM contact_subjects WHERE subject_value = 'ui-ux-design');

INSERT INTO contact_subjects (subject_value, subject_label, display_order)
SELECT 'consultation', 'Consultation', 4
WHERE NOT EXISTS (SELECT 1 FROM contact_subjects WHERE subject_value = 'consultation');

INSERT INTO contact_subjects (subject_value, subject_label, display_order)
SELECT 'other', 'Other', 5
WHERE NOT EXISTS (SELECT 1 FROM contact_subjects WHERE subject_value = 'other');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'brand_name', 'Yogesh Mishra', 'string', 'Brand name shown in navigation and footer'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'brand_name');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'profile_image_url', './assets/images/hero-image.jpg', 'string', 'Homepage profile image'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'profile_image_url');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'footer_about_text', 'Full-stack developer crafting digital experiences that make a difference. Let''s build something amazing together.', 'string', 'Footer about copy'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'footer_about_text');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'footer_location_caption', 'Available worldwide', 'string', 'Footer location caption'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'footer_location_caption');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'footer_email_caption', 'Fast response guaranteed', 'string', 'Footer email caption'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'footer_email_caption');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'footer_phone_caption', 'Mon-Fri, 9AM-6PM', 'string', 'Footer phone caption'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'footer_phone_caption');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'team_cta_title', 'Want to Join Our Team?', 'string', 'Team section CTA title'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'team_cta_title');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'team_cta_description', 'We''re always looking for talented individuals who are passionate about technology and innovation.', 'string', 'Team section CTA description'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'team_cta_description');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'team_cta_primary_label', 'Open Positions', 'string', 'Team CTA primary label'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'team_cta_primary_label');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'team_cta_secondary_label', 'Contact HR', 'string', 'Team CTA secondary label'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'team_cta_secondary_label');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_title_prefix', 'Ready to Start Your ', 'string', 'Homepage CTA title prefix'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_title_prefix');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_title_highlight', 'Project', 'string', 'Homepage CTA title highlight'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_title_highlight');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_title_suffix', '?', 'string', 'Homepage CTA title suffix'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_title_suffix');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_description', 'Let''s work together to bring your ideas to life. Get in touch for a free consultation.', 'string', 'Homepage CTA description'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_description');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_primary_label', 'Start a Project', 'string', 'Homepage CTA primary button label'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_primary_label');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_secondary_label', 'View My Work', 'string', 'Homepage CTA secondary button label'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_secondary_label');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'cta_response_text', 'Typically respond within 2 hours', 'string', 'Homepage CTA response note'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'cta_response_text');
