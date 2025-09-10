<?php

class KriteriaModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getAllKriteria() {
        $result = $this->db->query("SELECT * FROM kriteria ORDER BY kode_kriteria ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getKriteriaById($id) {
        $stmt = $this->db->prepare("SELECT * FROM kriteria WHERE id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getKriteriaByKode($kode) {
        $stmt = $this->db->prepare("SELECT * FROM kriteria WHERE kode_kriteria = ?");
        $stmt->bind_param('s', $kode);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function createKriteria($data) {
        $stmt = $this->db->prepare("INSERT INTO kriteria (kode_kriteria, nama_kriteria, bobot, jenis) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('ssds', $data['kode_kriteria'], $data['nama_kriteria'], $data['bobot'], $data['jenis']);
        return $stmt->execute();
    }

    public function updateKriteria($id, $data) {
        $stmt = $this->db->prepare("UPDATE kriteria SET kode_kriteria = ?, nama_kriteria = ?, bobot = ?, jenis = ? WHERE id = ?");
        $stmt->bind_param('ssdsi', $data['kode_kriteria'], $data['nama_kriteria'], $data['bobot'], $data['jenis'], $id);
        return $stmt->execute();
    }

    public function deleteKriteria($id) {
        $stmt = $this->db->prepare("DELETE FROM kriteria WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function isKodeExists($kode, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM kriteria WHERE kode_kriteria = ? AND id != ?");
            $stmt->bind_param('si', $kode, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM kriteria WHERE kode_kriteria = ?");
            $stmt->bind_param('s', $kode);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ? true : false;
    }

    public function getTotalBobot() {
        $result = $this->db->query("SELECT SUM(bobot) as total_bobot FROM kriteria");
        $row = $result->fetch_assoc();
        return $row['total_bobot'] ? $row['total_bobot'] : 0;
    }

    public function validateBobot($bobot, $excludeId = null) {
        $currentTotal = $this->getTotalBobot();
        
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT bobot FROM kriteria WHERE id = ?");
            $stmt->bind_param('i', $excludeId);
            $stmt->execute();
            $oldBobot = $stmt->get_result()->fetch_assoc()['bobot'];
            $currentTotal -= $oldBobot;
        }
        
        $newTotal = $currentTotal + $bobot;
        return $newTotal <= 1.00;
    }

    public function getKriteriaSummary() {
        $total = $this->db->query("SELECT COUNT(*) as total FROM kriteria")->fetch_assoc()['total'];
        $benefit = $this->db->query("SELECT COUNT(*) as total FROM kriteria WHERE jenis = 'benefit'")->fetch_assoc()['total'];
        $cost = $this->db->query("SELECT COUNT(*) as total FROM kriteria WHERE jenis = 'cost'")->fetch_assoc()['total'];
        $totalBobot = $this->getTotalBobot();
        
        return [
            'total_kriteria' => $total,
            'total_benefit' => $benefit,
            'total_cost' => $cost,
            'total_bobot' => $totalBobot
        ];
    }
}