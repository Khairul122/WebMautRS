<?php

class AuthModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getUserByUsername($username) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->bind_param('s', $username);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function checkLogin($username, $password) {
        $user = $this->getUserByUsername($username);
        
        if ($user && password_verify($password, $user['password']) && $user['status'] == 'aktif') {
            $user['user_id'] = $user['id'];
            return $user;
        }
        
        return false;
    }

    public function createUser($data) {
        $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("INSERT INTO users (username, password, nama_lengkap, jabatan, status) VALUES (?, ?, ?, ?, 'aktif')");
        $stmt->bind_param('ssss', $data['username'], $hashedPassword, $data['nama_lengkap'], $data['jabatan']);
        return $stmt->execute();
    }

    public function isUsernameExists($username) {
        $user = $this->getUserByUsername($username);
        return (bool)$user;
    }
}