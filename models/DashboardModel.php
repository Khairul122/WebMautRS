<?php

class DashboardModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getTotalRumahSakit() {
        $result = $this->db->query("SELECT COUNT(*) as total FROM rumah_sakit");
        return $result->fetch_assoc()['total'];
    }

    public function getTotalKriteria() {
        $result = $this->db->query("SELECT COUNT(*) as total FROM kriteria");
        return $result->fetch_assoc()['total'];
    }

    public function getTotalEvaluasi() {
        $result = $this->db->query("SELECT COUNT(*) as total FROM evaluasi");
        return $result->fetch_assoc()['total'];
    }

    public function getTotalHasilMaut() {
        $result = $this->db->query("SELECT COUNT(DISTINCT tahun) as total FROM hasil_maut");
        return $result->fetch_assoc()['total'];
    }

    public function getAvailableYears() {
        $result = $this->db->query("SELECT DISTINCT tahun FROM evaluasi ORDER BY tahun DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getLatestMautResult() {
        $query = "SELECT hm.tahun, hm.tanggal_hitung, COUNT(*) as total_rs,
                         rs.nama_rs as top_rs, MAX(hm.nilai_utilitas) as top_score
                  FROM hasil_maut hm 
                  JOIN rumah_sakit rs ON hm.rs_id = rs.id
                  WHERE hm.ranking = 1
                  GROUP BY hm.tahun, hm.tanggal_hitung, rs.nama_rs
                  ORDER BY hm.tahun DESC 
                  LIMIT 1";
        $result = $this->db->query($query);
        return $result->fetch_assoc();
    }

    public function getKriteriaDistribution() {
        $result = $this->db->query("SELECT jenis, COUNT(*) as total FROM kriteria GROUP BY jenis");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getEvaluasiByYear() {
        $query = "SELECT tahun, COUNT(*) as total_evaluasi, 
                         COUNT(DISTINCT rs_id) as total_rs,
                         COUNT(DISTINCT kriteria_id) as total_kriteria
                  FROM evaluasi 
                  GROUP BY tahun 
                  ORDER BY tahun DESC 
                  LIMIT 5";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getTopRumahSakit($limit = 5) {
        $query = "SELECT rs.nama_rs, rs.kode_rs, hm.nilai_utilitas, hm.ranking, hm.tahun
                  FROM hasil_maut hm
                  JOIN rumah_sakit rs ON hm.rs_id = rs.id
                  WHERE hm.tahun = (SELECT MAX(tahun) FROM hasil_maut)
                  ORDER BY hm.ranking ASC
                  LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getRecentEvaluasi($limit = 10) {
        $query = "SELECT e.tahun, rs.nama_rs, rs.kode_rs, k.nama_kriteria, e.nilai, e.created_at
                  FROM evaluasi e
                  JOIN rumah_sakit rs ON e.rs_id = rs.id
                  JOIN kriteria k ON e.kriteria_id = k.id
                  ORDER BY e.created_at DESC
                  LIMIT ?";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $limit);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getMonthlyEvaluasiStats() {
        $query = "SELECT 
                    MONTH(created_at) as bulan,
                    YEAR(created_at) as tahun,
                    COUNT(*) as total_evaluasi
                  FROM evaluasi 
                  WHERE created_at >= DATE_SUB(NOW(), INTERVAL 6 MONTH)
                  GROUP BY YEAR(created_at), MONTH(created_at)
                  ORDER BY tahun DESC, bulan DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function getSystemStats() {
        $latestResult = $this->getLatestMautResult();
        $kriteriaDistribution = $this->getKriteriaDistribution();
        
        return [
            'total_rumah_sakit' => $this->getTotalRumahSakit(),
            'total_kriteria' => $this->getTotalKriteria(),
            'total_evaluasi' => $this->getTotalEvaluasi(),
            'total_hasil_maut' => $this->getTotalHasilMaut(),
            'available_years' => $this->getAvailableYears(),
            'latest_maut_result' => $latestResult,
            'kriteria_distribution' => $kriteriaDistribution,
            'evaluasi_by_year' => $this->getEvaluasiByYear(),
            'top_rumah_sakit' => $this->getTopRumahSakit(5),
            'recent_evaluasi' => $this->getRecentEvaluasi(10),
            'monthly_stats' => $this->getMonthlyEvaluasiStats()
        ];
    }

    public function validateMautDataCompleteness($tahun) {
        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT rs_id) as total FROM evaluasi WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $rumahSakitCount = $stmt->get_result()->fetch_assoc()['total'];

        $stmt = $this->db->prepare("SELECT COUNT(DISTINCT kriteria_id) as total FROM evaluasi WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $kriteriaCount = $stmt->get_result()->fetch_assoc()['total'];

        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM evaluasi WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $evaluasiCount = $stmt->get_result()->fetch_assoc()['total'];
        $expectedCount = $rumahSakitCount * $kriteriaCount;
        
        return [
            'rumah_sakit_count' => $rumahSakitCount,
            'kriteria_count' => $kriteriaCount,
            'evaluasi_count' => $evaluasiCount,
            'expected_count' => $expectedCount,
            'is_complete' => $evaluasiCount == $expectedCount,
            'completion_percentage' => $expectedCount > 0 ? round(($evaluasiCount / $expectedCount) * 100, 2) : 0
        ];
    }

    public function getSystemInfo() {
        return [
            'system_name' => 'Sistem Evaluasi Rumah Sakit - Metode MAUT',
            'version' => '1.0.0',
            'php_version' => phpversion(),
            'current_time' => date('Y-m-d H:i:s'),
            'server_status' => 'Online',
            'last_backup' => date('Y-m-d', strtotime('-1 day'))
        ];
    }
}