-- Portfolio backup generated on 2026-05-03 13:27:36
-- Database: portfolio_db
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

--
-- Structure for table about_timeline_items
--
DROP TABLE IF EXISTS `about_timeline_items`;
CREATE TABLE `about_timeline_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `period_label` varchar(80) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `color_class` varchar(120) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_about_timeline_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table about_timeline_items
--
INSERT INTO `about_timeline_items` (`id`, `title`, `period_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'Bachelor of Computer Applications (BCA)', '2022 - 2025', 'Graduated with honors, with a strong foundation in web technologies and software development.', 'fas fa-graduation-cap', 'primary', 1, 1, '2026-05-02 18:58:36', '2026-05-02 18:58:36');
INSERT INTO `about_timeline_items` (`id`, `title`, `period_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'Master of Computer Applications (MCA) - Pursuing', '2025 - Present', 'Currently pursuing MCA with focus on advanced software engineering and full-stack development.', 'fas fa-university', 'success', 2, 1, '2026-05-02 18:58:36', '2026-05-02 18:58:36');
INSERT INTO `about_timeline_items` (`id`, `title`, `period_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'Frontend Developer', '2023 - 2024', 'Worked on modern React applications, building responsive UI and improving user experience.', 'fas fa-code', 'info', 3, 1, '2026-05-02 18:58:36', '2026-05-02 18:58:36');
INSERT INTO `about_timeline_items` (`id`, `title`, `period_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (7, 'Full Stack Developer', '2024 - Present', 'Developing scalable full-stack applications using modern technologies and best practices.', 'fas fa-laptop-code', 'warning', 4, 1, '2026-05-02 18:58:36', '2026-05-02 18:58:36');

--
-- Structure for table achievements
--
DROP TABLE IF EXISTS `achievements`;
CREATE TABLE `achievements` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `meta_label` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `color_class` varchar(120) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_achievements_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table achievements
--
INSERT INTO `achievements` (`id`, `title`, `meta_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Google Developer Expert', 'Web Technologies • 2024', 'Recognized for contributions to web development community', 'fas fa-trophy', 'bg-yellow-500/20 text-yellow-500', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `achievements` (`id`, `title`, `meta_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Azure Developer Associate', 'Microsoft • 2023', 'Certified in cloud development and deployment', 'fab fa-microsoft', 'bg-blue-500/20 text-blue-500', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `achievements` (`id`, `title`, `meta_label`, `description`, `icon_class`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'AWS Solutions Architect', 'Amazon Web Services • 2023', 'Architecting distributed systems on AWS', 'fab fa-aws', 'bg-green-500/20 text-green-500', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table activity_logs
--
DROP TABLE IF EXISTS `activity_logs`;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned DEFAULT NULL,
  `action` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `resource_type` varchar(50) DEFAULT NULL,
  `resource_id` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_activity_logs_user` (`user_id`),
  KEY `idx_activity_logs_action` (`action`),
  KEY `idx_activity_logs_created_at` (`created_at`),
  CONSTRAINT `fk_activity_logs_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table activity_logs
--
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (1, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 09:57:53');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (2, 1, 'system.backup.manual', 'Created manual backup file portfolio_20260419_063627_manual.sql.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'backup', 1, '2026-04-19 10:06:27');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (3, 1, 'system.backup.download', 'Downloaded backup file portfolio_20260419_063627_manual.sql.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'backup', 1, '2026-04-19 10:06:38');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (4, 1, 'auth.logout', 'Admin user signed out of the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 10:07:35');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (5, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 10:07:51');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (6, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 12:47:48');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (7, 1, 'profile.updated', 'Updated admin profile settings.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 12:53:23');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (8, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-04-19 13:15:46');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (9, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-01 12:29:07');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (10, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-01 13:21:26');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (11, 1, 'auth.login', 'Admin user signed in to the legacy admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-01 14:24:05');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (12, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-01 22:27:17');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (13, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 06:28:49');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (14, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 06:47:34');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (15, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 07:25:43');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (16, 1, 'auth.login', 'Admin user signed in through the MVC admin login.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 07:51:01');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (17, 1, 'auth.logout', 'Admin user signed out of the MVC admin panel.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 08:04:46');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (18, 1, 'auth.login', 'Admin user signed in through the MVC admin login.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 08:04:59');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (19, 1, 'auth.login', 'Admin user signed in through the MVC admin login.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 08:25:33');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (20, 1, 'auth.login', 'Admin user signed in through the MVC admin login.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-02 18:08:57');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (21, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-03 13:31:53');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (22, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-03 13:47:44');
INSERT INTO `activity_logs` (`id`, `user_id`, `action`, `description`, `ip_address`, `user_agent`, `resource_type`, `resource_id`, `created_at`) VALUES (23, 1, 'auth.login', 'Admin user signed in.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', 'user', 1, '2026-05-03 16:57:16');

--
-- Structure for table admin_sessions
--
DROP TABLE IF EXISTS `admin_sessions`;
CREATE TABLE `admin_sessions` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `session_token` char(64) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `last_activity_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `expires_at` datetime NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_admin_sessions_token` (`session_token`),
  KEY `idx_admin_sessions_user` (`user_id`),
  CONSTRAINT `fk_admin_sessions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table auth_refresh_tokens
--
DROP TABLE IF EXISTS `auth_refresh_tokens`;
CREATE TABLE `auth_refresh_tokens` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `jti` char(32) NOT NULL,
  `token_hash` varchar(255) NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `revoked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_auth_refresh_tokens_jti` (`jti`),
  KEY `idx_auth_refresh_tokens_user` (`user_id`),
  KEY `idx_auth_refresh_tokens_expires` (`expires_at`),
  CONSTRAINT `fk_auth_refresh_tokens_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table auth_refresh_tokens
--
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (1, 1, '65bf221e1c0a03d601e23b71ff3f186b', '$2y$10$.dwD5tR5lHYg/Mz6Eby/CelSNyGBk2u0v8tyskS4Mm9YKJesnFVUu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-16 16:15:03', NULL, '2026-04-16 21:45:03', '2026-04-16 21:45:03');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (2, 2, 'c188a468098498fb4aeb7133078aa086', '$2y$10$29hClAcR1luzt1GapJLpJOLFVpsKcQBK2F9lQ7oQDRFEhymvNJZnC', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-16 16:18:13', NULL, '2026-04-16 21:48:14', '2026-04-16 21:48:14');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (3, 1, '56529751b2f21f4167186a024db4a631', '$2y$10$vSe.Hx8ErwCU1TpDVK5Vqu9BBf6XwLUxFJtKDe.ssQa13eHKZUxeq', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-18 05:10:13', NULL, '2026-04-18 10:40:13', '2026-04-18 10:40:13');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (4, 1, 'f9d496e17cb22d2ab61d4c97c06ffcfd', '$2y$10$jMHz462Ym874iRtHbXIeVu.GD7Jydzva6y2kGyOKcc6G/DvffRDDe', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-18 06:54:49', NULL, '2026-04-18 12:24:49', '2026-04-18 12:24:49');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (5, 1, '8b4347e1e8f0523df2b8e31ab779dcf5', '$2y$10$Ddf48KbusGK/VeQu/sVPGe/zMk0MugIJgD0VaXCsKhQuzcvt06WJi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-18 08:28:20', NULL, '2026-04-18 13:58:20', '2026-04-18 13:58:20');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (6, 1, 'a9f9c6a730785fdee34889ffd1470068', '$2y$10$JxAkhsrXtfTALJi9C17P8O096ACvo2yfYU80YOxTNOFetB9IXmHDm', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-18 09:31:14', NULL, '2026-04-18 15:01:14', '2026-04-18 15:01:14');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (7, 1, '0c949e4e1a86e240bd922718ac226198', '$2y$10$FIcUbz.Edb37zWQdhoTbPewu8A4QJXm1RoPfdF.u4UaFxcjDZx9fi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 02:51:54', NULL, '2026-04-19 08:21:55', '2026-04-19 08:21:55');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (8, 1, '357d63753d9d0ce4affda33ece53eedd', '$2y$10$51UIthdDd0MpEn3tEvbk7enbzPuVXJ37zRprILHB0mbM/Vgl57SuW', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 03:16:49', NULL, '2026-04-19 08:46:49', '2026-04-19 08:46:49');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (9, 1, '1dee416026dc42bc07de7a2cf8c47b65', '$2y$10$8AN7Yj6qNe48.i5ipluJDO7i221mV3nlEwFyMwEmB65V.bFO70mrK', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 03:48:21', NULL, '2026-04-19 09:18:21', '2026-04-19 09:18:21');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (10, 1, 'c91511da042167c03ebcfba31653b48c', '$2y$10$evKqZxhLP16olaBAXgLm9eALZuyLoOCnDnK4aGHyGST6QGHVF6BUO', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 04:05:09', NULL, '2026-04-19 09:35:09', '2026-04-19 09:35:09');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (11, 1, '28ed453b19b6eb6bed077dd353dd1c09', '$2y$10$Bep7NyQ705YSZUiSXjNFXOW9t7o8DWc/1gd5e7.0dyQpLNtJ.LeOC', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 04:27:53', '2026-04-19 10:07:35', '2026-04-19 09:57:53', '2026-04-19 10:07:35');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (12, 1, 'd5ef466cec1c2b28d7773b257620971e', '$2y$10$82jkdY0259pirkYUewadKeg4bzPCuYC/tsztHeM.sX1gN0DnHti6a', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 04:37:51', NULL, '2026-04-19 10:07:51', '2026-04-19 10:07:51');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (13, 1, '283404c28addf34f6a48ae3b45cbc5a5', '$2y$10$kf3HEvteApFuX7OYCcWSXeD7CSTNekvp7dctkQJdsYg1PC1Kb.wCW', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 07:17:48', NULL, '2026-04-19 12:47:48', '2026-04-19 12:47:48');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (14, 1, 'e536a719049396aadb510ad529b894ce', '$2y$10$RQIX7DDFvkXJlz9p7bsf6.ivgqYwhTZI/aBT9/i5eJW8NInKEj6ym', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-19 07:45:46', NULL, '2026-04-19 13:15:46', '2026-04-19 13:15:46');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (15, 1, '89455ef79a9537658e6eb64a2dfdac8b', '$2y$10$ZRdCb6BZl85Dt.nl1JbrVOLRFR8/9FH2VHPlRDHPzLS0ssiuSDtsW', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-31 06:59:07', NULL, '2026-05-01 12:29:07', '2026-05-01 12:29:07');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (16, 1, '8bd30953d6049a71b4a1b6853298ecc4', '$2y$10$7nACbUCxyOho7caeqHtEUuSO72CZsB0iBrGEPa8ewWsNBGakXakSu', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-31 07:51:25', NULL, '2026-05-01 13:21:26', '2026-05-01 13:21:26');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (17, 1, '5221f373661deef3911e66a7c146f58c', '$2y$10$nGFZfWTw5cujMB6aSU9Ug.qZweML9GaZkFgJf6wdh0fFFTEl2SGr6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-31 08:54:05', NULL, '2026-05-01 14:24:05', '2026-05-01 14:24:05');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (18, 1, 'dcde163296aa217f427f3049716e6ecd', '$2y$10$6ho39ySYyvpUhnxhCrCmR.Ftl8xbRgp2OeXgSlTjzxvZBEXeJFw.C', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-05-31 16:57:17', NULL, '2026-05-01 22:27:17', '2026-05-01 22:27:17');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (19, 1, '306af4787934c998ab7891c8a8da9a46', '$2y$10$UhdX8s9mfFJ4OO65G4anFe9ZjIAbunlbSy12/DHzks27XqaoffQBy', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 00:58:49', NULL, '2026-05-02 06:28:49', '2026-05-02 06:28:49');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (20, 1, '28db50dbc06c1308c1bd08564d6af8e3', '$2y$10$vwL7w01fkNK.7eLInjFHU.ORrPKOw4teC/JkfNWJ.MKhPNbBB2Loi', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 01:17:34', NULL, '2026-05-02 06:47:34', '2026-05-02 06:47:34');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (21, 1, 'a1fae8b09f1c806666c92a57d3924b24', '$2y$10$A1m1JPZGLrWqrxP063AlXOdTXYhuPzTzWqtZt1UpXJ7UzwrPynV62', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 01:55:43', NULL, '2026-05-02 07:25:43', '2026-05-02 07:25:43');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (22, 1, '06fdf9269cb355fa7d065b98b7f64f5b', '$2y$10$QO2wcBilU2VRu71Sk3zHm.AUFSqMHLI8HQWoUkgOJ3D51.8ulL2M6', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 02:21:01', '2026-05-02 08:04:46', '2026-05-02 07:51:01', '2026-05-02 08:04:46');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (23, 1, '8811a236ff6cc4f620408c8f34b06f35', '$2y$10$aI.zHYn/d8tzturHSGi3huDMK6T9i6J.D1yLMm2dvG21P7sQCPzC.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 02:34:59', NULL, '2026-05-02 08:04:59', '2026-05-02 08:04:59');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (24, 1, '1f39feb683936c68e28d0a20379863cd', '$2y$10$dmTDdjzjF/BSXRewQZRf7OW/QL8iwOOvEH6NCMb/dMDiuPYfDB/R2', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 02:55:33', NULL, '2026-05-02 08:25:33', '2026-05-02 08:25:33');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (25, 1, '9456712651e6cab929479115c3586b33', '$2y$10$UaHZUbE/B3wSl1An51Ri8OS8McQM93LbqAPtwyOdJApyojOk10Qsq', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-01 12:38:57', NULL, '2026-05-02 18:08:57', '2026-05-02 18:08:57');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (26, 1, '570399f11225ed43e1de2f5a5150691d', '$2y$10$obmBSP/C23pn9EgOIh6I9.FMaPm8D1SThiD7FPyvoNInPYJXnWG3.', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-02 08:01:53', NULL, '2026-05-03 13:31:53', '2026-05-03 13:31:53');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (27, 1, 'aa668b1bc94fe336b345b63ab2368714', '$2y$10$bvnzBq72w/SHiRxuyrsGr.mZpwLCfl46HsFTakBtNG2iGE42KxNUO', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-02 08:17:43', NULL, '2026-05-03 13:47:44', '2026-05-03 13:47:44');
INSERT INTO `auth_refresh_tokens` (`id`, `user_id`, `jti`, `token_hash`, `ip_address`, `user_agent`, `last_used_at`, `expires_at`, `revoked_at`, `created_at`, `updated_at`) VALUES (28, 1, 'c4322a5ce5d57cef47a1072ee7f2d7ba', '$2y$10$HhNipRCcMNLI.uMPX6WF2OZwUcX7y2YUDGANCm8jb59cdYPaoQYKO', '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/147.0.0.0 Safari/537.36', NULL, '2026-06-02 11:27:16', NULL, '2026-05-03 16:57:16', '2026-05-03 16:57:16');

--
-- Structure for table backups_log
--
DROP TABLE IF EXISTS `backups_log`;
CREATE TABLE `backups_log` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `filename` varchar(255) NOT NULL,
  `file_path` varchar(500) NOT NULL,
  `file_size` bigint(20) unsigned NOT NULL DEFAULT 0,
  `backup_type` enum('manual','monthly') NOT NULL DEFAULT 'manual',
  `status` enum('completed','failed') NOT NULL DEFAULT 'completed',
  `notes` text DEFAULT NULL,
  `created_by` int(10) unsigned DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_backups_log_created_at` (`created_at`),
  KEY `idx_backups_log_created_by` (`created_by`),
  CONSTRAINT `fk_backups_log_created_by` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table backups_log
--
INSERT INTO `backups_log` (`id`, `filename`, `file_path`, `file_size`, `backup_type`, `status`, `notes`, `created_by`, `created_at`) VALUES (1, 'portfolio_20260419_063627_manual.sql', 'C:\\xampp\\htdocs\\my-portfolio/backups/portfolio_20260419_063627_manual.sql', 76933, 'manual', 'completed', 'Manual backup created from the admin panel.', 1, '2026-04-19 10:06:27');

--
-- Structure for table cart_items
--
DROP TABLE IF EXISTS `cart_items`;
CREATE TABLE `cart_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_cart_user_product` (`user_id`,`product_id`),
  KEY `idx_cart_product` (`product_id`),
  CONSTRAINT `fk_cart_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_cart_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table categories
--
DROP TABLE IF EXISTS `categories`;
CREATE TABLE `categories` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_categories_slug` (`slug`),
  UNIQUE KEY `uniq_categories_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table categories
--
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES (1, 'Web Development', 'web-development', 'Portfolio web application projects', '2026-04-16 21:35:16');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES (2, 'Mobile Development', 'mobile-development', 'Cross-platform and native mobile work', '2026-04-16 21:35:16');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES (3, 'UI/UX Design', 'ui-ux-design', 'Interface and user experience case studies', '2026-04-16 21:35:16');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES (4, 'Commerce', 'commerce', 'Digital products and storefront items', '2026-04-16 21:35:16');
INSERT INTO `categories` (`id`, `name`, `slug`, `description`, `created_at`) VALUES (5, 'ui ux', 'ui-ux', NULL, '2026-04-19 08:30:55');

--
-- Structure for table client_logos
--
DROP TABLE IF EXISTS `client_logos`;
CREATE TABLE `client_logos` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `website_url` varchar(500) DEFAULT NULL,
  `text_color_class` varchar(60) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_client_logos_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table client_logos
--
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'TECHCO', '#', 'group-hover:text-primary', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'INNOVA', '#', 'group-hover:text-secondary', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'GLOBEX', '#', 'group-hover:text-accent', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'NEXUS', '#', 'group-hover:text-primary', 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'ZENITH', '#', 'group-hover:text-secondary', 5, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `client_logos` (`id`, `name`, `website_url`, `text_color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'AURORA', '#', 'group-hover:text-accent', 6, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table contact_subjects
--
DROP TABLE IF EXISTS `contact_subjects`;
CREATE TABLE `contact_subjects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `subject_value` varchar(120) NOT NULL,
  `subject_label` varchar(120) NOT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_contact_subjects_value` (`subject_value`),
  KEY `idx_contact_subjects_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table contact_subjects
--
INSERT INTO `contact_subjects` (`id`, `subject_value`, `subject_label`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'web-development', 'Web Development', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `contact_subjects` (`id`, `subject_value`, `subject_label`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'app-development', 'App Development', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `contact_subjects` (`id`, `subject_value`, `subject_label`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'ui-ux-design', 'UI/UX Design', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `contact_subjects` (`id`, `subject_value`, `subject_label`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'consultation', 'Consultation', 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `contact_subjects` (`id`, `subject_value`, `subject_label`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'other', 'Other', 5, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table coupons
--
DROP TABLE IF EXISTS `coupons`;
CREATE TABLE `coupons` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(50) NOT NULL,
  `discount_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `max_uses` int(11) DEFAULT NULL,
  `used_count` int(11) NOT NULL DEFAULT 0,
  `expires_at` datetime DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_coupons_code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table coupons
--
INSERT INTO `coupons` (`id`, `code`, `discount_amount`, `max_uses`, `used_count`, `expires_at`, `is_active`, `created_at`) VALUES (1, 'WELCOME500', '500.00', 200, 0, '2027-04-13 21:57:27', 1, '2026-04-16 21:35:16');

--
-- Structure for table footer_links
--
DROP TABLE IF EXISTS `footer_links`;
CREATE TABLE `footer_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `link_group` enum('quick_links','legal_links') NOT NULL,
  `label` varchar(120) NOT NULL,
  `url` varchar(255) NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_footer_links_group` (`link_group`,`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table footer_links
--
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'quick_links', 'Home', '#home', 'fas fa-chevron-right', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'quick_links', 'About', '#about', 'fas fa-chevron-right', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'quick_links', 'Services', '#services', 'fas fa-chevron-right', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'quick_links', 'Projects', '#projects', 'fas fa-chevron-right', 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (5, 'quick_links', 'Contact', '#contact', 'fas fa-chevron-right', 5, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (6, 'legal_links', 'Privacy Policy', '#', NULL, 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (7, 'legal_links', 'Terms of Service', '#', NULL, 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (8, 'legal_links', 'Cookie Policy', '#', NULL, 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `footer_links` (`id`, `link_group`, `label`, `url`, `icon_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (9, 'legal_links', 'Sitemap', '#', NULL, 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table messages
--
DROP TABLE IF EXISTS `messages`;
CREATE TABLE `messages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `subject` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `is_archived` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_messages_email` (`email`),
  KEY `idx_messages_state` (`is_read`,`is_archived`,`created_at`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table messages
--
INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `is_archived`, `created_at`, `updated_at`) VALUES (1, 'yogesh mishra', 'yogesh37005@gmail.com', NULL, 'ui-ux-design', 'mgfigykuikhgrdfkuj', 1, 0, '2026-04-19 08:25:56', '2026-04-19 08:26:18');
INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `is_archived`, `created_at`, `updated_at`) VALUES (2, 'yogesh mishra', 'yogesh37005@gmail.com', NULL, 'web-development', 'dbcjbcv', 1, 0, '2026-04-19 08:27:08', '2026-04-19 10:00:03');
INSERT INTO `messages` (`id`, `name`, `email`, `phone`, `subject`, `message`, `is_read`, `is_archived`, `created_at`, `updated_at`) VALUES (5, 'mishra ji', 'abc@gmail.com', '319865308965', 'ui-ux-design', 'sdbl eygf bbc8wogcbs8o7tg 87g chbw8ochwg eo  87gc dboebsdh', 0, 0, '2026-05-02 06:48:22', '2026-05-02 06:48:22');

--
-- Structure for table notifications
--
DROP TABLE IF EXISTS `notifications`;
CREATE TABLE `notifications` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `title` varchar(160) NOT NULL,
  `body` text NOT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_notifications_user` (`user_id`),
  CONSTRAINT `fk_notifications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table notifications
--
INSERT INTO `notifications` (`id`, `user_id`, `title`, `body`, `is_read`, `created_at`) VALUES (1, 1, 'Unread contact messages', 'The contact inbox has unread conversations that need a response.', 1, '2026-04-19 09:18:21');

--
-- Structure for table order_items
--
DROP TABLE IF EXISTS `order_items`;
CREATE TABLE `order_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `product_name` varchar(160) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `line_total` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_order_items_order` (`order_id`),
  KEY `idx_order_items_product` (`product_id`),
  CONSTRAINT `fk_order_items_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_order_items_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table orders
--
DROP TABLE IF EXISTS `orders`;
CREATE TABLE `orders` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `order_number` varchar(40) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL,
  `discount_total` decimal(10,2) NOT NULL DEFAULT 0.00,
  `total` decimal(10,2) NOT NULL,
  `status` enum('pending','paid','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `payment_status` enum('pending','paid','failed','refunded') NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_orders_order_number` (`order_number`),
  KEY `idx_orders_user` (`user_id`),
  KEY `idx_orders_status` (`status`),
  CONSTRAINT `fk_orders_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table password_resets
--
DROP TABLE IF EXISTS `password_resets`;
CREATE TABLE `password_resets` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `token` char(64) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_password_resets_token` (`token`),
  KEY `idx_password_resets_user` (`user_id`),
  CONSTRAINT `fk_password_resets_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table payments
--
DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` int(10) unsigned NOT NULL,
  `gateway` enum('stripe','razorpay') NOT NULL,
  `gateway_reference` varchar(120) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `currency` char(3) NOT NULL DEFAULT 'INR',
  `status` enum('pending','captured','failed','refunded') NOT NULL DEFAULT 'pending',
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`payload`)),
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_payments_order` (`order_id`),
  CONSTRAINT `fk_payments_order` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_payments_payload` CHECK (`payload` is null or json_valid(`payload`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table permissions
--
DROP TABLE IF EXISTS `permissions`;
CREATE TABLE `permissions` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `slug` varchar(120) NOT NULL,
  `module` varchar(80) NOT NULL DEFAULT 'general',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_permissions_slug` (`slug`),
  KEY `idx_permissions_module` (`module`)
) ENGINE=InnoDB AUTO_INCREMENT=329 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table permissions
--
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (1, 'Access Admin Panel', 'access_admin_panel', 'Core', 'Allows access to the admin panel.', '2026-05-02 07:22:39', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (2, 'Manage Users', 'manage_users', 'UserManagement', 'Create, update, delete, and assign users.', '2026-05-02 07:22:39', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (3, 'Manage Roles', 'manage_roles', 'RoleManagement', 'Create, update, delete, and assign roles.', '2026-05-02 07:22:39', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (4, 'Manage Permissions', 'manage_permissions', 'PermissionManagement', 'Create, update, and delete permissions.', '2026-05-02 07:22:39', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (5, 'Manage Dashboard', 'manage_dashboard', 'Dashboard', 'View dashboard metrics and notifications.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (6, 'Manage Projects', 'manage_projects', 'Projects', 'Create, update, publish, and delete projects.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (7, 'Manage Blog', 'manage_blog', 'Blog', 'Create, update, publish, and delete blog posts.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (8, 'Manage Messages', 'manage_messages', 'Messages', 'Read, update, and delete contact messages.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (9, 'Manage Skills', 'manage_skills', 'Skills', 'Create, update, and delete skills.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (10, 'Manage Testimonials', 'manage_testimonials', 'Testimonials', 'Moderate and publish testimonials.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (11, 'Manage Settings', 'manage_settings', 'Settings', 'Update system settings and manage backups.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');
INSERT INTO `permissions` (`id`, `name`, `slug`, `module`, `description`, `created_at`, `updated_at`) VALUES (12, 'Manage Products', 'manage_products', 'Products', 'Create, update, and delete products through the API.', '2026-05-02 07:36:43', '2026-05-03 16:57:16');

--
-- Structure for table posts
--
DROP TABLE IF EXISTS `posts`;
CREATE TABLE `posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text DEFAULT NULL,
  `content` longtext NOT NULL,
  `featured_image` varchar(500) DEFAULT NULL,
  `category` varchar(100) NOT NULL,
  `tags` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`tags`)),
  `status` enum('published','draft','scheduled') NOT NULL DEFAULT 'draft',
  `views` int(10) unsigned NOT NULL DEFAULT 0,
  `seo_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `scheduled_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_posts_slug` (`slug`),
  KEY `idx_posts_status_created_at` (`status`,`created_at`),
  CONSTRAINT `chk_posts_tags` CHECK (`tags` is null or json_valid(`tags`))
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table posts
--
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (1, 'Top Web Development Trends to Watch', 'web-development-trends', 'A concise look at the trends shaping modern web engineering.', 'Production teams are investing in faster delivery pipelines, stronger observability, and cleaner platform boundaries.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80', 'Web Development', '[\"Web Development\", \"Architecture\"]', 'published', 0, NULL, NULL, NULL, '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (2, 'React Best Practices for Scalable Applications', 'react-best-practices', 'Learn how to keep large frontend codebases understandable.', 'Focus on predictable state, small components, and clean boundaries between UI and data fetching.', 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&w=800&q=80', 'Frontend', '[\"React\", \"JavaScript\"]', 'published', 0, NULL, NULL, NULL, '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (3, 'web development', 'web-development', 'when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum', 'when an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsumwhen an unknown printer took a galley of type and scrambled it to make a type specimen book. It has survived not only five centuries, but also the leap into electronic typesetting, remaining essentially unchanged. It was popularised in the 1960s with the release of Letraset sheets containing Lorem Ipsum passages, and more recently with desktop publishing software like Aldus PageMaker including versions of Lorem Ipsum', 'http://localhost/my-portfolio/public/uploads/blog/blog_d978f2885bfb25cd4c6d.png', 'Web Development', '[\"php mysql html css\"]', 'published', 0, NULL, NULL, NULL, '2026-04-19 09:37:48', '2026-04-19 09:37:48');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (20, 'First Blog Post', 'first-blog-post', 'This is a short excerpt of the first post.', 'Full content of the first blog post goes here.', 'image1.jpg', 'Technology', '[\"php\",\"backend\",\"api\"]', 'published', 120, 'First Blog SEO Title', 'Meta description for first blog.', NULL, '2026-04-19 09:42:17', '2026-04-19 09:42:17');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (21, 'Second Blog Post', 'second-blog-post', 'Excerpt for second post.', 'Detailed content for second blog post.', 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Programming', '[\"java\",\"oops\"]', 'published', 45, 'Second Blog SEO', 'Meta description for second blog.', NULL, '2026-04-19 09:42:17', '2026-04-19 10:01:22');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (22, 'E-commerce Guide', 'ecommerce-guide', 'Learn how to build e-commerce.', 'Complete guide to building an e-commerce website.', 'image3.jpg', 'Business', '[\"ecommerce\",\"shopping\"]', 'published', 300, 'E-commerce SEO Guide', 'Best guide for e-commerce development.', NULL, '2026-04-19 09:42:17', '2026-04-19 09:42:17');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (23, 'API Development in PHP', 'api-development-php', 'Create APIs in core PHP.', 'Step-by-step API development using core PHP.', 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?ixlib=rb-4.0.3&auto=format&fit=crop&w=500&q=80', 'Development', '[\"php\",\"api\",\"backend\"]', 'published', 210, 'PHP API Guide', 'Learn to build APIs in PHP.', NULL, '2026-04-19 09:42:17', '2026-04-19 09:44:59');
INSERT INTO `posts` (`id`, `title`, `slug`, `excerpt`, `content`, `featured_image`, `category`, `tags`, `status`, `views`, `seo_title`, `meta_description`, `scheduled_at`, `created_at`, `updated_at`) VALUES (24, 'Database Normalization', 'database-normalization', 'Basics of normalization.', 'Full explanation of database normalization concepts.', 'image5.jpg', 'Database', '[\"dbms\",\"normalization\"]', 'scheduled', 0, 'DBMS Normalization', 'Understand normalization in DBMS.', '2026-04-25 10:00:00', '2026-04-19 09:42:17', '2026-04-19 09:42:17');

--
-- Structure for table process_steps
--
DROP TABLE IF EXISTS `process_steps`;
CREATE TABLE `process_steps` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `step_number` tinyint(3) unsigned NOT NULL,
  `title` varchar(120) NOT NULL,
  `description` text NOT NULL,
  `color_class` varchar(120) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_process_steps_active` (`is_active`,`display_order`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table process_steps
--
INSERT INTO `process_steps` (`id`, `step_number`, `title`, `description`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 1, 'Discovery', 'Understanding your requirements and project goals', 'bg-primary/20 text-primary', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `process_steps` (`id`, `step_number`, `title`, `description`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 2, 'Design', 'Creating wireframes and visual designs', 'bg-secondary/20 text-secondary', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `process_steps` (`id`, `step_number`, `title`, `description`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 3, 'Development', 'Building with clean, maintainable code', 'bg-accent/20 text-accent', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `process_steps` (`id`, `step_number`, `title`, `description`, `color_class`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 4, 'Delivery', 'Testing, deployment, and ongoing support', 'bg-green-500/20 text-green-500', 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table products
--
DROP TABLE IF EXISTS `products`;
CREATE TABLE `products` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `name` varchar(160) NOT NULL,
  `slug` varchar(180) NOT NULL,
  `sku` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `stock_quantity` int(11) NOT NULL DEFAULT 0,
  `image_url` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_products_slug` (`slug`),
  UNIQUE KEY `uniq_products_sku` (`sku`),
  KEY `idx_products_active` (`is_active`),
  KEY `idx_products_category` (`category_id`),
  KEY `idx_products_stock` (`stock_quantity`),
  CONSTRAINT `fk_products_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table products
--
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `sku`, `description`, `price`, `stock_quantity`, `image_url`, `is_active`, `created_at`, `updated_at`) VALUES (1, 4, 'Headless Commerce Starter', 'headless-commerce-starter', 'PCS-001', 'Starter kit for scalable PHP commerce projects.', '24999.00', 12, NULL, 1, '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `sku`, `description`, `price`, `stock_quantity`, `image_url`, `is_active`, `created_at`, `updated_at`) VALUES (2, 4, 'Design System Pack', 'design-system-pack', 'PCS-002', 'Reusable storefront components and responsive templates.', '7999.00', 30, NULL, 1, '2026-04-16 21:35:16', '2026-04-16 21:35:16');

--
-- Structure for table projects
--
DROP TABLE IF EXISTS `projects`;
CREATE TABLE `projects` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` int(10) unsigned DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `full_description` longtext DEFAULT NULL,
  `image_url` varchar(500) DEFAULT NULL,
  `demo_url` varchar(500) DEFAULT NULL,
  `github_url` varchar(500) DEFAULT NULL,
  `technologies` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`technologies`)),
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('published','draft','archived','in_progress') NOT NULL DEFAULT 'draft',
  `view_count` int(10) unsigned NOT NULL DEFAULT 0,
  `like_count` int(10) unsigned NOT NULL DEFAULT 0,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `start_date` date DEFAULT NULL,
  `end_date` date DEFAULT NULL,
  `progress` tinyint(3) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_projects_slug` (`slug`),
  KEY `idx_projects_status` (`status`),
  KEY `idx_projects_featured` (`featured`),
  KEY `idx_projects_category` (`category_id`),
  KEY `idx_projects_display_order` (`display_order`),
  CONSTRAINT `fk_projects_category` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_projects_progress` CHECK (`progress` between 0 and 100),
  CONSTRAINT `chk_projects_dates` CHECK (`end_date` is null or `start_date` is null or `end_date` >= `start_date`),
  CONSTRAINT `chk_projects_technologies` CHECK (`technologies` is null or json_valid(`technologies`))
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table projects
--
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (1, 1, 'Portfolio Website', 'portfolio-website', 'Modern responsive portfolio website.', 'A production-ready personal portfolio with admin workflows, dynamic content, and secure forms.', 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?auto=format&fit=crop&w=800&q=80', 'https://example.com/portfolio', 'https://github.com/example/portfolio', '[\"PHP\", \"MySQL\", \"Tailwind CSS\", \"JavaScript\"]', 1, 'published', 0, 0, 1, NULL, NULL, 100, '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (2, 1, 'Analytics Dashboard', 'analytics-dashboard', 'Real-time analytics dashboard with charts.', 'Interactive dashboard with filtering, summaries, and reporting flows.', 'https://images.unsplash.com/photo-1460925895917-afdab827c52f?auto=format&fit=crop&w=800&q=80', 'https://example.com/analytics', 'https://github.com/example/analytics', '[\"PHP\",\"Chart.js\",\"MySQL\"]', 1, 'published', 0, 0, 2, NULL, NULL, 100, '2026-04-16 21:35:16', '2026-05-02 06:30:28');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (3, 5, 'web develop ment', 'web-develop-ment', 'dhbc el8wi lcb8gcbgc8', 'dkjche n8ifh h49 hni h9iknri', 'http://localhost/my-portfolio/public/uploads/projects/projects_3b38d5bbf9a07b179107.jpg', 'https://github.com/yogesh32005', 'https://github.com/yogesh32005', '[\"php mysql\"]', 1, 'in_progress', 0, 0, 1, '2026-04-20', '2026-04-30', 12, '2026-04-19 08:30:55', '2026-04-19 09:19:38');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (18, 1, 'E-commerce Platform', 'ecommerce-platform', 'Complete online store solution.', 'A scalable e-commerce platform with product management, cart, checkout, and admin dashboard.', 'https://images.unsplash.com/photo-1515168833906-d2a3b82b302a', 'https://example.com/ecommerce', 'https://github.com/example/ecommerce', '[\"PHP\",\"MySQL\",\"JavaScript\",\"Bootstrap\"]', 1, 'published', 120, 25, 3, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (19, 2, 'Task Management System', 'task-management-system', 'Organize tasks efficiently.', 'A task manager with CRUD operations, deadlines, reminders, and team collaboration.', 'https://images.unsplash.com/photo-1484480974693-6ca0a78fb36b', 'https://example.com/tasks', 'https://github.com/example/tasks', '[\"PHP\",\"MySQL\",\"AJAX\"]', 0, 'published', 60, 10, 4, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (20, 3, 'Chat Application', 'chat-application', 'Real-time messaging app.', 'A WebSocket-based chat application supporting private and group chats.', 'https://images.unsplash.com/photo-1525182008055-f88b95ff7980', 'https://example.com/chat', 'https://github.com/example/chat', '[\"Node.js\",\"Socket.io\",\"MongoDB\"]', 1, 'published', 150, 40, 5, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (21, 1, 'Job Portal System', 'job-portal-system', 'Online job listing system.', 'A platform for employers and job seekers with resume uploads and filters.', 'https://images.unsplash.com/photo-1492724441997-5dc865305da7', 'https://example.com/jobs', 'https://github.com/example/jobs', '[\"PHP\",\"MySQL\",\"jQuery\"]', 1, 'in_progress', 45, 8, 6, '2026-04-20', '2026-05-30', 65, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (22, 2, 'Expense Tracker', 'expense-tracker', 'Track your daily expenses.', 'A personal finance tracker with charts and reports.', 'https://images.unsplash.com/photo-1554224155-6726b3ff858f', 'https://example.com/expense', 'https://github.com/example/expense', '[\"PHP\",\"Chart.js\",\"MySQL\"]', 0, 'published', 70, 12, 7, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (23, 4, 'Online Learning System', 'online-learning-system', 'E-learning platform.', 'A system with courses, video lectures, quizzes, and progress tracking.', 'https://images.unsplash.com/photo-1501504905252-473c47e087f8', 'https://example.com/learning', 'https://github.com/example/learning', '[\"Laravel\",\"MySQL\",\"Bootstrap\"]', 1, 'published', 210, 55, 8, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (24, 3, 'Weather App', 'weather-app', 'Check live weather updates.', 'Uses API to fetch real-time weather data with forecast.', 'https://images.unsplash.com/photo-1501973801540-537f08ccae7b', 'https://example.com/weather', 'https://github.com/example/weather', '[\"JavaScript\",\"API\"]', 0, 'published', 90, 18, 9, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (25, 5, 'Blog CMS', 'blog-cms', 'Content management system.', 'A blog platform with admin panel, categories, and comments.', 'https://images.unsplash.com/photo-1499750310107-5fef28a66643', 'https://example.com/blog', 'https://github.com/example/blog', '[\"PHP\",\"MySQL\"]', 1, 'published', 130, 35, 10, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (26, 1, 'Portfolio v2', 'portfolio-v2', 'Advanced portfolio design.', 'Second version of portfolio with animations and improved UI.', 'https://images.unsplash.com/photo-1498050108023-c5249f4df085', 'https://example.com/portfolio2', 'https://github.com/example/portfolio2', '[\"HTML\",\"CSS\",\"JavaScript\"]', 0, 'in_progress', 30, 5, 11, '2026-04-25', '2026-05-15', 40, '2026-05-02 06:34:41', '2026-05-02 06:34:41');
INSERT INTO `projects` (`id`, `category_id`, `title`, `slug`, `description`, `full_description`, `image_url`, `demo_url`, `github_url`, `technologies`, `featured`, `status`, `view_count`, `like_count`, `display_order`, `start_date`, `end_date`, `progress`, `created_at`, `updated_at`) VALUES (27, 2, 'Inventory Management', 'inventory-management', 'Stock management system.', 'Helps track products, suppliers, and stock levels efficiently.', 'https://images.unsplash.com/photo-1586528116311-ad8dd3c8310d', 'https://example.com/inventory', 'https://github.com/example/inventory', '[\"PHP\",\"MySQL\",\"Bootstrap\"]', 1, 'published', 95, 22, 12, NULL, NULL, 100, '2026-05-02 06:34:41', '2026-05-02 06:34:41');

--
-- Structure for table reviews
--
DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `rating` tinyint(4) NOT NULL,
  `title` varchar(150) DEFAULT NULL,
  `comment` text DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_user` (`user_id`),
  KEY `idx_reviews_product` (`product_id`),
  CONSTRAINT `fk_reviews_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_reviews_rating` CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


--
-- Structure for table role_permissions
--
DROP TABLE IF EXISTS `role_permissions`;
CREATE TABLE `role_permissions` (
  `role_id` int(10) unsigned NOT NULL,
  `permission_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`role_id`,`permission_id`),
  KEY `fk_role_permissions_permission` (`permission_id`),
  CONSTRAINT `fk_role_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_role_permissions_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table role_permissions
--
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 1, '2026-05-02 07:22:39');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 2, '2026-05-02 07:22:39');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 3, '2026-05-02 07:22:39');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 4, '2026-05-02 07:22:39');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 5, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 6, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 7, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 8, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 9, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 10, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 11, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (1, 12, '2026-05-02 07:36:43');
INSERT INTO `role_permissions` (`role_id`, `permission_id`, `created_at`) VALUES (2, 1, '2026-05-02 07:22:39');

--
-- Structure for table roles
--
DROP TABLE IF EXISTS `roles`;
CREATE TABLE `roles` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(80) NOT NULL,
  `slug` varchar(80) NOT NULL,
  `description` text DEFAULT NULL,
  `is_system` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_roles_slug` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table roles
--
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES (1, 'Administrator', 'admin', 'Full administrative access.', 1, '2026-05-02 07:22:39', '2026-05-02 07:22:39');
INSERT INTO `roles` (`id`, `name`, `slug`, `description`, `is_system`, `created_at`, `updated_at`) VALUES (2, 'Moderator', 'moderator', 'Content and operational access.', 1, '2026-05-02 07:22:39', '2026-05-02 07:22:39');

--
-- Structure for table services
--
DROP TABLE IF EXISTS `services`;
CREATE TABLE `services` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(150) NOT NULL,
  `description` text NOT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `color_class` varchar(160) DEFAULT NULL,
  `check_icon_class` varchar(50) DEFAULT NULL,
  `features` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`features`)),
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_services_active` (`is_active`,`display_order`),
  CONSTRAINT `chk_services_features` CHECK (`features` is null or json_valid(`features`))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table services
--
INSERT INTO `services` (`id`, `title`, `description`, `icon_class`, `color_class`, `check_icon_class`, `features`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Web Development', 'Custom websites and web applications built with modern technologies and best practices.', 'fas fa-code', 'bg-primary/20 text-primary group-hover:bg-primary/30', 'text-primary', '[\"Responsive Design\", \"SEO Optimization\", \"Performance Focused\"]', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `services` (`id`, `title`, `description`, `icon_class`, `color_class`, `check_icon_class`, `features`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'App Development', 'Cross-platform mobile applications that provide seamless user experiences.', 'fas fa-mobile-alt', 'bg-secondary/20 text-secondary group-hover:bg-secondary/30', 'text-secondary', '[\"React Native\", \"Flutter\", \"Native Apps\"]', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `services` (`id`, `title`, `description`, `icon_class`, `color_class`, `check_icon_class`, `features`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'UI/UX Design', 'Beautiful and intuitive user interfaces that enhance user engagement and satisfaction.', 'fas fa-paint-brush', 'bg-accent/20 text-accent group-hover:bg-accent/30', 'text-accent', '[\"User Research\", \"Prototyping\", \"Design Systems\"]', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table site_settings
--
DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(100) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `setting_type` enum('string','number','boolean','json') NOT NULL DEFAULT 'string',
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_site_settings_key` (`setting_key`)
) ENGINE=InnoDB AUTO_INCREMENT=83 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table site_settings
--
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (1, 'site_title', 'Yogesh Mishra - Web Developer Portfolio', 'string', 'Website title', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (2, 'contact_email', 'admin@yogeshmishra.com', 'string', 'Contact mailbox', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (3, 'phone_number', '+91 98765 43210', 'string', 'Primary contact phone', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (4, 'address', 'Prayagraj, India', 'string', 'Primary location', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (5, 'github_url', 'https://github.com/yogesh32005', 'string', 'GitHub profile', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (6, 'linkedin_url', 'https://www.linkedin.com/in/yogeshmishra37005', 'string', 'LinkedIn profile', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (7, 'twitter_url', 'https://github.com/yogesh32005', 'string', 'Twitter profile', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (8, 'instagram_url', 'https://www.instagram.com/yogeshmishra_01/', 'string', 'Instagram profile', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (9, 'hero_title', 'Hi, I\'m Yogesh Mishra', 'string', 'Hero heading', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (10, 'hero_description', 'I craft digital experiences that blend innovation with functionality. that', 'string', 'Hero description', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (11, 'about_text', 'I\'m Yogesh Mishra, a dedicated full-stack developer focused on clean code and practical problem solving.', 'string', 'About section copy', '2026-04-16 21:35:16', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (12, 'about_secondary_text', 'When I\'m not coding, I\'m exploring new tools, improving systems, and helping teams ship confidently.', 'string', 'Secondary about paragraph', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (13, 'projects_done_count', '120+', 'string', 'About/testimonial stat', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (14, 'happy_clients_count', '50+', 'string', 'About/testimonial stat', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (15, 'client_satisfaction_rate', '95%', 'string', 'About/testimonial stat', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (16, 'years_experience', '4+', 'string', 'About stat', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (17, 'support_label', '24/7', 'string', 'Support stat', '2026-04-16 21:35:16', '2026-04-16 21:35:16');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (18, 'brand_name', 'Yogesh Mishra', 'string', 'Brand name shown in navigation and footer', '2026-04-18 11:25:59', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (19, 'profile_image_url', './assets/images/hero-image.jpg', 'string', 'Homepage profile image', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (20, 'footer_about_text', 'Full-stack developer crafting digital experiences that make a difference. Let\'s build something amazing together.', 'string', 'Footer about copy', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (21, 'footer_location_caption', 'Available worldwide', 'string', 'Footer location caption', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (22, 'footer_email_caption', 'Fast response guaranteed', 'string', 'Footer email caption', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (23, 'footer_phone_caption', 'Mon-Fri, 9AM-6PM', 'string', 'Footer phone caption', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (24, 'team_cta_title', 'Want to Join Our Team?', 'string', 'Team section CTA title', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (25, 'team_cta_description', 'We\'re always looking for talented individuals who are passionate about technology and innovation.', 'string', 'Team section CTA description', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (26, 'team_cta_primary_label', 'Open Positions', 'string', 'Team CTA primary label', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (27, 'team_cta_secondary_label', 'Contact HR', 'string', 'Team CTA secondary label', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (28, 'cta_title_prefix', 'Ready to Start Your ', 'string', 'Homepage CTA title prefix', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (29, 'cta_title_highlight', 'Project', 'string', 'Homepage CTA title highlight', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (30, 'cta_title_suffix', '?', 'string', 'Homepage CTA title suffix', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (31, 'cta_description', 'Let\'s work together to bring your ideas to life. Get in touch for a free consultation.', 'string', 'Homepage CTA description', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (32, 'cta_primary_label', 'Start a Project', 'string', 'Homepage CTA primary button label', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (33, 'cta_secondary_label', 'View My Work', 'string', 'Homepage CTA secondary button label', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (34, 'cta_response_text', 'Typically respond within 2 hours', 'string', 'Homepage CTA response note', '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (46, 'meta_description', 'Portfolio website and admin dashboard for Yogesh Mishra.', 'string', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (47, 'meta_keywords', 'portfolio, php, mysql, web developer', 'string', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (48, 'logo_url', '', 'string', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (49, 'favicon_url', '', 'string', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (50, 'maintenance_mode', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (51, 'maintenance_message', 'The site is temporarily unavailable while maintenance is in progress. Please check back soon.', 'string', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (52, 'enable_projects_module', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (53, 'enable_skills_module', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (54, 'enable_testimonials_module', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (55, 'enable_blog_module', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (56, 'monthly_backup_enabled', '0', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (57, 'monthly_backup_day', '1', 'boolean', NULL, '2026-04-19 09:57:53', '2026-05-03 13:53:46');
INSERT INTO `site_settings` (`id`, `setting_key`, `setting_value`, `setting_type`, `description`, `created_at`, `updated_at`) VALUES (58, 'last_monthly_backup_period', '', 'string', NULL, '2026-04-19 09:57:54', '2026-04-19 09:57:54');

--
-- Structure for table skills
--
DROP TABLE IF EXISTS `skills`;
CREATE TABLE `skills` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `category` enum('frontend','backend','database','tools','soft') NOT NULL,
  `proficiency` tinyint(3) unsigned DEFAULT NULL,
  `icon_class` varchar(100) DEFAULT NULL,
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_skills_category` (`category`,`is_active`),
  KEY `idx_skills_display_order` (`display_order`),
  CONSTRAINT `chk_skills_proficiency` CHECK (`proficiency` is null or `proficiency` between 1 and 100)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table skills
--
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (1, 'HTML5', 'frontend', 90, 'fab fa-html5', 1, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (2, 'CSS3 & Tailwind', 'frontend', 88, 'fab fa-css3-alt', 2, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (3, 'JavaScript', 'frontend', 85, 'fab fa-js', 3, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (4, 'React.js', 'frontend', 82, 'fab fa-react', 4, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (5, 'Node.js', 'backend', 80, 'fab fa-node-js', 5, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (6, 'PHP', 'backend', 85, 'fab fa-php', 6, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (7, 'MySQL', 'database', 82, 'fas fa-database', 7, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (8, 'Communication', 'soft', 90, 'fas fa-comments', 8, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (9, 'Problem Solving', 'soft', 88, 'fas fa-lightbulb', 9, 1, '2026-04-16 21:35:16');
INSERT INTO `skills` (`id`, `name`, `category`, `proficiency`, `icon_class`, `display_order`, `is_active`, `created_at`) VALUES (10, 'java', 'backend', 85, NULL, 0, 1, '2026-04-19 12:49:57');

--
-- Structure for table team_members
--
DROP TABLE IF EXISTS `team_members`;
CREATE TABLE `team_members` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `role` varchar(120) NOT NULL,
  `bio` text NOT NULL,
  `image_url` varchar(500) NOT NULL,
  `accent_color_class` varchar(120) DEFAULT NULL,
  `accent_text_class` varchar(60) DEFAULT NULL,
  `border_hover_class` varchar(60) DEFAULT NULL,
  `status_color_class` varchar(60) DEFAULT NULL,
  `skills` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`skills`)),
  `social_links` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`social_links`)),
  `display_order` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_team_members_active` (`is_active`,`display_order`),
  CONSTRAINT `chk_team_members_skills` CHECK (`skills` is null or json_valid(`skills`)),
  CONSTRAINT `chk_team_members_social_links` CHECK (`social_links` is null or json_valid(`social_links`))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table team_members
--
INSERT INTO `team_members` (`id`, `name`, `role`, `bio`, `image_url`, `accent_color_class`, `accent_text_class`, `border_hover_class`, `status_color_class`, `skills`, `social_links`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (1, 'Yogesh Mishra', 'Full Stack Developer', 'Passionate about creating scalable web applications with modern technologies and best practices.', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'from-primary to-secondary', 'text-primary', 'group-hover:border-primary', 'bg-green-500', '[{\"label\": \"React\", \"badge_class\": \"bg-primary/20 text-primary\"}, {\"label\": \"Node.js\", \"badge_class\": \"bg-secondary/20 text-secondary\"}, {\"label\": \"PHP\", \"badge_class\": \"bg-accent/20 text-accent\"}]', '[{\"url\": \"#\", \"icon_class\": \"fab fa-linkedin-in\", \"button_class\": \"hover:bg-primary\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-twitter\", \"button_class\": \"hover:bg-blue-400\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-github\", \"button_class\": \"hover:bg-gray-800\"}]', 1, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `team_members` (`id`, `name`, `role`, `bio`, `image_url`, `accent_color_class`, `accent_text_class`, `border_hover_class`, `status_color_class`, `skills`, `social_links`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (2, 'Priya Sharma', 'UI/UX Designer', 'Creating beautiful and intuitive user experiences that delight users and drive business results.', 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'from-purple-500 to-pink-500', 'text-purple-400', 'group-hover:border-purple-500', 'bg-green-500', '[{\"label\": \"Figma\", \"badge_class\": \"bg-purple-500/20 text-purple-400\"}, {\"label\": \"Adobe XD\", \"badge_class\": \"bg-pink-500/20 text-pink-400\"}, {\"label\": \"Prototyping\", \"badge_class\": \"bg-blue-500/20 text-blue-400\"}]', '[{\"url\": \"#\", \"icon_class\": \"fab fa-linkedin-in\", \"button_class\": \"hover:bg-purple-500\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-dribbble\", \"button_class\": \"hover:bg-pink-500\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-behance\", \"button_class\": \"hover:bg-blue-500\"}]', 2, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `team_members` (`id`, `name`, `role`, `bio`, `image_url`, `accent_color_class`, `accent_text_class`, `border_hover_class`, `status_color_class`, `skills`, `social_links`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (3, 'Amit Kumar', 'Backend Developer', 'Building robust and scalable server-side systems with focus on performance and security.', 'https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'from-green-500 to-emerald-500', 'text-green-400', 'group-hover:border-green-500', 'bg-yellow-500', '[{\"label\": \"Python\", \"badge_class\": \"bg-green-500/20 text-green-400\"}, {\"label\": \"Django\", \"badge_class\": \"bg-blue-500/20 text-blue-400\"}, {\"label\": \"PostgreSQL\", \"badge_class\": \"bg-red-500/20 text-red-400\"}]', '[{\"url\": \"#\", \"icon_class\": \"fab fa-linkedin-in\", \"button_class\": \"hover:bg-green-500\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-github\", \"button_class\": \"hover:bg-gray-800\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-stack-overflow\", \"button_class\": \"hover:bg-red-500\"}]', 3, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');
INSERT INTO `team_members` (`id`, `name`, `role`, `bio`, `image_url`, `accent_color_class`, `accent_text_class`, `border_hover_class`, `status_color_class`, `skills`, `social_links`, `display_order`, `is_active`, `created_at`, `updated_at`) VALUES (4, 'Neha Singh', 'Mobile Developer', 'Crafting seamless mobile experiences with React Native and Flutter for cross-platform excellence.', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?ixlib=rb-4.0.3&auto=format&fit=crop&w=400&q=80', 'from-orange-500 to-red-500', 'text-orange-400', 'group-hover:border-orange-500', 'bg-green-500', '[{\"label\": \"React Native\", \"badge_class\": \"bg-blue-500/20 text-blue-400\"}, {\"label\": \"Flutter\", \"badge_class\": \"bg-teal-500/20 text-teal-400\"}, {\"label\": \"Firebase\", \"badge_class\": \"bg-purple-500/20 text-purple-400\"}]', '[{\"url\": \"#\", \"icon_class\": \"fab fa-linkedin-in\", \"button_class\": \"hover:bg-blue-500\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-github\", \"button_class\": \"hover:bg-gray-800\"}, {\"url\": \"#\", \"icon_class\": \"fab fa-google-play\", \"button_class\": \"hover:bg-red-500\"}]', 4, 1, '2026-04-18 11:25:59', '2026-04-18 11:25:59');

--
-- Structure for table testimonials
--
DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `project_id` int(10) unsigned DEFAULT NULL,
  `approved_by` int(10) unsigned DEFAULT NULL,
  `client_name` varchar(100) NOT NULL,
  `client_company` varchar(100) DEFAULT NULL,
  `client_position` varchar(100) DEFAULT NULL,
  `client_avatar` varchar(500) DEFAULT NULL,
  `content` text NOT NULL,
  `rating` tinyint(3) unsigned DEFAULT NULL,
  `featured` tinyint(1) NOT NULL DEFAULT 0,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `approved_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_testimonials_status` (`status`,`featured`,`created_at`),
  KEY `idx_testimonials_project` (`project_id`),
  KEY `idx_testimonials_approved_by` (`approved_by`),
  CONSTRAINT `fk_testimonials_approved_by` FOREIGN KEY (`approved_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_testimonials_project` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chk_testimonials_rating` CHECK (`rating` is null or `rating` between 1 and 5)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table testimonials
--
INSERT INTO `testimonials` (`id`, `project_id`, `approved_by`, `client_name`, `client_company`, `client_position`, `client_avatar`, `content`, `rating`, `featured`, `status`, `approved_at`, `created_at`) VALUES (1, 1, 1, 'Rajesh Kumar', 'TechInnovate Solutions', 'CEO', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=100&q=80', 'Working with Yogesh was an absolute pleasure. Delivery was fast and the quality exceeded expectations.', 5, 1, 'approved', NULL, '2026-04-16 21:35:16');
INSERT INTO `testimonials` (`id`, `project_id`, `approved_by`, `client_name`, `client_company`, `client_position`, `client_avatar`, `content`, `rating`, `featured`, `status`, `approved_at`, `created_at`) VALUES (2, 1, 1, 'Priya Sharma', 'CreativeMinds', 'Founder', 'https://images.unsplash.com/photo-1494790108755-2616b612b786?auto=format&fit=crop&w=100&q=80', 'The final result captured our brand perfectly and gave us a polished digital presence.', 5, 1, 'approved', NULL, '2026-04-16 21:35:16');

--
-- Structure for table user_permissions
--
DROP TABLE IF EXISTS `user_permissions`;
CREATE TABLE `user_permissions` (
  `user_id` int(10) unsigned NOT NULL,
  `permission_id` int(10) unsigned NOT NULL,
  `is_allowed` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`user_id`,`permission_id`),
  KEY `fk_user_permissions_permission` (`permission_id`),
  CONSTRAINT `fk_user_permissions_permission` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_permissions_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table user_permissions
--
INSERT INTO `user_permissions` (`user_id`, `permission_id`, `is_allowed`, `created_at`, `updated_at`) VALUES (1, 5, 1, '2026-05-02 08:19:50', '2026-05-02 08:19:50');
INSERT INTO `user_permissions` (`user_id`, `permission_id`, `is_allowed`, `created_at`, `updated_at`) VALUES (1, 7, 1, '2026-05-02 08:19:50', '2026-05-02 08:19:50');

--
-- Structure for table user_roles
--
DROP TABLE IF EXISTS `user_roles`;
CREATE TABLE `user_roles` (
  `user_id` int(10) unsigned NOT NULL,
  `role_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`user_id`,`role_id`),
  KEY `fk_user_roles_role` (`role_id`),
  CONSTRAINT `fk_user_roles_role` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_user_roles_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table user_roles
--
INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES (1, 1, '2026-05-02 08:19:50');
INSERT INTO `user_roles` (`user_id`, `role_id`, `created_at`) VALUES (2, 2, '2026-05-02 07:22:39');

--
-- Structure for table users
--
DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `role` enum('admin','moderator') NOT NULL DEFAULT 'admin',
  `avatar_url` varchar(255) DEFAULT NULL,
  `last_login` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone` varchar(20) DEFAULT NULL,
  `bio` text DEFAULT NULL,
  `location` varchar(100) DEFAULT NULL,
  `website` varchar(255) DEFAULT NULL,
  `github_url` varchar(255) DEFAULT NULL,
  `linkedin_url` varchar(255) DEFAULT NULL,
  `twitter_url` varchar(255) DEFAULT NULL,
  `instagram_url` varchar(255) DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `hireable` tinyint(1) NOT NULL DEFAULT 1,
  `public_profile` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_users_username` (`username`),
  UNIQUE KEY `uniq_users_email` (`email`),
  KEY `idx_users_role` (`role`),
  KEY `idx_users_public_profile` (`public_profile`,`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Data for table users
--
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `avatar_url`, `last_login`, `is_active`, `created_at`, `updated_at`, `phone`, `bio`, `location`, `website`, `github_url`, `linkedin_url`, `twitter_url`, `instagram_url`, `date_of_birth`, `hireable`, `public_profile`) VALUES (1, 'admin', 'admin@yogeshmishra.com', '$2y$10$fF4TH2tWSETKMHhfN6tDUuglTEtGxvZOUgSABhnXOW4CNHSajATZC', 'Yogesh Mishra', 'admin', 'http://localhost/my-portfolio/./uploads/avatars/avatars_f36e3a848daec2f1b176.jpg', '2026-05-03 16:57:16', 1, '2026-04-16 21:35:16', '2026-05-03 16:57:16', '+91 98765 43210', 'Full-stack developer passionate about building clean, scalable web experiences.', 'Prayagraj, India', 'https://yogeshmishra.com', 'https://github.com/yogesh32005', 'https://www.linkedin.com/in/yogeshmishra37005', 'https://www.linkedin.com/in/yogeshmishra37005', 'https://www.instagram.com/yogeshmishra_01/', NULL, 1, 1);
INSERT INTO `users` (`id`, `username`, `email`, `password_hash`, `full_name`, `role`, `avatar_url`, `last_login`, `is_active`, `created_at`, `updated_at`, `phone`, `bio`, `location`, `website`, `github_url`, `linkedin_url`, `twitter_url`, `instagram_url`, `date_of_birth`, `hireable`, `public_profile`) VALUES (2, 'mishraji', 'yogesh37005@gmail.com', '$2y$10$FGKfx2.Bx3SVEk201EBnRuH7CcEZWTcZvXIidsVHRzpwI/bSby4Yi', 'mishraji', 'moderator', 'https://ui-avatars.com/api/?name=mishraji&background=6366f1&color=fff', '2026-04-16 21:48:14', 1, '2026-04-16 21:46:21', '2026-04-16 21:48:14', '2136542658', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 1, 0);

--
-- Structure for table wishlists
--
DROP TABLE IF EXISTS `wishlists`;
CREATE TABLE `wishlists` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `user_id` int(10) unsigned NOT NULL,
  `product_id` int(10) unsigned NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_wishlist_user_product` (`user_id`,`product_id`),
  KEY `idx_wishlist_product` (`product_id`),
  CONSTRAINT `fk_wishlist_product` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_wishlist_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


SET FOREIGN_KEY_CHECKS = 1;
