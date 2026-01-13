-- Add 2FA columns to users table
ALTER TABLE users 
ADD COLUMN two_factor_secret VARCHAR(255) NULL COMMENT 'Google Authenticator secret key',
ADD COLUMN two_factor_enabled TINYINT(1) DEFAULT 0 COMMENT '1 if 2FA is enabled',
ADD COLUMN two_factor_recovery_codes TEXT NULL COMMENT 'JSON array of hashed recovery codes';
