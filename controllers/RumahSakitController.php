<?php
session_start();

class RumahSakitController {
    private $rumahSakitModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        
        require_once __DIR__ . '/../models/RumahSakitModel.php';
        $this->rumahSakitModel = new RumahSakitModel();
    }

    public function index() {
        $rumahSakit = $this->rumahSakitModel->getAllRumahSakit();
        $summary = $this->rumahSakitModel->getRumahSakitSummary();
        require_once __DIR__ . '/../views/rumah_sakit/index.php';
    }

    public function create() {
        $summary = $this->rumahSakitModel->getRumahSakitSummary();
        require_once __DIR__ . '/../views/rumah_sakit/form.php';
    }

    public function store() {
        $data = [
            'kode_rs' => strtoupper(trim($_POST['kode_rs'])),
            'nama_rs' => trim($_POST['nama_rs']),
            'alamat' => trim($_POST['alamat'])
        ];

        if (empty($data['kode_rs']) || empty($data['nama_rs'])) {
            header('Location: index.php?controller=RumahSakit&action=create&error=Kode RS dan nama RS harus diisi');
            return;
        }

        if ($this->rumahSakitModel->isKodeExists($data['kode_rs'])) {
            header('Location: index.php?controller=RumahSakit&action=create&error=Kode rumah sakit sudah digunakan');
            return;
        }

        if ($this->rumahSakitModel->createRumahSakit($data)) {
            header('Location: index.php?controller=RumahSakit&action=index&success=Rumah sakit berhasil ditambahkan');
        } else {
            header('Location: index.php?controller=RumahSakit&action=create&error=Gagal menambahkan rumah sakit');
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $rumahSakit = $this->rumahSakitModel->getRumahSakitById($id);
        
        if (!$rumahSakit) {
            header('Location: index.php?controller=RumahSakit&action=index&error=Rumah sakit tidak ditemukan');
            return;
        }
        
        $summary = $this->rumahSakitModel->getRumahSakitSummary();
        require_once __DIR__ . '/../views/rumah_sakit/form.php';
    }

    public function update() {
        $id = $_POST['id'];
        $data = [
            'kode_rs' => strtoupper(trim($_POST['kode_rs'])),
            'nama_rs' => trim($_POST['nama_rs']),
            'alamat' => trim($_POST['alamat'])
        ];

        if (empty($data['kode_rs']) || empty($data['nama_rs'])) {
            header('Location: index.php?controller=RumahSakit&action=edit&id=' . $id . '&error=Kode RS dan nama RS harus diisi');
            return;
        }

        if ($this->rumahSakitModel->isKodeExists($data['kode_rs'], $id)) {
            header('Location: index.php?controller=RumahSakit&action=edit&id=' . $id . '&error=Kode rumah sakit sudah digunakan');
            return;
        }

        if ($this->rumahSakitModel->updateRumahSakit($id, $data)) {
            header('Location: index.php?controller=RumahSakit&action=index&success=Rumah sakit berhasil diupdate');
        } else {
            header('Location: index.php?controller=RumahSakit&action=edit&id=' . $id . '&error=Gagal mengupdate rumah sakit');
        }
    }

    public function delete() {
        $id = $_GET['id'];
        
        if ($this->rumahSakitModel->deleteRumahSakit($id)) {
            header('Location: index.php?controller=RumahSakit&action=index&success=Rumah sakit berhasil dihapus');
        } else {
            header('Location: index.php?controller=RumahSakit&action=index&error=Gagal menghapus rumah sakit');
        }
    }

    public function show() {
        $id = $_GET['id'];
        $rumahSakit = $this->rumahSakitModel->getRumahSakitById($id);
        
        if (!$rumahSakit) {
            header('Location: index.php?controller=RumahSakit&action=index&error=Rumah sakit tidak ditemukan');
            return;
        }
        
        require_once __DIR__ . '/../views/rumah_sakit/show.php';
    }
}