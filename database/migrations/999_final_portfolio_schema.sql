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
