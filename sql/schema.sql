CREATE DATABASE IF NOT EXISTS adspy_db;
USE adspy_db;

-- Admin Users Table
CREATE TABLE IF NOT EXISTS users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'editor') DEFAULT 'admin',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- API Keys Table
CREATE TABLE IF NOT EXISTS api_keys (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform ENUM('facebook', 'tiktok', 'instagram') NOT NULL,
    key_name VARCHAR(100) NOT NULL,
    api_token TEXT NOT NULL,
    status ENUM('active', 'inactive', 'rate_limited') DEFAULT 'active',
    last_sync TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Blog Posts Table
CREATE TABLE IF NOT EXISTS blog_posts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content TEXT NOT NULL,
    excerpt TEXT,
    featured_image VARCHAR(255),
    meta_title VARCHAR(255),
    meta_description TEXT,
    keywords VARCHAR(255),
    status ENUM('draft', 'published') DEFAULT 'draft',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Site Settings
CREATE TABLE IF NOT EXISTS site_settings (
    id INT AUTO_INCREMENT PRIMARY KEY,
    setting_key VARCHAR(50) NOT NULL UNIQUE,
    setting_value TEXT,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Admin (username: admin, password: admin123)
INSERT INTO users (username, email, password, role) 
VALUES ('admin', 'admin@adspy.com', '$2y$10$VzgaFohM/6oU7USmPKKaneMI4Xq6jJxAGZFKqGjKCAveNtDxVoG4G', 'admin');

-- Insert Initial Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES 
('preview_limit', '10'),
('fb_enabled', '1'),
('tiktok_enabled', '1'),
('ig_enabled', '1'),
('site_name', 'AdsSpy'),
('site_description', 'The ultimate Ads Spy tool for Facebook, TikTok, and Instagram.');

-- Pricing Plans Table
CREATE TABLE IF NOT EXISTS pricing_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_monthly DECIMAL(10, 2) NOT NULL,
    price_yearly DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT '$',
    features TEXT NOT NULL, -- Comma-separated or JSON features
    button_text VARCHAR(50) DEFAULT 'Get Started',
    is_popular BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Plans
INSERT INTO pricing_plans (name, price_monthly, price_yearly, features, is_popular) VALUES 
('Starter', 29.00, 290.00, '10,000 Ad Fetches,Basic Filters,3 Platforms,Email Support', FALSE),
('Pro', 79.00, 790.00, 'Unlimited Ad Fetches,Advanced AI Filters,All Platforms,24/7 Priority Support,Chrome Extension', TRUE),
('Enterprise', 199.00, 1990.00, 'Custom API Access,Bulk Data Export,Team Management,Dedicated Account Manager,White-label Options', FALSE);

-- Ads Table
CREATE TABLE IF NOT EXISTS ads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    platform ENUM('facebook', 'tiktok', 'instagram') NOT NULL,
    advertiser_name VARCHAR(255) NOT NULL,
    text_snippet TEXT,
    media_url VARCHAR(255),
    cta_text VARCHAR(50),
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Sample Ads
INSERT INTO ads (platform, advertiser_name, text_snippet, status) VALUES 
('facebook', 'EcoFlow', 'Save 30% on our latest portable power stations. Limited time offer!', 'active'),
('tiktok', 'GlowSkin', 'The viral skincare routine everyone is talking about ✨ #skincare #beauty', 'active'),
('instagram', 'FitTrack', 'Transform your fitness journey with our AI-powered app. Start your free trial today.', 'active'),
('facebook', 'MagicMug', 'The perfect gift for coffee lovers. Changes color with heat!', 'active'),
('tiktok', 'QuickChef', 'Meal prep in under 10 minutes with our innovative gadgets.', 'active'),
('instagram', 'UrbanStyles', 'New summer collection just landed. Get 20% off your first order.', 'active'),
('facebook', 'PetPal', 'Keep your pets happy and healthy with our premium organic treats.', 'active'),
('tiktok', 'TechNova', 'Upgrade your setup with the world\'s thinnest laptop. #tech #unboxing', 'active'),
('instagram', 'LuxeTravel', 'Explore the world\'s most beautiful destinations. Book your dream vacation now.', 'active'),
('facebook', 'HomeHero', 'Smart home security at your fingertips. Easy installation, total peace of mind.', 'active');

