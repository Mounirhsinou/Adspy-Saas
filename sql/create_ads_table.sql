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
