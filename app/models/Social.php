<?php
class Social
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get all social links for admin
    public function getSocialLinks()
    {
        $this->db->query('SELECT * FROM social_links ORDER BY display_order ASC');
        return $this->db->resultSet();
    }

    // Get only active social links for frontend
    public function getActiveSocialLinks()
    {
        $this->db->query('SELECT * FROM social_links WHERE is_active = 1 ORDER BY display_order ASC');
        return $this->db->resultSet();
    }

    // Get social link by ID
    public function getSocialLinkById($id)
    {
        $this->db->query('SELECT * FROM social_links WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Update social link
    public function updateSocialLink($data)
    {
        $this->db->query('UPDATE social_links SET url = :url, is_active = :is_active WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':url', $data['url']);
        $this->db->bind(':is_active', $data['is_active']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Add new social link
    public function addSocialLink($data)
    {
        $this->db->query('INSERT INTO social_links (name, icon_class, url, is_active) VALUES (:name, :icon_class, :url, :is_active)');
        $this->db->bind(':name', $data['name']);
        $this->db->bind(':icon_class', $data['icon_class']);
        $this->db->bind(':url', $data['url']);
        $this->db->bind(':is_active', $data['is_active']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Delete social link
    public function deleteSocialLink($id)
    {
        $this->db->query('DELETE FROM social_links WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }
}
