<?php
class PricingPlan
{
    private $db;

    public function __construct()
    {
        $this->db = new Database;
    }

    public function getPlans()
    {
        $this->db->query('SELECT * FROM pricing_plans ORDER BY id ASC');
        return $this->db->resultSet();
    }

    public function getActivePlans()
    {
        $this->db->query("SELECT * FROM pricing_plans WHERE status = 'active' ORDER BY price_monthly ASC");
        return $this->db->resultSet();
    }

    public function getPlanById($id)
    {
        $this->db->query('SELECT * FROM pricing_plans WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addPlan($data)
    {
        $this->db->query('INSERT INTO pricing_plans (name, price_monthly, price_quarterly, price_6m, price_yearly, price_24m, currency, features, button_text, is_popular, status) VALUES (:name, :price_monthly, :price_quarterly, :price_6m, :price_yearly, :price_24m, :currency, :features, :button_text, :is_popular, :status)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price_monthly', $data['price_monthly']);
        $this->db->bind(':price_quarterly', $data['price_quarterly']);
        $this->db->bind(':price_6m', $data['price_6m']);
        $this->db->bind(':price_yearly', $data['price_yearly']);
        $this->db->bind(':price_24m', $data['price_24m']);
        $this->db->bind(':currency', $data['currency']);
        $this->db->bind(':features', $data['features']);
        $this->db->bind(':button_text', $data['button_text']);
        $this->db->bind(':is_popular', $data['is_popular']);
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function updatePlan($data)
    {
        $this->db->query('UPDATE pricing_plans SET name = :name, price_monthly = :price_monthly, price_quarterly = :price_quarterly, price_6m = :price_6m, price_yearly = :price_yearly, price_24m = :price_24m, currency = :currency, features = :features, button_text = :button_text, is_popular = :is_popular, status = :status WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':price_monthly', $data['price_monthly']);
        $this->db->bind(':price_quarterly', $data['price_quarterly']);
        $this->db->bind(':price_6m', $data['price_6m']);
        $this->db->bind(':price_yearly', $data['price_yearly']);
        $this->db->bind(':price_24m', $data['price_24m']);
        $this->db->bind(':currency', $data['currency']);
        $this->db->bind(':features', $data['features']);
        $this->db->bind(':button_text', $data['button_text']);
        $this->db->bind(':is_popular', $data['is_popular']);
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deletePlan($id)
    {
        $this->db->query('DELETE FROM pricing_plans WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
