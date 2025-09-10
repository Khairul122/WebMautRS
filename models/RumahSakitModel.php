<?php

class RumahSakitModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getAllRumahSakit() {
        $result = $this->db->query("SELECT * FROM rumah_sakit ORDER BY kode_rs ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getRumahSakitById($id) {
        $stmt = $this->db->prepare("SELECT * FROM rumah_sakit WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getRumahSakitByKode($kode) {
        $stmt = $this->db->prepare("SELECT * FROM rumah_sakit WHERE kode_rs = ?");
        $stmt->bind_param('s', $kode);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createRumahSakit($data) {
        $stmt = $this->db->prepare("INSERT INTO rumah_sakit (kode_rs, nama_rs, alamat) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $data['kode_rs'], $data['nama_rs'], $data['alamat']);
        return $stmt->execute();
    }

    public function updateRumahSakit($id, $data) {
        $stmt = $this->db->prepare("UPDATE rumah_sakit SET kode_rs = ?, nama_rs = ?, alamat = ? WHERE id = ?");
        $stmt->bind_param('sssi', $data['kode_rs'], $data['nama_rs'], $data['alamat'], $id);
        return $stmt->execute();
    }

    public function deleteRumahSakit($id) {
        $stmt = $this->db->prepare("DELETE FROM rumah_sakit WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function isKodeExists($kode, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM rumah_sakit WHERE kode_rs = ? AND id != ?");
            $stmt->bind_param('si', $kode, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM rumah_sakit WHERE kode_rs = ?");
            $stmt->bind_param('s', $kode);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ? true : false;
    }

    public function getRumahSakitSummary() {
        $total = $this->db->query("SELECT COUNT(*) as total FROM rumah_sakit")->fetch_assoc()['total'];
        
        return [
            'total_rumah_sakit' => $total
        ];
    }
}