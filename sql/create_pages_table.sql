-- Pages Table
CREATE TABLE IF NOT EXISTS pages (
    id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    slug VARCHAR(255) NOT NULL UNIQUE,
    content LONGTEXT,
    section ENUM('Product', 'Company', 'Legal', 'None') DEFAULT 'None',
    meta_title VARCHAR(255),
    meta_description TEXT,
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Footer Pages
INSERT INTO pages (title, slug, content, section, display_order) VALUES 
('Facebook Ads', 'facebook-ads', '<h1>Facebook Ads</h1><p>Content for Facebook Ads spy tool...</p>', 'Product', 1),
('TikTok Trends', 'tiktok-trends', '<h1>TikTok Trends</h1><p>Content for TikTok Trends spy tool...</p>', 'Product', 2),
('Instagram Insights', 'instagram-insights', '<h1>Instagram Insights</h1><p>Content for Instagram Insights spy tool...</p>', 'Product', 3),
('About Us', 'about-us', '<h1>About Us</h1><p>Learn more about AdsSpy...</p>', 'Company', 1),
('Privacy Policy', 'privacy-policy', '<h1>Privacy Policy</h1><p>Our commitment to your privacy...</p>', 'Company', 2),
('Terms of Service', 'terms', '<h1>Terms of Service</h1><p>Rules for using AdsSpy...</p>', 'Company', 3);
