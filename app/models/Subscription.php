<?php
class Subscription
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Create a new subscription
     */
    public function createSubscription($data)
    {
        $this->db->query('INSERT INTO subscriptions (user_id, plan_id, billing_cycle, status, trial_ends_at, next_billing_date, payment_method) 
                         VALUES (:user_id, :plan_id, :billing_cycle, :status, :trial_ends_at, :next_billing_date, :payment_method)');

        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':plan_id', $data['plan_id']);
        $this->db->bind(':billing_cycle', $data['billing_cycle']);
        $this->db->bind(':status', $data['status'] ?? 'trial');
        $this->db->bind(':trial_ends_at', $data['trial_ends_at'] ?? null);
        $this->db->bind(':next_billing_date', $data['next_billing_date'] ?? null);
        $this->db->bind(':payment_method', $data['payment_method'] ?? null);

        return $this->db->execute();
    }

    /**
     * Update subscription
     */
    public function updateSubscription($user_id, $data)
    {
        $this->db->query('UPDATE subscriptions SET 
                         plan_id = :plan_id, 
                         billing_cycle = :billing_cycle, 
                         status = :status, 
                         trial_ends_at = :trial_ends_at, 
                         next_billing_date = :next_billing_date,
                         payment_method = :payment_method,
                         updated_at = NOW()
                         WHERE user_id = :user_id');

        $this->db->bind(':user_id', $user_id);
        $this->db->bind(':plan_id', $data['plan_id']);
        $this->db->bind(':billing_cycle', $data['billing_cycle']);
        $this->db->bind(':status', $data['status']);
        $this->db->bind(':trial_ends_at', $data['trial_ends_at'] ?? null);
        $this->db->bind(':next_billing_date', $data['next_billing_date'] ?? null);
        $this->db->bind(':payment_method', $data['payment_method'] ?? null);

        return $this->db->execute();
    }

    /**
     * Get user's active subscription
     */
    public function getUserSubscription($user_id)
    {
        $this->db->query('SELECT s.*, pp.name as plan_name, pp.price_monthly, pp.price_quarterly, pp.price_yearly 
                         FROM subscriptions s 
                         LEFT JOIN pricing_plans pp ON s.plan_id = pp.id 
                         WHERE s.user_id = :user_id');
        $this->db->bind(':user_id', $user_id);
        return $this->db->single();
    }

    /**
     * Activate subscription (after payment or trial)
     */
    public function activateSubscription($user_id)
    {
        $this->db->query('UPDATE subscriptions SET status = :status, updated_at = NOW() WHERE user_id = :user_id');
        $this->db->bind(':status', 'active');
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }

    /**
     * Cancel subscription
     */
    public function cancelSubscription($user_id)
    {
        $this->db->query('UPDATE subscriptions SET status = :status, updated_at = NOW() WHERE user_id = :user_id');
        $this->db->bind(':status', 'cancelled');
        $this->db->bind(':user_id', $user_id);
        return $this->db->execute();
    }

    /**
     * Check if subscription exists for user
     */
    public function subscriptionExists($user_id)
    {
        $this->db->query('SELECT id FROM subscriptions WHERE user_id = :user_id');
        $this->db->bind(':user_id', $user_id);
        return $this->db->single() ? true : false;
    }
}
