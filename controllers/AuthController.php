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
            'email' => $_POST['email'],
            'password' => $_POST['password'],
            'nama_lengkap' => $_POST['nama_lengkap'],
            'jabatan' => $_POST['jabatan']
        ];

        if ($this->authModel->isUsernameExists($data['username'])) {
            header('Location: index.php?controller=Auth&action=register&error=Username sudah digunakan');
            return;
        }

        if ($this->authModel->isEmailExists($data['email'])) {
            header('Location: index.php?controller=Auth&action=register&error=Email sudah digunakan');
            return;
        }

        if ($this->authModel->createUser($data)) {
            header('Location: index.php?controller=Auth&action=login&success=Registrasi berhasil');
        } else {
            header('Location: index.php?controller=Auth&action=register&error=Registrasi gagal');
        }
    }

    public function forgotPassword() {
        require_once __DIR__ . '/../views/auth/forgot_password.php';
    }

    public function prosesForgotPassword() {
        $email = trim($_POST['email'] ?? '');
        $genericSuccess = 'Jika email terdaftar, tautan reset password telah dikirim. Silakan cek email Anda.';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            header('Location: index.php?controller=Auth&action=forgotPassword&error=Format email tidak valid');
            return;
        }

        $user = $this->authModel->getUserByEmail($email);

        if ($user) {
            require_once __DIR__ . '/../libs/BrevoMailer.php';

            $token = bin2hex(random_bytes(32));
            $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
            $this->authModel->saveResetToken($user['id'], $token, $expiry);

            $resetLink = APP_URL . '/index.php?controller=Auth&action=resetPassword&token=' . $token;
            BrevoMailer::sendPasswordResetEmail($user['email'], $user['nama_lengkap'], $resetLink);
        }

        header('Location: index.php?controller=Auth&action=login&success=' . urlencode($genericSuccess));
    }

    public function resetPassword() {
        $token = $_GET['token'] ?? '';
        $user = $token ? $this->authModel->getUserByResetToken($token) : false;

        if (!$user) {
            header('Location: index.php?controller=Auth&action=login&error=Tautan reset password tidak valid atau sudah kedaluwarsa');
            exit;
        }

        require_once __DIR__ . '/../views/auth/reset_password.php';
    }

    public function prosesResetPassword() {
        $token = $_POST['token'] ?? '';
        $password = $_POST['password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $user = $token ? $this->authModel->getUserByResetToken($token) : false;

        if (!$user) {
            header('Location: index.php?controller=Auth&action=login&error=Tautan reset password tidak valid atau sudah kedaluwarsa');
            return;
        }

        if (strlen($password) < 8 || $password !== $confirmPassword) {
            header('Location: index.php?controller=Auth&action=resetPassword&token=' . urlencode($token) . '&error=Password minimal 8 karakter dan harus sama dengan konfirmasi');
            return;
        }

        $this->authModel->resetPassword($user['id'], $password);
        header('Location: index.php?controller=Auth&action=login&success=Password berhasil direset, silakan login');
    }
}