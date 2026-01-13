<?php
/**
 * Settings Helper
 */

// Function to get a specific setting
function get_setting($key)
{
    static $settings = null;

    if ($settings === null) {
        $db = new Database();
        $db->query('SELECT setting_key, setting_value FROM site_settings');
        $results = $db->resultSet();
        $settings = [];
        foreach ($results as $row) {
            $settings[$row->setting_key] = $row->setting_value;
        }
    }

    return $settings[$key] ?? '';
}
