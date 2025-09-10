<?php

class EvaluasiModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getAllEvaluasi() {
        $query = "SELECT e.*, rs.nama_rs, rs.kode_rs, k.nama_kriteria, k.kode_kriteria 
                  FROM evaluasi e 
                  JOIN rumah_sakit rs ON e.rs_id = rs.id 
                  JOIN kriteria k ON e.kriteria_id = k.id 
                  ORDER BY e.tahun DESC, rs.nama_rs ASC, k.kode_kriteria ASC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEvaluasiById($id) {
        $stmt = $this->db->prepare("SELECT e.*, rs.nama_rs, rs.kode_rs, k.nama_kriteria, k.kode_kriteria 
                                   FROM evaluasi e 
                                   JOIN rumah_sakit rs ON e.rs_id = rs.id 
                                   JOIN kriteria k ON e.kriteria_id = k.id 
                                   WHERE e.id = ?");
        $stmt->bind_param('i', $id);
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc();
    }

    public function getEvaluasiByRsAndTahun($rs_id, $tahun) {
        $stmt = $this->db->prepare("SELECT e.*, k.nama_kriteria, k.kode_kriteria, k.jenis, k.bobot 
                                   FROM evaluasi e 
                                   JOIN kriteria k ON e.kriteria_id = k.id 
                                   WHERE e.rs_id = ? AND e.tahun = ? 
                                   ORDER BY k.kode_kriteria ASC");
        $stmt->bind_param('ii', $rs_id, $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function createEvaluasi($data) {
        $stmt = $this->db->prepare("INSERT INTO evaluasi (rs_id, kriteria_id, nilai, tahun) VALUES (?, ?, ?, ?)");
        $stmt->bind_param('iidi', $data['rs_id'], $data['kriteria_id'], $data['nilai'], $data['tahun']);
        return $stmt->execute();
    }

    public function updateEvaluasi($id, $data) {
        $stmt = $this->db->prepare("UPDATE evaluasi SET rs_id = ?, kriteria_id = ?, nilai = ?, tahun = ? WHERE id = ?");
        $stmt->bind_param('iidii', $data['rs_id'], $data['kriteria_id'], $data['nilai'], $data['tahun'], $id);
        return $stmt->execute();
    }

    public function deleteEvaluasi($id) {
        $stmt = $this->db->prepare("DELETE FROM evaluasi WHERE id = ?");
        $stmt->bind_param('i', $id);
        return $stmt->execute();
    }

    public function deleteEvaluasiByRsAndTahun($rs_id, $tahun) {
        $stmt = $this->db->prepare("DELETE FROM evaluasi WHERE rs_id = ? AND tahun = ?");
        $stmt->bind_param('ii', $rs_id, $tahun);
        return $stmt->execute();
    }

    public function batchCreateEvaluasi($evaluasiData) {
        $this->db->begin_transaction();
        
        try {
            $stmt = $this->db->prepare("INSERT INTO evaluasi (rs_id, kriteria_id, nilai, tahun) VALUES (?, ?, ?, ?) 
                                       ON DUPLICATE KEY UPDATE nilai = VALUES(nilai)");
            
            foreach ($evaluasiData as $data) {
                $stmt->bind_param('iidi', $data['rs_id'], $data['kriteria_id'], $data['nilai'], $data['tahun']);
                $stmt->execute();
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function isEvaluasiExists($rs_id, $kriteria_id, $tahun, $excludeId = null) {
        if ($excludeId) {
            $stmt = $this->db->prepare("SELECT id FROM evaluasi WHERE rs_id = ? AND kriteria_id = ? AND tahun = ? AND id != ?");
            $stmt->bind_param('iiii', $rs_id, $kriteria_id, $tahun, $excludeId);
        } else {
            $stmt = $this->db->prepare("SELECT id FROM evaluasi WHERE rs_id = ? AND kriteria_id = ? AND tahun = ?");
            $stmt->bind_param('iii', $rs_id, $kriteria_id, $tahun);
        }
        $stmt->execute();
        return $stmt->get_result()->fetch_assoc() ? true : false;
    }

    public function getEvaluasiSummary() {
        $total = $this->db->query("SELECT COUNT(*) as total FROM evaluasi")->fetch_assoc()['total'];
        $totalRs = $this->db->query("SELECT COUNT(DISTINCT rs_id) as total FROM evaluasi")->fetch_assoc()['total'];
        $totalTahun = $this->db->query("SELECT COUNT(DISTINCT tahun) as total FROM evaluasi")->fetch_assoc()['total'];
        $latestYear = $this->db->query("SELECT MAX(tahun) as tahun FROM evaluasi")->fetch_assoc()['tahun'];
        
        return [
            'total_evaluasi' => $total,
            'total_rs_evaluated' => $totalRs,
            'total_tahun' => $totalTahun,
            'latest_year' => $latestYear
        ];
    }

    public function getAvailableYears() {
        $result = $this->db->query("SELECT DISTINCT tahun FROM evaluasi ORDER BY tahun DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getRsWithEvaluasiByTahun($tahun) {
        $stmt = $this->db->prepare("SELECT DISTINCT rs.id, rs.nama_rs, rs.kode_rs 
                                   FROM rumah_sakit rs 
                                   JOIN evaluasi e ON rs.id = e.rs_id 
                                   WHERE e.tahun = ? 
                                   ORDER BY rs.nama_rs ASC");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllRumahSakit() {
        $result = $this->db->query("SELECT id, kode_rs, nama_rs FROM rumah_sakit ORDER BY nama_rs ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getAllKriteria() {
        $result = $this->db->query("SELECT id, kode_kriteria, nama_kriteria, jenis FROM kriteria ORDER BY kode_kriteria ASC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }
}