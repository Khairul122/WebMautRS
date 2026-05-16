<?php
require_once __DIR__ . '/../libs/Constants.php';

class MautModel {
    private $db;

    public function __construct() {
        $this->db = require __DIR__ . '/../koneksi.php';
    }

    public function getEvaluasiByTahun($tahun) {
        $query = "SELECT e.*, rs.nama_rs, rs.kode_rs, k.nama_kriteria, k.kode_kriteria, k.jenis, k.bobot 
                  FROM evaluasi e 
                  JOIN rumah_sakit rs ON e.rs_id = rs.id 
                  JOIN kriteria k ON e.kriteria_id = k.id 
                  WHERE e.tahun = ? 
                  ORDER BY rs.nama_rs ASC, k.kode_kriteria ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getKriteriaByTahun($tahun) {
        $query = "SELECT DISTINCT k.* 
                  FROM kriteria k 
                  JOIN evaluasi e ON k.id = e.kriteria_id 
                  WHERE e.tahun = ? 
                  ORDER BY k.kode_kriteria ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getRumahSakitByTahun($tahun) {
        $query = "SELECT DISTINCT rs.* 
                  FROM rumah_sakit rs 
                  JOIN evaluasi e ON rs.id = e.rs_id 
                  WHERE e.tahun = ? 
                  ORDER BY rs.nama_rs ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function getAvailableYears() {
        $result = $this->db->query("SELECT DISTINCT tahun FROM evaluasi ORDER BY tahun DESC");
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function calculateMaut($tahun) {
        $evaluasiData = $this->getEvaluasiByTahun($tahun);
        $kriteria = $this->getKriteriaByTahun($tahun);
        $rumahSakit = $this->getRumahSakitByTahun($tahun);

        if (empty($evaluasiData) || empty($kriteria) || empty($rumahSakit)) {
            return null;
        }

        $matrixData = [];
        foreach ($rumahSakit as $rs) {
            $matrixData[$rs['id']] = [
                'rs_info' => $rs,
                'nilai' => []
            ];
        }

        foreach ($evaluasiData as $eval) {
            $matrixData[$eval['rs_id']]['nilai'][$eval['kriteria_id']] = $eval['nilai'];
        }

        $minMaxValues = [];
        foreach ($kriteria as $k) {
            $values = [];
            foreach ($matrixData as $rsData) {
                if (isset($rsData['nilai'][$k['id']])) {
                    $values[] = $rsData['nilai'][$k['id']];
                }
            }
            
            if (!empty($values)) {
                $minMaxValues[$k['id']] = [
                    'min' => min($values),
                    'max' => max($values),
                    'range' => max($values) - min($values)
                ];
            }
        }

        $normalizedMatrix = [];
        foreach ($matrixData as $rsId => $rsData) {
            $normalizedMatrix[$rsId] = [
                'rs_info' => $rsData['rs_info'],
                'normalized' => [],
                'weighted' => [],
                'original' => $rsData['nilai']
            ];

            foreach ($kriteria as $k) {
                if (isset($rsData['nilai'][$k['id']]) && isset($minMaxValues[$k['id']])) {
                    $originalValue = $rsData['nilai'][$k['id']];
                    $min = $minMaxValues[$k['id']]['min'];
                    $max = $minMaxValues[$k['id']]['max'];
                    $range = $minMaxValues[$k['id']]['range'];

                    if ($range == 0) {
                        $normalizedValue = 1.0;
                    } else {
                        if ($k['jenis'] === 'benefit') {
                            $normalizedValue = ($originalValue - $min) / $range;
                        } else {
                            $normalizedValue = ($max - $originalValue) / $range;
                        }
                    }

                    $weightedValue = $normalizedValue * $k['bobot'];

                    $normalizedMatrix[$rsId]['normalized'][$k['id']] = $normalizedValue;
                    $normalizedMatrix[$rsId]['weighted'][$k['id']] = $weightedValue;
                }
            }
        }

        $finalScores = [];
        foreach ($normalizedMatrix as $rsId => $rsData) {
            $totalScore = array_sum($rsData['weighted']);
            $finalScores[$rsId] = [
                'rs_info' => $rsData['rs_info'],
                'score' => $totalScore,
                'normalized' => $rsData['normalized'],
                'weighted' => $rsData['weighted'],
                'original' => $rsData['original']
            ];
        }

        uasort($finalScores, function($a, $b) {
            return $b['score'] <=> $a['score'];
        });

        $rank = 1;
        foreach ($finalScores as $rsId => &$data) {
            $data['rank'] = $rank++;
            
            $priority = Constants::getPriorityInfo($data['score']);
            $data['priority'] = $priority['label'];
            $data['priority_class'] = $priority['class'];
        }

        return [
            'tahun' => $tahun,
            'kriteria' => $kriteria,
            'rumah_sakit' => $rumahSakit,
            'min_max_values' => $minMaxValues,
            'final_scores' => $finalScores,
            'calculation_steps' => [
                'original_matrix' => $matrixData,
                'normalized_matrix' => $normalizedMatrix
            ]
        ];
    }

    public function getMautSummary() {
        $availableYears = $this->getAvailableYears();
        $totalCalculations = count($availableYears);
        
        $latestYear = !empty($availableYears) ? $availableYears[0]['tahun'] : null;
        $totalRsEvaluated = 0;
        $totalKriteriaUsed = 0;

        if ($latestYear) {
            $stmt = $this->db->prepare("SELECT COUNT(DISTINCT rs_id) as total FROM evaluasi WHERE tahun = ?");
            $stmt->bind_param('i', $latestYear);
            $stmt->execute();
            $totalRsEvaluated = $stmt->get_result()->fetch_assoc()['total'];

            $stmt = $this->db->prepare("SELECT COUNT(DISTINCT kriteria_id) as total FROM evaluasi WHERE tahun = ?");
            $stmt->bind_param('i', $latestYear);
            $stmt->execute();
            $totalKriteriaUsed = $stmt->get_result()->fetch_assoc()['total'];
        }

        return [
            'total_calculations' => $totalCalculations,
            'latest_year' => $latestYear,
            'total_rs_evaluated' => $totalRsEvaluated,
            'total_kriteria_used' => $totalKriteriaUsed,
            'available_years' => $availableYears
        ];
    }

    public function validateMautCalculation($tahun) {
        $kriteria = $this->getKriteriaByTahun($tahun);
        $totalBobot = 0;
        
        foreach ($kriteria as $k) {
            $totalBobot += $k['bobot'];
        }

        $rumahSakit = $this->getRumahSakitByTahun($tahun);
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM evaluasi WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $evaluasiCount = $stmt->get_result()->fetch_assoc()['total'];
        
        $expectedCount = count($rumahSakit) * count($kriteria);

        return [
            'is_valid' => abs($totalBobot - 1.0) < 0.01 && $evaluasiCount == $expectedCount,
            'total_bobot' => $totalBobot,
            'bobot_balanced' => abs($totalBobot - 1.0) < 0.01,
            'evaluasi_complete' => $evaluasiCount == $expectedCount,
            'expected_evaluasi' => $expectedCount,
            'actual_evaluasi' => $evaluasiCount,
            'total_rs' => count($rumahSakit),
            'total_kriteria' => count($kriteria)
        ];
    }

    public function saveHasilMaut($tahun, $finalScores) {
        $this->db->begin_transaction();
        
        try {
            $deleteStmt = $this->db->prepare("DELETE FROM hasil_maut WHERE tahun = ?");
            $deleteStmt->bind_param('i', $tahun);
            $deleteStmt->execute();

            $insertStmt = $this->db->prepare("INSERT INTO hasil_maut (rs_id, nilai_utilitas, ranking, tahun, tanggal_hitung) VALUES (?, ?, ?, ?, CURDATE())");
            
            foreach ($finalScores as $rsId => $data) {
                $insertStmt->bind_param('idii', $rsId, $data['score'], $data['rank'], $tahun);
                $insertStmt->execute();
            }
            
            $this->db->commit();
            return true;
        } catch (Exception $e) {
            $this->db->rollback();
            return false;
        }
    }

    public function getHasilMautByTahun($tahun) {
        $query = "SELECT hm.*, rs.nama_rs, rs.kode_rs 
                  FROM hasil_maut hm 
                  JOIN rumah_sakit rs ON hm.rs_id = rs.id 
                  WHERE hm.tahun = ? 
                  ORDER BY hm.ranking ASC";
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        return $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    public function isHasilMautExists($tahun) {
        $stmt = $this->db->prepare("SELECT COUNT(*) as total FROM hasil_maut WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        $stmt->execute();
        $result = $stmt->get_result()->fetch_assoc();
        return $result['total'] > 0;
    }

    public function getHasilMautSummary() {
        $totalSaved = $this->db->query("SELECT COUNT(DISTINCT tahun) as total FROM hasil_maut")->fetch_assoc()['total'];
        $latestCalculation = $this->db->query("SELECT MAX(tanggal_hitung) as latest FROM hasil_maut")->fetch_assoc()['latest'];
        $totalRsRanked = $this->db->query("SELECT COUNT(*) as total FROM hasil_maut")->fetch_assoc()['total'];
        
        return [
            'total_saved_calculations' => $totalSaved,
            'latest_calculation_date' => $latestCalculation,
            'total_rs_ranked' => $totalRsRanked
        ];
    }

    public function getAllHasilMaut() {
        $query = "SELECT hm.tahun, hm.tanggal_hitung, COUNT(*) as total_rs,
                         MIN(hm.nilai_utilitas) as min_score, 
                         MAX(hm.nilai_utilitas) as max_score,
                         AVG(hm.nilai_utilitas) as avg_score
                  FROM hasil_maut hm 
                  GROUP BY hm.tahun, hm.tanggal_hitung 
                  ORDER BY hm.tahun DESC";
        $result = $this->db->query($query);
        return $result->fetch_all(MYSQLI_ASSOC);
    }

    public function deleteHasilMaut($tahun) {
        $stmt = $this->db->prepare("DELETE FROM hasil_maut WHERE tahun = ?");
        $stmt->bind_param('i', $tahun);
        return $stmt->execute();
    }
}