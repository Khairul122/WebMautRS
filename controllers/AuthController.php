<?php
session_start();

class AuthController {
    private $authModel;

    public function __construct() {
        require_once __DIR__ . '/../models/AuthModel.php';
        $this->authModel = new AuthModel();
    }

    public function login() {
        if (isset($_SESSION['user_id'])) {
            if ($_SESSION['jabatan'] == 'Admin') {
                header('Location: index.php?controller=Dashboard&action=admin');
            } else {
                header('Location: index.php?controller=Dashboard&action=operator');
            }
            exit;
        }
        require_once __DIR__ . '/../views/auth/login.php';
    }

    public function prosesLogin() {
        $username = $_POST['username'];
        $password = $_POST['password'];

        $user = $this->authModel->checkLogin($username, $password);

        if ($user) {
            $_SESSION['user_id'] = $user['user_id'];
            $_SESSION['username'] = $user['username'];
            $_SESSION['nama_lengkap'] = $user['nama_lengkap'];
            $_SESSION['jabatan'] = $user['jabatan'];

            if ($user['jabatan'] == 'Admin') {
                header('Location: index.php?controller=Dashboard&action=admin');
            } else {
                header('Location: index.php?controller=Dashboard&action=operator');
            }
        } else {
            header('Location: index.php?controller=Auth&action=login&error=Login gagal');
        }
    }

    public function logout() {
        session_destroy();
        header('Location: index.php?controller=Auth&action=login');
    }

    public function register() {
        require_once __DIR__ . '/../views/auth/register.php';
    }

    public function prosesRegister() {
        $data = [
            'username' => $_POST['username'],
            'password' => $_POST['password'],
            'nama_lengkap' => $_POST['nama_lengkap'],
            'jabatan' => $_POST['jabatan']
        ];

        if ($this->authModel->isUsernameExists($data['username'])) {
            header('Location: index.php?controller=Auth&action=register&error=Username sudah digunakan');
            return;
        }
        
        if ($this->authModel->createUser($data)) {
            header('Location: index.php?controller=Auth&action=login&success=Registrasi berhasil');
        } else {
            header('Location: index.php?controller=Auth&action=register&error=Registrasi gagal');
        }
    }
}