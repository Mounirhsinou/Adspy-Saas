<?php
class Ad
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    // Get all public ads (limit for free users or sample)
    public function getPublicAds($limit = 10)
    {
        $this->db->query('SELECT * FROM ads WHERE status = "active" ORDER BY created_at DESC LIMIT :limit');
        $this->db->bind(':limit', $limit);
        return $this->db->resultSet();
    }

    // Search Ads with filters
    public function searchAds($data)
    {
        $sql = 'SELECT * FROM ads WHERE status = "active"';

        if (!empty($data['platform'])) {
            $sql .= ' AND platform = :platform';
        }

        if (!empty($data['keyword'])) {
            $sql .= ' AND (text_snippet LIKE :keyword OR advertiser_name LIKE :keyword)';
        }

        $sql .= ' ORDER BY created_at DESC';

        $this->db->query($sql);

        if (!empty($data['platform'])) {
            $this->db->bind(':platform', $data['platform']);
        }

        if (!empty($data['keyword'])) {
            $this->db->bind(':keyword', '%' . $data['keyword'] . '%');
        }

        return $this->db->resultSet();
    }

    // Get counts for dashboard
    public function getCounts()
    {
        $this->db->query('SELECT COUNT(*) as total FROM ads');
        $total = $this->db->single()->total;

        $this->db->query('SELECT COUNT(DISTINCT advertiser_name) as advertisers FROM ads');
        $advertisers = $this->db->single()->advertisers;

        return [
            'total_ads' => $total,
            'total_advertisers' => $advertisers
        ];
    }

    // Get all ads for admin
    public function getAllAds()
    {
        $this->db->query('SELECT * FROM ads ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    // Delete an ad
    public function deleteAd($id)
    {
        $this->db->query('DELETE FROM ads WHERE id = :id');
        $this->db->bind(':id', $id);
        return $this->db->execute();
    }

    // Toggle ad status
    public function toggleStatus($id, $status)
    {
        $this->db->query('UPDATE ads SET status = :status WHERE id = :id');
        $this->db->bind(':id', $id);
        $this->db->bind(':status', $status);
        return $this->db->execute();
    }
}
