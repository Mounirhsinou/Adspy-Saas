-- Update User Roles and add Plan associations
ALTER TABLE users MODIFY COLUMN role ENUM('admin', 'editor', 'user') DEFAULT 'user';
ALTER TABLE users ADD COLUMN plan_id INT DEFAULT NULL AFTER role;
ALTER TABLE users ADD COLUMN status ENUM('active', 'suspended') DEFAULT 'active' AFTER plan_id;
ALTER TABLE users ADD COLUMN last_login TIMESTAMP NULL DEFAULT NULL AFTER status;
ALTER TABLE users ADD CONSTRAINT fk_user_plan FOREIGN KEY (plan_id) REFERENCES pricing_plans(id);

-- Update existing admin role if needed (though it should remain admin)
UPDATE users SET role = 'admin' WHERE username = 'admin';
