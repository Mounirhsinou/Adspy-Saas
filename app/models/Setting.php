<?php
class Setting
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get all settings as an associative array
    public function getSettings()
    {
        $this->db->query('SELECT setting_key, setting_value FROM site_settings');
        $results = $this->db->resultSet();

        $settings = [];
        foreach ($results as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
        return $settings;
    }

    // Update multiple settings at once
    public function updateSettings($data)
    {
        $success = true;
        foreach ($data as $key => $value) {
            $this->db->query('INSERT INTO site_settings (setting_key, setting_value) VALUES (:key, :value) 
                              ON DUPLICATE KEY UPDATE setting_value = :value2');
            $this->db->bind(':key', $key);
            $this->db->bind(':value', $value);
            $this->db->bind(':value2', $value);
            if (!$this->db->execute()) {
                $success = false;
            }
        }
        return $success;
    }

    // Get a specific setting value
    public function getSetting($key)
    {
        $this->db->query('SELECT setting_value FROM site_settings WHERE setting_key = :key');
        $this->db->bind(':key', $key);
        $row = $this->db->single();
        return $row ? $row->setting_value : null;
    }
}
