<?php
session_start();

class KriteriaController {
    private $kriteriaModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        
        require_once __DIR__ . '/../models/KriteriaModel.php';
        $this->kriteriaModel = new KriteriaModel();
    }

    public function index() {
        $kriteria = $this->kriteriaModel->getAllKriteria();
        $summary = $this->kriteriaModel->getKriteriaSummary();
        require_once __DIR__ . '/../views/kriteria/index.php';
    }

    public function create() {
        $summary = $this->kriteriaModel->getKriteriaSummary();
        require_once __DIR__ . '/../views/kriteria/form.php';
    }

    public function store() {
        $data = [
            'kode_kriteria' => strtoupper(trim($_POST['kode_kriteria'])),
            'nama_kriteria' => trim($_POST['nama_kriteria']),
            'bobot' => floatval($_POST['bobot']),
            'jenis' => $_POST['jenis']
        ];

        if (empty($data['kode_kriteria']) || empty($data['nama_kriteria']) || $data['bobot'] <= 0) {
            header('Location: index.php?controller=Kriteria&action=create&error=Semua field harus diisi dengan benar');
            return;
        }

        if ($this->kriteriaModel->isKodeExists($data['kode_kriteria'])) {
            header('Location: index.php?controller=Kriteria&action=create&error=Kode kriteria sudah digunakan');
            return;
        }

        if (!$this->kriteriaModel->validateBobot($data['bobot'])) {
            header('Location: index.php?controller=Kriteria&action=create&error=Total bobot tidak boleh melebihi 1.00');
            return;
        }

        if ($this->kriteriaModel->createKriteria($data)) {
            header('Location: index.php?controller=Kriteria&action=index&success=Kriteria berhasil ditambahkan');
        } else {
            header('Location: index.php?controller=Kriteria&action=create&error=Gagal menambahkan kriteria');
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $kriteria = $this->kriteriaModel->getKriteriaById($id);
        
        if (!$kriteria) {
            header('Location: index.php?controller=Kriteria&action=index&error=Kriteria tidak ditemukan');
            return;
        }
        
        $summary = $this->kriteriaModel->getKriteriaSummary();
        require_once __DIR__ . '/../views/kriteria/form.php';
    }

    public function update() {
        $id = $_POST['id'];
        $data = [
            'kode_kriteria' => strtoupper(trim($_POST['kode_kriteria'])),
            'nama_kriteria' => trim($_POST['nama_kriteria']),
            'bobot' => floatval($_POST['bobot']),
            'jenis' => $_POST['jenis']
        ];

        if (empty($data['kode_kriteria']) || empty($data['nama_kriteria']) || $data['bobot'] <= 0) {
            header('Location: index.php?controller=Kriteria&action=edit&id=' . $id . '&error=Semua field harus diisi dengan benar');
            return;
        }

        if ($this->kriteriaModel->isKodeExists($data['kode_kriteria'], $id)) {
            header('Location: index.php?controller=Kriteria&action=edit&id=' . $id . '&error=Kode kriteria sudah digunakan');
            return;
        }

        if (!$this->kriteriaModel->validateBobot($data['bobot'], $id)) {
            header('Location: index.php?controller=Kriteria&action=edit&id=' . $id . '&error=Total bobot tidak boleh melebihi 1.00');
            return;
        }

        if ($this->kriteriaModel->updateKriteria($id, $data)) {
            header('Location: index.php?controller=Kriteria&action=index&success=Kriteria berhasil diupdate');
        } else {
            header('Location: index.php?controller=Kriteria&action=edit&id=' . $id . '&error=Gagal mengupdate kriteria');
        }
    }

    public function delete() {
        $id = $_GET['id'];
        
        if ($this->kriteriaModel->deleteKriteria($id)) {
            header('Location: index.php?controller=Kriteria&action=index&success=Kriteria berhasil dihapus');
        } else {
            header('Location: index.php?controller=Kriteria&action=index&error=Gagal menghapus kriteria');
        }
    }

    public function show() {
        $id = $_GET['id'];
        $kriteria = $this->kriteriaModel->getKriteriaById($id);
        
        if (!$kriteria) {
            header('Location: index.php?controller=Kriteria&action=index&error=Kriteria tidak ditemukan');
            return;
        }
        
        require_once __DIR__ . '/../views/kriteria/show.php';
    }
}