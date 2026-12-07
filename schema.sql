-- ============================================================
-- NextGen Farming Incubation Hub - Database Schema Script
-- Optimized for cPanel phpMyAdmin & Dynamic CMS Admin Portal
-- Database Target: nextgenp_incubation
-- ============================================================
-- 
-- CPANEL IMPORT INSTRUCTIONS:
-- 1. In your cPanel dashboard, open "phpMyAdmin".
-- 2. On the left sidebar, click on your database: "nextgenp_incubation".
-- 3. Click the "Import" tab at the top.
-- 4. Choose this file (schema.sql) and click "Import" / "Go" at the bottom.
-- ============================================================

-- USE `nextgenp_incubation`;

-- ------------------------------------------------------------
-- 1. Table: admin_users
-- Controls authentication & roles for the Admin Dashboard
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `admin_users` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `username` VARCHAR(50) NOT NULL UNIQUE,
    `email` VARCHAR(100) NOT NULL UNIQUE,
    `password_hash` VARCHAR(255) NOT NULL,
    `full_name` VARCHAR(100) DEFAULT 'Hub Administrator',
    `role` ENUM('Super Admin', 'Editor') DEFAULT 'Super Admin',
    `last_login` TIMESTAMP NULL DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 2. Table: site_settings
-- Stores all dynamic content across the website
-- (Hero text, track record metrics, contact details, banners)
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `site_settings` (
    `setting_key` VARCHAR(100) PRIMARY KEY,
    `setting_value` TEXT NOT NULL,
    `setting_group` VARCHAR(50) DEFAULT 'general',
    `label` VARCHAR(150) DEFAULT NULL,
    `field_type` ENUM('text', 'textarea', 'number') DEFAULT 'text',
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 3. Table: programs
-- Dynamic accelerator cohorts & founder residencies
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `programs` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `stage_tag` VARCHAR(100) NOT NULL,
    `duration` VARCHAR(100) NOT NULL,
    `funding_text` VARCHAR(150) NOT NULL,
    `field_access` VARCHAR(150) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `eligibility` TEXT DEFAULT NULL,
    `benefits` TEXT DEFAULT NULL,
    `application_steps` TEXT DEFAULT NULL,
    `intake_date` DATE DEFAULT NULL,
    `deadline` DATE DEFAULT NULL,
    `icon` VARCHAR(50) DEFAULT 'fa-seedling',
    `badge_status` VARCHAR(50) DEFAULT 'Applications Open',
    `status` ENUM('Active', 'Draft', 'Closed') DEFAULT 'Active',
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Upgrade existing programs tables before inserting records with the new fields.
SET @program_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'programs' AND COLUMN_NAME = 'eligibility') = 0,
    'ALTER TABLE `programs` ADD COLUMN `eligibility` TEXT DEFAULT NULL',
    'SELECT 1'
);
PREPARE program_column_stmt FROM @program_column_sql;
EXECUTE program_column_stmt;
DEALLOCATE PREPARE program_column_stmt;

SET @program_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'programs' AND COLUMN_NAME = 'benefits') = 0,
    'ALTER TABLE `programs` ADD COLUMN `benefits` TEXT DEFAULT NULL',
    'SELECT 1'
);
PREPARE program_column_stmt FROM @program_column_sql;
EXECUTE program_column_stmt;
DEALLOCATE PREPARE program_column_stmt;

SET @program_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'programs' AND COLUMN_NAME = 'application_steps') = 0,
    'ALTER TABLE `programs` ADD COLUMN `application_steps` TEXT DEFAULT NULL',
    'SELECT 1'
);
PREPARE program_column_stmt FROM @program_column_sql;
EXECUTE program_column_stmt;
DEALLOCATE PREPARE program_column_stmt;

SET @program_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'programs' AND COLUMN_NAME = 'intake_date') = 0,
    'ALTER TABLE `programs` ADD COLUMN `intake_date` DATE DEFAULT NULL',
    'SELECT 1'
);
PREPARE program_column_stmt FROM @program_column_sql;
EXECUTE program_column_stmt;
DEALLOCATE PREPARE program_column_stmt;

SET @program_column_sql = IF(
    (SELECT COUNT(*) FROM information_schema.COLUMNS
     WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'programs' AND COLUMN_NAME = 'deadline') = 0,
    'ALTER TABLE `programs` ADD COLUMN `deadline` DATE DEFAULT NULL',
    'SELECT 1'
);
PREPARE program_column_stmt FROM @program_column_sql;
EXECUTE program_column_stmt;
DEALLOCATE PREPARE program_column_stmt;

-- ------------------------------------------------------------
-- 4. Table: hub_submissions
-- Captures applications & partnership inquiries from
-- Entrepreneurs, Investors, Support Organisations, and Mentors
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `hub_submissions` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `email` VARCHAR(150) NOT NULL,
    `phone` VARCHAR(50) DEFAULT NULL,
    `organization` VARCHAR(150) DEFAULT NULL,
    `category` ENUM('Entrepreneur', 'Investor', 'Support Organisation', 'Mentor') NOT NULL,
    `sub_interest` VARCHAR(100) DEFAULT NULL,
    `pitch_url` VARCHAR(255) DEFAULT NULL,
    `message` TEXT NOT NULL,
    `admin_notes` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `status` ENUM('New', 'Under Review', 'Shortlisted', 'Contacted', 'Archived') DEFAULT 'New',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_created_at` (`created_at`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 5. Table: newsletter_subscribers
-- Captures email subscriptions from the website footer
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `newsletter_subscribers` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(150) NOT NULL UNIQUE,
    `subscribed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `is_active` TINYINT(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 6. Table: offerings
-- Dynamic core offerings & infrastructure cards
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `offerings` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(150) NOT NULL,
    `category` ENUM('field', 'capital', 'commercial', 'tech', 'regulatory') NOT NULL DEFAULT 'field',
    `badge` VARCHAR(50) DEFAULT 'Testbeds',
    `icon` VARCHAR(50) DEFAULT 'fa-wheat-awn',
    `description` TEXT NOT NULL,
    `features` TEXT DEFAULT NULL,
    `button_text` VARCHAR(100) DEFAULT 'Request Farmland Access →',
    `button_url` VARCHAR(255) DEFAULT 'contact.php?category=Entrepreneur',
    `sort_order` INT DEFAULT 0,
    `status` ENUM('Active', 'Draft') DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 7. Table: network_partners
-- Dynamic ecosystem directory alliances & portfolio partners
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `network_partners` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(150) NOT NULL,
    `category` ENUM('founder', 'investor', 'academic', 'corporate', 'impact') NOT NULL DEFAULT 'founder',
    `badge` VARCHAR(50) DEFAULT 'Portfolio Startup',
    `location` VARCHAR(100) DEFAULT 'Dhaka',
    `tagline` VARCHAR(150) DEFAULT NULL,
    `description` TEXT NOT NULL,
    `icon` VARCHAR(50) DEFAULT 'fa-seedling',
    `meta_label` VARCHAR(100) DEFAULT 'Cohort Alum',
    `link_text` VARCHAR(100) DEFAULT 'Connect →',
    `link_url` VARCHAR(255) DEFAULT 'contact.php',
    `sort_order` INT DEFAULT 0,
    `status` ENUM('Active', 'Draft') DEFAULT 'Active',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 8. Table: visitor_ideas
-- Captures gate landing page submissions & video pitches from visitors
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `visitor_ideas` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `full_name` VARCHAR(150) NOT NULL,
    `category` VARCHAR(50) NOT NULL DEFAULT 'Entrepreneurs',
    `email` VARCHAR(150) DEFAULT NULL,
    `phone` VARCHAR(50) NOT NULL,
    `local_address` TEXT NOT NULL,
    `education` VARCHAR(255) NOT NULL,
    `idea_description` TEXT NOT NULL,
    `video_path` VARCHAR(255) DEFAULT NULL,
    `video_filename` VARCHAR(255) DEFAULT NULL,
    `video_duration` INT UNSIGNED DEFAULT NULL,
    `video_size` INT UNSIGNED DEFAULT NULL,
    `status` ENUM('New', 'Reviewed', 'Shortlisted', 'Contacted', 'Archived') DEFAULT 'New',
    `admin_notes` TEXT DEFAULT NULL,
    `ip_address` VARCHAR(45) DEFAULT NULL,
    `user_agent` VARCHAR(255) DEFAULT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_category` (`category`),
    INDEX `idx_status` (`status`),
    INDEX `idx_created_at` (`created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ------------------------------------------------------------
-- 9. Table: track_record_videos
-- Stores uploaded videos displayed under The Track Record section
-- ------------------------------------------------------------
CREATE TABLE IF NOT EXISTS `track_record_videos` (
    `id` INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    `video_path` VARCHAR(255) NOT NULL,
    `original_filename` VARCHAR(255) DEFAULT NULL,
    `mime_type` VARCHAR(100) DEFAULT 'video/mp4',
    `file_size` INT UNSIGNED DEFAULT 0,
    `status` ENUM('Active', 'Draft') DEFAULT 'Active',
    `sort_order` INT DEFAULT 0,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ============================================================
-- SEED DATA: Dynamic Site Settings, Programs, and Admin User
-- ============================================================

-- Default Admin Account (Username: admin | Password: admin123)
-- Hash generated using standard password_hash('admin123', PASSWORD_BCRYPT)
INSERT INTO `admin_users` (`username`, `email`, `password_hash`, `full_name`, `role`)
VALUES ('admin', 'admin@nextgenfarminghub.bd', '$2y$10$wO3o0l3rA/2hGf4m1sE0lO/7Qf6jI4q.Y5tF1zG9xK2mP0o8N3pLu', 'Incubation Director', 'Super Admin')
ON DUPLICATE KEY UPDATE `username` = `username`;

-- Dynamic Content Settings
INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `label`, `field_type`) VALUES
('site_name', 'NextGen Farming Incubation Hub', 'general', 'Website Title', 'text'),
('site_logo', '', 'branding', 'Website & Navbar Logo', 'text'),
('login_logo', '', 'branding', 'Admin Login Console Logo', 'text'),
('hero_tagline', 'AgriTech Innovation & Venture Studio', 'hero', 'Hero Tagline Badge', 'text'),
('hero_title_main', 'NextGen Farming', 'hero', 'Hero Title Line 1', 'text'),
('hero_title_highlight', 'Incubation Hub', 'hero', 'Hero Title Highlighted', 'text'),
('hero_subtitle', 'Connecting Entrepreneur Ecosystem builders in Bangladesh and Emerging Markets.', 'hero', 'Hero Subtitle', 'textarea'),
('hero_description', 'We nurture transformative agricultural startups, unlock catalytic capital, and connect cross-border knowledge to build resilient, high-yield, and climate-adaptive food systems.', 'hero', 'Hero Description', 'textarea'),
('hero_banner_text', 'Applications Open for AgriTech Ignite Accelerator', 'hero', 'Announcement Banner Text', 'text'),
('hero_banner_badge', 'New Call', 'hero', 'Announcement Badge Text', 'text'),
('hero_banner_link', 'contact.php?category=Entrepreneur', 'hero', 'Announcement Link Target', 'text'),

('metric_members', '5200', 'track_record', 'Community Members Count', 'number'),
('metric_members_suffix', '+', 'track_record', 'Community Members Suffix', 'text'),
('metric_members_desc', 'A vibrant network of over 5,200 passionate smallholder innovators, agronomy scientists, youth climate advocates, university researchers, and rural co-op leaders spanning all 64 districts of Bangladesh and key regional farming corridors.', 'track_record', 'Community Members Description', 'textarea'),

('metric_ventures', '128', 'track_record', 'Business Ventures Count', 'number'),
('metric_ventures_suffix', '+', 'track_record', 'Business Ventures Suffix', 'text'),
('metric_ventures_desc', 'Over 128 high-growth agricultural ventures accelerated across post-harvest cold storage, biotech input formulations, sensor-driven irrigation, and digital farm-to-table supply chains, mobilizing more than $28.5M in cumulative follow-on investment.', 'track_record', 'Business Ventures Description', 'textarea'),

('metric_capital', '$28.5M+', 'track_record', 'Total Catalyzed Funding', 'text'),

('metric_organizers', '48', 'track_record', 'Program Organizers Count', 'number'),
('metric_organizers_suffix', '+', 'track_record', 'Program Organizers Suffix', 'text'),
('metric_organizers_desc', 'A robust coalition of 48+ co-design partners, including premier agricultural universities, multilateral development agencies, impact venture syndicates, and corporate agribusiness giants collaborating to execute world-class incubation cohorts.', 'track_record', 'Program Organizers Description', 'textarea'),

('contact_email', 'connect@nextgenfarminghub.bd', 'contact', 'Public Contact Email', 'text'),
('contact_phone', '+880 2 988-5544 / +880 1711-002233', 'contact', 'Public Contact Telephone', 'text'),
('contact_address', 'Level 7, Venture Tower, Gulshan-2, Dhaka 1212, Bangladesh', 'contact', 'Physical Headquarters Address', 'textarea'),
('admissions_email', 'accelerate@nextgenfarminghub.bd', 'contact', 'Admissions Email', 'text'),
('investors_email', 'investors@nextgenfarminghub.bd', 'contact', 'Investor Relations Email', 'text'),
('contact_page_badge', 'Contact the Hub', 'contact', 'Contact Page Badge', 'text'),
('contact_page_title', 'Let''s build a stronger food future together.', 'contact', 'Contact Page Title', 'text'),
('contact_page_desc', 'Tell us about your work and how you would like to engage with the NextGen Farming Incubation Hub. Choose the most relevant track and our team will follow up.', 'contact', 'Contact Page Introduction', 'textarea'),
('contact_form_title', 'Send us an enquiry', 'contact', 'Contact Form Heading', 'text'),
('contact_form_step1', '1. Choose your area of interest', 'contact', 'Contact Form Step 1', 'text'),
('contact_form_step2', '2. Your contact details', 'contact', 'Contact Form Step 2', 'text'),
('contact_form_step3', '3. Tell us more', 'contact', 'Contact Form Step 3', 'text'),
('contact_submit_label', 'Send enquiry', 'contact', 'Contact Form Submit Label', 'text'),
('contact_privacy_note', 'Your information will only be used to respond to this enquiry.', 'contact', 'Contact Privacy Note', 'text'),
('contact_response_title', 'What happens next', 'contact', 'Contact Response Heading', 'text'),
('contact_response_time', 'Within two business days', 'contact', 'Contact Response Time', 'text'),
('contact_response_desc', 'We will review your message and direct it to the relevant team.', 'contact', 'Contact Response Details', 'textarea'),
('contact_office_title', 'Dhaka operations hub', 'contact', 'Contact Office Heading', 'text'),
('contact_inboxes_title', 'Direct sector inboxes', 'contact', 'Contact Inboxes Heading', 'text'),

-- Programs Page Content
('programs_badge', 'Structured Incubation Tracks', 'programs', 'Programs Page Badge', 'text'),
('programs_title', 'Programs & Founder Residencies', 'programs', 'Programs Page Title', 'text'),
('programs_desc', 'From early lab prototypes to multi-district commercial scale, our specialized tracks provide catalytic risk capital, empirical farmland living labs, and global venture guidance.', 'programs', 'Programs Page Subtext', 'textarea'),
('programs_tracks_badge', 'Explore Our Cohorts', 'programs', 'Program Directory Badge', 'text'),
('programs_tracks_title', 'Find the right track for your next step', 'programs', 'Program Directory Title', 'text'),
('programs_tracks_desc', 'Search, filter, and compare our active programs. Expand any track to review eligibility, benefits, and application steps.', 'programs', 'Program Directory Description', 'textarea'),
('programs_curriculum_badge', 'The Programme Journey', 'programs', 'Curriculum Section Badge', 'text'),
('programs_curriculum_title', 'A practical path from insight to impact', 'programs', 'Curriculum Section Title', 'text'),
('programs_curriculum_desc', 'Each cohort combines customer discovery, field validation, commercial planning, and a clear next step for growth.', 'programs', 'Curriculum Section Description', 'textarea'),
('programs_faq_badge', 'Need to Know', 'programs', 'FAQ Section Badge', 'text'),
('programs_faq_title', 'Frequently Asked Questions', 'programs', 'FAQ Section Title', 'text'),

-- Core Offerings Content
('offerings_badge', 'Venture Studio & Technical Infrastructure', 'offerings', 'Offerings Page Badge', 'text'),
('offerings_title_main', 'Full-Stack Capabilities Built for', 'offerings', 'Offerings Main Title', 'text'),
('offerings_title_highlight', 'Agricultural Transformation', 'offerings', 'Offerings Title Highlight', 'text'),
('offerings_desc', 'Generalist tech accelerators cannot solve the physical complexities of biology, volatile weather, rural logistics, and fragmented middleman chains. NextGen Farming Hub provides purpose-built technical, empirical, and commercial infrastructure tailored for emerging deltaic markets.', 'offerings', 'Offerings Subtext', 'textarea'),
('offerings_hero_primary_text', 'Explore the infrastructure', 'offerings', 'Primary Hero Button Text', 'text'),
('offerings_hero_primary_url', 'contact.php?category=Entrepreneur', 'offerings', 'Primary Hero Button Link', 'text'),
('offerings_hero_secondary_text', 'Compare capabilities', 'offerings', 'Secondary Hero Button Text', 'text'),
('offerings_hero_secondary_url', '#matrix', 'offerings', 'Secondary Hero Button Link', 'text'),
('offerings_stats_label', 'Hub Infrastructure', 'offerings', 'Infrastructure Box Label', 'text'),
('offerings_stats_status', 'Available by application', 'offerings', 'Infrastructure Status Label', 'text'),
('offering_stat1_num', '500+ Farmland Acres', 'offerings', 'Farmland Metric', 'text'),
('offering_stat1_desc', 'Active living labs in Bogura, Khulna & Rajshahi.', 'offerings', 'Farmland Metric Description', 'textarea'),
('offering_stat2_num', '48+ Off-Take Channels', 'offerings', 'Procurement Metric', 'text'),
('offering_stat2_desc', 'Direct procurement bridges with leading agribusinesses.', 'offerings', 'Procurement Metric Description', 'textarea'),
('offering_stat3_num', '$28.5M+ Syndicated Capital', 'offerings', 'Capital Metric', 'text'),
('offering_stat3_desc', 'Pre-seed, angel syndicate & international VC co-investment.', 'offerings', 'Capital Metric Description', 'textarea'),
('offering_stat4_num', '14-Day Regulatory Sandbox', 'offerings', 'Regulatory Metric', 'text'),
('offering_stat4_desc', 'Streamlined DAE, seed certification, and bio-input clearance.', 'offerings', 'Regulatory Metric Description', 'textarea'),
('offerings_directory_badge', 'Capabilities & Services', 'offerings', 'Directory Badge', 'text'),
('offerings_directory_title', 'Ways to work with the hub', 'offerings', 'Directory Title', 'text'),
('offerings_directory_desc', 'Explore the practical resources, expertise, and partnerships available to support agricultural ventures.', 'offerings', 'Directory Description', 'textarea'),
('offerings_matrix_badge', 'Tailored For Every Stage', 'offerings', 'Matrix Badge Tag', 'text'),
('offerings_matrix_title', 'Stakeholder Capability Matrix', 'offerings', 'Matrix Main Headline', 'text'),
('offerings_matrix_subtitle', 'How founders, research spin-offs, corporate partners, and institutional investors engage with NextGen Farming Hub’s core infrastructure.', 'offerings', 'Matrix Subtitle Description', 'textarea'),
('offerings_matrix_col0', 'Capabilities & Resources', 'offerings', 'Matrix Col 1 Name', 'text'),
('offerings_matrix_col1', 'Pre-Seed Startups', 'offerings', 'Matrix Col 2 Name', 'text'),
('offerings_matrix_col2', 'Scaling Growth Ventures', 'offerings', 'Matrix Col 3 Name', 'text'),
('offerings_matrix_col3', 'Academic / Science Spin-offs', 'offerings', 'Matrix Col 4 Name', 'text'),
('offerings_matrix_col4', 'Corporate Agribusiness', 'offerings', 'Matrix Col 5 Name', 'text'),
('offering_faq1_q', 'Who retains the Intellectual Property (IP) developed using Hub testbeds?', 'offerings', 'Offering FAQ 1 Question', 'text'),
('offering_faq1_a', '100% of the Intellectual Property belongs to the startup founder or spinning-off institution. NextGen Farming Hub takes no claim over proprietary algorithms, hardware schematics, seed genomics, or formulations.', 'offerings', 'Offering FAQ 1 Answer', 'textarea'),
('offering_faq2_q', 'How quickly can our team begin field trials on the living farmland testbeds?', 'offerings', 'Offering FAQ 2 Question', 'text'),
('offering_faq2_a', 'Upon cohort admission or technical review approval, teams can begin sensor deployment and soil baseline sampling within 10 to 14 business days across our Bogura or Rajshahi living field stations.', 'offerings', 'Offering FAQ 2 Answer', 'textarea'),
('offering_faq3_q', 'Can overseas/international AgriTech startups access NextGen Farming Hub offerings?', 'offerings', 'Offering FAQ 3 Question', 'text'),
('offering_faq3_a', 'Yes! International ventures looking to localize agronomic technologies into Bangladesh, South Asia, or frontier deltaic environments are welcomed through our Cross-Border Landing Track, which includes regulatory clearance, local pilot facilitation, and corporate introductions.', 'offerings', 'Offering FAQ 3 Answer', 'textarea'),
('offerings_faq_badge', 'Questions & Answers', 'offerings', 'FAQ Badge', 'text'),
('offerings_faq_title', 'Offerings and infrastructure FAQs', 'offerings', 'FAQ Title', 'text'),

-- Networking Content
('networking_badge', 'Connecting Entrepreneur Ecosystem Builders', 'networking', 'Networking Page Badge', 'text'),
('networking_title_main', 'A Connected Web of', 'networking', 'Networking Main Title', 'text'),
('networking_title_highlight', 'Founders, Investors & Scientists', 'networking', 'Networking Title Highlight', 'text'),
('networking_desc', 'Agriculture cannot be transformed in isolation. NextGen Farming Incubation Hub weaves together Bangladesh’s rural innovators, leading agronomy universities, regional venture syndicates, and global emerging market networks.', 'networking', 'Networking Subtext', 'textarea'),
('networking_hero_primary_text', 'Join the ecosystem', 'networking', 'Primary Hero Button Text', 'text'),
('networking_hero_primary_url', 'contact.php', 'networking', 'Primary Hero Button Link', 'text'),
('networking_hero_secondary_text', 'Explore regional nodes', 'networking', 'Secondary Hero Button Text', 'text'),
('networking_hero_secondary_url', '#nodes', 'networking', 'Secondary Hero Button Link', 'text'),
('network_stat1_num', '5,200+', 'networking', 'Network Members Metric', 'text'),
('network_stat1_label', 'Network Members', 'networking', 'Network Members Label', 'text'),
('network_stat1_desc', 'Across all 64 agricultural districts', 'networking', 'Network Members Description', 'textarea'),
('network_stat2_num', '128+', 'networking', 'Ventures Accelerated Metric', 'text'),
('network_stat2_label', 'Ventures Accelerated', 'networking', 'Ventures Accelerated Label', 'text'),
('network_stat2_desc', 'High-impact AgriTech solutions', 'networking', 'Ventures Accelerated Description', 'textarea'),
('network_stat3_num', '48+', 'networking', 'Institutional Partners Metric', 'text'),
('network_stat3_label', 'Institutional Partners', 'networking', 'Institutional Partners Label', 'text'),
('network_stat3_desc', 'Universities, corporates & donors', 'networking', 'Institutional Partners Description', 'textarea'),
('network_stat4_num', '18', 'networking', 'Global Corridors Metric', 'text'),
('network_stat4_label', 'Global Corridors', 'networking', 'Global Corridors Label', 'text'),
('network_stat4_desc', 'South Asia, Netherlands & Africa', 'networking', 'Global Corridors Description', 'textarea'),
('networking_directory_badge', 'Ecosystem Directory', 'networking', 'Directory Badge', 'text'),
('networking_directory_title', 'People and partners in our ecosystem', 'networking', 'Directory Title', 'text'),
('networking_directory_desc', 'Explore the founders, investors, research institutions, and industry partners building a stronger agricultural economy.', 'networking', 'Directory Description', 'textarea'),
('networking_nodes_badge', 'Where We Work', 'networking', 'Regional Nodes Badge', 'text'),
('networking_nodes_title', 'Regional living nodes and field stations', 'networking', 'Regional Nodes Title', 'text'),
('networking_nodes_desc', 'Our network connects local teams and partners across distinct agricultural regions and research corridors.', 'networking', 'Regional Nodes Description', 'textarea'),
('networking_cta_badge', 'A Growing Network', 'networking', 'Closing Call to Action Badge', 'text'),
('networking_cta_title', 'Connect with the NextGen ecosystem', 'networking', 'Closing Call to Action Title', 'text'),
('networking_cta_desc', 'Founders, investors, researchers, and industry partners can find a clear route to collaborate with the hub.', 'networking', 'Closing Call to Action Description', 'textarea'),
('networking_cta1_text', 'Apply as a startup', 'networking', 'CTA Link 1 Text', 'text'),
('networking_cta1_url', 'contact.php?category=Entrepreneur', 'networking', 'CTA Link 1 URL', 'text'),
('networking_cta2_text', 'Co-invest with the syndicate', 'networking', 'CTA Link 2 Text', 'text'),
('networking_cta2_url', 'contact.php?category=Investor', 'networking', 'CTA Link 2 URL', 'text'),
('networking_cta3_text', 'Explore a partnership', 'networking', 'CTA Link 3 Text', 'text'),
('networking_cta3_url', 'contact.php?category=Support%20Organisation', 'networking', 'CTA Link 3 URL', 'text'),
('network_nodes_json', '', 'networking', 'Regional Nodes Data', 'textarea'),

-- About Us Page Content
('about_hero_badge', 'About Us', 'about', 'About Page Badge', 'text'),
('about_hero_title_main', 'Growing ideas into', 'about', 'About Main Title', 'text'),
('about_hero_title_highlight', 'a stronger food future', 'about', 'About Highlight Title', 'text'),
('about_hero_desc', 'We back the people and ideas making agriculture more productive, resilient, and rewarding for farming communities.', 'about', 'About Subtext Description', 'textarea'),
('about_collage_image1', 'https://images.unsplash.com/photo-1586771107445-d3ca888129ff?auto=format&fit=crop&w=1200&q=85', 'about', 'About Collage Image 1', 'text'),
('about_collage_image1_alt', 'Green agricultural fields and crops', 'about', 'About Collage Image 1 Alt Text', 'text'),
('about_collage_image2', 'https://images.unsplash.com/photo-1500382017468-9049fed747ef?auto=format&fit=crop&w=900&q=85', 'about', 'About Collage Image 2', 'text'),
('about_collage_image2_alt', 'Farming landscape in the countryside', 'about', 'About Collage Image 2 Alt Text', 'text'),
('about_collage_image3', 'https://images.unsplash.com/photo-1464226184884-fa280b87c399?auto=format&fit=crop&w=900&q=85', 'about', 'About Collage Image 3', 'text'),
('about_collage_image3_alt', 'People working with fresh produce', 'about', 'About Collage Image 3 Alt Text', 'text'),
('about_context_badge', 'What We Do', 'about', 'Context Badge', 'text'),
('about_context_title', 'Backing the next generation of agricultural innovation', 'about', 'Context Title', 'text'),
('about_context_p1', 'We connect founders, researchers, farmers, investors, and industry partners to turn practical agricultural ideas into solutions that can grow.', 'about', 'Context Paragraph 1', 'textarea'),
('about_context_p2', 'From field testing and technical guidance to market access and investment readiness, our support helps promising ventures respond to the needs of farming communities across Bangladesh and beyond.', 'about', 'Context Paragraph 2', 'textarea'),
('about_bottle1_title', 'Climate-Smart Production', 'about', 'Focus Area 1 Title', 'text'),
('about_bottle1_desc', 'Help innovators develop farming tools and practices that build resilience to climate pressure.', 'about', 'Focus Area 1 Description', 'textarea'),
('about_bottle1_icon', 'fa-temperature-arrow-down', 'about', 'Focus Area 1 Icon', 'text'),
('about_bottle2_title', 'Better Market Connections', 'about', 'Focus Area 2 Title', 'text'),
('about_bottle2_desc', 'Connect growers and ventures with transparent routes to buyers, suppliers, and partners.', 'about', 'Focus Area 2 Description', 'textarea'),
('about_bottle2_icon', 'fa-mobile-screen', 'about', 'Focus Area 2 Icon', 'text'),
('about_bottle3_title', 'Research into Real Solutions', 'about', 'Focus Area 3 Title', 'text'),
('about_bottle3_desc', 'Bring scientific knowledge into the field through testing, collaboration, and product development.', 'about', 'Focus Area 3 Description', 'textarea'),
('about_bottle3_icon', 'fa-satellite-dish', 'about', 'Focus Area 3 Icon', 'text'),
('about_bottle4_title', 'Inclusive Finance & Growth', 'about', 'Focus Area 4 Title', 'text'),
('about_bottle4_desc', 'Improve access to suitable capital and business support for diverse agricultural founders.', 'about', 'Focus Area 4 Description', 'textarea'),
('about_bottle4_icon', 'fa-credit-card', 'about', 'Focus Area 4 Icon', 'text'),
('about_flywheel_badge', 'How We Work', 'about', 'Flywheel Badge', 'text'),
('about_flywheel_title', 'From local insight to lasting impact', 'about', 'Flywheel Title', 'text'),
('about_flywheel1_title', 'Grassroots Scouting & Problem Discovery', 'about', 'Flywheel Step 1 Title', 'text'),
('about_flywheel1_desc', 'We work with agricultural universities and rural extension officers to identify pain-points directly from farm gates.', 'about', 'Flywheel Step 1 Description', 'textarea'),
('about_flywheel2_title', 'Living Farmland Validation', 'about', 'Flywheel Step 2 Title', 'text'),
('about_flywheel2_desc', 'Startups test prototypes on our 150+ hectares of living testbeds before scaling commercially.', 'about', 'Flywheel Step 2 Description', 'textarea'),
('about_flywheel3_title', 'Blended Capital Syndication', 'about', 'Flywheel Step 3 Title', 'text'),
('about_flywheel3_desc', 'We pair philanthropic grant de-risking with commercial equity from angel syndicates and venture funds.', 'about', 'Flywheel Step 3 Description', 'textarea'),
('about_flywheel4_title', 'Cross-Border Market Expansion', 'about', 'Flywheel Step 4 Title', 'text'),
('about_flywheel4_desc', 'Validated ventures receive commercial bridge advisory to expand across India, Nepal, Kenya, and Vietnam.', 'about', 'Flywheel Step 4 Description', 'textarea'),
('about_pillars_badge', 'Our Contribution', 'about', 'Pillars Badge', 'text'),
('about_pillars_title', 'Growing a more resilient agricultural future', 'about', 'Pillars Title', 'text'),
('about_pillars_subtitle', 'We focus on the partnerships and practical changes that help agriculture thrive.', 'about', 'Pillars Subtitle', 'textarea'),
('about_pillar1_title', 'Climate Resilience', 'about', 'Contribution 1 Title', 'text'),
('about_pillar1_desc', 'Support solutions that help farming communities adapt to changing weather and environmental pressures.', 'about', 'Contribution 1 Description', 'textarea'),
('about_pillar1_icon', 'fa-dna', 'about', 'Contribution 1 Icon', 'text'),
('about_pillar2_title', 'Inclusive Opportunity', 'about', 'Contribution 2 Title', 'text'),
('about_pillar2_desc', 'Open doors for women, young people, researchers, and rural founders to shape the future of agriculture.', 'about', 'Contribution 2 Description', 'textarea'),
('about_pillar2_icon', 'fa-sack-dollar', 'about', 'Contribution 2 Icon', 'text'),
('about_pillar3_title', 'Research-Led Innovation', 'about', 'Contribution 3 Title', 'text'),
('about_pillar3_desc', 'Build practical bridges between research institutions, entrepreneurs, and the communities they serve.', 'about', 'Contribution 3 Description', 'textarea'),
('about_pillar3_icon', 'fa-wheat-awn-circle-exclamation', 'about', 'Contribution 3 Icon', 'text'),
('about_pillar4_title', 'Stronger Partnerships', 'about', 'Contribution 4 Title', 'text'),
('about_pillar4_desc', 'Connect local and international partners to share expertise, test solutions, and scale meaningful impact.', 'about', 'Contribution 4 Description', 'textarea'),
('about_pillar4_icon', 'fa-globe', 'about', 'Contribution 4 Icon', 'text'),
('about_team_badge', 'Meet Our Team', 'about', 'Team Badge', 'text'),
('about_team_title', 'People growing change together', 'about', 'Team Title', 'text'),
('about_team_subtitle', 'A team bringing together agricultural knowledge, entrepreneurship, and a commitment to inclusive growth.', 'about', 'Team Subtitle', 'textarea'),
('about_leader1_name', 'Dr. Rafiqul Alam', 'about', 'Leader 1 Name', 'text'),
('about_leader1_role', 'Executive Director & Co-Founder', 'about', 'Leader 1 Role', 'text'),
('about_leader1_initials', 'RA', 'about', 'Leader 1 Initials', 'text'),
('about_leader1_bio', 'Former Senior Advisor, FAO & Bangladesh Agricultural Research Council (BARC).', 'about', 'Leader 1 Bio', 'textarea'),
('about_leader2_name', 'Syeda Zarin Tasnim', 'about', 'Leader 2 Name', 'text'),
('about_leader2_role', 'Head of Venture Acceleration', 'about', 'Leader 2 Role', 'text'),
('about_leader2_initials', 'SZ', 'about', 'Leader 2 Initials', 'text'),
('about_leader2_bio', 'Ex-Venture Partner at regional Seed VC; led 20+ emerging market startup investments.', 'about', 'Leader 2 Bio', 'textarea'),
('about_leader3_name', 'Mahmudul Karim, PhD', 'about', 'Leader 3 Name', 'text'),
('about_leader3_role', 'Chief Agronomy Scientist', 'about', 'Leader 3 Role', 'text'),
('about_leader3_initials', 'MK', 'about', 'Leader 3 Initials', 'text'),
('about_leader3_bio', 'Professor of Soil Genomics, BAU Mymensingh; specialist in saline-tolerant cultivars.', 'about', 'Leader 3 Bio', 'textarea'),
('about_leader4_name', 'Annelies de Lange', 'about', 'Leader 4 Name', 'text'),
('about_leader4_role', 'Global Alliances & ESG Advisor', 'about', 'Leader 4 Role', 'text'),
('about_leader4_initials', 'AL', 'about', 'Leader 4 Initials', 'text'),
('about_leader4_bio', 'Wageningen Agri-Advisory; leading Dutch-Bangladesh sustainable greenhouse initiatives.', 'about', 'Leader 4 Bio', 'textarea'),
('about_programs_badge', 'Our Programmes', 'about', 'Programmes Badge', 'text'),
('about_programs_title', 'Support for every stage of growth', 'about', 'Programmes Title', 'text'),
('about_programs_desc', 'Explore the programmes that help founders and researchers turn promising ideas into real-world impact.', 'about', 'Programmes Description', 'textarea')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);

-- Dynamic Accelerator Programs
INSERT INTO `programs` 
(`title`, `stage_tag`, `duration`, `funding_text`, `field_access`, `description`, `eligibility`, `benefits`, `application_steps`, `intake_date`, `deadline`, `icon`, `badge_status`, `status`, `sort_order`)
VALUES
('AgriTech Ignite Accelerator', 'Pre-Seed Stage • 16-Week Structured Sprint', '16 Weeks (Hybrid: Dhaka & Field Labs)', '$35,000 – $50,000 Pre-Seed SAFE', 'Guaranteed Farmland Pilot in Bogura', 'Designed for early-stage founders with an MVP, prototype, or validated proof-of-concept. Focuses on field experimentation, smallholder user feedback, unit economics, and initial institutional capital readiness.', 'Early-stage teams with an MVP, prototype, or validated proof of concept in agriculture or food systems.', 'Field experimentation, farmer feedback, venture-building support, and catalytic pre-seed funding consideration.', 'Submit an application through the contact form.\nShortlisted teams are invited to an interview.\nSelected founders receive cohort and pilot details.', NULL, NULL, 'fa-seedling', 'Applications Open', 'Active', 1),
('HarvestScale Growth Program', 'Seed to Series A • 6-Month Scale Sprint', '6 Months Bespoke Advisory', 'Up to $250,000 Co-Investment Syndicate', 'Direct PRAN, ACI, BRAC Integration', 'Engineered for startups with proven product-market fit and commercial revenue. Focuses on multi-district distribution scaling, corporate off-take contracts, supply-chain automation, and international venture capital syndication.', 'Agricultural ventures with proven product-market fit and active commercial revenue.', 'Growth advisory, multi-district distribution planning, corporate introductions, and co-investment consideration.', 'Submit a company profile and growth priorities.\nThe team reviews commercial traction and scale readiness.\nSelected ventures are invited to a partner discussion.', NULL, NULL, 'fa-chart-line', 'Rolling Review', 'Active', 2),
('ClimateSmart Bio-Residency', 'Deep-Tech Science • 12-Month Academic & Lab Residency', '12 Months Residency', 'Research Commercialization Grant', 'BAU Genomics & Wageningen Peer Support', 'Translating frontier agronomy breakthroughs (saline-tolerant genetics, mycorrhizal bio-fertilizers, and microbial pest management) from university research labs into commercially viable startup spin-offs.', 'Research teams and science-led founders with an agricultural technology ready for validation or commercialization.', 'Research commercialization guidance, technical mentorship, and access to academic and field-testing partners.', 'Submit a research or venture summary.\nThe team reviews technical readiness and commercialization potential.\nShortlisted applicants discuss a tailored residency plan.', NULL, NULL, 'fa-dna', 'Selective Cohort', 'Active', 3),
('Women in AgriTech Fellowship', 'Inclusion & Leadership • 6-Month Catalytic Track', '6-Month Leadership Track', '$15,000 Equity-Free Innovation Grant', 'Direct Linkage to 50+ Women Co-ops', 'Empowering female founders, agribusiness operators, and rural cooperative organizers. Features dedicated non-dilutive catalytic grants, executive female mentor matching, and distributor network onboarding.', 'Women founders, agribusiness leaders, and rural cooperative organizers building agriculture-related ventures.', 'Leadership mentorship, founder support, grant consideration, and connections to women-led cooperatives.', 'Submit a founder profile and venture summary.\nThe team reviews the application and inclusion impact.\nShortlisted applicants are invited to a conversation.', NULL, NULL, 'fa-venus', 'Grant Funded', 'Active', 4)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Dynamic Core Offerings
INSERT INTO `offerings`
(`title`, `category`, `badge`, `icon`, `description`, `features`, `button_text`, `button_url`, `sort_order`, `status`)
VALUES
('Empirical Living Farmland Testbeds', 'field', 'Testbeds', 'fa-wheat-awn', 'Over 500+ dedicated acreage in Bogura (vegetable clusters), Rajshahi (drought/Barind), and Khulna (coastal saline delta) equipped with real smallholder farmer co-ops.', 'On-site IoT telemetry stations & weather radar\nMulti-spectral drone corridor approvals\nCohorts of 200+ participatory farmers', 'Request Farmland Access →', 'contact.php?category=Entrepreneur', 1, 'Active'),
('Catalytic Capital & Seed Syndication', 'capital', 'Venture Capital', 'fa-sack-dollar', 'Direct pre-seed SAFE capital injections and coordinated syndicate matching with top-tier angel investors and institutional venture capital across Asia & Europe.', '$35k - $50k Founder-Friendly SAFE terms\nDemo Day showcase to 60+ global funds\nNon-dilutive grant application matching', 'Explore Capital Syndicates →', 'contact.php?category=Investor', 2, 'Active'),
('Corporate Off-Take & Procurement', 'commercial', 'Enterprise', 'fa-truck-ramp-box', 'Pre-structured pilot integrations with Bangladesh’s premier agribusiness conglomerates (PRAN-RFL, ACI Agribusiness, Square Foods, BRAC Enterprises).', 'Guaranteed pilot off-take commercial contracts\nNationwide retail & rural dealer network access\nStrategic corporate venture co-investment', 'Corporate Partnership Inquiry →', 'contact.php?category=Support%20Organisation', 3, 'Active'),
('Hardware & Agronomy Sensor Workshop', 'tech', 'Deep-Tech', 'fa-microchip', 'Dedicated lab facilities in Gulshan for rapid hardware iteration: SMD soldering, LoRaWAN gateways, 3D casing prototyping, and IP67 weather-proofing.', 'Multi-sensor calibration benches (NPK, soil pH)\nLow-power micro-controller inventory\nCloud API telemetry test harness', 'Book Prototyping Bench →', 'contact.php?category=Entrepreneur', 4, 'Active'),
('Biosafety & Regulatory Sandbox', 'regulatory', 'Compliance', 'fa-stamp', 'Navigating agricultural approvals in South Asia can take years. Our institutional sandbox fast-tracks phytosanitary, seed registration, and bio-fertilizer certifications.', 'Direct liaison with DAE, BARC & BARI\nStandardized bio-safety & toxicity validation\nIntellectual Property & patent filings clinic', 'Consult Regulatory Desk →', 'contact.php?category=Mentor', 5, 'Active'),
('Decentralized Solar Cold Storage', 'field', 'Infrastructure', 'fa-snowflake', 'Testing and scaling micro-cold room solutions at farm-gate collection centers to tackle the 30-35% post-harvest spoilage crisis across perishables.', 'Solar thermal & phase-change cooling tests\nFirst-mile aggregation logistics algorithms\nExport-grade packaging & ripening chambers', 'Test Cold Storage Unit →', 'contact.php?category=Entrepreneur', 6, 'Active')
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- Dynamic Network Partners
INSERT INTO `network_partners`
(`name`, `category`, `badge`, `location`, `tagline`, `description`, `icon`, `meta_label`, `link_text`, `link_url`, `sort_order`, `status`)
VALUES
('KrishiSense IoT', 'founder', 'Portfolio Startup', 'Bogura & Dhaka', 'Precision Soil & Irrigation Tech', 'Deployed solar IoT sensors across 4,200 acres in Bogura and Rajshahi, reducing smallholder nitrogen fertilizer overuse by 28% and water waste by 35%.', 'fa-seedling', 'Cohort 02 Alum', 'Connect →', 'contact.php?category=Entrepreneur', 1, 'Active'),
('Bengal Delta Capital', 'investor', 'Syndicate Partner', 'Dhaka & Singapore', 'Seed & Series A Venture Fund', 'A $20M early-stage fund backing climate-smart agriculture, digital input distribution marketplaces, and cold chain logistics across Bangladesh.', 'fa-landmark', 'Co-Investment Lead', 'Syndicate Deals →', 'contact.php?category=Investor', 2, 'Active'),
('BAU Research Institute', 'academic', 'Research Anchor', 'Mymensingh', 'Agronomy & Soil Sciences', 'Collaborating on academic lab commercialization, saline-tolerant rice germplasm trials, and doctoral mentor residencies for deep-tech agri founders.', 'fa-microscope', 'Founding Science Partner', 'Academic R&D →', 'contact.php?category=Mentor', 3, 'Active'),
('PRAN-RFL Agro', 'corporate', 'Corporate Partner', 'Nationwide', 'Processing & Rural Procurement', 'Providing our accelerated startups with contracted corporate off-take agreements, raw produce sourcing channels, and nationwide distribution integration.', 'fa-truck-fast', 'Off-Take Offerer', 'Partner Terms →', 'contact.php?category=Support%20Organisation', 4, 'Active'),
('Wageningen Agri Partners', 'academic', 'Global Knowledge', 'Netherlands', 'Controlled Environment & Post-Harvest', 'Global knowledge exchange bringing Dutch protected greenhouse engineering and biological pest management to Bangladesh horticulture clusters.', 'fa-dna', 'Bilateral Knowledge Link', 'Exchange Info →', 'contact.php?category=Support%20Organisation', 5, 'Active'),
('Startup Bangladesh Ltd.', 'impact', 'Sovereign VC', 'Agargaon, Dhaka', 'ICT Division Sovereign Fund', 'Co-sponsoring catalytic seed rounds and providing regulatory sandboxing for digital financial inclusion and drone spray licensing in agriculture.', 'fa-building-columns', 'Policy & Co-Investment', 'Government Grants →', 'contact.php?category=Support%20Organisation', 6, 'Active')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- Sample Submissions
INSERT INTO `hub_submissions` 
(`full_name`, `email`, `phone`, `organization`, `category`, `sub_interest`, `pitch_url`, `message`, `status`, `created_at`) 
VALUES
('Tanvir Ahmed', 'tanvir.ahmed@krishisense.bd', '+880 1712-345678', 'KrishiSense IoT Ltd.', 'Entrepreneur', 'AgriTech Ignite Accelerator', 'https://pitch.krishisense.bd/deck.pdf', 'We have developed a solar-powered soil moisture and automated drip irrigation sensor for rice and potato farmers in Bogura and Rajshahi. Looking for pre-seed acceleration and mentorship.', 'Under Review', NOW() - INTERVAL 2 DAY),
('Farhana Rahman', 'f.rahman@bengalventures.vc', '+880 1819-876543', 'Bengal Delta Capital', 'Investor', 'Syndicate Deal Flow', 'https://bengalventures.vc', 'Interested in joining your angel syndicate and co-investing in Series Seed AgriTech ventures with strong rural distribution and climate resilience models.', 'Shortlisted', NOW() - INTERVAL 1 DAY),
('Dr. Michael Jansen', 'm.jansen@agroinnovate-nl.org', '+31 20 555 0192', 'Wageningen Agro Partners', 'Support Organisation', 'Institutional Partnership', 'https://agroinnovate-nl.org', 'We are looking to collaborate with NextGen Farming Incubation Hub to deploy Dutch greenhouse precision tech trials across Mymensingh horticulture clusters.', 'Contacted', NOW() - INTERVAL 5 HOUR),
('Prof. A. S. M. Kamal', 'asm.kamal@bau.edu.bd', '+880 1911-223344', 'Bangladesh Agricultural University', 'Mentor', 'Ag-Bio Mentor Residency', 'https://bau.edu.bd/faculty/kamal', 'Offering 20+ years of domain expertise in drought-resistant seed genomics and organic bio-fertilizer scaling to mentor early-stage cohort founders.', 'New', NOW() - INTERVAL 30 MINUTE);

INSERT INTO `site_settings` (`setting_key`, `setting_value`, `setting_group`, `label`, `field_type`)
VALUES ('default_content_seeded', '1', 'system', 'Initial content seeded', 'text')
ON DUPLICATE KEY UPDATE `setting_value` = VALUES(`setting_value`);


