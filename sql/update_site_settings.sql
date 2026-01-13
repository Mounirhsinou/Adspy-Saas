-- Add/Update Site Settings
INSERT INTO site_settings (setting_key, setting_value) VALUES 
('site_logo', ''),
('site_favicon', ''),
('contact_email', 'contact@adspy.com'),
('support_email', 'support@adspy.com'),
('default_language', 'English'),
('timezone', 'UTC'),
('footer_copyright', '© 2026 AdsSpy. All rights reserved.'),
('global_meta_title', 'AdsSpy - Most Advanced Ads Spy Tool'),
('global_meta_description', 'Spy on top performing ads across Facebook, TikTok, and Instagram.'),
('og_image', ''),
('robots_enabled', '1'),
('sitemap_enabled', '1'),
('registration_enabled', '1'),
('free_plan_enabled', '1')
ON DUPLICATE KEY UPDATE setting_value = VALUES(setting_value);
