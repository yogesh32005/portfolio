CREATE TABLE IF NOT EXISTS backups_log (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    filename VARCHAR(255) NOT NULL,
    file_path VARCHAR(500) NOT NULL,
    file_size BIGINT UNSIGNED NOT NULL DEFAULT 0,
    backup_type ENUM('manual', 'monthly') NOT NULL DEFAULT 'manual',
    status ENUM('completed', 'failed') NOT NULL DEFAULT 'completed',
    notes TEXT DEFAULT NULL,
    created_by INT UNSIGNED DEFAULT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    KEY idx_backups_log_created_at (created_at),
    KEY idx_backups_log_created_by (created_by),
    CONSTRAINT fk_backups_log_created_by FOREIGN KEY (created_by) REFERENCES users(id) ON DELETE SET NULL
);

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'meta_description', 'Portfolio website and admin dashboard for Yogesh Mishra.', 'string', 'Default meta description'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'meta_description');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'meta_keywords', 'portfolio, php, mysql, web developer', 'string', 'Default meta keywords'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'meta_keywords');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'logo_url', '', 'string', 'Brand logo URL'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'logo_url');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'favicon_url', '', 'string', 'Favicon URL'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'favicon_url');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'maintenance_mode', '0', 'boolean', 'Enables public-site maintenance mode'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'maintenance_mode');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'maintenance_message', 'The site is temporarily unavailable while maintenance is in progress. Please check back soon.', 'string', 'Maintenance mode message'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'maintenance_message');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'enable_projects_module', '1', 'boolean', 'Enable public projects section'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'enable_projects_module');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'enable_skills_module', '1', 'boolean', 'Enable public skills section'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'enable_skills_module');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'enable_testimonials_module', '1', 'boolean', 'Enable public testimonials section'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'enable_testimonials_module');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'enable_blog_module', '1', 'boolean', 'Enable public blog section'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'enable_blog_module');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'monthly_backup_enabled', '0', 'boolean', 'Enable monthly trigger-based backups'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'monthly_backup_enabled');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'monthly_backup_day', '1', 'number', 'Preferred day of month for backup creation'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'monthly_backup_day');

INSERT INTO site_settings (setting_key, setting_value, setting_type, description)
SELECT 'last_monthly_backup_period', '', 'string', 'Last YYYY-MM period that received an automatic monthly backup'
WHERE NOT EXISTS (SELECT 1 FROM site_settings WHERE setting_key = 'last_monthly_backup_period');
