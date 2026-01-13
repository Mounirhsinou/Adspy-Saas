<?php
class Payment
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    /**
     * Create a new payment record
     */
    public function createPayment($data)
    {
        $this->db->query('INSERT INTO payments (user_id, plan_id, billing_cycle, amount, currency, payment_method, transaction_id, status, metadata) 
                         VALUES (:user_id, :plan_id, :billing_cycle, :amount, :currency, :payment_method, :transaction_id, :status, :metadata)');

        $this->db->bind(':user_id', $data['user_id']);
        $this->db->bind(':plan_id', $data['plan_id']);
        $this->db->bind(':billing_cycle', $data['billing_cycle']);
        $this->db->bind(':amount', $data['amount']);
        $this->db->bind(':currency', $data['currency'] ?? 'USD');
        $this->db->bind(':payment_method', $data['payment_method']);
        $this->db->bind(':transaction_id', $data['transaction_id']);
        $this->db->bind(':status', $data['status'] ?? 'pending');
        $this->db->bind(':metadata', $data['metadata'] ?? null);

        return $this->db->execute();
    }

    /**
     * Update payment status
     */
    public function updatePaymentStatus($transaction_id, $status)
    {
        $this->db->query('UPDATE payments SET status = :status, updated_at = NOW() WHERE transaction_id = :transaction_id');
        $this->db->bind(':status', $status);
        $this->db->bind(':transaction_id', $transaction_id);
        return $this->db->execute();
    }

    /**
     * Get payment by transaction ID
     */
    public function getPaymentByTransaction($transaction_id)
    {
        $this->db->query('SELECT * FROM payments WHERE transaction_id = :transaction_id');
        $this->db->bind(':transaction_id', $transaction_id);
        return $this->db->single();
    }

    /**
     * Get all payments for a user
     */
    public function getUserPayments($user_id)
    {
        $this->db->query('SELECT p.*, pp.name as plan_name 
                         FROM payments p 
                         LEFT JOIN pricing_plans pp ON p.plan_id = pp.id 
                         WHERE p.user_id = :user_id 
                         ORDER BY p.created_at DESC');
        $this->db->bind(':user_id', $user_id);
        return $this->db->resultSet();
    }

    /**
     * Get payment by ID
     */
    public function getPaymentById($id)
    {
        $this->db->query('SELECT * FROM payments WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
