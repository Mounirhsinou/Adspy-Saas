<?php
class Page
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get all pages for admin
    public function getPages()
    {
        $this->db->query('SELECT * FROM pages ORDER BY section, display_order ASC');
        return $this->db->resultSet();
    }

    // Get page by ID
    public function getPageById($id)
    {
        $this->db->query('SELECT * FROM pages WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    // Get page by slug
    public function getPageBySlug($slug)
    {
        $this->db->query('SELECT * FROM pages WHERE slug = :slug AND is_active = 1');
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    // Add page
    public function addPage($data)
    {
        $this->db->query('INSERT INTO pages (title, slug, content, section, meta_title, meta_description, is_active, display_order) VALUES (:title, :slug, :content, :section, :meta_title, :meta_description, :is_active, :display_order)');
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':section', $data['section']);
        $this->db->bind(':meta_title', $data['meta_title']);
        $this->db->bind(':meta_description', $data['meta_description']);
        $this->db->bind(':is_active', $data['is_active']);
        $this->db->bind(':display_order', $data['display_order']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Update page
    public function updatePage($data)
    {
        $this->db->query('UPDATE pages SET title = :title, slug = :slug, content = :content, section = :section, meta_title = :meta_title, meta_description = :meta_description, is_active = :is_active, display_order = :display_order WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':section', $data['section']);
        $this->db->bind(':meta_title', $data['meta_title']);
        $this->db->bind(':meta_description', $data['meta_description']);
        $this->db->bind(':is_active', $data['is_active']);
        $this->db->bind(':display_order', $data['display_order']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Delete page
    public function deletePage($id)
    {
        $this->db->query('DELETE FROM pages WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    // Get pages by section for footer
    public function getPagesBySection($section)
    {
        $this->db->query('SELECT title, slug FROM pages WHERE section = :section AND is_active = 1 ORDER BY display_order ASC');
        $this->db->bind(':section', $section);
        return $this->db->resultSet();
    }
}
