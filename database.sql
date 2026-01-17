-- Elevate HR Consultancy Database Schema
-- Created: 2026-01-08

CREATE DATABASE IF NOT EXISTS elevate_hr CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE elevate_hr;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS admin_users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    last_login TIMESTAMP NULL,
    INDEX idx_username (username)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default admin (password: admin123 - CHANGE THIS!)
INSERT INTO admin_users (username, password, email) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'info@elevatehrservices.com');

-- Home Page Content
CREATE TABLE IF NOT EXISTS home_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    hero_title VARCHAR(255) NOT NULL DEFAULT 'Elevating Your HR Excellence',
    hero_subtitle TEXT,
    hero_image VARCHAR(255) DEFAULT 'hero-default.jpg',
    section_trust_title VARCHAR(255) DEFAULT 'Why Choose Elevate HR',
    section_trust_content TEXT,
    cta_primary_text VARCHAR(100) DEFAULT 'Get Started',
    cta_primary_link VARCHAR(255) DEFAULT '/contact',
    cta_secondary_text VARCHAR(100) DEFAULT 'Our Services',
    cta_secondary_link VARCHAR(255) DEFAULT '/services',
    meta_title VARCHAR(255) DEFAULT 'Elevate HR Consultancy LLP - Professional HR Solutions',
    meta_description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default home content
INSERT INTO home_content (hero_title, hero_subtitle, section_trust_content, meta_description) VALUES 
(
    'Elevating Your HR Excellence',
    'Strategic HR Solutions for Modern Businesses',
    'With years of expertise in HR consultancy, we deliver tailored solutions that drive organizational growth and employee satisfaction.',
    'Elevate HR Consultancy LLP provides professional HR consulting, recruitment, and manpower solutions to businesses across industries.'
);

-- About Page Content
CREATE TABLE IF NOT EXISTS about_content (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_title VARCHAR(255) NOT NULL DEFAULT 'About Us',
    company_overview TEXT,
    vision TEXT,
    mission TEXT,
    why_choose_us TEXT,
    years_experience INT DEFAULT 0,
    clients_served INT DEFAULT 0,
    meta_title VARCHAR(255),
    meta_description TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default about content
INSERT INTO about_content (company_overview, vision, mission, why_choose_us, years_experience, clients_served, meta_title, meta_description) VALUES 
(
    'Elevate HR Consultancy LLP is a leading HR solutions provider, specializing in strategic HR consulting, recruitment, and manpower services. We partner with businesses to build high-performing teams and create sustainable HR frameworks.',
    'To be the most trusted HR partner for businesses seeking excellence in talent management and organizational development.',
    'We empower organizations through innovative HR solutions, ethical practices, and a commitment to delivering measurable results.',
    'Our team combines industry expertise with a client-first approach. We understand the unique challenges businesses face and provide customized solutions that align with your goals.',
    5,
    150,
    'About Elevate HR Consultancy LLP - Our Story & Mission',
    'Learn about Elevate HR Consultancy LLP, our vision, mission, and commitment to delivering exceptional HR solutions for businesses.'
);

-- Services Table
CREATE TABLE IF NOT EXISTS services (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    short_description TEXT,
    full_description TEXT,
    icon VARCHAR(255),
    image VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (slug),
    INDEX idx_active (is_active)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default services
INSERT INTO services (title, slug, short_description, full_description, icon, display_order) VALUES 
(
    'HR Consultancy',
    'hr-consultancy',
    'Strategic HR guidance to optimize your workforce and organizational structure.',
    'Our HR consultancy services help businesses develop robust HR frameworks, implement best practices, and navigate complex employment regulations. We provide expert guidance on organizational design, performance management, and employee engagement strategies.',
    'icon-consultancy.svg',
    1
),
(
    'Manpower & Staffing Solutions',
    'manpower-staffing',
    'Reliable staffing solutions tailored to your business needs.',
    'We provide flexible manpower solutions including temporary staffing, contract hiring, and permanent placements. Our extensive network and rigorous screening process ensure you get the right talent at the right time.',
    'icon-staffing.svg',
    2
),
(
    'Recruitment & Talent Acquisition',
    'recruitment-talent-acquisition',
    'End-to-end recruitment services to build your dream team.',
    'From sourcing to onboarding, we manage the entire recruitment lifecycle. Our data-driven approach and industry expertise help you attract, assess, and hire top talent efficiently.',
    'icon-recruitment.svg',
    3
),
(
    'HR Compliance & Policy Support',
    'hr-compliance-policy',
    'Ensure regulatory compliance and develop comprehensive HR policies.',
    'Stay compliant with labor laws and regulations. We help you develop, implement, and maintain HR policies that protect your business while fostering a positive workplace culture.',
    'icon-compliance.svg',
    4
);

-- Industries Table
CREATE TABLE IF NOT EXISTS industries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    description TEXT,
    icon VARCHAR(255),
    display_order INT DEFAULT 0,
    is_active TINYINT(1) DEFAULT 1,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_slug (slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default industries
INSERT INTO industries (name, slug, description, icon, display_order) VALUES 
('IT & Technology', 'it-technology', 'Specialized HR solutions for tech companies and startups.', 'icon-it.svg', 1),
('Manufacturing', 'manufacturing', 'Workforce management for manufacturing and industrial sectors.', 'icon-manufacturing.svg', 2),
('Healthcare', 'healthcare', 'Healthcare staffing and compliance expertise.', 'icon-healthcare.svg', 3),
('Retail & FMCG', 'retail-fmcg', 'Scalable staffing solutions for retail and consumer goods.', 'icon-retail.svg', 4),
('Corporate & Startups', 'corporate-startups', 'Flexible HR support for growing businesses.', 'icon-corporate.svg', 5);

-- Contact Information
CREATE TABLE IF NOT EXISTS contact_info (
    id INT AUTO_INCREMENT PRIMARY KEY,
    company_name VARCHAR(255) NOT NULL DEFAULT 'Elevate HR Consultancy LLP',
    email VARCHAR(100) NOT NULL DEFAULT 'info@elevatehrservices.com',
    phone VARCHAR(50),
    address TEXT,
    map_embed_code TEXT,
    working_hours VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default contact info
INSERT INTO contact_info (company_name, email, address, working_hours) VALUES 
(
    'Elevate HR Consultancy LLP',
    'info@elevatehrservices.com',
    'Elevate HR Consultancy LLP\n[Full Address to be Updated]',
    'Monday - Friday: 9:00 AM - 6:00 PM'
);

-- Contact Form Submissions
CREATE TABLE IF NOT EXISTS contact_submissions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(100) NOT NULL,
    phone VARCHAR(50),
    subject VARCHAR(255),
    message TEXT NOT NULL,
    ip_address VARCHAR(45),
    user_agent TEXT,
    is_read TINYINT(1) DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_created (created_at),
    INDEX idx_read (is_read)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- SEO Settings (Global)
CREATE TABLE IF NOT EXISTS seo_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    page_slug VARCHAR(100) NOT NULL UNIQUE,
    meta_title VARCHAR(255),
    meta_description TEXT,
    meta_keywords TEXT,
    og_title VARCHAR(255),
    og_description TEXT,
    og_image VARCHAR(255),
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_slug (page_slug)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default SEO settings
INSERT INTO seo_settings (page_slug, meta_title, meta_description) VALUES 
('home', 'Elevate HR Consultancy LLP - Professional HR Solutions & Recruitment', 'Leading HR consultancy providing strategic HR solutions, recruitment, and manpower services to businesses across industries.'),
('about', 'About Us - Elevate HR Consultancy LLP', 'Learn about our vision, mission, and commitment to delivering exceptional HR solutions for businesses.'),
('services', 'Our Services - HR Consultancy & Staffing Solutions', 'Explore our comprehensive HR services including consultancy, recruitment, manpower solutions, and compliance support.'),
('industries', 'Industries We Serve - Elevate HR Consultancy', 'We provide specialized HR solutions across IT, Manufacturing, Healthcare, Retail, and Corporate sectors.'),
('contact', 'Contact Us - Elevate HR Consultancy LLP', 'Get in touch with our HR experts. We\'re here to help you build a better workforce.');

-- Site Settings
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(100) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_key (setting_key)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insert default site settings
INSERT INTO site_settings (setting_key, setting_value) VALUES 
('site_name', 'Elevate HR Consultancy LLP'),
('site_tagline', 'Strategic HR Solutions for Modern Businesses'),
('site_logo', 'logo.png'),
('site_favicon', 'favicon.ico'),
('google_analytics', ''),
('enable_maintenance', '0');
