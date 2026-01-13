USE adspy_db;

CREATE TABLE IF NOT EXISTS pricing_plans (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    price_monthly DECIMAL(10, 2) NOT NULL,
    price_yearly DECIMAL(10, 2) NOT NULL,
    currency VARCHAR(10) DEFAULT '$',
    features TEXT NOT NULL,
    button_text VARCHAR(50) DEFAULT 'Get Started',
    is_popular BOOLEAN DEFAULT FALSE,
    status ENUM('active', 'inactive') DEFAULT 'active',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

INSERT INTO pricing_plans (name, price_monthly, price_yearly, features, is_popular) VALUES 
('Starter', 29.00, 290.00, '10,000 Ad Fetches,Basic Filters,3 Platforms,Email Support', FALSE),
('Pro', 79.00, 790.00, 'Unlimited Ad Fetches,Advanced AI Filters,All Platforms,24/7 Priority Support,Chrome Extension', TRUE),
('Enterprise', 199.00, 1990.00, 'Custom API Access,Bulk Data Export,Team Management,Dedicated Account Manager,White-label Options', FALSE);
