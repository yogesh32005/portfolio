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
