<?php
class Footer
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getLinks()
    {
        $this->db->query('SELECT * FROM footer_bottom_links ORDER BY display_order ASC');
        return $this->db->resultSet();
    }

    public function addLink($data)
    {
        $this->db->query('INSERT INTO footer_bottom_links (link_text, link_url, link_content, slug, is_active, display_order) VALUES (:text, :url, :content, :slug, :is_active, :order)');
        $this->db->bind(':text', $data['link_text']);
        $this->db->bind(':url', $data['link_url']);
        $this->db->bind(':content', $data['link_content']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':is_active', $data['is_active']);
        $this->db->bind(':order', $data['display_order']);
        return $this->db->execute();
    }

    public function updateLink($data)
    {
        $this->db->query('UPDATE footer_bottom_links SET link_text = :text, link_url = :url, link_content = :content, slug = :slug, is_active = :is_active, display_order = :order WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':text', $data['link_text']);
        $this->db->bind(':url', $data['link_url']);
        $this->db->bind(':content', $data['link_content']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':is_active', $data['is_active']);
        $this->db->bind(':order', $data['display_order']);
        return $this->db->execute();
    }

    public function deleteLink($id)
    {
        $this->db->query('DELETE FROM footer_bottom_links WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    public function getLinkById($id)
    {
        $this->db->query('SELECT * FROM footer_bottom_links WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }
}
