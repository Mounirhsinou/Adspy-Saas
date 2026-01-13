<?php
class Blog
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getPosts()
    {
        $this->db->query('SELECT * FROM blog_posts ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function getPostBySlug($slug)
    {
        $this->db->query('SELECT * FROM blog_posts WHERE slug = :slug AND status = "published"');
        $this->db->bind(':slug', $slug);
        return $this->db->single();
    }

    public function getPostById($id)
    {
        $this->db->query('SELECT * FROM blog_posts WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->single();
    }

    public function addPost($data)
    {
        $this->db->query('INSERT INTO blog_posts (title, slug, content, excerpt, featured_image, meta_title, meta_description, keywords, status) VALUES (:title, :slug, :content, :excerpt, :featured_image, :meta_title, :meta_description, :keywords, :status)');
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':excerpt', $data['excerpt']);
        $this->db->bind(':featured_image', $data['featured_image']);
        $this->db->bind(':meta_title', $data['meta_title']);
        $this->db->bind(':meta_description', $data['meta_description']);
        $this->db->bind(':keywords', $data['keywords']);
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function updatePost($data)
    {
        $this->db->query('UPDATE blog_posts SET title = :title, slug = :slug, content = :content, excerpt = :excerpt, featured_image = :featured_image, meta_title = :meta_title, meta_description = :meta_description, keywords = :keywords, status = :status WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':title', $data['title']);
        $this->db->bind(':slug', $data['slug']);
        $this->db->bind(':content', $data['content']);
        $this->db->bind(':excerpt', $data['excerpt']);
        $this->db->bind(':featured_image', $data['featured_image']);
        $this->db->bind(':meta_title', $data['meta_title']);
        $this->db->bind(':meta_description', $data['meta_description']);
        $this->db->bind(':keywords', $data['keywords']);
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deletePost($id)
    {
        $this->db->query('DELETE FROM blog_posts WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function searchPosts($query)
    {
        $this->db->query('SELECT * FROM blog_posts 
                          WHERE status = "published" 
                          AND (title LIKE :query OR excerpt LIKE :query OR content LIKE :query) 
                          ORDER BY created_at DESC');
        $this->db->bind(':query', '%' . $query . '%');
        return $this->db->resultSet();
    }
}
