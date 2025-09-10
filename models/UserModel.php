<?php

class UserModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getAllUsers() {
        $result = $this->db->query("SELECT id as user_id, username, nama_lengkap, jabatan, status, created_at, updated_at FROM users ORDER BY created_at DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getUserById($id) {
        $stmt = $this->db->prepare("SELECT id as user_id, username, nama_lengkap, jabatan, status, created_at, updated_at FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createUser($data) {
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama_lengkap, jabatan, status) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param('sssss', $data['username'], $data['password'], $data['nama_lengkap'], $data['jabatan'], $data['status']);
        return $stmt->execute();
    }

    public function updateUser($id, $data) {
        $stmt = $this->db->prepare("UPDATE users SET username = ?, nama_lengkap = ?, jabatan = ?, status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param('ssssi', $data['username'], $data['nama_lengkap'], $data['jabatan'], $data['status'], $id);
        return $stmt->execute();
    }

    public function deleteUser($id) {
        $stmt = $this->db->prepare("DELETE FROM users WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function changeUserStatus($id, $status) {
        $stmt = $this->db->prepare("UPDATE users SET status = ?, updated_at = NOW() WHERE id = ?");
        $stmt->bind_param('si', $status, $id);
        return $stmt->execute();
    }

    public function isUsernameExists($username, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ? AND id != ?");
            $stmt->bind_param('si', $username, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM users WHERE username = ?");
            $stmt->bind_param('s', $username);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ? true : false;
    }
}