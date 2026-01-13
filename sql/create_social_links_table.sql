-- Social Links Table
CREATE TABLE IF NOT EXISTS social_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(50) NOT NULL,
    icon_class VARCHAR(100) NOT NULL,
    url VARCHAR(255) DEFAULT '#',
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Insert Default Social Links
INSERT INTO social_links (name, icon_class, url, display_order) VALUES 
('Facebook', 'fab fa-facebook', 'https://facebook.com', 1),
('Twitter', 'fab fa-twitter', 'https://twitter.com', 2),
('Instagram', 'fab fa-instagram', 'https://instagram.com', 3),
('LinkedIn', 'fab fa-linkedin', 'https://linkedin.com', 4),
('TikTok', 'fab fa-tiktok', 'https://tiktok.com', 5);
