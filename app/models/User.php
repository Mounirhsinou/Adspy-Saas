<?php
class User
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function register($data)
    {
        $this->db->query('INSERT INTO users (username, email, password, role, plan_id, status, trial_ends_at, billing_cycle, plan_status) VALUES (:username, :email, :password, :role, :plan_id, :status, :trial_ends_at, :billing_cycle, :plan_status)');
        $this->db->bind(':username', $data['username']);
        $this->db->bind(':email', $data['email']);
        $this->db->bind(':password', $data['password']);
        $this->db->bind(':role', 'user');
        $this->db->bind(':plan_id', $data['plan_id'] ?? null);
        $this->db->bind(':status', 'active');
        $this->db->bind(':trial_ends_at', $data['trial_ends_at'] ?? null);
        $this->db->bind(':billing_cycle', $data['billing_cycle'] ?? 1);
        $this->db->bind(':plan_status', $data['plan_status'] ?? 'active');

        if ($this->db->execute()) {
            return $this->db->lastInsertId();
        } else {
            return false;
        }
    }

    // Login User
    public function login($username, $password)
    {
        $this->db->query('SELECT * FROM users WHERE username = :username OR email = :username');
        $this->db->bind(':username', $username);

        $row = $this->db->single();

        if ($row) {
            $hashed_password = $row->password;
            if (password_verify($password, $hashed_password)) {
                $this->updateLastLogin($row->id);
                return $row;
            } else {
                return false;
            }
        } else {
            return false;
        }
    }

    // Update Last Login
    public function updateLastLogin($userId)
    {
        $this->db->query('UPDATE users SET last_login = CURRENT_TIMESTAMP WHERE id = :id');
        $this->db->bind(':id', $userId);
        return $this->db->execute();
    }

    // Find user by username
    public function findUserByUsername($username)
    {
        $this->db->query('SELECT * FROM users WHERE username = :username');
        $this->db->bind(':username', $username);

        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    // Find user by email
    public function findUserByEmail($email)
    {
        $this->db->query('SELECT * FROM users WHERE email = :email');
        $this->db->bind(':email', $email);

        $row = $this->db->single();

        if ($this->db->rowCount() > 0) {
            return true;
        } else {
            return false;
        }
    }

    // Get User by ID with Plan Info
    public function getUserById($id)
    {
        $this->db->query('SELECT users.*, pricing_plans.name as plan_name, pricing_plans.features, pricing_plans.price_monthly 
                          FROM users 
                          LEFT JOIN pricing_plans ON users.plan_id = pricing_plans.id 
                          WHERE users.id = :id');
        $this->db->bind(':id', $id);

        return $this->db->single();
    }
    // Get All Users (for Admin) - EXCLUDES SYSTEM ADMINS
    public function getUsers()
    {
        $this->db->query("SELECT users.*, pricing_plans.name as plan_name 
                          FROM users 
                          LEFT JOIN pricing_plans ON users.plan_id = pricing_plans.id 
                          WHERE users.role != 'admin' 
                          ORDER BY users.created_at DESC");

        return $this->db->resultSet();
    }

    // Update User (Admin Control) - ROLE IS NOW IMMUTABLE & ADMIN PROTECTED
    public function updateUser($data)
    {
        // Safety: Ensure we aren't updating an admin via this path
        $user = $this->getUserById($data['id']);
        if ($user && $user->role == 'admin') {
            return false;
        }

        $this->db->query('UPDATE users SET status = :status, plan_id = :plan_id WHERE id = :id');
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':plan_id', !empty($data['plan_id']) ? $data['plan_id'] : null);
        $this->db->bind(':id', $data['id']);

        return $this->db->execute();
    }

    // Delete User - ADMIN PROTECTED
    public function deleteUser($id)
    {
        // Safety: Prevent deletion of admins
        $user = $this->getUserById($id);
        if ($user && $user->role == 'admin') {
            return false;
        }

        $this->db->query('DELETE FROM users WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // ===== 2FA Methods =====

    /**
     * Update user's 2FA secret
     */
    public function update2FASecret($user_id, $secret)
    {
        $this->db->query('UPDATE users SET two_factor_secret = :secret WHERE id = :id');
        $this->db->bind(':secret', $secret);
        $this->db->bind(':id', $user_id);
        return $this->db->execute();
    }

    /**
     * Enable 2FA for user
     */
    public function enable2FA($user_id)
    {
        $this->db->query('UPDATE users SET two_factor_enabled = 1 WHERE id = :id');
        $this->db->bind(':id', $user_id);
        return $this->db->execute();
    }

    /**
     * Disable 2FA for user
     */
    public function disable2FA($user_id)
    {
        $this->db->query('UPDATE users SET two_factor_enabled = 0, two_factor_secret = NULL, two_factor_recovery_codes = NULL WHERE id = :id');
        $this->db->bind(':id', $user_id);
        return $this->db->execute();
    }

    /**
     * Get user's 2FA secret
     */
    public function get2FASecret($user_id)
    {
        $this->db->query('SELECT two_factor_secret FROM users WHERE id = :id');
        $this->db->bind(':id', $user_id);
        $result = $this->db->single();
        return $result ? $result->two_factor_secret : null;
    }

    /**
     * Check if user has 2FA enabled
     */
    public function has2FAEnabled($user_id)
    {
        $this->db->query('SELECT two_factor_enabled FROM users WHERE id = :id');
        $this->db->bind(':id', $user_id);
        $result = $this->db->single();
        return $result ? (bool) $result->two_factor_enabled : false;
    }

    /**
     * Store recovery codes
     */
    public function storeRecoveryCodes($user_id, $codes)
    {
        $this->db->query('UPDATE users SET two_factor_recovery_codes = :codes WHERE id = :id');
        $this->db->bind(':codes', json_encode($codes));
        $this->db->bind(':id', $user_id);
        return $this->db->execute();
    }

    /**
     * Get recovery codes
     */
    public function getRecoveryCodes($user_id)
    {
        $this->db->query('SELECT two_factor_recovery_codes FROM users WHERE id = :id');
        $this->db->bind(':id', $user_id);
        $result = $this->db->single();
        return $result && $result->two_factor_recovery_codes ? json_decode($result->two_factor_recovery_codes, true) : [];
    }

    /**
     * Change user password
     */
    public function changePassword($user_id, $new_password)
    {
        $hashed = password_hash($new_password, PASSWORD_DEFAULT);
        $this->db->query('UPDATE users SET password = :password WHERE id = :id');
        $this->db->bind(':password', $hashed);
        $this->db->bind(':id', $user_id);
        return $this->db->execute();
    }
}
