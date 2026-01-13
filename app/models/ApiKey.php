<?php
class ApiKey
{
    private $db;

    public function __construct()
    {
        $this->db = new Database();
    }

    public function getKeys()
    {
        $this->db->query('SELECT * FROM api_keys ORDER BY created_at DESC');
        return $this->db->resultSet();
    }

    public function addKey($data)
    {
        $this->db->query('INSERT INTO api_keys (platform, key_name, api_token, status) VALUES (:platform, :key_name, :api_token, :status)');
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':key_name', $data['key_name']);
        $this->db->bind(':api_token', $this->encrypt($data['api_token']));
        $this->db->bind(':status', $data['status']);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function deleteKey($id)
    {
        $this->db->query('DELETE FROM api_keys WHERE id = :id');
        $this->db->bind(':id', $id);

        if ($this->db->execute()) {
            return true;
        } else {
            return false;
        }
    }

    public function getKeyById($id)
    {
        $this->db->query('SELECT * FROM api_keys WHERE id = :id');
        $this->db->bind(':id', $id);

        $row = $this->db->single();
        if ($row) {
            $row->api_token = $this->decrypt($row->api_token);
        }
        return $row;
    }

    public function updateKey($data)
    {
        $this->db->query('UPDATE api_keys SET platform = :platform, key_name = :key_name, api_token = :api_token, status = :status WHERE id = :id');
        $this->db->bind(':id', $data['id']);
        $this->db->bind(':platform', $data['platform']);
        $this->db->bind(':key_name', $data['key_name']);
        $this->db->bind(':api_token', $this->encrypt($data['api_token']));
        $this->db->bind(':status', $data['status']);

        return $this->db->execute();
    }

    private function encrypt($data)
    {
        $encryption_key = base64_decode(ENCRYPTION_KEY);
        $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));
        $encrypted = openssl_encrypt($data, 'aes-256-cbc', $encryption_key, 0, $iv);
        return base64_encode($encrypted . '::' . $iv);
    }

    public function decrypt($data)
    {
        $encryption_key = base64_decode(ENCRYPTION_KEY);
        list($encrypted_data, $iv) = explode('::', base64_decode($data), 2);
        return openssl_decrypt($encrypted_data, 'aes-256-cbc', $encryption_key, 0, $iv);
    }
}
