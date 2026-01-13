CREATE TABLE IF NOT EXISTS footer_bottom_links (
    id INT AUTO_INCREMENT PRIMARY KEY,
    link_text VARCHAR(100) NOT NULL,
    link_url VARCHAR(255) NOT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    display_order INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

-- Insert Default Links (Corrected column count)
INSERT INTO footer_bottom_links (link_text, link_url, display_order) VALUES 
('Support', '#', 1),
('Privacy Policy', 'http://localhost/adspy/public/pages/show/privacy-policy', 2),
('Terms of Service', 'http://localhost/adspy/public/pages/show/terms-of-service', 3);
