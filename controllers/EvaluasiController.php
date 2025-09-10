<?php
session_start();

class EvaluasiController {
    private $evaluasiModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        
        require_once __DIR__ . '/../models/EvaluasiModel.php';
        $this->evaluasiModel = new EvaluasiModel();
    }

    public function index() {
        $evaluasi = $this->evaluasiModel->getAllEvaluasi();
        $summary = $this->evaluasiModel->getEvaluasiSummary();
        $availableYears = $this->evaluasiModel->getAvailableYears();
        require_once __DIR__ . '/../views/evaluasi/index.php';
    }

    public function create() {
        $rumahSakit = $this->evaluasiModel->getAllRumahSakit();
        $kriteria = $this->evaluasiModel->getAllKriteria();
        $summary = $this->evaluasiModel->getEvaluasiSummary();
        require_once __DIR__ . '/../views/evaluasi/form.php';
    }

    public function store() {
        $rs_id = intval($_POST['rs_id']);
        $tahun = intval($_POST['tahun']);
        $kriteriaValues = $_POST['kriteria'] ?? [];

        if (empty($rs_id) || empty($tahun) || empty($kriteriaValues)) {
            header('Location: index.php?controller=Evaluasi&action=create&error=Semua field harus diisi');
            return;
        }

        if ($tahun < 2000 || $tahun > date('Y') + 5) {
            header('Location: index.php?controller=Evaluasi&action=create&error=Tahun tidak valid');
            return;
        }

        $this->evaluasiModel->deleteEvaluasiByRsAndTahun($rs_id, $tahun);

        $evaluasiData = [];
        foreach ($kriteriaValues as $kriteria_id => $nilai) {
            if (!empty($nilai) && is_numeric($nilai)) {
                $evaluasiData[] = [
                    'rs_id' => $rs_id,
                    'kriteria_id' => intval($kriteria_id),
                    'nilai' => floatval($nilai),
                    'tahun' => $tahun
                ];
            }
        }

        if (empty($evaluasiData)) {
            header('Location: index.php?controller=Evaluasi&action=create&error=Minimal satu kriteria harus diisi');
            return;
        }

        if ($this->evaluasiModel->batchCreateEvaluasi($evaluasiData)) {
            header('Location: index.php?controller=Evaluasi&action=index&success=Evaluasi berhasil disimpan');
        } else {
            header('Location: index.php?controller=Evaluasi&action=create&error=Gagal menyimpan evaluasi');
        }
    }

    public function edit() {
        $rs_id = $_GET['rs_id'];
        $tahun = $_GET['tahun'];
        
        $evaluasiData = $this->evaluasiModel->getEvaluasiByRsAndTahun($rs_id, $tahun);
        if (empty($evaluasiData)) {
            header('Location: index.php?controller=Evaluasi&action=index&error=Data evaluasi tidak ditemukan');
            return;
        }

        $rumahSakit = $this->evaluasiModel->getAllRumahSakit();
        $kriteria = $this->evaluasiModel->getAllKriteria();
        $summary = $this->evaluasiModel->getEvaluasiSummary();
        
        $selectedRs = null;
        foreach ($rumahSakit as $rs) {
            if ($rs['id'] == $rs_id) {
                $selectedRs = $rs;
                break;
            }
        }
        
        require_once __DIR__ . '/../views/evaluasi/form.php';
    }

    public function update() {
        $rs_id = intval($_POST['rs_id']);
        $tahun = intval($_POST['tahun']);
        $kriteriaValues = $_POST['kriteria'] ?? [];

        if (empty($rs_id) || empty($tahun) || empty($kriteriaValues)) {
            header('Location: index.php?controller=Evaluasi&action=edit&rs_id=' . $rs_id . '&tahun=' . $tahun . '&error=Semua field harus diisi');
            return;
        }

        $this->evaluasiModel->deleteEvaluasiByRsAndTahun($rs_id, $tahun);

        $evaluasiData = [];
        foreach ($kriteriaValues as $kriteria_id => $nilai) {
            if (!empty($nilai) && is_numeric($nilai)) {
                $evaluasiData[] = [
                    'rs_id' => $rs_id,
                    'kriteria_id' => intval($kriteria_id),
                    'nilai' => floatval($nilai),
                    'tahun' => $tahun
                ];
            }
        }

        if ($this->evaluasiModel->batchCreateEvaluasi($evaluasiData)) {
            header('Location: index.php?controller=Evaluasi&action=index&success=Evaluasi berhasil diupdate');
        } else {
            header('Location: index.php?controller=Evaluasi&action=edit&rs_id=' . $rs_id . '&tahun=' . $tahun . '&error=Gagal mengupdate evaluasi');
        }
    }

    public function delete() {
        $rs_id = $_GET['rs_id'];
        $tahun = $_GET['tahun'];
        
        if ($this->evaluasiModel->deleteEvaluasiByRsAndTahun($rs_id, $tahun)) {
            header('Location: index.php?controller=Evaluasi&action=index&success=Evaluasi berhasil dihapus');
        } else {
            header('Location: index.php?controller=Evaluasi&action=index&error=Gagal menghapus evaluasi');
        }
    }

    public function show() {
        $rs_id = $_GET['rs_id'];
        $tahun = $_GET['tahun'];
        
        $evaluasiData = $this->evaluasiModel->getEvaluasiByRsAndTahun($rs_id, $tahun);
        if (empty($evaluasiData)) {
            header('Location: index.php?controller=Evaluasi&action=index&error=Data evaluasi tidak ditemukan');
            return;
        }

        $rumahSakit = $this->evaluasiModel->getAllRumahSakit();
        $selectedRs = null;
        foreach ($rumahSakit as $rs) {
            if ($rs['id'] == $rs_id) {
                $selectedRs = $rs;
                break;
            }
        }
        
        require_once __DIR__ . '/../views/evaluasi/show.php';
    }
}