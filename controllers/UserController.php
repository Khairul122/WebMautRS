<?php
session_start();

class UserController {
    private $userModel;

    public function __construct() {
        if (!isset($_SESSION['user_id'])) {
            header('Location: index.php?controller=Auth&action=login');
            exit;
        }
        
        if ($_SESSION['jabatan'] != 'Admin') {
            header('Location: index.php?controller=Dashboard&action=operator');
            exit;
        }
        
        require_once __DIR__ . '/../models/UserModel.php';
        $this->userModel = new UserModel();
    }

    public function index() {
        $users = $this->userModel->getAllUsers();
        require_once __DIR__ . '/../views/users/index.php';
    }

    public function create() {
        require_once __DIR__ . '/../views/users/create.php';
    }

    public function store() {
        $data = [
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'nama_lengkap' => $_POST['nama_lengkap'],
            'jabatan' => $_POST['jabatan'],
            'status' => $_POST['status'] ?? 'aktif'
        ];

        if ($this->userModel->isUsernameExists($data['username'])) {
            header('Location: index.php?controller=User&action=create&error=Username sudah digunakan');
            return;
        }

        if ($this->userModel->createUser($data)) {
            header('Location: index.php?controller=User&action=index&success=User berhasil ditambahkan');
        } else {
            header('Location: index.php?controller=User&action=create&error=Gagal menambahkan user');
        }
    }

    public function edit() {
        $id = $_GET['id'];
        $user = $this->userModel->getUserById($id);
        
        if (!$user) {
            header('Location: index.php?controller=User&action=index&error=User tidak ditemukan');
            return;
        }
        
        require_once __DIR__ . '/../views/users/edit.php';
    }

    public function update() {
        $id = $_POST['user_id'];
        $data = [
            'username' => $_POST['username'],
            'nama_lengkap' => $_POST['nama_lengkap'],
            'jabatan' => $_POST['jabatan'],
            'status' => $_POST['status']
        ];

        if ($this->userModel->isUsernameExists($data['username'], $id)) {
            header('Location: index.php?controller=User&action=edit&id=' . $id . '&error=Username sudah digunakan');
            return;
        }

        if ($this->userModel->updateUser($id, $data)) {
            header('Location: index.php?controller=User&action=index&success=User berhasil diupdate');
        } else {
            header('Location: index.php?controller=User&action=edit&id=' . $id . '&error=Gagal mengupdate user');
        }
    }

    public function delete() {
        $id = $_GET['id'];
        
        if ($_SESSION['user_id'] == $id) {
            header('Location: index.php?controller=User&action=index&error=Tidak dapat menghapus akun sendiri');
            return;
        }

        if ($this->userModel->deleteUser($id)) {
            header('Location: index.php?controller=User&action=index&success=User berhasil dihapus');
        } else {
            header('Location: index.php?controller=User&action=index&error=Gagal menghapus user');
        }
    }

    public function changeStatus() {
        $id = $_GET['id'];
        $status = $_GET['status'];

        if ($this->userModel->changeUserStatus($id, $status)) {
            header('Location: index.php?controller=User&action=index&success=Status user berhasil diubah');
        } else {
            header('Location: index.php?controller=User&action=index&error=Gagal mengubah status user');
        }
    }
}