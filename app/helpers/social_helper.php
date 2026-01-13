<?php
// Function to get active social links for frontend
function get_social_links()
{
    $db = new Database();
    $db->query('SELECT * FROM social_links WHERE is_active = 1 ORDER BY display_order ASC');
    return $db->resultSet();
}

// Function to get pages by section for footer
function get_footer_pages($section)
{
    $db = new Database();
    $db->query('SELECT title, slug FROM pages WHERE section = :section AND is_active = 1 ORDER BY display_order ASC');
    $db->bind(':section', $section);
    return $db->resultSet();
}

// Function to get active footer bottom links
function get_footer_bottom_links()
{
    $db = new Database();
    $db->query('SELECT * FROM footer_bottom_links WHERE is_active = 1 ORDER BY display_order ASC');
    return $db->resultSet();
}
