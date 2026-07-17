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
        $stmt = $this->db->prepare("INSERT INTO users (username, email, password, nama_lengkap, jabatan, status) VALUES (?, ?, ?, ?, ?, 'aktif')");
        $stmt->bind_param('sssss', $data['username'], $data['email'], $hashedPassword, $data['nama_lengkap'], $data['jabatan']);
        return $stmt->execute();
    }

    public function isUsernameExists($username) {
        $user = $this->getUserByUsername($username);
        return (bool)$user;
    }

    public function isEmailExists($email) {
        $user = $this->getUserByEmail($email);
        return (bool)$user;
    }

    public function getUserByEmail($email) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function saveResetToken($userId, $token, $expiry) {
        $stmt = $this->db->prepare("UPDATE users SET reset_token = ?, reset_token_expiry = ? WHERE id = ?");
        $stmt->bind_param('ssi', $token, $expiry, $userId);
        return $stmt->execute();
    }

    public function getUserByResetToken($token) {
        $stmt = $this->db->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_token_expiry > NOW()");
        $stmt->bind_param('s', $token);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function resetPassword($userId, $newPassword) {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $stmt = $this->db->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_token_expiry = NULL WHERE id = ?");
        $stmt->bind_param('si', $hashedPassword, $userId);
        return $stmt->execute();
    }
}